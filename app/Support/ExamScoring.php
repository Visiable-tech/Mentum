<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class ExamScoring
{
    public static function calculate(int $id): void
    {
        // Resolve the immutable schedule reference before opening the transaction.
        // Grading and publication take the same schedule lock, so published marks cannot be overwritten.
        $meta=DB::table('exam_attempts as t')->join('exam_assignments as a','a.id','=','t.assignment_id')
            ->where('t.id',$id)->select('a.schedule_id')->first();
        if (!$meta) return;

        DB::transaction(function() use($id,$meta) {
            $schedule=DB::table('exam_schedules')->where('id',$meta->schedule_id)->lockForUpdate()->first();
            if (!$schedule||$schedule->results_published_at!==null) return;
            $t=DB::table('exam_attempts')->where('id',$id)->lockForUpdate()->first();
            if (!$t||$t->status!=='submitted') return;

            $qs=DB::table('exam_paper_questions as q')->join('exam_sections as s','s.id','=','q.section_id')
                ->where('s.paper_id',$schedule->paper_id)->orderBy('s.position')->orderBy('q.position')
                ->select('q.*','s.name as section')->get();
            $answers=DB::table('exam_responses')->where('attempt_id',$id)->get()->keyBy('paper_question_id');
            $manual=DB::table('exam_manual_evaluations')->where('attempt_id',$id)->get()->keyBy('paper_question_id');
            $details=[];$score=0;$max=0;$pending=0;

            // Preserve the previous scoring rules, including exact-set multiple choice and negative marking.
            foreach ($qs as $q) {
                $s=json_decode($q->snapshot,true,512,JSON_THROW_ON_ERROR);
                $type=$s['question']['type'];
                $answer=json_decode($answers[$q->id]->answer??'null',true);
                $correct=array_values(array_map('intval',array_column(array_filter($s['options'],fn($o)=>$o['correct']),'id')));
                sort($correct);
                $marks=0;$status='unattempted';

                if ($answer!==null&&$answer!==[]&&trim(is_array($answer)?'answered':(string)$answer)!=='') {
                    if ($type==='descriptive') {
                        if (isset($manual[$q->id])) {
                            $marks=(float)$manual[$q->id]->marks;
                            $status='evaluated';
                        } else {
                            $pending++;
                            $status='pending';
                        }
                    } else {
                        if ($type==='numeric') {
                            $ok=is_numeric($answer)&&(float)$answer===(float)$s['question']['numeric_answer'];
                        } else {
                            $chosen=array_values(array_unique(array_map('intval',(array)$answer)));
                            sort($chosen);
                            $ok=$chosen===$correct;
                        }
                        $marks=$ok?(float)$q->positive_marks:-(float)$q->negative_marks;
                        $status=$ok?'correct':'incorrect';
                    }
                }

                $score+=$marks;$max+=(float)$q->positive_marks;
                $details[]=[
                    'id'=>$q->id,'section'=>$q->section,'type'=>$type,'answer'=>$answer,'correct'=>$correct,
                    'marks'=>$marks,'maximum'=>(float)$q->positive_marks,'status'=>$status,
                ];
            }
            DB::table('exam_results')->updateOrInsert(['attempt_id'=>$id],[
                'score'=>round($score,2),'maximum'=>round($max,2),'pending'=>$pending,
                'details'=>json_encode($details,JSON_THROW_ON_ERROR),'updated_at'=>now(),'created_at'=>now(),
            ]);
        },3);
    }
}
