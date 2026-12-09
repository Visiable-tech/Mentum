<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
 Schema::create('publication_categories',function(Blueprint $t){$t->id();$t->string('kind',20);$t->string('name');$t->string('slug');$t->unique(['kind','slug']);$t->timestamps();});
 Schema::create('publications',function(Blueprint $t){$t->id();$t->string('kind',20);$t->foreignId('category_id')->nullable()->constrained('publication_categories')->nullOnDelete();$t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();$t->string('title');$t->string('slug');$t->unique(['kind','slug']);$t->text('description')->nullable();$t->longText('body')->nullable();$t->string('cover')->nullable();$t->string('alt')->nullable();$t->string('academic_year',20)->nullable();$t->string('tags')->nullable();$t->string('meta_title')->nullable();$t->text('meta_description')->nullable();$t->timestamp('published_at')->nullable();$t->timestamps();});
 Schema::create('publication_items',function(Blueprint $t){$t->id();$t->foreignId('publication_id')->constrained('publications')->cascadeOnDelete();$t->string('path')->nullable();$t->string('video_id',11)->nullable();$t->string('caption')->nullable();$t->unsignedInteger('position')->default(0);$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('publication_items');Schema::dropIfExists('publications');Schema::dropIfExists('publication_categories');}
};
