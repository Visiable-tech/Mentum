<?php

namespace App\Support;

use RuntimeException;

/** Read explicitly numbered MCQ keys, with optional marked explanations. */
final class ExamAnswerKeyParser
{
    public static function letters(string $value): ?string
    {
        $value = strtoupper(trim(str_replace(['(', ')'], '', $value)));
        if (!preg_match('/^[A-L](?:\s*[,;\/+ ]\s*[A-L])*$/D', $value)) {
            return null;
        }
        $parts = array_unique(preg_split('/[\s,;\/+]+/', $value));
        sort($parts);
        return implode(',', $parts);
    }

    public function parse(string $text): array
    {
        if (strlen($text) > ExamImportReader::MAX_TEXT_BYTES || !mb_check_encoding($text, 'UTF-8')) {
            throw new RuntimeException('Answer key must be valid UTF-8 text under 1.5 MB.');
        }
        $text = str_replace(["\r\n","\r","\f","–","—","−"], ["\n","\n","\n","-","-","-"], $text);
        $rows = [];
        $subject = '';
        $section = '';
        $inSolution = false;
        $questionParser = new ExamPdfQuestionParser();
        // A pair must have an explicit number, delimiter and option letter.
        // Support tables like "1-B   2-C", Q1. Ans: B, and 1) (B).
        $pattern = '/(?<![\w.])(?:Q(?:uestion)?\.?\s*)?(\d{1,4})\s*(?:[.):-]\s*|\s+(?=Ans(?:wer)?\b))(?:(?:correct\s+answer|answer|ans)\.?\s*[:=-]?\s*)?(\(?[A-L]\)?(?:\s*[,;\/+]+\s*\(?[A-L]\)?)*)\s*(?=$|\s|(?=[,;]))/i';
        foreach (explode("\n", $text) as $raw) {
            $line = trim($raw);
            if ($line === '') continue;
            if (preg_match('/[\x00-\x08\x0B\x0E-\x1F\x7F]/', $line)) continue;
            if (($heading = $questionParser->heading($line)) !== null) {
                $subject = ExamPdfQuestionParser::subjectKey($heading['subject']);
                $section = $heading['label'];
                $inSolution = false;
                continue;
            }
            // Strip only an explicit answer-key heading, possibly followed by pairs.
            $line = preg_replace('/^(?:answer\s*key|answers\s*key|answer\s*sheet)\s*[:\-]?\s*/i', '', $line);
            if ($line === '') { $inSolution = false; continue; }
            // Prefer explicit solution blocks over accidental pairs in explanation prose.
            if (preg_match('/^(?:solution|explanation|correct\s+answer\s+description)\s*[:\-]\s*(.*)$/iD', $line, $m) && $rows) {
                $rows[array_key_last($rows)]['solution'] = $m[1];
                $inSolution = true;
                continue;
            }
            preg_match_all($pattern, $line, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
            // Reject a prose line containing an incidental number/letter pair.
            if ($matches && $matches[0][0][1] === 0) {
                $valid = [];
                foreach ($matches as $i => $m) {
                    $end = $m[0][1] + strlen($m[0][0]);
                    $gap = trim(substr($line, $end, ($matches[$i+1][0][1] ?? strlen($line)) - $end), " \t,;");
                    $key = self::letters($m[2][0]);
                    if ($key === null || (int)$m[1][0] < 1 || ($gap !== '' && !preg_match('/^(?:solution|explanation)\s*[:\-]\s*(.*)$/iD', $gap))) {
                        $valid = [];
                        break;
                    }
                    $solution = preg_match('/^(?:solution|explanation)\s*[:\-]\s*(.*)$/iD', $gap, $sm) ? $sm[1] : '';
                    $valid[] = ['number'=>(int)$m[1][0], 'subject'=>$subject, 'section'=>$section, 'answer'=>$key, 'solution'=>$solution];
                }
                if ($valid) {
                    array_push($rows, ...$valid);
                    $inSolution = end($valid)['solution'] !== '';
                    if (count($rows)>500) throw new RuntimeException('Answer key exceeds 500 entries. Split the paper and key.');
                    continue;
                }
            }
            if ($inSolution && $rows) {
                $last = array_key_last($rows);
                // Do not append an unrecognized numbered entry to a previous solution.
                if (preg_match('/^(?:Q(?:uestion)?\.?\s*)?\d{1,4}\s*[.):-]/i', $line)) {
                    $inSolution = false;
                    continue;
                }
                $rows[$last]['solution'] .= "\n".$line;
                if (mb_strlen($rows[$last]['solution'])>20000) throw new RuntimeException('An answer explanation is too long. Check formatting.');
            }
        }
        if (!$rows) {
            throw new RuntimeException('No numbered MCQ answer entries found. Use answers such as 1-B, 2-C or Q1. Answer: B. For scanned PDFs, paste OCR text.');
        }
        foreach ($rows as $row) {
            if (mb_strlen($row['solution'])>20000) throw new RuntimeException('An answer explanation is too long. Check formatting.');
        }
        return $rows;
    }
}
