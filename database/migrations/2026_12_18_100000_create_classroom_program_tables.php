<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('classroom_program_profiles', function (Blueprint $t) {
            $t->foreignId('batch_id')->primary()->constrained('batches')->cascadeOnDelete();
            $t->json('content');
            $t->timestamps();
        });
        Schema::create('classroom_fee_options', function (Blueprint $t) {
            $t->id(); $t->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $t->string('label',150); $t->string('session_label',40)->nullable();
            $t->unsignedBigInteger('admission_paise')->default(0);
            $t->unsignedBigInteger('tuition_paise')->default(0);
            $t->unsignedBigInteger('registration_paise')->default(0);
            $t->text('notes')->nullable(); $t->boolean('approved')->default(false); $t->timestamps();
        });
        Schema::create('classroom_batch_dates', function (Blueprint $t) {
            $t->id(); $t->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $t->date('starts_on'); $t->string('label',150); $t->string('session_label',40)->nullable();
            $t->boolean('active')->default(false); $t->timestamps();
        });
        Schema::create('classroom_coupons', function (Blueprint $t) {
            $t->id(); $t->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $t->string('code',40); $t->unsignedBigInteger('discount_paise');
            $t->date('valid_until')->nullable(); $t->boolean('active')->default(false);
            $t->timestamps(); $t->unique(['batch_id','code']);
        });
        Schema::create('classroom_registrations', function (Blueprint $t) {
            $t->id(); $t->uuid('reference')->unique();
            $t->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $t->string('program',255); $t->string('stream',40); $t->string('student_class',20);
            $t->string('student_name',150); $t->string('mobile',20); $t->string('email',190)->nullable();
            $t->string('guardian_mobile',20)->nullable(); $t->string('gender',30)->nullable(); $t->date('dob')->nullable();
            $t->string('board',80); $t->string('medium',80); $t->string('mode',40);
            $t->string('session_label',40)->nullable(); $t->string('centre',120); $t->string('state',80); $t->string('city',80);
            $t->json('fee_snapshot')->nullable(); $t->timestamp('consented_at');
            $t->string('status',30)->default('pending')->index(); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('classroom_registrations');
        Schema::dropIfExists('classroom_coupons');
        Schema::dropIfExists('classroom_batch_dates');
        Schema::dropIfExists('classroom_fee_options');
        Schema::dropIfExists('classroom_program_profiles');
    }
};
