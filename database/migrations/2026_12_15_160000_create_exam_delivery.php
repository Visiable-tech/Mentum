<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{
Schema::create('exam_schedules',function(Blueprint $t){$t->id();$t->foreignId('paper_id')->constrained('exam_papers')->restrictOnDelete();$t->dateTime('opens_at');$t->dateTime('last_entry_at');$t->dateTime('closes_at');$t->timestamps();});
Schema::create('exam_assignments',function(Blueprint $t){$t->id();$t->foreignId('schedule_id')->constrained('exam_schedules')->restrictOnDelete();$t->foreignId('student_id')->constrained('exam_students')->restrictOnDelete();$t->unique(['schedule_id','student_id']);});
Schema::create('exam_attempts',function(Blueprint $t){$t->id();$t->foreignId('assignment_id')->unique()->constrained('exam_assignments')->restrictOnDelete();$t->dateTime('started_at');$t->dateTime('expires_at');$t->dateTime('submitted_at')->nullable();$t->string('status')->default('in_progress');});
Schema::create('exam_responses',function(Blueprint $t){$t->id();$t->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();$t->foreignId('paper_question_id')->constrained('exam_paper_questions')->restrictOnDelete();$t->json('answer')->nullable();$t->boolean('review')->default(false);$t->unsignedBigInteger('revision')->default(0);$t->unique(['attempt_id','paper_question_id']);$t->timestamps();});
}public function down():void{foreach(['responses','attempts','assignments','schedules'] as $n)Schema::dropIfExists('exam_'.$n);}};
