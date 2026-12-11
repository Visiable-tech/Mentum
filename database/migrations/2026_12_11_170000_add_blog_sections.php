<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->boolean('rich_body')->default(false);
            $table->string('canonical_url', 2048)->nullable();
            $table->boolean('noindex')->default(false);
        });
        Schema::create('blog_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained('publications')->cascadeOnDelete();
            $table->string('title');
            $table->longText('body')->nullable();
            $table->unsignedInteger('position');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_sections');
        Schema::table('publications', fn (Blueprint $table) => $table->dropColumn(['rich_body', 'canonical_url', 'noindex']));
    }
};
