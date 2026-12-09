<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void {Schema::create('cms_entries',function(Blueprint $t){$t->id();$t->string('kind',30);$t->string('slug',120);$t->string('title');$t->json('content');$t->boolean('active')->default(false);$t->timestamps();$t->unique(['kind','slug']);});}
public function down(): void {Schema::dropIfExists('cms_entries');}
};
