<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

final class ExamImportReader
{
    public const MAX_ROWS = 100;
    public const MAX_TEXT_BYTES = 1500000;
    public const TYPES = ['single'=>'Single correct MCQ','multiple'=>'Multiple correct MCQ','numeric'=>'Numerical / integer','descriptive'=>'Descriptive','assertion'=>'Assertion and reason','match'=>'Match (MCQ)','boolean'=>'True / False'];

    public static function headers(): array
    {
        return array_merge(
            ['class_subject_id','chapter_id','title','type','difficulty','language','question'],
            array_map(fn($letter) => 'option_'.strtolower($letter), range('A','L')),
            ['correct_answer','numeric_answer','solution','positive_marks','negative_marks']
        );
    }

    public function csv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if (!$handle) {
            throw new RuntimeException('Cannot read the CSV file.');
        }
        $rows = [];
        try {
            $header = fgetcsv($handle, 0, ',', '"', '');
            if ($header === false) {
                throw new RuntimeException('The CSV file is empty.');
            }
            $header = $this->validateHeaders($header);
            $line = 1;
            while (($cells = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                ++$line;
                if ($this->empty($cells)) {
                    continue;
                }
                if (count($cells) !== count($header)) {
                    throw new RuntimeException("CSV row {$line} does not match the header column count.");
                }
                $rows[] = array_combine($header, array_map(fn($v) => $this->cell($v), $cells)) + ['source_row' => $line];
                $this->limit($rows);
            }
        } finally {
            fclose($handle);
        }
        return $this->nonempty($rows);
    }

