<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
 foreach(['academic_sessions','classes','subjects','types','student_groups'] as $name) Schema::create('exam_'.$name,function(Blueprint $t){$t->id();$t->string('name',150)->unique();$t->boolean('active')->default(true);$t->timestamps();});
 Schema::create('exam_class_subjects',function(Blueprint $t){$t->id();$t->foreignId('class_id')->constrained('exam_classes')->restrictOnDelete();$t->foreignId('subject_id')->constrained('exam_subjects')->restrictOnDelete();$t->unique(['class_id','subject_id']);$t->timestamps();});
 Schema::create('exam_chapters',function(Blueprint $t){$t->id();$t->foreignId('class_subject_id')->constrained('exam_class_subjects')->restrictOnDelete();$t->string('name',150);$t->boolean('active')->default(true);$t->unique(['class_subject_id','name']);$t->timestamps();});
 Schema::create('exam_students',function(Blueprint $t){$t->id();$t->string('registration_no',60)->unique();$t->string('name',150);$t->string('mobile',20)->nullable()->unique();$t->string('email',190)->nullable();$t->foreignId('class_id')->constrained('exam_classes')->restrictOnDelete();$t->foreignId('academic_session_id')->constrained('exam_academic_sessions')->restrictOnDelete();$t->string('password');$t->boolean('active')->default(true);$t->boolean('must_change_password')->default(true);$t->rememberToken();$t->timestamps();});
 Schema::create('exam_group_members',function(Blueprint $t){$t->id();$t->foreignId('student_id')->constrained('exam_students')->cascadeOnDelete();$t->foreignId('group_id')->constrained('exam_student_groups')->cascadeOnDelete();$t->unique(['student_id','group_id']);});
 foreach(['VIII','IX','X','XI','XII','Dropper'] as $n) DB::table('exam_classes')->insert(['name'=>$n,'created_at'=>now(),'updated_at'=>now()]);
 foreach(['Physics','Chemistry','Biology','Mathematics','MAT','English'] as $n) DB::table('exam_subjects')->insert(['name'=>$n,'created_at'=>now(),'updated_at'=>now()]);
 foreach(['JEE','NEET','MSAT','Mock Test','Part Test','Board','Practice'] as $n) DB::table('exam_types')->insert(['name'=>$n,'created_at'=>now(),'updated_at'=>now()]);
 }
 public function down(): void {foreach(['group_members','students','chapters','class_subjects','student_groups','types','subjects','classes','academic_sessions'] as $n) Schema::dropIfExists('exam_'.$n);}
};
