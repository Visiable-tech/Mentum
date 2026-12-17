<?php

namespace Tests\Feature;

use App\Http\Controllers\ExamQuestionImportController;
use App\Support\ExamPaperWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/** Run against an isolated in-memory SQLite database; never use the live data. */
class ExamBankDirectTestTest extends TestCase
{
    private int $class;
    private int $type;
    private array $maps = [];

    protected function setUp(): void
    {
        parent::setUp();
        if (!in_array('sqlite',\PDO::getAvailableDrivers(),true)) {
            $this->markTestSkipped('The pdo_sqlite extension is required.');
        }
        config([
            'database.default'=>'exam_patch_test',
            'database.connections.exam_patch_test'=>[
                'driver'=>'sqlite','database'=>':memory:','prefix'=>'','foreign_key_constraints'=>true,
            ],
            'session.driver'=>'array',
        ]);
        DB::purge('exam_patch_test');
        (require database_path('migrations/2026_12_15_140000_create_exam_foundation.php'))->up();
        (require database_path('migrations/2026_12_15_150000_create_exam_builder.php'))->up();
        $this->class=(int)DB::table('exam_classes')->where('name','X')->value('id');
        $this->type=(int)DB::table('exam_types')->where('name','Part Test')->value('id');
        foreach (['Physics','Chemistry','Biology'] as $subject) {
            $sid=DB::table('exam_subjects')->where('name',$subject)->value('id');
            $this->maps[$subject]=DB::table('exam_class_subjects')->insertGetId(['class_id'=>$this->class,'subject_id'=>$sid]);
        }
    }

    private function row(string $subject,string $stem): array
    {
        return [
            'class_subject_id'=>$this->maps[$subject],'description'=>$stem,'solution'=>'Answer explanation',
            'type'=>'single','difficulty'=>'Easy','language'=>'English','active'=>false,
            'options'=>['First option','Second option'],'correct_answer'=>'A',
            'positive_marks'=>4,'negative_marks'=>1,
        ];
    }

    private function commit(array $rows,bool $createTest=true): array
    {
        $body=['rows'=>$rows];
        if($createTest)$body['test']=['name'=>'Science part test','type_id'=>$this->type,'duration'=>90,'instructions'=>'Answer all questions.'];
        $r=Request::create('/admin/examinations/question-import/commit','POST',[],[],[],[
            'CONTENT_TYPE'=>'application/json','HTTP_ACCEPT'=>'application/json',
        ],json_encode($body,JSON_THROW_ON_ERROR));
        $r->setLaravelSession(app('session')->driver('array'));
        return app(ExamQuestionImportController::class)->commit($r)->getData(true);
    }

    public function test_direct_test_groups_subjects_and_reuses_exact_bank_rows(): void
    {
        $rows=[
            $this->row('Physics','First physics question'),
            $this->row('Chemistry','First chemistry question'),
            $this->row('Physics','Second physics question'),
            $this->row('Biology','First biology question'),
        ];
        $initial=$this->commit([$rows[0]],false);
        $this->assertSame(1,$initial['created']);
        $result=$this->commit($rows);
        $this->assertSame(3,$result['created']);
        $this->assertSame(1,$result['reused']);
        $id=$result['paper_id'];
        $this->assertSame('draft',DB::table('exam_papers')->find($id)->status);
        $this->assertSame(4,DB::table('exam_questions')->count());
        $this->assertSame(0,DB::table('exam_questions')->where('active',true)->count());
        $sections=DB::table('exam_sections')->where('paper_id',$id)->orderBy('position')->get();
        $this->assertSame(['Physics','Chemistry','Biology'],$sections->pluck('name')->all());
        $physics=DB::table('exam_paper_questions as p')->join('exam_questions as q','q.id','=','p.question_id')
            ->where('p.section_id',$sections[0]->id)->orderBy('p.position')->pluck('q.description')->all();
        $this->assertSame(['First physics question','Second physics question'],$physics);
        $snapshot=DB::table('exam_paper_questions')->where('section_id',$sections[0]->id)->first();
        $this->assertCount(2,json_decode($snapshot->snapshot,true)['options']);
    }

    public function test_conflicting_answer_rolls_back_new_questions_and_test(): void
    {
        $existing=$this->row('Physics','Same stem');
        $this->commit([$existing],false);
        $existing['correct_answer']='B';
        try {
            $this->commit([$this->row('Biology','New stem'),$existing]);
            $this->fail('Expected conflicting bank answer to be rejected.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('rows.1',$e->errors());
        }
        $this->assertSame(1,DB::table('exam_questions')->count());
        $this->assertSame(0,DB::table('exam_papers')->count());
    }

    public function test_manual_draft_requires_explicit_activation_to_publish(): void
    {
        $this->commit([$this->row('Physics','Manual bank selection')],false);
        $q=DB::table('exam_questions')->first();
        $subject=DB::table('exam_class_subjects')->find($q->class_subject_id)->subject_id;
        $paper=['name'=>'Manual','class_id'=>$this->class,'type_id'=>$this->type,'duration'=>60,'instructions'=>'','status'=>'draft'];
        $sections=[['name'=>'Physics','subject_id'=>$subject,'questions'=>[
            ['question_id'=>$q->id,'positive_marks'=>4,'negative_marks'=>1],
        ]]];
        $writer=new ExamPaperWriter();
        $id=$writer->save($paper,$sections);
        $this->assertFalse((bool)DB::table('exam_questions')->find($q->id)->active);
        $paper['status']='published';
        try {
            $writer->save($paper,$sections,$id,false);
            $this->fail('Draft question must not activate without confirmation.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('sections',$e->errors());
        }
        $this->assertSame('draft',DB::table('exam_papers')->find($id)->status);
        $writer->save($paper,$sections,$id,true);
        $this->assertTrue((bool)DB::table('exam_questions')->find($q->id)->active);
        $this->assertSame('published',DB::table('exam_papers')->find($id)->status);
        try {
            $writer->save($paper,$sections,$id,true);
            $this->fail('A published test must remain locked.');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            $this->assertSame(409,$e->getStatusCode());
        }
    }
}