    public function xlsx(string $path): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Enable the PHP zip extension for Excel imports, or save the workbook as UTF-8 CSV.');
        }
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException('Invalid XLSX workbook.');
        }
        try {
            $workbook = $this->xml($this->entry($zip, 'xl/workbook.xml'));
            $sheet = $workbook->getElementsByTagNameNS('*', 'sheet')->item(0);
            if (!$sheet instanceof DOMElement) {
                throw new RuntimeException('The workbook does not contain a worksheet.');
            }
            $id = $sheet->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'id');
            $rels = $this->xml($this->entry($zip, 'xl/_rels/workbook.xml.rels'));
            $target = '';
            foreach ($rels->getElementsByTagNameNS('*', 'Relationship') as $rel) {
                if ($rel->getAttribute('Id') === $id && str_ends_with($rel->getAttribute('Type'), '/worksheet') && $rel->getAttribute('TargetMode') !== 'External') {
                    $target = $rel->getAttribute('Target');
                    break;
                }
            }
            $target = str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/'.$target;
            if (!preg_match('~^xl/worksheets/[A-Za-z0-9_.-]+\.xml$~D', $target)) {
                throw new RuntimeException('Unsupported worksheet path.');
            }
            $shared = [];
            if ($zip->statName('xl/sharedStrings.xml') !== false) {
                $strings = $this->xml($this->entry($zip, 'xl/sharedStrings.xml'));
                foreach ($strings->getElementsByTagNameNS('*', 'si') as $si) {
                    $shared[] = $this->cell($this->richText($si));
                    if (count($shared) > 20000) {
                        throw new RuntimeException('Workbook contains too many shared strings.');
                    }
                }
            }
            $doc = $this->xml($this->entry($zip, $target));
            $sheetData = $doc->getElementsByTagNameNS('*','sheetData')->item(0);
            if (!$sheetData) {
                throw new RuntimeException('The first worksheet is empty.');
            }
            $header = null;
            $rows = [];
            foreach ($sheetData->getElementsByTagNameNS('*', 'row') as $row) {
                $cells = [];
                $line = (int)$row->getAttribute('r');
                foreach ($row->getElementsByTagNameNS('*','c') as $cell) {
                    if (!preg_match('/^([A-Z]{1,3})[1-9][0-9]*$/D', $cell->getAttribute('r'), $match)) {
                        throw new RuntimeException("Invalid cell reference in worksheet row {$line}.");
                    }
                    $index = 0;
                    foreach (str_split($match[1]) as $letter) {
                        $index = $index * 26 + ord($letter) - 64;
                    }
                    --$index;
                    if ($cell->getElementsByTagNameNS('*','f')->length > 0) {
                        throw new RuntimeException("Formula found in row {$line}. Paste formulas as values before importing.");
                    }
                    $type = $cell->getAttribute('t');
                    $v = $cell->getElementsByTagNameNS('*','v')->item(0)?->textContent ?? '';
                    if ($type === 's') {
                        if (!ctype_digit($v) || !array_key_exists((int)$v, $shared)) {
                            throw new RuntimeException("Invalid shared string in row {$line}.");
                        }
                        $v = $shared[(int)$v];
                    } elseif ($type === 'inlineStr') {
                        $v = $this->richText($cell);
                    } elseif ($type === 'e') {
                        throw new RuntimeException("Excel cell error in row {$line}.");
                    }
                    $v = $this->cell($v);
                    if ($v !== '') {
                        if ($index >= count(self::headers())) {
                            throw new RuntimeException("Unexpected extra column in worksheet row {$line}.");
                        }
                        $cells[$index] = $v;
                    }
                }
                if ($cells === []) {
                    continue;
                }
                if ($header === null) {
                    $header = $this->validateHeaders(array_replace(array_fill(0, max(array_keys($cells))+1, ''), $cells));
                    continue;
                }
                if (max(array_keys($cells)) >= count($header)) {
                    throw new RuntimeException("Unexpected extra column in worksheet row {$line}.");
                }
                $rows[] = array_combine($header, array_replace(array_fill(0,count($header),''),$cells)) + ['source_row'=>$line];
                $this->limit($rows);
            }
            return $this->nonempty($rows);
        } finally {
            $zip->close();
        }
    }

    private function richText(DOMElement $el): string
    {
        $out = '';
        foreach ($el->getElementsByTagNameNS('*', 't') as $t) {
            if ($t->parentNode?->localName !== 'rPh') {
                $out .= $t->textContent;
            }
        }
        return $out;
    }

    private function entry(ZipArchive $zip, string $name): string
    {
        $stat = $zip->statName($name);
        if ($stat === false || $stat['size'] > 6000000) {
            throw new RuntimeException('Missing or oversized workbook component.');
        }
        $data = $zip->getFromName($name);
        if ($data === false || strlen($data) > 6000000) {
            throw new RuntimeException('Cannot read workbook component.');
        }
        return $data;
    }

    private function xml(string $xml): DOMDocument
    {
        // OOXML parts need neither DTDs nor entity declarations.
        if (str_contains($xml, "\0") || preg_match('/<!\s*(DOCTYPE|ENTITY)/i', $xml)) {
            throw new RuntimeException('Unsupported XML in workbook.');
        }
        $doc = new DOMDocument();
        if (!$doc->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) || $doc->doctype) {
            throw new RuntimeException('Invalid workbook XML.');
        }
        return $doc;
    }

    private function cell($value): string
    {
        $value = trim((string)$value);
        if (!mb_check_encoding($value,'UTF-8') || str_contains($value,"\0")) {
            throw new RuntimeException('Use a UTF-8 CSV or XLSX file.');
        }
        if (mb_strlen($value) > 20000) {
            throw new RuntimeException('A cell exceeds 20,000 characters.');
        }
        return $value;
    }

    private function validateHeaders(array $columns): array
    {
        $columns = array_values(array_map(fn($v) => strtolower(trim((string)$v)), $columns));
        if (isset($columns[0])) {
            $columns[0] = preg_replace('/^\xEF\xBB\xBF/', '', $columns[0]);
        }
        if (!in_array('question', $columns, true) || count($columns) !== count(array_unique($columns)) || array_diff($columns, self::headers())) {
            throw new RuntimeException('Invalid header. Download the template; question is required and each header must be unique.');
        }
        return $columns;
    }

    private function empty(array $cells): bool
    {
        return count(array_filter($cells, fn($v) => trim((string)$v) !== '')) === 0;
    }

    private function limit(array $rows): void
    {
        if (count($rows) > self::MAX_ROWS) {
            throw new RuntimeException('Import up to '.self::MAX_ROWS.' questions at a time. Split the file into smaller batches.');
        }
        if (strlen(json_encode($rows, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE)) > self::MAX_TEXT_BYTES) {
            throw new RuntimeException('The import is too large. Split it into smaller batches.');
        }
    }

    private function nonempty(array $rows): array
    {
        if (!$rows) {
            throw new RuntimeException('No question rows found.');
        }
        return $rows;
    }

    public function pdf(string $path, bool $layout = false): string
    {
        if (!function_exists('proc_open')) {
            throw new RuntimeException('PDF extraction is disabled on this server. Use the Paste PDF text tab or Excel import.');
        }
        $binary = (string) config('exam-import.pdf_binary');
        $process = new Process([$binary, $layout ? '-layout' : '-raw', '-enc', 'UTF-8', $path, '-']);
        $process->setTimeout(25);
        $text = '';
        try {
            $process->run(function ($type, $chunk) use (&$text) {
                if ($type === Process::OUT) {
                    $text .= $chunk;
                    if (strlen($text) > self::MAX_TEXT_BYTES) {
                        throw new RuntimeException('PDF text is too large. Split the file before importing.');
                    }
                }
            });
        } catch (\Throwable $e) {
            throw new RuntimeException('PDF extraction did not finish. Check pdftotext installation and hosting permissions, or paste extracted text.');
        } finally {
            if ($process->isRunning()) {
                $process->stop(0);
            }
        }
        if (!$process->isSuccessful() || trim($text) === '') {
            throw new RuntimeException('PDF contains no readable text or is password-protected. Use OCR externally and paste text, or enter questions manually.');
        }
        return $text;
    }
}
