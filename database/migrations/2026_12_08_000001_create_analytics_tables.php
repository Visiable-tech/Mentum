<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void {
Schema::create('analytics_sessions',function(Blueprint $t){$t->uuid('id')->primary();$t->uuid('visitor')->index();$t->string('source',190);$t->string('medium',100)->nullable();$t->string('campaign',190)->nullable();$t->string('device',30);$t->timestamps();$t->index('updated_at');});
Schema::create('analytics_hits',function(Blueprint $t){$t->id();$t->foreignUuid('session_id')->constrained('analytics_sessions')->cascadeOnDelete();$t->string('kind',30);$t->string('path',500);$t->timestamp('created_at')->index();});
}
public function down(): void {Schema::dropIfExists('analytics_hits');Schema::dropIfExists('analytics_sessions');}
};