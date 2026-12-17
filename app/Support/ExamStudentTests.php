<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class ExamStudentTests
{
    public static function query(int $student)
    {
        return DB::table('exam_assignments as a')
            ->join('exam_schedules as s','s.id','=','a.schedule_id')
            ->join('exam_papers as p','p.id','=','s.paper_id')
            ->where('a.student_id',$student)->where('p.status','published')
            ->select('a.id','s.paper_id','s.opens_at','s.last_entry_at','s.closes_at',
                's.results_published_at','p.name','p.duration','p.instructions');
    }

    public static function listing(int $student)
    {
        $now=now();
        return self::query($student)
            ->leftJoin('exam_attempts as t','t.assignment_id','=','a.id')
            ->leftJoin('exam_results as r','r.attempt_id','=','t.id')
            ->addSelect('t.id as attempt_id','t.status','t.expires_at','t.submitted_at','r.pending')
            ->selectSub(DB::table('exam_paper_questions as q')->join('exam_sections as z','z.id','=','q.section_id')
                ->whereColumn('z.paper_id','p.id')->selectRaw('count(*)'),'question_count')
            ->orderByDesc('s.opens_at')->get()->map(function ($row) use ($now) {
                $row->state=self::state($row,$now);
                $row->result_ready=$row->state==='completed' && $row->results_published_at!==null
                    && $row->pending!==null && (int)$row->pending===0;
                return $row;
            });
    }

    public static function state(object $row, \Carbon\CarbonInterface $now): string
    {
        if ($row->attempt_id ?? null) {
            if ($row->status==='submitted'||$now->gte(Carbon::parse($row->expires_at))) return 'completed';
            if ($row->status==='in_progress') return 'in_progress';
            return 'closed';
        }
        if ($now->gte(Carbon::parse($row->closes_at))||$now->gt(Carbon::parse($row->last_entry_at))) return 'closed';
        if ($now->lt(Carbon::parse($row->opens_at))) return 'upcoming';
        return 'available';
    }
}
