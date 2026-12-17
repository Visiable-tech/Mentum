<?php

namespace Tests\Unit;

use App\Support\ExamImportHtml;
use App\Support\ExamImportReader;
use App\Support\ExamImportTemplate;
use App\Support\ExamPdfQuestionParser;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use ZipArchive;

class ExamImportReaderTest extends TestCase
{
    public function test_text_with_inline_options_and_separate_key(): void
    {
        $rows = (new ExamPdfQuestionParser())->parse("1. What is 2 + 2? (A) 3 (B) 4\n2. Select metals.\n(A) Iron\n(B) Helium\n(C) Copper\nAnswer Key: 1. B  2. A,C");
        self::assertCount(2,$rows);
        self::assertSame('What is 2 + 2?',$rows[0]['question']);
        self::assertSame('4',$rows[0]['option_b']);
        self::assertSame('B',$rows[0]['correct_answer']);
        self::assertSame('multiple',$rows[1]['type']);
        self::assertSame('A,C',$rows[1]['correct_answer']);
    }

    public function test_text_does_not_guess_missing_answer_and_preserves_solution(): void
    {
        $rows=(new ExamPdfQuestionParser())->parse("Q. 1. What is the value?\n(1) 5\n(2) 10\nSolution: Review the formula.");
        self::assertSame('',$rows[0]['correct_answer']);
        self::assertSame('5',$rows[0]['option_a']);
        self::assertSame('10',$rows[0]['option_b']);
        self::assertSame('Review the formula.',$rows[0]['solution']);
    }

    public function test_mixed_subject_headers_and_numbered_table_content(): void
    {
        $text = "CLASS X\nSECTION A - [PHYSICS]\n1. Consider the statements.\n(i) Statement one\n(ii) Statement two\n(A) First\n(B) Second\nAnswer: A\n12. Match the quantities in Column I with Column II.\nP. Resistivity 1. watt\n4. kilowatt hour\n(A) First\n(B) Second\nSECTION - B : [CHEMISTRY]\n16. Which is a change?\n(A) First\n(B) Second\nPART 3 - [BIOLOGY]\n31. Which is a tissue?\n(A) First\n(B) Second\n";
        $rows = (new ExamPdfQuestionParser())->parse($text);
        self::assertCount(4,$rows);
        self::assertSame(['PHYSICS','PHYSICS','CHEMISTRY','BIOLOGY'],array_column($rows,'source_subject'));
        self::assertSame([1,12,16,31],array_column($rows,'source_row'));
        self::assertStringContainsString('(i) Statement one',$rows[0]['question']);
        self::assertArrayNotHasKey('option_i',$rows[0]);
        self::assertSame('First',$rows[0]['option_a']);
        self::assertStringContainsString('4. kilowatt hour',$rows[1]['question']);
        self::assertSame('match',$rows[1]['type']);
        self::assertSame('physics',ExamPdfQuestionParser::subjectKey('Phy'));
        self::assertSame('mathematics',ExamPdfQuestionParser::subjectKey('Mathematics'));
    }

    public function test_repeated_numbers_are_not_given_an_ambiguous_answer_key(): void
    {
        $rows=(new ExamPdfQuestionParser())->parse("SECTION A - [BIOLOGY]\n38. First stem\n38. Second stem\n(A) One\n(B) Two\nAnswer Key: 38. A");
        self::assertCount(2,$rows);
        self::assertSame('',$rows[0]['correct_answer']);
        self::assertSame('',$rows[1]['correct_answer']);
        self::assertNotEmpty($rows[0]['warnings']);
        self::assertNotEmpty($rows[1]['warnings']);
    }

    public function test_pdf_page_breaks_preserve_question_page(): void
    {
        $rows=(new ExamPdfQuestionParser())->parse("Cover\fSECTION A - [PHYSICS]\n1. A mirror question\n(A) One\n(B) Two\f2. A lens question\n(A) One\n(B) Two");
        self::assertSame([2,3],array_column($rows,'source_page'));
    }

