<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class StudentResultController extends Controller {
 const EXAMS=['JEE Main','JEE Advanced','NEET','Board Exam','Olympiad','Foundation'];
 public function publicIndex(Request $r){
 $q=DB::table('student_results')->where('published',true);
 $years=(clone $q)->distinct()->orderByDesc('year')->pluck('year');
 $exam=$r->query('exam'); $year=$r->query('year');
 if(is_string($exam)&&in_array($exam,self::EXAMS,true)) $q->where('exam',$exam);
 if(is_string($year)&&ctype_digit($year)) $q->where('year',(int)$year);
 return view('site.results',['results'=>$q->orderByDesc('featured')->orderBy('position')->orderBy('id')->paginate(24)->withQueryString(),'years'=>$years,'exams'=>self::EXAMS]);
 }
 public function index(Request $r){
 $q=DB::table('student_results'); if(in_array($r->query('exam'),self::EXAMS,true)) $q->where('exam',$r->query('exam'));
 return view('admin.results.index',['results'=>$q->orderByDesc('year')->orderBy('position')->paginate(25)->withQueryString(),'exams'=>self::EXAMS]);
 }
 public function create(){return view('admin.results.form',['result'=>null,'exams'=>self::EXAMS]);}
 public function edit($id){$result=DB::table('student_results')->find($id);abort_unless($result,404);return view('admin.results.form',['result'=>$result,'exams'=>self::EXAMS]);}
 public function save(Request $r,$id=null){
 $old=$id?DB::table('student_results')->find($id):null; if($id)abort_unless($old,404);
 $d=$r->validate(['name'=>'required|string|max:255','exam'=>['required',\Illuminate\Validation\Rule::in(self::EXAMS)],'year'=>'required|integer|min:2000|max:2100','rank'=>'nullable|string|max:255','score'=>'nullable|string|max:255','course'=>'nullable|string|max:255','position'=>'required|integer|min:0|max:100000','photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096','featured'=>'nullable|boolean','published'=>'nullable|boolean']);
 unset($d['photo']); $d['featured']=$r->boolean('featured');$d['published']=$r->boolean('published');$d['updated_at']=now();
 if($r->hasFile('photo'))$d['photo']=$r->file('photo')->store('student-results','public');
 if($id)DB::table('student_results')->where('id',$id)->update($d);else DB::table('student_results')->insert($d+['created_at'=>now()]);
 if(isset($d['photo'])&&!empty($old->photo))Storage::disk('public')->delete($old->photo);
 return redirect()->route('results.admin.index')->with('success','Result saved.');
 }
 public function destroy($id){$row=DB::table('student_results')->find($id);abort_unless($row,404);DB::table('student_results')->where('id',$id)->delete();if($row->photo)Storage::disk('public')->delete($row->photo);return back()->with('success','Result deleted.');}
}
