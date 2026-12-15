<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('student_results',function(Blueprint $t){
 $t->id(); $t->string('name'); $t->string('exam',50); $t->unsignedSmallInteger('year'); $t->string('rank')->nullable(); $t->string('score')->nullable(); $t->string('course')->nullable(); $t->string('photo')->nullable(); $t->unsignedInteger('position')->default(0); $t->boolean('featured')->default(false); $t->boolean('published')->default(false); $t->timestamps(); $t->index(['published','exam','year']);
 }); }
 public function down(): void { Schema::dropIfExists('student_results'); }
};
