<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;use Illuminate\Support\Facades\DB;use App\Support\ExamScoring;
class CalculateExamResults extends Command{protected $signature='exam:calculate-results';protected $description='Calculate submitted examination results';public function handle():int{DB::table('exam_attempts as t')->leftJoin('exam_results as r','r.attempt_id','=','t.id')->where('t.status','submitted')->whereNull('r.id')->select('t.id')->chunkById(100,function($rows){foreach($rows as $r)ExamScoring::calculate($r->id);},'t.id','id');return self::SUCCESS;}}
