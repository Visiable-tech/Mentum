<?php

namespace App\Http\Controllers;

use App\Support\ExamImportHtml;
use App\Support\ExamScoring;
use App\Support\ExamStudentTests;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ExamDeliveryController extends Controller
{
    private function student(): int { return (int)auth('student')->id(); }

    private function assignment($id)
    {
        $a=ExamStudentTests::query($this->student())->where('a.id',$id)->first();
        abort_unless($a,404);
        return $a;
    }

    private function owned($id,bool $lock=false)
    {
        $q=DB::table('exam_attempts as t')->join('exam_assignments as a','a.id','=','t.assignment_id')
            ->join('exam_schedules as s','s.id','=','a.schedule_id')->join('exam_papers as p','p.id','=','s.paper_id')
            ->where('a.student_id',$this->student())->where('t.id',$id)->where('p.status','published')
            ->select('t.*','s.paper_id','p.name as paper_name','p.instructions');
        $t=($lock?$q->lockForUpdate():$q)->first();
        abort_unless($t,404);
        return $t;
    }

    private function questions($paper)
    {
        return DB::table('exam_paper_questions as q')->join('exam_sections as s','s.id','=','q.section_id')
            ->where('s.paper_id',$paper)->orderBy('s.position')->orderBy('q.position')
            ->select('q.*','s.name as section');
    }

    private function expire($t)
    {
        if ($t->status==='in_progress' && now()->gte(Carbon::parse($t->expires_at))) {
            DB::table('exam_attempts')->where('id',$t->id)->where('status','in_progress')
                ->update(['status'=>'submitted','submitted_at'=>$t->expires_at]);
            $t->status='submitted';
        }
        return $t;
    }

    public function schedules(Request $r)
    {
        $paper=$r->query('paper_id');
        $paper=is_string($paper)&&ctype_digit($paper)?(int)$paper:null;
        $query=DB::table('exam_schedules as s')->join('exam_papers as p','p.id','=','s.paper_id')
            ->join('exam_classes as c','c.id','=','p.class_id')->select('s.*','p.name','c.name as class_name')
            ->selectSub(DB::table('exam_assignments as a')->whereColumn('a.schedule_id','s.id')->selectRaw('count(*)'),'assigned_count')
            ->selectSub(DB::table('exam_attempts as t')->join('exam_assignments as a','a.id','=','t.assignment_id')
                ->whereColumn('a.schedule_id','s.id')->where('t.status','submitted')->selectRaw('count(*)'),'submitted_count');
        if ($paper) $query->where('s.paper_id',$paper);
        return view('exam.schedules',[
            'papers'=>DB::table('exam_papers')->where('status','published')->orderByDesc('id')->get(['id','name','class_id','duration']),
            'classes'=>DB::table('exam_classes')->orderBy('name')->get(['id','name']),
            'groups'=>DB::table('exam_student_groups')->where('active',true)->orderBy('name')->get(['id','name']),
            'students'=>DB::table('exam_students')->where('active',true)->orderBy('name')->get(['id','name','class_id','registration_no']),
            'rows'=>$query->orderByDesc('s.id')->paginate(20)->withQueryString(),
            'paperId'=>$paper,
        ]);
    }

    public function schedule(Request $r)
    {
        $d=$r->validate([
            'paper_id'=>'required|integer|exists:exam_papers,id','opens_at'=>'required|date_format:Y-m-d\TH:i',
            'last_entry_at'=>'required|date_format:Y-m-d\TH:i|after_or_equal:opens_at',
            'closes_at'=>'required|date_format:Y-m-d\TH:i|after:last_entry_at|after:now',
            'scope'=>'required|in:class,group,student','target'=>'required|integer',
        ]);
        $p=DB::table('exam_papers')->where('status','published')->find($d['paper_id']);
        abort_unless($p,422,'Publish the test first.');
        if ($d['scope']==='class' && (int)$d['target']!==(int)$p->class_id) {
            throw ValidationException::withMessages(['target'=>'Choose the class assigned to this examination.']);
        }
        if ($d['scope']==='group'&&!DB::table('exam_student_groups')->where('active',true)->where('id',$d['target'])->exists()) {
            throw ValidationException::withMessages(['target'=>'Choose an active student group.']);
        }
        $q=DB::table('exam_students')->where('active',true)->where('class_id',$p->class_id);
        if ($d['scope']==='student') $q->where('id',$d['target']);
        elseif ($d['scope']==='group') $q->whereIn('id',DB::table('exam_group_members')->where('group_id',$d['target'])->select('student_id'));
        $ids=$q->pluck('id');
        if ($ids->isEmpty()) return back()->withInput()->withErrors(['target'=>'No active students in the examination class match this target.']);
        DB::transaction(function()use($d,$ids){
            $id=DB::table('exam_schedules')->insertGetId([
                'paper_id'=>$d['paper_id'],'opens_at'=>Carbon::parse($d['opens_at']),
                'last_entry_at'=>Carbon::parse($d['last_entry_at']),'closes_at'=>Carbon::parse($d['closes_at']),
                'created_at'=>now(),'updated_at'=>now(),
            ]);
            foreach($ids->chunk(500) as $chunk) DB::table('exam_assignments')->insert($chunk->map(fn($s)=>['schedule_id'=>$id,'student_id'=>$s])->all());
        });
        return redirect('/admin/examinations/schedules?paper_id='.$d['paper_id'])->with('success','Schedule created for '.$ids->count().' student(s).');
    }

    public function tests()
    {
        return view('exam.delivery-list',['rows'=>ExamStudentTests::listing($this->student())]);
    }

    public function instructions($id)
    {
        $a=$this->assignment($id);
        $attempt=DB::table('exam_attempts')->where('assignment_id',$a->id)->first();
        if ($attempt) return redirect('/student/tests/attempt/'.$attempt->id);
        $a->state=ExamStudentTests::state($a,now());
        $a->instructions=ExamImportHtml::clean($a->instructions);
        $questions=$this->questions($a->paper_id)->get();
        return view('exam.delivery-instructions',['a'=>$a,'count'=>$questions->count(),'maximum'=>$questions->sum('positive_marks'),'sections'=>$questions->groupBy('section_id')->map->count()]);
    }

    public function start(Request $r,$id)
    {
        // Existing instructions routes remain compatible; acknowledgment is checked by the new form.
        $r->validate(['acknowledged'=>'accepted']);
        $a=$this->assignment($id);
        $t=DB::transaction(function()use($a){
            DB::table('exam_assignments')->where('id',$a->id)->lockForUpdate()->first();
            $t=DB::table('exam_attempts')->where('assignment_id',$a->id)->first();
            if ($t) return $t->id;
            $now=now();
            abort_if($now->lt(Carbon::parse($a->opens_at))||$now->gt(Carbon::parse($a->last_entry_at))||$now->gte(Carbon::parse($a->closes_at)),403,'Outside the examination entry window.');
            abort_unless($this->questions($a->paper_id)->exists(),422,'This examination has no questions.');
            return DB::table('exam_attempts')->insertGetId([
                'assignment_id'=>$a->id,'started_at'=>$now,
                'expires_at'=>min($now->copy()->addMinutes($a->duration),Carbon::parse($a->closes_at)),
            ]);
        },3);
        return redirect('/student/tests/attempt/'.$t);
    }

    private function html($html,$id): string
    {
        return str_replace('/admin/examinations/editor-image/','/student/tests/attempt/'.$id.'/image/',ExamImportHtml::clean($html??''));
    }

    public function attempt($id)
    {
        $t=DB::transaction(fn()=>$this->expire($this->owned($id,true)),3);
        $items=[];
        if ($t->status==='in_progress') {
            foreach ($this->questions($t->paper_id)->get() as $q) {
                $s=json_decode($q->snapshot,true,512,JSON_THROW_ON_ERROR);
                $items[]=[
                    'id'=>(int)$q->id,'section_id'=>(int)$q->section_id,'section'=>$q->section,
                    'type'=>$s['question']['type'],'language'=>$s['question']['language']??'English',
                    'description'=>$this->html($s['question']['description'],$id),
                    'options'=>array_map(fn($o)=>['id'=>(int)$o['id'],'content'=>$this->html($o['content'],$id)],$s['options']),
                    'positive'=>$q->positive_marks,'negative'=>$q->negative_marks,
                ];
            }
        }
        // Only the student's own previously saved responses are sent; no answer key or solution.
        $saved=DB::table('exam_responses')->where('attempt_id',$id)->get(['paper_question_id','answer','review','revision'])->keyBy('paper_question_id');
        return response()->view('exam.cbt',[
            't'=>$t,'items'=>$items,'saved'=>$saved,
            'remaining'=>max(0,Carbon::parse($t->expires_at)->timestamp-now()->timestamp),
            'instructions'=>$this->html($t->instructions,$id),
        ])->header('Cache-Control','private, no-store');
    }

    public function save(Request $r,$id)
    {
        $d=$r->validate(['question'=>'required|integer','answer'=>'nullable','review'=>'required|boolean','revision'=>'required|integer|min:1|max:9007199254740991']);
        return DB::transaction(function()use($id,$d){
            $t=$this->expire($this->owned($id,true));
            if ($t->status!=='in_progress') return response()->json(['expired'=>true],409);
            $q=$this->questions($t->paper_id)->where('q.id',$d['question'])->first();
            abort_unless($q,422);
            $s=json_decode($q->snapshot,true,512,JSON_THROW_ON_ERROR);
            $a=$d['answer']??null;
            $type=$s['question']['type'];
            if ($a!==null) {
                if (in_array($type,['numeric','descriptive'],true)) {
                    abort_unless(is_string($a)&&strlen($a)<=20000,422,'Response is too long.');
                    if (trim($a)==='') $a=null;
                    elseif ($type==='numeric') abort_unless(is_numeric($a)&&is_finite((float)$a)&&strlen($a)<=255,422,'Enter a valid numerical answer.');
                } else {
                    abort_unless(is_array($a)&&array_is_list($a)&&count($a)<=12&&($type==='multiple'||count($a)<=1),422);
                    $allowed=array_map('intval',array_column($s['options'],'id'));
                    foreach ($a as $v) abort_unless(is_int($v)&&in_array($v,$allowed,true),422);
                    $a=array_values(array_unique($a));sort($a);
                    if (!$a) $a=null;
                }
            }
            $old=DB::table('exam_responses')->where('attempt_id',$id)->where('paper_question_id',$q->id)->first();
            $answer=json_encode($a,JSON_THROW_ON_ERROR);
            if ($old&&(int)$old->revision>=(int)$d['revision']) {
                // Retries of an accepted write are harmless; stale writes from another tab cannot overwrite it.
                $same=json_decode($old->answer,true)===$a && (bool)$old->review===(bool)$d['review'];
                return response()->json(['ok'=>$same,'conflict'=>!$same,'revision'=>(int)$old->revision],$same?200:409);
            }
            DB::table('exam_responses')->updateOrInsert(['attempt_id'=>$id,'paper_question_id'=>$q->id],[
                'answer'=>$answer,'review'=>$d['review'],'revision'=>$d['revision'],'updated_at'=>now(),'created_at'=>$old->created_at??now(),
            ]);
            return response()->json(['ok'=>true,'revision'=>(int)$d['revision']]);
        },3);
    }

    public function submit($id)
    {
        DB::transaction(function()use($id){
            $t=$this->expire($this->owned($id,true));
            if($t->status==='in_progress') DB::table('exam_attempts')->where('id',$id)->update(['status'=>'submitted','submitted_at'=>now()]);
        },3);
        // Submission is durable even if evaluation fails; the existing calculation command can retry.
        try { ExamScoring::calculate((int)$id); } catch (\Throwable $e) { report($e); }
        return response()->json(['ok'=>true]);
    }

    public function image($id,$file)
    {
        $t=DB::transaction(fn()=>$this->expire($this->owned($id,true)),3);
        abort_unless($t->status==='in_progress',403);
        $needle='/admin/examinations/editor-image/'.$file;
        $allowed=str_contains($t->instructions??'','src="'.$needle.'"');
        foreach ($this->questions($t->paper_id)->get() as $q) {
            $s=json_decode($q->snapshot,true,512,JSON_THROW_ON_ERROR);
            foreach(array_merge([$s['question']['description']],array_column($s['options'],'content')) as $html) {
                if (str_contains($html??'','src="'.$needle.'"')) $allowed=true;
            }
        }
        abort_unless($allowed&&Storage::disk('local')->exists('exam-editor/'.$file),404);
        return response()->file(Storage::disk('local')->path('exam-editor/'.$file),['Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff']);
    }
}
