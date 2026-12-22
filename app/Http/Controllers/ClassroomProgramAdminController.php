<?php

namespace App\Http\Controllers;

use App\Support\ClassroomPrograms as Programs;
use App\Support\BlogHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClassroomProgramAdminController extends Controller
{
    public function index(Request $r) {
        $d=$r->validate(['q'=>'nullable|string|max:100','exam'=>'nullable|in:IIT-JEE,NEET,Foundation,Board']);
        $all=Programs::all(false);
        $rows=$all->filter(fn($p)=> (!$r->filled('q') || str_contains(mb_strtolower($p['title']),mb_strtolower($d['q']))) && (!$r->filled('exam') || $p['exam']===$d['exam']));
        return view('admin.classroom-programs.index',['rows'=>$rows,'total'=>$all->count(),'published'=>$all->where('active',true)->count()]);
    }

    public function form($id=null) {
        $entry=$id ? DB::table('batches')->where('id',$id)->first() : null;
        abort_if($id && !$entry,404);
        $base=$entry ?: (object)['id'=>0,'slug'=>'','content'=>'{}','active'=>false];
        $profile=$entry ? DB::table('classroom_program_profiles')->where('batch_id',$id)->first() : null;
        $p=Programs::fromRow($base,json_decode($profile->content??'null',true));
        if (!$entry) { $p['title']=''; $p['class']=''; $p['exam']=''; $p['description']=''; $p['tagline']=''; }
        $fees=$entry ? Programs::fees((int)$id,false)->map(fn($f)=>['id'=>$f->id,'label'=>$f->label,'session_label'=>$f->session_label,
            'admission'=>$f->admission_paise/100,'tuition'=>$f->tuition_paise/100,'registration'=>$f->registration_paise/100,'notes'=>$f->notes,'approved'=>(int)$f->approved])->all() : [];
        $dates=$entry ? Programs::dates((int)$id,false)->map(fn($d)=>(array)$d)->all() : [];
        $coupons=$entry ? DB::table('classroom_coupons')->where('batch_id',$id)->orderBy('id')->get()->map(fn($c)=>['id'=>$c->id,'code'=>$c->code,'discount'=>$c->discount_paise/100,'valid_until'=>$c->valid_until,'active'=>(int)$c->active])->all() : [];
        return view('admin.classroom-programs.form',compact('entry','p','fees','dates','coupons'));
    }

    public function save(Request $r,$id=null) {
        $entry=$id ? DB::table('batches')->where('id',$id)->first() : null;
        abort_if($id && !$entry,404);
        $rules=[
            'slug'=>['required','regex:/^[a-z0-9][a-z0-9_-]*$/D','max:120','not_in:registration',Rule::unique('batches','slug')->ignore($id)],
            'title'=>'required|string|max:255','exam'=>['required',Rule::in(Programs::STREAMS)],'class'=>['required',Rule::in(Programs::CLASSES)],
            'duration'=>'nullable|string|max:100','subjects'=>'nullable|string|max:255','hours'=>'nullable|string|max:50',
            'seo_title'=>'nullable|string|max:255','seo_description'=>'nullable|string|max:500','active'=>'required|boolean',
            'batch_name'=>'nullable|string|max:100','target_year'=>'nullable|integer|min:2026|max:2100','session_label'=>'nullable|string|max:40',
            'tagline'=>'nullable|string|max:500','description'=>'nullable|string|max:30000','hero_image'=>'nullable|string|max:1000',
            'hero_upload'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120','planner_url'=>'nullable|string|max:1000',
            'planner_intro'=>'nullable|string|max:3000','fee_notes'=>'nullable|string|max:3000','teaching_intro'=>'nullable|string|max:3000',
            'digital_intro'=>'nullable|string|max:3000','scholarship_title'=>'nullable|string|max:150','scholarship_text'=>'nullable|string|max:1000',
            'fees'=>'nullable|array|max:30','fees.*.id'=>'nullable|integer','fees.*.label'=>'required|string|max:150','fees.*.session_label'=>'nullable|string|max:40',
            'fees.*.notes'=>'nullable|string|max:1000','fees.*.approved'=>'required|boolean',
            'dates'=>'nullable|array|max:40','dates.*.id'=>'nullable|integer','dates.*.label'=>'required|string|max:150','dates.*.starts_on'=>'required|date_format:Y-m-d',
            'dates.*.session_label'=>'nullable|string|max:40','dates.*.active'=>'required|boolean',
            'coupons'=>'nullable|array|max:30','coupons.*.id'=>'nullable|integer','coupons.*.code'=>'required|string|max:40|regex:/^[A-Za-z0-9_-]+$/D',
            'coupons.*.discount'=>'required|numeric|min:0.01|max:10000000|regex:/^\d+(?:\.\d{1,2})?$/D','coupons.*.valid_until'=>'nullable|date_format:Y-m-d','coupons.*.active'=>'required|boolean',
        ];
        foreach(['admission','tuition','registration'] as $k) $rules['fees.*.'.$k]='required|numeric|min:0|max:10000000|regex:/^\d+(?:\.\d{1,2})?$/D';
        foreach(Programs::SECTIONS as $key=>$label) {
            $rules[$key]='nullable|array|max:30';
            $rules[$key.'.*.0']='required|string|max:200';
            $rules[$key.'.*.1']='nullable|string|max:10000';
            $rules[$key.'.*.2']='nullable|string|max:1000';
        }
        $d=$r->validate($rules);
        if ($entry && $d['slug']!==$entry->slug) throw ValidationException::withMessages(['slug'=>'Existing slugs are preserved to keep published URLs working.']);
        foreach(['hero_image','planner_url'] as $k) if(!empty($d[$k]) && !Programs::safeUrl($d[$k])) throw ValidationException::withMessages([$k=>'Use a site-relative URL or an HTTPS URL.']);
        $codes=array_map(fn($c)=>strtoupper($c['code']),$d['coupons']??[]);
        if(count($codes)!==count(array_unique($codes))) throw ValidationException::withMessages(['coupons'=>'Coupon codes must be unique within a programme.']);
        $profile=[];
        foreach(['batch_name','target_year','session_label','tagline','hero_image','planner_url','planner_intro','fee_notes','teaching_intro','digital_intro','scholarship_title','scholarship_text'] as $k) $profile[$k]=$d[$k]??'';
        $profile['description']=BlogHtml::clean($d['description']??'');
        foreach(Programs::SECTIONS as $key=>$label) {
            $profile[$key]=[];
            foreach($d[$key]??[] as $row) {
                $image=$row[2]??null;
                if ($image && !Programs::safeUrl($image)) throw ValidationException::withMessages([$key=>'Use a site-relative image URL or HTTPS URL.']);
                $profile[$key][]=[$row[0],BlogHtml::clean($row[1]??''),$image??''];
            }
        }

        if($r->hasFile('hero_upload')) {
            $path=$r->file('hero_upload')->store('publications','public');
            if (!$path) throw ValidationException::withMessages(['hero_upload'=>'Could not save the image.']);
            $profile['hero_image']='/storage/'.$path;
        }
        DB::transaction(function() use($d,$r,$entry,$profile) {
            $existing=$entry ? DB::table('batches')->where('id',$entry->id)->lockForUpdate()->first() : null;
            abort_if($entry && !$existing,404);
            $c=$existing ? json_decode($existing->content,true) : [];
            foreach(['title','exam','class','duration','subjects','hours','seo_title','seo_description'] as $k) $c[$k]=$d[$k]??'';
            if (!$existing) $c['description']=$profile['description'];
            $data=['slug'=>$d['slug'],'content'=>json_encode($c,JSON_THROW_ON_ERROR),'active'=>$r->boolean('active'),'updated_at'=>now()];
            if ($existing) { $id=$existing->id; DB::table('batches')->where('id',$id)->update($data); }
            else $id=DB::table('batches')->insertGetId($data+['created_at'=>now()]);
            $oldProfile=DB::table('classroom_program_profiles')->where('batch_id',$id)->exists();
            $values=['content'=>json_encode($profile,JSON_THROW_ON_ERROR),'updated_at'=>now()];
            if ($oldProfile) DB::table('classroom_program_profiles')->where('batch_id',$id)->update($values);
            else DB::table('classroom_program_profiles')->insert($values+['batch_id'=>$id,'created_at'=>now()]);
            $this->syncRows('classroom_fee_options',$id,$d['fees']??[],function($f){
                $values=['label'=>$f['label'],'session_label'=>$f['session_label']??null,'notes'=>$f['notes']??null,'approved'=>(bool)$f['approved']];
                foreach(['admission','tuition','registration'] as $key) $values[$key.'_paise']=(int)round((float)$f[$key]*100);
                return $values;
            });
            // Recreate coupon definitions atomically; previous registrations retain their immutable snapshots.
            DB::table('classroom_coupons')->where('batch_id',$id)->delete();
            foreach($d['coupons']??[] as $coupon) DB::table('classroom_coupons')->insert([
                'batch_id'=>$id,'code'=>strtoupper($coupon['code']),'discount_paise'=>(int)round((float)$coupon['discount']*100),
                'valid_until'=>$coupon['valid_until']??null,'active'=>(bool)$coupon['active'],'created_at'=>now(),'updated_at'=>now(),
            ]);
            $this->syncRows('classroom_batch_dates',$id,$d['dates']??[],fn($f)=>['label'=>$f['label'],'starts_on'=>$f['starts_on'],'session_label'=>$f['session_label']??null,'active'=>(bool)$f['active']]);
        });
        return redirect()->route('courses.index')->with('success','Programme saved.');
    }

    private function syncRows(string $table,int $id,array $rows,callable $map): void {
        $keep=[];
        foreach($rows as $row) {
            $values=$map($row)+['updated_at'=>now()];
            if(!empty($row['id'])) {
                $key=(int)$row['id'];
                if(in_array($key,$keep,true) || !DB::table($table)->where('batch_id',$id)->where('id',$key)->exists()) throw ValidationException::withMessages(['rows'=>'A fee or batch date row is invalid. Reload the programme.']);
                DB::table($table)->where('batch_id',$id)->where('id',$key)->update($values);
            } else $key=DB::table($table)->insertGetId($values+['batch_id'=>$id,'created_at'=>now()]);
            $keep[]=$key;
        }
        DB::table($table)->where('batch_id',$id)->whereNotIn('id',$keep)->delete();
    }

    public function delete($id) {
        abort_unless(DB::table('batches')->where('id',$id)->exists(),404);
        DB::table('batches')->where('id',$id)->update(['active'=>false,'updated_at'=>now()]);
        return back()->with('success','Programme archived. Existing registrations are retained.');
    }

    public function registrations(Request $r) {
        $d=$r->validate(['status'=>'nullable|in:pending,contacted,confirmed,cancelled','q'=>'nullable|string|max:100']);
        $rows=DB::table('classroom_registrations')->when($d['status']??null,fn($q,$s)=>$q->where('status',$s))
            ->when($d['q']??null,fn($q,$s)=>$q->where(fn($sub)=>$sub->where('student_name','like','%'.$s.'%')->orWhere('mobile','like','%'.$s.'%')->orWhere('reference',$s)))
            ->latest('id')->paginate(25)->withQueryString();
        return view('admin.classroom-programs.registrations',compact('rows'));
    }

    public function registrationStatus(Request $r,$id) {
        $d=$r->validate(['status'=>'required|in:pending,contacted,confirmed,cancelled']);
        abort_unless(DB::table('classroom_registrations')->where('id',$id)->exists(),404);
        DB::table('classroom_registrations')->where('id',$id)->update(['status'=>$d['status'],'updated_at'=>now()]);
        return back()->with('success','Registration status updated.');
    }
}
