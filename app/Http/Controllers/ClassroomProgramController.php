<?php

namespace App\Http\Controllers;

use App\Support\ClassroomPrograms as Programs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ClassroomProgramController extends Controller
{
    public function index(Request $r) {
        $selection = [
            'exam'=>in_array($r->query('exam'),Programs::STREAMS,true)?$r->query('exam'):null,
            'class'=>in_array($r->query('class'),Programs::CLASSES,true)?$r->query('class'):null,
        ];
        $programs = Programs::all()->filter(fn($p)=>!(($selection['exam']??null) && $p['exam']!==$selection['exam']) && !(($selection['class']??null) && $p['class']!==$selection['class']));
        return view('site.classroom-programs.index',compact('programs','selection'));
    }
    public function detail(string $batch) {
        $program = Programs::find($batch);
        return view('site.classroom-programs.detail', ['program'=>$program,'programs'=>Programs::all(),'fees'=>Programs::fees($program['id']),'dates'=>Programs::dates($program['id'])]);
    }
    public function registration(Request $r) {
        $programs = Programs::all();
        $slug=$r->query('program');
        $selected = is_string($slug) ? $programs->firstWhere('slug',$slug) : null;
        return response()->view('site.classroom-programs.registration',compact('programs','selected'))->header('Cache-Control','private, no-store');
    }
    public function quote(Request $r) {
        $d=$r->validate(['batch_id'=>'required|integer','fee_id'=>'required|integer','coupon'=>'required|string|max:40|regex:/^[A-Za-z0-9_-]+$/D']);
        $fee=DB::table('classroom_fee_options')->join('batches','batches.id','=','classroom_fee_options.batch_id')
            ->where('classroom_fee_options.batch_id',$d['batch_id'])->where('classroom_fee_options.id',$d['fee_id'])
            ->where('classroom_fee_options.approved',true)->where('batches.active',true)->select('classroom_fee_options.*')->first();
        if (!$fee) throw ValidationException::withMessages(['fee_id'=>'Choose an approved fee option.']);
        $total=Programs::total($fee);
        $discount=Programs::discount((int)$fee->batch_id,$d['coupon'],$total);
        return response()->json(['base_paise'=>$total,'discount_paise'=>$discount['discount_paise'],'total_paise'=>$total-$discount['discount_paise']]);
    }
    public function register(Request $r) {
        $d = $r->validate([
            'batch_id'=>'required|integer','fee_id'=>'nullable|integer','coupon'=>'nullable|string|max:40|regex:/^[A-Za-z0-9_-]+$/D','student_name'=>'required|string|max:150','mobile'=>'required|string|regex:/^[+0-9 ()-]{7,20}$/',
            'email'=>'nullable|email|max:190','guardian_mobile'=>'nullable|string|regex:/^[+0-9 ()-]{7,20}$/',
            'gender'=>'nullable|in:Male,Female,Other,Prefer not to say','dob'=>'nullable|date_format:Y-m-d|before_or_equal:today',
            'board'=>'required|string|max:80','medium'=>'required|string|max:80','state'=>'required|string|max:80','city'=>'required|string|max:80','consent'=>'accepted',
        ]);
        $ref=null;
        DB::transaction(function() use ($d, &$ref) {
            $row=DB::table('batches')->where('id',$d['batch_id'])->where('active',true)->lockForUpdate()->first();
            if (!$row) throw ValidationException::withMessages(['batch_id'=>'This programme is no longer accepting registrations.']);
            $profile = DB::table('classroom_program_profiles')->where('batch_id',$row->id)->first();
            $p=Programs::fromRow($row,json_decode($profile->content??'null',true));
            // Registration is an admission request. Without a selected fee,
            // leave the snapshot pending rather than assign a fee automatically.
            $fee=isset($d['fee_id']) ? Programs::fees($p['id'])->firstWhere('id',$d['fee_id']) : null;
            if (isset($d['fee_id']) && !$fee) throw ValidationException::withMessages(['fee_id'=>'Please select a current approved fee option.']);
            $snapshot=$fee ? ['label'=>$fee->label,'session_label'=>$fee->session_label,'admission_paise'=>(int)$fee->admission_paise,'tuition_paise'=>(int)$fee->tuition_paise,'registration_paise'=>(int)$fee->registration_paise,'total_paise'=>Programs::total($fee)] : null;
            if (!empty($d['coupon']) && !$fee) throw ValidationException::withMessages(['coupon'=>'Select an approved fee option before applying a coupon.']);
            if ($snapshot) {
                $discount=Programs::discount($p['id'],$d['coupon']??'', $snapshot['total_paise']);
                $snapshot['base_paise']=$snapshot['total_paise'];
                $snapshot['coupon']=$discount['code'];
                $snapshot['discount_paise']=$discount['discount_paise'];
                $snapshot['total_paise']-=$discount['discount_paise'];
            }
            $ref=(string)Str::uuid();
            DB::table('classroom_registrations')->insert([
                'reference'=>$ref,'batch_id'=>$p['id'],'program'=>$p['title'],'stream'=>$p['exam'],'student_class'=>$p['class'],
                'student_name'=>$d['student_name'],'mobile'=>$d['mobile'],'email'=>$d['email']??null,'guardian_mobile'=>$d['guardian_mobile']??null,
                'gender'=>$d['gender']??null,'dob'=>$d['dob']??null,'board'=>$d['board'],'medium'=>$d['medium'],'mode'=>'Classroom',
                'session_label'=>($fee->session_label??null) ?: ($p['session_label']?:null),'centre'=>'Mentum Howrah','state'=>$d['state'],'city'=>$d['city'],
                'fee_snapshot'=>$snapshot ? json_encode($snapshot,JSON_THROW_ON_ERROR) : null,'status'=>'pending','consented_at'=>now(),'created_at'=>now(),'updated_at'=>now(),
            ]);
        });
        return redirect()->route('classroom.registration')->with('registration_reference',$ref);
    }
}
