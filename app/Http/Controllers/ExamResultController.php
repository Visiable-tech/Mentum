<?php

namespace App\Http\Controllers;

use App\Support\ExamResultPublication;
use App\Support\ExamScoring;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ExamResultController extends Controller
{
    private function rows()
    {
        return DB::table('exam_attempts as t')->join('exam_assignments as a','a.id','=','t.assignment_id')
            ->join('exam_schedules as s','s.id','=','a.schedule_id')->join('exam_papers as p','p.id','=','s.paper_id')
            ->join('exam_students as u','u.id','=','a.student_id')->leftJoin('exam_results as r','r.attempt_id','=','t.id')
            ->where('t.status','submitted')->select('t.id','t.submitted_at','a.student_id','s.id as schedule_id',
                's.paper_id','s.results_published_at','p.name as paper','u.name','u.registration_no','r.score','r.maximum','r.pending','r.details');
    }

    private function owned($id)
    {
        $r=$this->rows()->where('t.id',$id)->where('a.student_id',auth('student')->id())
            ->whereNotNull('s.results_published_at')->where('r.pending',0)->first();
        abort_unless($r,404);
        return $r;
    }

    public function index(Request $request)
    {
        $filters=$request->validate(['schedule_id'=>'nullable|integer|min:1','q'=>'nullable|string|max:150',
            'status'=>'nullable|in:published,ready,pending,uncalculated']);
        $scheduleId=(int)($filters['schedule_id']??0);
        $schedules=ExamResultPublication::schedules();
        if ($scheduleId) $schedules->where('s.id',$scheduleId);
        $now=now();
        $scheduleRows=$schedules->orderByDesc('s.id')->paginate(10,['*'],'schedule_page')->withQueryString();
        $scheduleRows->getCollection()->transform(function($s)use($now){
            $s->readiness=ExamResultPublication::readiness($s,$now);
            return $s;
        });
        $query=$this->rows();
        if ($scheduleId) $query->where('s.id',$scheduleId);
        if (!empty($filters['q'])) {
            $term='%'.$filters['q'].'%';
            $query->where(fn($q)=>$q->where('u.name','like',$term)->orWhere('u.registration_no','like',$term)->orWhere('p.name','like',$term));
        }
        switch ($filters['status']??'') {
            case 'published': $query->whereNotNull('s.results_published_at');break;
            case 'ready': $query->whereNull('s.results_published_at')->where('r.pending',0);break;
            case 'pending': $query->whereNull('s.results_published_at')->where('r.pending','>',0);break;
            case 'uncalculated': $query->whereNull('r.id');break;
        }
        $metrics=$this->rows();
        if ($scheduleId) $metrics->where('s.id',$scheduleId);
        $metrics=$metrics->select([])
            ->selectRaw('count(*) as submitted')
            ->selectRaw('sum(case when r.id is null then 1 else 0 end) as uncalculated')
            ->selectRaw('sum(case when r.pending > 0 then 1 else 0 end) as pending')
            ->selectRaw('sum(case when s.results_published_at is not null and r.pending = 0 then 1 else 0 end) as published')
            ->first();
        return view('exam.results-admin',[
            'rows'=>$query->orderByDesc('t.id')->paginate(25)->withQueryString(),
            'schedules'=>$scheduleRows,'metrics'=>$metrics,
            'scheduleOptions'=>DB::table('exam_schedules as s')->join('exam_papers as p','p.id','=','s.paper_id')
                ->select('s.id','p.name','s.closes_at')->orderByDesc('s.id')->get(),
        ]);
    }

    private function resultRedirect(int $schedule)
    {
        return redirect('/admin/examinations/results?schedule_id='.$schedule);
    }

    public function calculate($id)
    {
        $r=$this->rows()->where('t.id',$id)->first();
        abort_unless($r,404);
        if ($r->results_published_at!==null) return $this->resultRedirect($r->schedule_id)->withErrors(['results'=>'Published results are locked.']);
        try { ExamScoring::calculate((int)$id); }
        catch (\Throwable $e) { report($e);return $this->resultRedirect($r->schedule_id)->withErrors(['results'=>'Calculation failed. Check the question paper and application log, then retry.']); }
        return $this->resultRedirect($r->schedule_id)->with('success','Result calculated. Review pending descriptive answers before publishing.');
    }

    public function prepare($id)
    {
        $id=(int)$id;
        try {
            $finalized=DB::transaction(function()use($id){
                $s=DB::table('exam_schedules')->where('id',$id)->lockForUpdate()->first();
                abort_unless($s,404);
                if ($s->results_published_at!==null) throw ValidationException::withMessages(['results'=>'Published results are locked.']);
                if (now()->lt(Carbon::parse($s->closes_at))) throw ValidationException::withMessages(['results'=>'Wait until the examination schedule closes before preparing results.']);
                ExamResultPublication::lockAssignments($id);
                return DB::table('exam_attempts')->whereIn('assignment_id',DB::table('exam_assignments')->where('schedule_id',$id)->select('id'))
                    ->where('status','in_progress')->where('expires_at','<=',now())
                    ->update(['status'=>'submitted','submitted_at'=>DB::raw('expires_at')]);
            },3);
        } catch (ValidationException $e) {
            return $this->resultRedirect($id)->withErrors($e->errors());
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);
            return $this->resultRedirect($id)->withErrors(['results'=>'Unable to complete this action right now. No publication was confirmed. Check the application log and retry.']);
        }
        // Bound web work; a larger cohort can be processed in repeated batches or by the existing CLI command.
        $ids=$this->rows()->where('s.id',$id)->whereNull('r.id')->orderBy('t.id')->limit(50)->pluck('t.id');
        $calculated=0;$failed=0;
        foreach($ids as $attempt) {
            try { ExamScoring::calculate((int)$attempt);$calculated++; }
            catch (\Throwable $e) { report($e);$failed++; }
        }
        $s=ExamResultPublication::find($id);
        $message=$finalized.' expired attempt(s) finalized; '.$calculated.' score(s) processed.';
        if ($s && (int)$s->missing_count>0) $message.=' '.$s->missing_count.' calculation(s) remain. Run Prepare results again after resolving any errors.';
        if ($failed) return $this->resultRedirect($id)->withErrors(['results'=>$message.' '.$failed.' calculation(s) failed. Check the application log.']);
        return $this->resultRedirect($id)->with('success',$message);
    }

    public function publish($id)
    {
        $id=(int)$id;
        try {
            $already=DB::transaction(function()use($id){
                $s=DB::table('exam_schedules')->where('id',$id)->lockForUpdate()->first();
                abort_unless($s,404);
                if ($s->results_published_at!==null) return true;
                ExamResultPublication::lockAssignments($id);
                // Compute the same readiness state as the UI, under the schedule lock.
                $stats=ExamResultPublication::find($id);
                $state=ExamResultPublication::readiness($stats);
                if (!$state['ready']) {
                    throw ValidationException::withMessages(['results'=>implode(' ',$state['messages'])?:'All submitted results must be finalized and evaluated first.']);
                }
                DB::table('exam_schedules')->where('id',$id)->update(['results_published_at'=>now()]);
                return false;
            },3);
        } catch (ValidationException $e) {
            return $this->resultRedirect($id)->withErrors($e->errors());
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);
            return $this->resultRedirect($id)->withErrors(['results'=>'Unable to complete this action right now. No publication was confirmed. Check the application log and retry.']);
        }
        return $this->resultRedirect($id)->with('success',$already?'These results were already published.':'Results published successfully. Student scorecards are now visible and the results are locked.');
    }

    private function items($r)
    {
        return DB::table('exam_paper_questions as q')->join('exam_sections as s','s.id','=','q.section_id')
            ->where('s.paper_id',$r->paper_id)->select('q.*')->get()->keyBy('id');
    }

    public function detail($id)
    {
        $r=$this->rows()->where('t.id',$id)->first();
        abort_unless($r,404);
        if ($r->score===null&&!$r->results_published_at) {
            try { ExamScoring::calculate((int)$id); }
            catch (\Throwable $e) { report($e);return $this->resultRedirect($r->schedule_id)->withErrors(['results'=>'Unable to calculate this scorecard. Check the application log.']); }
            $r=$this->rows()->where('t.id',$id)->first();
        }
        return $this->render($r,true);
    }

    public function evaluate(Request $request,$id,$qid)
    {
        $r=$this->rows()->where('t.id',$id)->first();
        abort_unless($r,404);
        $q=$this->items($r)->get($qid);
        $snapshot=$q?json_decode($q->snapshot,true):null;
        if (!$q||($snapshot['question']['type']??null)!=='descriptive') {
            return back()->withErrors(['marks'=>'Only a descriptive answer can be manually evaluated.']);
        }
        $d=$request->validate(['marks'=>'required|numeric|min:0|max:'.$q->positive_marks,'feedback'=>'nullable|string|max:5000']);
        try {
            DB::transaction(function()use($r,$id,$qid,$d){
                $s=DB::table('exam_schedules')->where('id',$r->schedule_id)->lockForUpdate()->first();
                if ($s->results_published_at!==null) throw ValidationException::withMessages(['marks'=>'Published results are locked.']);
                $answer=json_decode(DB::table('exam_responses')->where('attempt_id',$id)->where('paper_question_id',$qid)->value('answer')??'null',true);
                if (!is_string($answer)||trim($answer)==='') throw ValidationException::withMessages(['marks'=>'No descriptive response was submitted.']);
                DB::table('exam_manual_evaluations')->updateOrInsert(['attempt_id'=>$id,'paper_question_id'=>$qid],
                    $d+['evaluator_id'=>auth()->id(),'updated_at'=>now(),'created_at'=>now()]);
                ExamScoring::calculate((int)$id);
            },3);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
        return back()->with('success','Evaluation saved and score updated.');
    }

    public function student()
    {
        return response()->view('exam.results-student',['rows'=>$this->rows()->where('a.student_id',auth('student')->id())
            ->whereNotNull('s.results_published_at')->where('r.pending',0)->orderByDesc('t.id')->get()])->header('Cache-Control','private, no-store');
    }

    public function show($id){return $this->render($this->owned($id),false);}

    private function render($r,bool $admin)
    {
        $cohort=$this->rows()->where('s.id',$r->schedule_id)->where('r.pending',0);
        $total=(clone $cohort)->count();
        $rank=1+(clone $cohort)->where('r.score','>',$r->score)->count();
        $percentile=$total?100*(clone $cohort)->where('r.score','<=',$r->score)->count()/$total:0;
        return response()->view('exam.result-detail',[
            'r'=>$r,'items'=>$this->items($r),'details'=>json_decode($r->details??'[]',true)?:[],
            'admin'=>$admin,'rank'=>$rank,'total'=>$total,'percentile'=>$percentile,
            'evaluations'=>DB::table('exam_manual_evaluations')->where('attempt_id',$r->id)->get()->keyBy('paper_question_id'),
        ])->header('Cache-Control','private, no-store');
    }

    public function image($id,$file)
    {
        $r=$this->owned($id);$needle='/admin/examinations/editor-image/'.$file;$allowed=false;
        foreach($this->items($r) as $q){
            $s=json_decode($q->snapshot,true);
            foreach(array_merge([$s['question']['description'],$s['question']['solution']??''],array_column($s['options'],'content')) as $html)
                if(str_contains($html??'','src="'.$needle.'"'))$allowed=true;
        }
        abort_unless($allowed&&Storage::disk('local')->exists('exam-editor/'.$file),404);
        return response()->file(Storage::disk('local')->path('exam-editor/'.$file),['Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff']);
    }
}
