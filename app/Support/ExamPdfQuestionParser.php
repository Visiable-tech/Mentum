<?php

namespace App\Support;

use RuntimeException;

final class ExamPdfQuestionParser
{
    /**
     * Normalized, explicit subject headings; additional named bracketed sections
     * are preserved for manual mapping rather than inferred from question text.
     */
    public static function subjectKey(string $label): string
    {
        $key = mb_strtolower(trim($label),'UTF-8');
        $key = preg_replace('/[^\p{L}\p{N}]+/u','',$key) ?? $key;
        return match ($key) {
            'phy','physics' => 'physics',
            'chem','chemistry' => 'chemistry',
            'bio','biology' => 'biology',
            'math','maths','mathematics' => 'mathematics',
            'mentalability','mentalabilitytest','mat' => 'mat',
            default => $key,
        };
    }

    public function heading(string $line): ?array
    {
        // Examples: SECTION A - [PHYSICS], SECTION - B : [CHEMISTRY],
        // PART 3 - [BIOLOGY], Subject: Physics, Section A: Physics.
        if (preg_match('/^(?:section|part|subject)\b[^\r\n]{0,80}?\[([^\[\]]{1,60})\]\s*$/iD',$line,$m)) {
            return ['subject'=>trim($m[1]),'label'=>$line];
        }
        if (preg_match('/^(?:(?:section|part)\s*[-:]?\s*[A-Z0-9]+\s*[-:]\s*|subject\s*:\s*)?([\p{L}][\p{L} .&\/-]{0,59})$/iuD',$line,$m)) {
            $subject = self::subjectKey($m[1]);
            if (in_array($subject,['physics','chemistry','biology','mathematics','mat','botany','zoology','science','english','hindi','bengali'],true)) {
                return ['subject'=>trim($m[1]),'label'=>$line];
            }
        }
        if (preg_match('/^(?:section|part)\s*[-:]?\s*[A-Z0-9]+\s*(?:[-:]\s*[\p{L}][\p{L} .&\/-]{0,59})?$/iuD',$line)) {
            return ['subject'=>'','label'=>$line];
        }
        return null;
    }

