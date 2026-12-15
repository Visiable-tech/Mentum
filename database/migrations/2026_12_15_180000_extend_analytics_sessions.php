<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
 Schema::table('analytics_sessions',function(Blueprint $t){
 $t->string('city',100)->nullable(); $t->string('region',100)->nullable(); $t->string('country',100)->nullable(); $t->string('landing_path',500)->nullable();
 });
 }
 public function down(): void { Schema::table('analytics_sessions',fn(Blueprint $t)=>$t->dropColumn(['city','region','country','landing_path'])); }
};
