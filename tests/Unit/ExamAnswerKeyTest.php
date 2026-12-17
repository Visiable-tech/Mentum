<?php

namespace Tests\Unit;

use App\Support\ExamAnswerKeyMatcher;
use App\Support\ExamAnswerKeyParser;
use App\Support\ExamPdfQuestionParser;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ExamAnswerKeyTest extends TestCase
{
    private function questions(string $numbers): array
    {
        $text = "Physics\n";
        foreach (explode(',', $numbers) as $i => $n) {
            $text .= "$n. Example question $i\n(A) One\n(B) Two\n(C) Three\n(D) Four\n";
        }
        return (new ExamPdfQuestionParser())->parse($text);
    }

    public function test_multi_column_key_preserves_subject_labels(): void
    {
        $keys = (new ExamAnswerKeyParser())->parse("CLASS X\nPhysics\n1-B     2 - C  3-A\nChemistry\n4 - D   5-A\nBiology\n6-C");
        self::assertSame([1,2,3,4,5,6],array_column($keys,'number'));
        self::assertSame(['physics','physics','physics','chemistry','chemistry','biology'],array_column($keys,'subject'));
        self::assertSame(['B','C','A','D','A','C'],array_column($keys,'answer'));
    }

    public function test_separate_numbered_solutions(): void
    {
        $keys = (new ExamAnswerKeyParser())->parse("Q1. Answer: B\nSolution: Because of addition.\nThe result is four.\n2) (C)\nExplanation: Another result.\n3 - A,C");
        self::assertCount(3,$keys);
        self::assertSame("Because of addition.\nThe result is four.",$keys[0]['solution']);
        self::assertSame('Another result.',$keys[1]['solution']);
        self::assertSame('A,C',$keys[2]['answer']);
    }

    public function test_damaged_numbers_block_the_rest_of_that_section(): void
    {
        $rows=$this->questions('1,2,2,3');
        $keys=(new ExamAnswerKeyParser())->parse('1-B 2-C 3-A 4-D');
        $result=(new ExamAnswerKeyMatcher())->match($rows,$keys,'number');
        self::assertSame(['B','','',''],array_column($result['rows'],'correct_answer'));
        self::assertSame(1,$result['info']['matched']);
        self::assertSame(3,$result['info']['review']);
        self::assertSame(3,$result['info']['unused']);
    }

    public function test_explicit_review_order_when_exact_key_matches(): void
    {
        $rows=$this->questions('1,2,2,3');
        $keys=(new ExamAnswerKeyParser())->parse("Physics\n1-B 2-C 3-A 4-D");
        $result=(new ExamAnswerKeyMatcher())->match($rows,$keys,'order');
        self::assertTrue($result['info']['order_valid']);
        self::assertSame(['B','C','A','D'],array_column($result['rows'],'correct_answer'));
        self::assertSame(4,$result['info']['matched']);
    }

    public function test_review_order_rejects_missing_keys_and_mismatched_subjects(): void
    {
        $rows=$this->questions('1,2,3');
        foreach (["Physics\n1-B 3-C", "Physics\n1-B 2-C\nBiology\n3-A"] as $text) {
            $result=(new ExamAnswerKeyMatcher())->match($rows,(new ExamAnswerKeyParser())->parse($text),'order');
            self::assertFalse($result['info']['order_valid']);
            self::assertSame(['','',''],array_column($result['rows'],'correct_answer'));
        }
    }

    public function test_restarted_numbering_requires_explicit_subject(): void
    {
        $rows=(new ExamPdfQuestionParser())->parse("Physics\n1. First question\n(A) One\n(B) Two\nChemistry\n1. Second question\n(A) One\n(B) Two");
        $keys=(new ExamAnswerKeyParser())->parse("Physics\n1-B\nChemistry\n1-A");
        $matcher=new ExamAnswerKeyMatcher();
        self::assertSame(['B','A'],array_column($matcher->match($rows,$keys,'number')['rows'],'correct_answer'));
        $keys=(new ExamAnswerKeyParser())->parse("1-B");
        self::assertSame(['',''],array_column($matcher->match($rows,$keys,'number')['rows'],'correct_answer'));
    }

    public function test_duplicate_key_and_in_paper_conflicts_are_not_overwritten(): void
    {
        $rows=$this->questions('1,2,3');
        $rows[1]['correct_answer']='A';
        $keys=(new ExamAnswerKeyParser())->parse("1-B 1-C 2-D 3-B");
        $r=(new ExamAnswerKeyMatcher())->match($rows,$keys,'number');
        self::assertSame(['','A','B'],array_column($r['rows'],'correct_answer'));
        self::assertSame(2,$r['info']['review']);
    }

    public function test_unreadable_answer_file_is_rejected_instead_of_guessing(): void
    {
        $this->expectException(RuntimeException::class);
        (new ExamAnswerKeyParser())->parse("Only a description with no numbered key.");
    }
}