    public function test_diagrams_match_two_columns_and_ignore_watermark(): void
    {
        $xml=new \DOMDocument();
        $xml->loadXML('<pdf2xml><page number="2" width="900" height="1260"><text left="54" top="100">1.</text><text left="54" top="400">2.</text><text left="54" top="960">3.</text><text left="460" top="100">4.</text><text left="460" top="480">5.</text><text left="460" top="720">6.</text><text left="490" top="340">(A) Option</text><image left="140" top="460" width="240" height="210" src="ray.png"/><image left="493" top="175" width="345" height="151" src="lens.png"/><image left="523" top="829" width="285" height="144" src="eye.png"/><image left="327" top="196" width="237" height="870" src="watermark.png"/></page></pdf2xml>');
        $rows=array_map(fn($n)=>['source_page'=>2,'source_row'=>$n],range(1,6));
        $matches=(new \App\Support\ExamPdfIllustrations())->matchGeometry($xml,$rows);
        self::assertCount(3,$matches);
        self::assertSame([1,3,5],array_column($matches,'row'));
        self::assertSame(['description','description','description'],array_column($matches,'target'));
    }

    public function test_option_diagram_maps_to_option_not_question(): void
    {
        $xml=new \DOMDocument();
        $xml->loadXML('<pdf2xml><page number="2" width="900" height="1260"><text left="54" top="100">1.</text><text left="80" top="200">(A) Choose the graph</text><image left="100" top="240" width="250" height="150" src="graph.png"/><text left="80" top="410">(B) Other graph</text><text left="54" top="600">2.</text></page></pdf2xml>');
        $rows=[['source_page'=>2,'source_row'=>1],['source_page'=>2,'source_row'=>2]];
        $matches=(new \App\Support\ExamPdfIllustrations())->matchGeometry($xml,$rows);
        self::assertCount(1,$matches);
        self::assertSame('option_a',$matches[0]['target']);
    }

    public function test_csv_bom_quoted_multiline_and_blank_defaults(): void
    {
        $path=tempnam(sys_get_temp_dir(),'exam-csv-');
        try {
            file_put_contents($path,"\xef\xbb\xbf\"question\",option_a,option_b,correct_answer,negative_marks\n\"One, two\nthree\",Yes,No,A,0\n");
            $rows=(new ExamImportReader())->csv($path);
            self::assertSame("One, two\nthree",$rows[0]['question']);
            self::assertSame('0',$rows[0]['negative_marks']);
        } finally {
            unlink($path);
        }
    }

    public function test_generated_template_can_be_read_after_adding_a_row(): void
    {
        if (!class_exists(ZipArchive::class)) {
            self::markTestSkipped('PHP zip extension unavailable.');
        }
        $path=ExamImportTemplate::make();
        try {
            $zip=new ZipArchive();
            self::assertTrue($zip->open($path));
            $xml=$zip->getFromName('xl/worksheets/sheet1.xml');
            $xml=str_replace('</sheetData>','<row r="2"><c r="G2" t="inlineStr"><is><t>What is 1 + 1?</t></is></c><c r="H2" t="inlineStr"><is><t>2</t></is></c><c r="I2" t="inlineStr"><is><t>3</t></is></c><c r="T2" t="inlineStr"><is><t>A</t></is></c></row></sheetData>',$xml);
            self::assertTrue($zip->addFromString('xl/worksheets/sheet1.xml',$xml));
            self::assertTrue($zip->close());
            $rows=(new ExamImportReader())->xlsx($path);
            self::assertSame('What is 1 + 1?',$rows[0]['question']);
            self::assertSame('A',$rows[0]['correct_answer']);
        } finally {
            unlink($path);
        }
    }

    public function test_csv_header_must_contain_question(): void
    {
        $path=tempnam(sys_get_temp_dir(),'exam-csv-');
        try {
            file_put_contents($path,"foo,bar\nOne,Two\n");
            $this->expectException(RuntimeException::class);
            (new ExamImportReader())->csv($path);
        } finally {
            unlink($path);
        }
    }

    public function test_html_sanitizer_removes_script_and_external_image(): void
    {
        $html=ExamImportHtml::clean('<p onclick="alert(1)">a <b>word</b><script>alert(2)</script><img src="https://example.org/external.png"><img onerror="alert(3)" src="/admin/examinations/editor-image/abc.jpg"></p>');
        self::assertStringNotContainsString('alert',$html);
        self::assertStringNotContainsString('https://example.org',$html);
        self::assertStringContainsString('/admin/examinations/editor-image/abc.jpg',$html);
        self::assertSame(ExamImportHtml::fingerprint(1,'English','<p>One <b>word</b></p>'),ExamImportHtml::fingerprint(1,'English','One word'));
        self::assertNotSame(ExamImportHtml::fingerprint(1,'English','CO'),ExamImportHtml::fingerprint(1,'English','Co'));
    }
}
