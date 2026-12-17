<?php

namespace App\Support;

use RuntimeException;

final class ExamPdfTools
{
    public static function binary(string $tool): string
    {
        $key = match ($tool) {
            'pdftohtml' => 'html_binary',
            'pdftoppm' => 'ppm_binary',
            default => throw new RuntimeException('Unsupported PDF tool.'),
        };
        $custom = config('exam-import.'.$key);
        if (is_string($custom) && trim($custom)!=='') {
            return $custom;
        }
        $text = str_replace('\\','/',(string)config('exam-import.pdf_binary','pdftotext'));
        if (str_contains($text,'/')) {
            return dirname($text).'/'.$tool.(str_ends_with(strtolower($text),'.exe') ? '.exe' : '');
        }
        return $tool.(str_ends_with(strtolower($text),'.exe') ? '.exe' : '');
    }
}