    public function parse(string $text): array
    {
        if (strlen($text) > ExamImportReader::MAX_TEXT_BYTES || !mb_check_encoding($text,'UTF-8')) {
            throw new RuntimeException('Use UTF-8 text under 1.5 MB.');
        }
        $text = str_replace(["\r\n","\r"], "\n", $text);
        $text = str_replace("\f","\n__MENTUM_PDF_PAGE_BREAK__\n",$text);
        $page = 1;
        $rows = [];
        $current = null;
        $keys = [];
        $ambiguousKeys = [];
        $field = 'question';
        $inKey = false;
        $section = 0;
        $sectionLabel = 'Unlabelled section';
        $subject = '';
        $hasUnreadable = false;

        $finish = function () use (&$rows, &$current) {
            if ($current === null) {
                return;
            }
            $rows[] = $current;
            if (count($rows) > ExamImportReader::MAX_ROWS) {
                throw new RuntimeException('More than 100 numbered questions found. Split the PDF or pasted text.');
            }
            $current = null;
        };

        foreach (explode("\n", $text) as $line) {
            $line = trim($line);
            if ($line === '__MENTUM_PDF_PAGE_BREAK__') {
                $page++;
                continue;
            }
            if ($line === '') {
                continue;
            }
            // Ignore the repeated footer in Mentum's supplied paper.
            if (preg_match('~^Mentum\s+NEET\s*/\s*JEE\s*/\s*Foundation\s+Coaching\s*\|~i',$line)
                || preg_match('~^Ph:\s*[^|]+\|\s*Web:\s*[^|]+\|\s*Email:~i',$line)) {
                continue;
            }
            // Raw extraction of a custom PDF font may contain control bytes.
            // Do not attach those corrupt glyphs to a different question.
            if (preg_match('/[\x00-\x08\x0B\x0E-\x1F\x7F]/',$line)) {
                $hasUnreadable = true;
                if ($current !== null) {
                    $current['warnings'][] = 'Unreadable font glyphs removed; compare this page to the original PDF.';
                }
                continue;
            }
            if (preg_match('/^(?:answer\s*key|answers\s*key|answer\s*sheet)\s*[:\-]?\s*(.*)$/i', $line, $m)) {
                $finish();
                $inKey = true;
                $line = trim($m[1]);
            }
            if ($inKey) {
                preg_match_all('/(?<!\d)(\d{1,4})\s*[.):-]\s*\(?([A-L](?:\s*[,;\/+]\s*[A-L])*)\)?(?=\s|$)/i', $line, $pairs, PREG_SET_ORDER);
                foreach ($pairs as $pair) {
                    $number = (int)$pair[1];
                    $answer = strtoupper($pair[2]);
                    if (array_key_exists($number,$keys) && $keys[$number] !== $answer) {
                        $ambiguousKeys[$number]=true;
                    }
                    $keys[$number]=$answer;
                }
                continue;
            }
            if (($heading = $this->heading($line)) !== null) {
                // A repeated heading on a later page of one section is harmless.
                if ($heading['label'] !== $sectionLabel) {
                    $finish();
                    $section++;
                    $sectionLabel = $heading['label'];
                    $subject = $heading['subject'];
                }
                continue;
            }
            // A chapter heading containing a question-number range is not an option.
            if (preg_match('/^.{1,120}\(\s*Q\.?\s*\d+\s*(?:to|[-–])\s*Q?\.?\s*\d+\s*\)\s*$/iuD',$line)) {
                continue;
            }
            // Raw PDF overlays may repeat bare printed question numbers at the end.
            if (preg_match('/^\d{1,4}[.)]$/D',$line)) {
                continue;
            }
            if (preg_match('/^(?:Q(?:uestion)?\s*\.?\s*)?(\d{1,4})[.)]\s+(.+)$/iD', $line, $m)) {
                $number = (int)$m[1];
                // Matching-question tables contain numbered items (e.g. "4. watt")
                // inside later question stems. Leave small backward numbers in the stem.
                $isTableItem = $current !== null && $number < $current['source_row']
                    && $field === 'question' && preg_match('/\b(?:match|column)\b/i',$current['question']);
                if (!$isTableItem) {
                    $finish();
                    $current = ['source_row'=>$number,'source_page'=>$page,'source_section'=>(string)$section,
                        'section_label'=>$sectionLabel,'source_subject'=>$subject,
                        'question'=>'','correct_answer'=>'','solution'=>'','warnings'=>[]];
                    $field = 'question';
                    $line = $m[2];
                }
            }
            if ($current === null) {
                continue;
            }
            if (preg_match('/^(?:correct\s+answer|answer|ans)\.?\s*[:\-]\s*(.*)$/i', $line, $m)) {
                $field = 'correct_answer';
                $current[$field] = trim($m[1]);
                continue;
            }
            if (preg_match('/^(?:solution|explanation|correct\s+answer\s+description)\s*[:\-]\s*(.*)$/i', $line, $m)) {
                $field = 'solution';
                $current[$field] = trim($m[1]);
                continue;
            }
            if ($field !== 'solution' && $field !== 'correct_answer') {
                // Parenthesized options may be inline. Unparenthesized A. or A)
                // must begin a line. Uppercase Roman statement (I), lowercase (i),
                // etc. must not start a new option before A--H.
                preg_match_all('/(?<!\S)(?:\(([A-La-l])\)|\(([1-9]|1[0-2])\)|^([A-La-l])[.)])\s+/', $line, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE | PREG_UNMATCHED_AS_NULL);
                $accepted = [];
                $last = str_starts_with($field,'option_') ? ord(substr($field,-1))-97 : -1;
                foreach ($matches as $match) {
                    $letter = $match[1][0] ?? $match[3][0] ?? null;
                    $index = $letter !== null ? ord(strtolower($letter))-97 : ((int)$match[2][0]-1);
                    if ($index === $last+1 || ($match[0][1]===0 && $index>$last && $index<=3)) {
                        $accepted[] = [$match[0][1],strlen($match[0][0]),$index];
                        $last = $index;
                    }
                }
                if ($accepted) {
                    $prefix = trim(substr($line,0,$accepted[0][0]));
                    if ($prefix !== '') {
                        $this->append($current,$field,$prefix);
                    }
                    foreach ($accepted as $index => [$offset,$length,$option]) {
                        $field = 'option_'.chr(97+$option);
                        $start = $offset+$length;
                        $end = $accepted[$index+1][0] ?? strlen($line);
                        $this->append($current,$field,trim(substr($line,$start,$end-$start)));
                    }
                    continue;
                }
            }
            $this->append($current,$field,$line);
        }
        $finish();
        if (!$rows) {
            throw new RuntimeException('No numbered questions detected. Use 1. Question, (A) Option, (B) Option, Answer: A, or import Excel.');
        }
        $numbers = array_count_values(array_column($rows,'source_row'));
        $previous = [];
        foreach ($rows as &$row) {
            $number = $row['source_row'];
            $sectionId = $row['source_section'];
            if ($numbers[$number] > 1) {
                $row['warnings'][]='Source number is repeated; verify numbering and key.';
            }
            if (isset($previous[$sectionId]) && $number !== $previous[$sectionId]+1) {
                $row['warnings'][]='Source numbering is out of sequence; compare to the original.';
            }
            $previous[$sectionId]=$number;
            // Global answer keys are safe only when question numbers are unique.
            if ($row['correct_answer'] === '' && $numbers[$number] === 1 && !isset($ambiguousKeys[$number])) {
                $row['correct_answer'] = $keys[$number] ?? '';
            }
            $row['type'] = preg_match('/^assertion\b/i',$row['question']) ? 'assertion'
                : (preg_match('/^match\b/i',$row['question']) ? 'match' : 'single');
            if (preg_match('/^\(?([A-L])\)?(?:\s*[,;\/+]\s*\(?[A-L]\)?)*$/iD', trim($row['correct_answer']))) {
                $row['correct_answer'] = strtoupper(str_replace(['(',')'],'',$row['correct_answer']));
                if (preg_match('/[,;\/+]/',$row['correct_answer'])) {
                    $row['type'] = 'multiple';
                }
            } elseif (preg_match('/^\(?([1-9]|1[0-2])\)?$/D', trim($row['correct_answer']),$m) && isset($row['option_'.strtolower(chr(64+(int)$m[1]))])) {
                $row['correct_answer'] = chr(64+(int)$m[1]);
            }
            $optionCount = count(array_filter(array_intersect_key($row,array_flip(array_map(fn($l)=>'option_'.$l,range('a','l')))),fn($v)=> trim($v)!==''));
            if ($optionCount < 2) {
                $row['warnings'][]='No complete set of answer options extracted; add them before saving.';
            }
            $row['notice'] = 'PDF extraction: verify the stem, options, answer key, marks and any missing illustrations.';
            if ($hasUnreadable) {
                $row['notice'] .= ' This document contains unreadable font glyphs.';
            }
            $row['warnings'] = array_values(array_unique($row['warnings']));
        }
        unset($row);
        if (strlen(json_encode($rows, JSON_UNESCAPED_UNICODE)) > ExamImportReader::MAX_TEXT_BYTES) {
            throw new RuntimeException('Extracted questions are too large. Split the document.');
        }
        return $rows;
    }

    private function append(array &$row, string $field, string $value): void
    {
        $row[$field] = trim(($row[$field] ?? '')."\n".$value);
        if (mb_strlen($row[$field]) > 20000) {
            throw new RuntimeException('An extracted field is too long. Check the question numbering or split the document.');
        }
    }
}
