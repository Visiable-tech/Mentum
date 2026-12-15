<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('website_page_settings',function(Blueprint $t){$t->id();$t->string('page',80)->unique();$t->json('settings');$t->timestamps();});}
 public function down():void {Schema::dropIfExists('website_page_settings');}
};
