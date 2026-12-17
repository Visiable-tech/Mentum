<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;use Illuminate\Support\Facades\DB;
class FinalizeExamAttempts extends Command {protected $signature='exam:finalize-expired';protected $description='Finalize expired exam attempts';public function handle():int{DB::table('exam_attempts')->where('status','in_progress')->where('expires_at','<=',now())->update(['status'=>'submitted','submitted_at'=>DB::raw('expires_at')]);return self::SUCCESS;}}
