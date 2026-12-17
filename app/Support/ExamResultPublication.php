<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class ExamResultPublication
{
    /** Counts assignments, attempts and grading readiness for each schedule in one query. */
    public static function schedules()
    {
        $counts=DB::table('exam_assignments as a')
            ->leftJoin('exam_attempts as t','t.assignment_id','=','a.id')
            ->leftJoin('exam_results as r','r.attempt_id','=','t.id')
            ->groupBy('a.schedule_id')
            ->select('a.schedule_id')
            ->selectRaw('count(a.id) as assigned_count')
            ->selectRaw('count(t.id) as attempted_count')
            ->selectRaw("sum(case when t.status = 'submitted' then 1 else 0 end) as submitted_count")
            ->selectRaw("sum(case when t.id is not null and t.status <> 'submitted' then 1 else 0 end) as unfinished_count")
            ->selectRaw("sum(case when t.status = 'submitted' and r.id is null then 1 else 0 end) as missing_count")
            ->selectRaw("sum(case when t.status = 'submitted' and r.id is not null and r.pending > 0 then 1 else 0 end) as pending_count")
            ->selectRaw("sum(case when t.status = 'submitted' and r.id is not null and r.pending = 0 then 1 else 0 end) as ready_count");
        $q=DB::table('exam_schedules as s')->join('exam_papers as p','p.id','=','s.paper_id')
            ->leftJoin('exam_classes as c','c.id','=','p.class_id')
            ->leftJoinSub($counts,'stats','stats.schedule_id','=','s.id')
            ->select('s.*','p.name','c.name as class_name');
        foreach(['assigned','attempted','submitted','unfinished','missing','pending','ready'] as $key) {
            $q->selectRaw('coalesce(stats.'.$key.'_count, 0) as '.$key.'_count');
        }
        return $q;
    }

    /** The same predicate is used for HTML status and the actual publish endpoint. */
    public static function readiness(object $s, ?CarbonInterface $now=null): array
    {
        $now=$now??now();
        $close=Carbon::parse($s->closes_at);
        $closed=$now->gte($close);
        $published=$s->results_published_at!==null;
        $checks=[
            'closed'=>$closed,
            'submitted'=>(int)$s->submitted_count>0,
            'finalized'=>(int)$s->unfinished_count===0,
            'calculated'=>(int)$s->missing_count===0&&(int)$s->submitted_count>0,
            'evaluated'=>(int)$s->pending_count===0&&(int)$s->missing_count===0&&(int)$s->submitted_count>0,
        ];
        $messages=[];
        if (!$closed) $messages[]='Schedule must close first. Results can be published after '.$close->format('d M Y, h:i A').' ('.config('app.timezone').').';
        if ((int)$s->unfinished_count>0) $messages[]=$s->unfinished_count.' started attempt(s) still need to be finalized.';
        if ((int)$s->submitted_count===0) $messages[]='No submitted attempts yet.';
        if ((int)$s->missing_count>0) $messages[]=$s->missing_count.' submitted attempt(s) need score calculation.';
        if ((int)$s->pending_count>0) $messages[]=$s->pending_count.' student result(s) need manual evaluation.';
        $ready=!$published&&!in_array(false,$checks,true)&&(int)$s->ready_count===(int)$s->submitted_count;
        if ($published) $state='published';
        elseif (!$closed) $state=$now->lt(Carbon::parse($s->opens_at))?'upcoming':'open';
        elseif ($ready) $state='ready';
        else $state='blocked';
        return ['state'=>$state,'ready'=>$ready,'closed'=>$closed,'checks'=>$checks,'messages'=>$published?[]:$messages];
    }

    public static function find(int $id)
    {
        return self::schedules()->where('s.id',$id)->first();
    }

    /** Called while holding the schedule lock: prevent an entry still in flight from racing release. */
    public static function lockAssignments(int $schedule): void
    {
        DB::table('exam_assignments')->where('schedule_id',$schedule)->orderBy('id')->lockForUpdate()->pluck('id');
    }
}
