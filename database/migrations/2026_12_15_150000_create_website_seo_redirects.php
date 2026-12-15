<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('website_seo_redirects',function(Blueprint $t){$t->id();$t->string('source',190)->unique();$t->string('destination',190);$t->unsignedSmallInteger('status')->default(301);});}
 public function down():void{Schema::dropIfExists('website_seo_redirects');}
};
