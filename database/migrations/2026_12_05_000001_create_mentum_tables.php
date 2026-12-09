<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void {
Schema::create('batches',function(Blueprint $t){$t->id();$t->string('slug')->unique();$t->json('content');$t->boolean('active')->default(true);$t->timestamps();});
Schema::create('leads',function(Blueprint $t){$t->id();$t->string('name');$t->string('mobile',20);$t->string('email')->nullable();$t->string('student_class')->nullable();$t->string('course')->nullable();$t->text('message')->nullable();$t->string('source_page')->nullable();$t->timestamps();});
}
public function down(): void {Schema::dropIfExists('leads');Schema::dropIfExists('batches');}
};