<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;use Illuminate\Support\Facades\DB;use Illuminate\Support\Facades\Storage;use Illuminate\Support\Str;use Illuminate\Validation\ValidationException;
class ExamBuilderController extends Controller {
private function clean(?string $html):string {
 $doc=new \DOMDocument(); $doc->loadHTML('<?xml encoding="UTF-8"><div id="root">'.($html??'').'</div>',LIBXML_NOERROR|LIBXML_NOWARNING|LIBXML_NONET);$root=$doc->getElementById('root');if(!$root)return '';
 $allowed=['div','p','br','b','strong','i','em','u','s','strike','sup','sub','span','ul','ol','li','table','thead','tbody','tr','td','th','img','h1','h2','h3','h4','blockquote','pre','code'];
 foreach(iterator_to_array($root->getElementsByTagName('*')) as $el){if(!in_array($el->tagName,$allowed,true)){ $el->parentNode?->removeChild($el);continue;}foreach(iterator_to_array($el->attributes) as $attr){$n=$attr->name;$v=$attr->value;if($el->tagName==='img'&&$n==='src'&&preg_match('~^/admin/examinations/editor-image/[a-f0-9-]+\.(png|jpg|webp)$~D',$v))continue;if(in_array($n,['width','height','colspan','rowspan'])&&ctype_digit($v)&&(int)$v<=2000)continue;if($n==='alt')continue;$el->removeAttribute($n);}if($el->tagName==='img'&&!$el->hasAttribute('src'))$el->parentNode?->removeChild($el);}
 $out='';foreach($root->childNodes as $node)$out.=$doc->saveHTML($node);return $out;
}
private function meaningful($s){return trim(html_entity_decode(strip_tags($s)))!==''||str_contains($s,'<img ');}
private function masters(){return ['mappings'=>DB::table('exam_class_subjects as m')->join('exam_classes as c','c.id','=','m.class_id')->join('exam_subjects as s','s.id','=','m.subject_id')->select('m.*','c.name as class_name','s.name as subject_name')->get(),'chapters'=>DB::table('exam_chapters')->get(),'classes'=>DB::table('exam_classes')->get(),'subjects'=>DB::table('exam_subjects')->get(),'types'=>DB::table('exam_types')->get()];}
public function questions(Request $r){$q=DB::table('exam_questions as q')->join('exam_class_subjects as m','m.id','=','q.class_subject_id')->join('exam_classes as c','c.id','=','m.class_id')->join('exam_subjects as s','s.id','=','m.subject_id')->select('q.*','c.name as class_name','s.name as subject_name');if($r->filled('search'))$q->where(fn($x)=>$x->where('q.title','like','%'.$r->search.'%')->orWhere('q.description','like','%'.$r->search.'%'));if($r->filled('mapping'))$q->where('q.class_subject_id',$r->mapping);return view('exam.questions',$this->masters()+['rows'=>$q->orderByDesc('q.id')->paginate(20)->withQueryString()]);}
public function question(Request $r,$id=null){$q=$id?DB::table('exam_questions')->find($id):null;abort_if($id&&!$q,404);return view('exam.question-form',$this->masters()+['q'=>$q,'options'=>$id?DB::table('exam_question_options')->where('question_id',$id)->orderBy('position')->get():collect()]);}
public function saveQuestion(Request $r,$id=null){$d=$r->validate(['class_subject_id'=>'required|exists:exam_class_subjects,id','chapter_id'=>'nullable|exists:exam_chapters,id','title'=>'nullable|string|max:255','type'=>'required|in:single,multiple,numeric,descriptive,assertion,match,boolean','difficulty'=>'required|in:Easy,Medium,Hard','language'=>'required|in:English,Hindi,Bengali','description'=>'required|string|max:200000','solution'=>'nullable|string|max:200000','numeric_answer'=>'nullable|required_if:type,numeric|numeric','positive_marks'=>'required|numeric|min:0.01|max:1000','negative_marks'=>'required|numeric|min:0|max:1000','active'=>'required|boolean','options'=>'nullable|array|max:12','options.*'=>'nullable|string|max:200000','correct'=>'nullable|array','correct.*'=>'integer|min:0|max:11']);
 if(!empty($d['chapter_id'])&&!DB::table('exam_chapters')->where('id',$d['chapter_id'])->where('class_subject_id',$d['class_subject_id'])->exists())throw ValidationException::withMessages(['chapter_id'=>'Chapter must match class and subject.']);
 $d['numeric_answer']=$d['type']==='numeric'?($d['numeric_answer']??null):null;$d['description']=$this->clean($d['description']);$d['solution']=$this->clean($d['solution']??'');if(!$this->meaningful($d['description']))throw ValidationException::withMessages(['description'=>'Enter question content.']);$opts=array_map(fn($v)=>$this->clean($v),$d['options']??[]);$correct=array_unique(array_map('intval',$d['correct']??[]));unset($d['options'],$d['correct']);
 if(!in_array($d['type'],['numeric','descriptive'])){if(count($opts)<2||count(array_filter($opts,fn($s)=>$this->meaningful($s)))!==count($opts)||count($correct)<1||($d['type']!=='multiple'&&count($correct)!==1)||array_diff($correct,array_keys($opts)))throw ValidationException::withMessages(['options'=>'Enter all options and select valid correct answer(s).']);}else{$opts=[];$correct=[];}
 $id=DB::transaction(function()use($id,$d,$opts,$correct){$d['updated_at']=now();if($id){abort_unless(DB::table('exam_questions')->where('id',$id)->lockForUpdate()->first(),404);DB::table('exam_questions')->where('id',$id)->update($d);}else{$id=DB::table('exam_questions')->insertGetId($d+['created_at'=>now()]);}DB::table('exam_question_options')->where('question_id',$id)->delete();foreach($opts as $i=>$v)DB::table('exam_question_options')->insert(['question_id'=>$id,'content'=>$v,'correct'=>in_array($i,$correct),'position'=>$i]);return $id;});return redirect($r->boolean('next')?'/admin/examinations/questions/create':'/admin/examinations/questions/'.$id.'/edit')->with('success','Question saved.');}
public function duplicate($id){$new=DB::transaction(function()use($id){$q=(array)DB::table('exam_questions')->find($id);abort_unless($q,404);unset($q['id']);$q['active']=false;$q['created_at']=$q['updated_at']=now();$n=DB::table('exam_questions')->insertGetId($q);foreach(DB::table('exam_question_options')->where('question_id',$id)->get() as $o){$a=(array)$o;unset($a['id']);$a['question_id']=$n;DB::table('exam_question_options')->insert($a);}return $n;});return redirect('/admin/examinations/questions/'.$new.'/edit');}
public function image(Request $r){$r->validate(['image'=>'required|image|mimes:jpeg,png,webp|max:5120']);$f=$r->file('image');$name=Str::uuid().'.'.($f->extension()==='jpeg'?'jpg':$f->extension());Storage::disk('local')->putFileAs('exam-editor',$f,$name);return response()->json(['url'=>'/admin/examinations/editor-image/'.$name]);}
public function showImage($file){abort_unless(Storage::disk('local')->exists('exam-editor/'.$file),404);return response()->file(Storage::disk('local')->path('exam-editor/'.$file),['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store']);}
private function bankRows(){
    // All drafts and active questions in active class/subject mappings are
    // selectable for draft papers. Only summary text is sent to the browser.
    return DB::table('exam_questions as q')
        ->join('exam_class_subjects as m','m.id','=','q.class_subject_id')
        ->join('exam_classes as c','c.id','=','m.class_id')
        ->join('exam_subjects as s','s.id','=','m.subject_id')
        ->where('c.active',true)->where('s.active',true)
        ->select('q.id','q.title','q.description','q.positive_marks','q.negative_marks','q.type','q.difficulty','q.active','m.class_id','m.subject_id')
        ->orderBy('q.id')->get()->map(function($q){
            $q->has_image=preg_match('/<img\b/i',(string)$q->description)===1;
            $q->description=Str::limit(trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags((string)$q->description),ENT_QUOTES|ENT_HTML5,'UTF-8')) ?? ''),400);
            $q->title=Str::limit(trim(strip_tags((string)$q->title)),200);
            return $q;
        });
}
public function bankData(){return response()->json($this->bankRows())->header('Cache-Control','private, no-store');}
public function tests(Request $request){
    $filters=$request->validate(['q'=>'nullable|string|max:150','status'=>'nullable|in:draft,published','class_id'=>'nullable|integer']);
    $counts=DB::table('exam_papers')->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
    $query=DB::table('exam_papers as p')->join('exam_classes as c','c.id','=','p.class_id')
        ->join('exam_types as t','t.id','=','p.type_id')->select('p.*','c.name as class_name','t.name as type_name')
        ->selectSub(DB::table('exam_paper_questions as q')->join('exam_sections as s','s.id','=','q.section_id')
            ->whereColumn('s.paper_id','p.id')->selectRaw('count(*)'),'questions_count')
        ->selectSub(DB::table('exam_paper_questions as q')->join('exam_sections as s','s.id','=','q.section_id')
            ->whereColumn('s.paper_id','p.id')->selectRaw('coalesce(sum(q.positive_marks), 0)'),'maximum_marks')
        ->selectSub(DB::table('exam_schedules as s')->whereColumn('s.paper_id','p.id')->selectRaw('count(*)'),'schedule_count');
    if (!empty($filters['q'])) $query->where('p.name','like','%'.$filters['q'].'%');
    if (!empty($filters['status'])) $query->where('p.status',$filters['status']);
    if (!empty($filters['class_id'])) $query->where('p.class_id',$filters['class_id']);
    return view('exam.tests',[
        'rows'=>$query->orderByDesc('p.id')->paginate(20)->withQueryString(),
        'classes'=>DB::table('exam_classes')->orderBy('name')->get(),
        'counts'=>$counts,'totalSchedules'=>DB::table('exam_schedules')->count(),
    ]);
}
public function paper($id=null){
    $p=$id?DB::table('exam_papers')->find($id):null;
    abort_if($id&&!$p,404);
    if($p&&$p->status==='published')return redirect('/admin/examinations/tests/'.$p->id.'/preview');
    $sections=$id?DB::table('exam_sections')->where('paper_id',$id)->orderBy('position')->get()->map(function($s){
        $s->questions=DB::table('exam_paper_questions')->where('section_id',$s->id)->orderBy('position')->get(['question_id','positive_marks','negative_marks']);
        return $s;
    }):collect();
    return view('exam.paper-form',$this->masters()+['p'=>$p,'sections'=>$sections,'bank'=>$this->bankRows()]);
}
public function savePaper(Request $r,$id=null){
    $d=$r->validate(['name'=>'required|string|max:255','class_id'=>'required|exists:exam_classes,id','type_id'=>'required|exists:exam_types,id',
        'duration'=>'required|integer|min:1|max:1440','instructions'=>'nullable|string|max:200000','status'=>'required|in:draft,published',
        'activate_drafts'=>'nullable|boolean',
        'sections'=>'required|array|min:1|max:30','sections.*.name'=>'required|string|max:255','sections.*.subject_id'=>'required|exists:exam_subjects,id',
        'sections.*.questions'=>'nullable|array|max:300','sections.*.questions.*.question_id'=>'required|integer|exists:exam_questions,id',
        'sections.*.questions.*.positive_marks'=>'required|numeric|min:0.01|max:1000','sections.*.questions.*.negative_marks'=>'required|numeric|min:0|max:1000']);
    $sections=$d['sections'];
    $activateDrafts=$r->boolean('activate_drafts');
    unset($d['sections'],$d['activate_drafts']);
    $d['instructions']=$this->clean($d['instructions']??'');
    $id=(new \App\Support\ExamPaperWriter())->save($d,$sections,$id===null?null:(int)$id,$activateDrafts);
    return redirect('/admin/examinations/tests/'.$id.'/preview')->with('success',$d['status']==='published'?'Examination published and locked.':'Draft examination saved.');
}
public function preview($id){$p=DB::table('exam_papers')->find($id);abort_unless($p,404);$sections=DB::table('exam_sections')->where('paper_id',$id)->orderBy('position')->get();foreach($sections as $s)$s->questions=DB::table('exam_paper_questions')->where('section_id',$s->id)->orderBy('position')->get();return view('exam.paper-preview',compact('p','sections'));}
}
