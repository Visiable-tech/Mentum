<?php

return [
    // Poppler's pdftotext executable. Set a full path if PHP cannot find it.
    'pdf_binary' => env('EXAM_PDFTOTEXT_BINARY', 'pdftotext'),
    // Null: use the corresponding executable beside pdftotext, or on PATH.
    'html_binary' => env('EXAM_PDFTOHTML_BINARY'),
    'ppm_binary' => env('EXAM_PDFTOPPM_BINARY'),
];
