<?php

namespace Tests\Feature;

use App\Http\Controllers\ExamResultController;
use App\Support\ExamResultPublication;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Uses an isolated in-memory database. Never run against the live exam tables. */
class MentumResultPublicationTest extends TestCase
{
    private int $schedule;
    private int $attempt;
    private int $question;
    private int $option;

    protected function setUp(): void
    {
        parent::setUp();
        if (!in_array('sqlite',\PDO::getAvailableDrivers(),true)) $this->markTestSkipped('pdo_sqlite is required.');
        config([
            'database.default'=>'mentum_publication_test',
            'database.connections.mentum_publication_test'=>['driver'=>'sqlite','database'=>':memory:','prefix'=>'','foreign_key_constraints'=>true],
            'session.driver'=>'array',
        ]);
        DB::purge('mentum_publication_test');
        foreach (['2026_12_15_140000_create_exam_foundation.php','2026_12_15_150000_create_exam_builder.php','2026_12_15_160000_create_exam_delivery.php','2026_12_15_170000_create_exam_results.php'] as $file) (require database_path('migrations/'.$file))->up();
        $class=DB::table('exam_classes')->where('name','X')->value('id');
        $subject=DB::table('exam_subjects')->where('name','Physics')->value('id');
        $type=DB::table('exam_types')->where('name','Part Test')->value('id');
        $academic=DB::table('exam_academic_sessions')->insertGetId(['name'=>'Publication test']);
        $mapping=DB::table('exam_class_subjects')->insertGetId(['class_id'=>$class,'subject_id'=>$subject]);
        $student=\App\Models\ExamStudent::create(['name'=>'Test student','registration_no'=>'PUB001','class_id'=>$class,'academic_session_id'=>$academic,'password'=>'Strong-12345678','active'=>true,'must_change_password'=>false]);
        $absent=\App\Models\ExamStudent::create(['name'=>'Absent student','registration_no'=>'PUB002','class_id'=>$class,'academic_session_id'=>$academic,'password'=>'Strong-12345678','active'=>true,'must_change_password'=>false]);
        $qid=DB::table('exam_questions')->insertGetId(['class_subject_id'=>$mapping,'type'=>'single','difficulty'=>'Easy','language'=>'English','description'=>'Question','positive_marks'=>4,'negative_marks'=>1,'active'=>true]);
        $this->option=DB::table('exam_question_options')->insertGetId(['question_id'=>$qid,'content'=>'Correct','correct'=>true,'position'=>0]);
        DB::table('exam_question_options')->insert(['question_id'=>$qid,'content'=>'Incorrect','correct'=>false,'position'=>1]);
        $paper=DB::table('exam_papers')->insertGetId(['name'=>'Publication test','class_id'=>$class,'type_id'=>$type,'duration'=>60,'status'=>'published']);
        $section=DB::table('exam_sections')->insertGetId(['paper_id'=>$paper,'name'=>'Physics','subject_id'=>$subject,'position'=>0]);
        $this->question=DB::table('exam_paper_questions')->insertGetId([
            'section_id'=>$section,'question_id'=>$qid,'position'=>0,'positive_marks'=>4,'negative_marks'=>1,
            'snapshot'=>json_encode(['question'=>(array)DB::table('exam_questions')->find($qid),'options'=>DB::table('exam_question_options')->where('question_id',$qid)->get()]),
        ]);
        $this->schedule=DB::table('exam_schedules')->insertGetId(['paper_id'=>$paper,'opens_at'=>now()->subHours(2),'last_entry_at'=>now()->subHour(),'closes_at'=>now()->addHour()]);
        $assignment=DB::table('exam_assignments')->insertGetId(['schedule_id'=>$this->schedule,'student_id'=>$student->id]);
        DB::table('exam_assignments')->insert(['schedule_id'=>$this->schedule,'student_id'=>$absent->id]);
        $this->attempt=DB::table('exam_attempts')->insertGetId(['assignment_id'=>$assignment,'started_at'=>now()->subHours(2),'expires_at'=>now()->subMinute()]);
        DB::table('exam_responses')->insert(['attempt_id'=>$this->attempt,'paper_question_id'=>$this->question,'answer'=>json_encode([$this->option]),'review'=>false,'revision'=>1]);
    }

    private function stats(){return ExamResultPublication::find($this->schedule);}

    public function test_open_schedule_cannot_publish_even_with_score(): void
    {
        DB::table('exam_attempts')->where('id',$this->attempt)->update(['status'=>'submitted','submitted_at'=>now()]);
        \App\Support\ExamScoring::calculate($this->attempt);
        $this->assertSame('open',ExamResultPublication::readiness($this->stats())['state']);
        $response=app(ExamResultController::class)->publish($this->schedule);
        $this->assertSame(302,$response->getStatusCode());
        $this->assertNull($this->stats()->results_published_at);
    }

    public function test_prepare_and_publish_preserves_absent_students_and_is_idempotent(): void
    {
        DB::table('exam_schedules')->where('id',$this->schedule)->update(['closes_at'=>now()->subSecond()]);
        $this->assertSame('blocked',ExamResultPublication::readiness($this->stats())['state']);
        $controller=app(ExamResultController::class);
        $this->assertSame(302,$controller->prepare($this->schedule)->getStatusCode());
        $stats=$this->stats();
        $this->assertSame(2,(int)$stats->assigned_count);
        $this->assertSame(1,(int)$stats->submitted_count);
        $this->assertSame(1,(int)$stats->ready_count);
        $this->assertSame(1,DB::table('exam_results')->count());
        $this->assertTrue(ExamResultPublication::readiness($stats)['ready']);
        $this->assertSame(302,$controller->publish($this->schedule)->getStatusCode());
        $published=$this->stats()->results_published_at;
        $this->assertNotNull($published);
        $controller->publish($this->schedule);
        $this->assertSame($published,$this->stats()->results_published_at);
        $this->assertSame('published',ExamResultPublication::readiness($this->stats())['state']);
        $this->assertEquals(4,DB::table('exam_results')->where('attempt_id',$this->attempt)->value('score'));
    }

    public function test_manual_evaluation_pending_blocks_release(): void
    {
        DB::table('exam_schedules')->where('id',$this->schedule)->update(['closes_at'=>now()->subSecond()]);
        DB::table('exam_attempts')->where('id',$this->attempt)->update(['status'=>'submitted','submitted_at'=>now()]);
        DB::table('exam_results')->insert(['attempt_id'=>$this->attempt,'score'=>0,'maximum'=>4,'pending'=>1,'details'=>'[]']);
        $state=ExamResultPublication::readiness($this->stats());
        $this->assertFalse($state['ready']);
        $this->assertFalse($state['checks']['evaluated']);
        $this->assertSame(302,app(ExamResultController::class)->publish($this->schedule)->getStatusCode());
        $this->assertNull($this->stats()->results_published_at);
    }
}
