<?php

namespace Tests\Feature;

use App\Http\Controllers\ExamDeliveryController;
use App\Models\ExamStudent;
use App\Support\ExamStudentTests;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class MentumStudentCbtTest extends TestCase
{
    private int $assignment;
    private int $attempt;
    private int $question;
    private ExamStudent $student;
    private ExamStudent $other;

    protected function setUp(): void
    {
        parent::setUp();
        if(!in_array('sqlite',\PDO::getAvailableDrivers(),true)) $this->markTestSkipped('pdo_sqlite is required.');
        config(['database.default'=>'mentum_cbt_test','database.connections.mentum_cbt_test'=>[
            'driver'=>'sqlite','database'=>':memory:','prefix'=>'','foreign_key_constraints'=>true,
        ]]);
        DB::purge('mentum_cbt_test');
        foreach(['2026_12_15_140000_create_exam_foundation.php','2026_12_15_150000_create_exam_builder.php','2026_12_15_160000_create_exam_delivery.php','2026_12_15_170000_create_exam_results.php'] as $file) (require database_path('migrations/'.$file))->up();
        $class=DB::table('exam_classes')->where('name','X')->value('id');
        $subject=DB::table('exam_subjects')->where('name','Physics')->value('id');
        $type=DB::table('exam_types')->where('name','Part Test')->value('id');
        $academic=DB::table('exam_academic_sessions')->insertGetId(['name'=>'Test session']);
        $mapping=DB::table('exam_class_subjects')->insertGetId(['class_id'=>$class,'subject_id'=>$subject]);
        $base=['name'=>'CBT Student','class_id'=>$class,'academic_session_id'=>$academic,'password'=>'Strong-12345678','active'=>true,'must_change_password'=>false];
        $this->student=ExamStudent::create($base+['registration_no'=>'REG001']);
        $this->other=ExamStudent::create($base+['registration_no'=>'REG002']);
        $qid=DB::table('exam_questions')->insertGetId(['class_subject_id'=>$mapping,'type'=>'single','difficulty'=>'Easy','language'=>'English','description'=>'Question 1','positive_marks'=>4,'negative_marks'=>1,'active'=>true]);
        $a=DB::table('exam_question_options')->insertGetId(['question_id'=>$qid,'content'=>'A','correct'=>true,'position'=>0]);
        $b=DB::table('exam_question_options')->insertGetId(['question_id'=>$qid,'content'=>'B','correct'=>false,'position'=>1]);
        $paper=DB::table('exam_papers')->insertGetId(['name'=>'Science','class_id'=>$class,'type_id'=>$type,'duration'=>60,'status'=>'published']);
        $section=DB::table('exam_sections')->insertGetId(['paper_id'=>$paper,'name'=>'Physics','subject_id'=>$subject,'position'=>0]);
        $this->question=DB::table('exam_paper_questions')->insertGetId([
            'section_id'=>$section,'question_id'=>$qid,'position'=>0,'positive_marks'=>4,'negative_marks'=>1,
            'snapshot'=>json_encode(['question'=>(array)DB::table('exam_questions')->find($qid),'options'=>DB::table('exam_question_options')->where('question_id',$qid)->orderBy('position')->get()]),
        ]);
        $schedule=DB::table('exam_schedules')->insertGetId(['paper_id'=>$paper,'opens_at'=>now()->subMinutes(5),'last_entry_at'=>now()->addMinutes(5),'closes_at'=>now()->addHour()]);
        $this->assignment=DB::table('exam_assignments')->insertGetId(['schedule_id'=>$schedule,'student_id'=>$this->student->id]);
        $this->attempt=DB::table('exam_attempts')->insertGetId(['assignment_id'=>$this->assignment,'started_at'=>now(),'expires_at'=>now()->addMinutes(30)]);
        Auth::guard('student')->setUser($this->student);
    }

    private function save(int $revision,array $answer,bool $review=false)
    {
        $r=Request::create('/save','POST',[],[],[],['CONTENT_TYPE'=>'application/json','HTTP_ACCEPT'=>'application/json'],
            json_encode(['question'=>$this->question,'answer'=>$answer,'review'=>$review,'revision'=>$revision]));
        return app(ExamDeliveryController::class)->save($r,$this->attempt);
    }

    public function test_student_only_sees_owned_attempt_and_gets_no_correct_key(): void
    {
        $list=ExamStudentTests::listing($this->student->id);
        $this->assertCount(1,$list);
        $this->assertSame('in_progress',$list->first()->state);
        $this->assertCount(0,ExamStudentTests::listing($this->other->id));
        $view=app(ExamDeliveryController::class)->attempt($this->attempt)->getOriginalContent()->getData();
        $this->assertArrayNotHasKey('correct',$view['items'][0]['options'][0]);
        $this->assertArrayNotHasKey('solution',$view['items'][0]);
        Auth::guard('student')->setUser($this->other);
        try {
            app(ExamDeliveryController::class)->attempt($this->attempt);
            $this->fail('Foreign attempt must not be accessible.');
        } catch(HttpException $e){$this->assertSame(404,$e->getStatusCode());}
    }

    public function test_revision_conflicts_and_expiry_do_not_overwrite_answers(): void
    {
        $ids=DB::table('exam_question_options')->orderBy('position')->pluck('id')->map(fn($id)=>(int)$id)->all();
        $this->assertSame(200,$this->save(1,[$ids[0]],true)->getStatusCode());
        $this->assertSame(200,$this->save(1,[$ids[0]],true)->getStatusCode());
        $this->assertSame(409,$this->save(1,[$ids[1]],false)->getStatusCode());
        DB::table('exam_attempts')->where('id',$this->attempt)->update(['expires_at'=>now()->subSecond()]);
        $expired=$this->save(2,[$ids[1]]);
        $this->assertSame(409,$expired->getStatusCode());
        $this->assertTrue($expired->getData(true)['expired']);
        $this->assertSame([$ids[0]],json_decode(DB::table('exam_responses')->where('attempt_id',$this->attempt)->value('answer'),true));
        $this->assertSame('submitted',DB::table('exam_attempts')->find($this->attempt)->status);
        $this->assertSame(200,app(ExamDeliveryController::class)->submit($this->attempt)->getStatusCode());
        $this->assertEquals(4,DB::table('exam_results')->where('attempt_id',$this->attempt)->value('score'));
    }
}
