<?php

namespace App\Http\Controllers;

use App\Support\ClassroomPrograms as Programs;
use App\Support\BlogHtml;
use App\Support\ClassroomPageContent as Pages;
use Illuminate\Support\Facades\Storage;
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
        $p=$entry ? Programs::forRow($entry) : Programs::fromRow($base);
        if (!$entry) { $p['title']=''; $p['class']=''; $p['exam']=''; $p['description']=''; $p['tagline']=''; }
        $fees=$entry ? Programs::fees((int)$id,false)->map(fn($f)=>['id'=>$f->id,'label'=>$f->label,'session_label'=>$f->session_label,
            'admission'=>$f->admission_paise/100,'tuition'=>$f->tuition_paise/100,'registration'=>$f->registration_paise/100,'notes'=>$f->notes,'approved'=>(int)$f->approved])->all() : [];
        $coupons=$entry ? DB::table('classroom_coupons')->where('batch_id',$id)->orderBy('id')->get()->map(fn($c)=>['id'=>$c->id,'code'=>$c->code,'discount'=>$c->discount_paise/100,'valid_until'=>$c->valid_until,'active'=>(int)$c->active])->all() : [];
        $dates=$entry ? Programs::dates((int)$id,false)->map(fn($d)=>['id'=>$d->id,'label'=>$d->label,'starts_on'=>$d->starts_on,'session_label'=>$d->session_label,'active'=>(int)$d->active])->all() : [];
        return view('admin.classroom-programs.form',compact('entry','p','fees','coupons','dates'));
    }

    public function save(Request $r,$id=null) {
        $entry=$id ? DB::table('batches')->where('id',$id)->first() : null;
        abort_if($id && !$entry,404);
        if (!$r->boolean('fee_rows_complete') || !$r->boolean('page_v2_complete')) return back()->withErrors(['fees'=>'The form submission was incomplete. Reopen the programme editor and try again. No data was saved.']);
        $rules=[
            'slug'=>['required','regex:/^[a-z0-9][a-z0-9_-]*$/D','max:120','not_in:registration',Rule::unique('batches','slug')->ignore($id)],
            'title'=>'required|string|max:255','exam'=>['required',Rule::in(Programs::STREAMS)],'class'=>['required',Rule::in(Programs::CLASSES)],
            'duration'=>'nullable|string|max:100','subjects'=>'nullable|string|max:255','hours'=>'nullable|string|max:50',
            'seo_title'=>'nullable|string|max:255','seo_description'=>'nullable|string|max:500','active'=>'required|boolean',
            'target_year'=>'nullable|integer|min:2000|max:2100','session_label'=>'nullable|string|max:40',
            'page_v2_complete'=>'required|in:1','upload_count'=>'nullable|integer|min:0|max:200',
            'fee_notes_complete'=>'nullable|in:1','results_complete'=>'nullable|in:1',
            'fee_note_lines'=>'nullable|array|max:30',
            'fee_note_lines.*.text'=>['required','string','max:500','not_regex:/[\r\n]/'],
            'dates_complete'=>'nullable|in:1','dates'=>'nullable|array|max:30','dates.*.id'=>'nullable|integer',
            'dates.*.label'=>'required|string|max:150','dates.*.starts_on'=>'required|date_format:Y-m-d',
            'dates.*.session_label'=>'nullable|string|max:40','dates.*.active'=>'required|boolean',
            'fee_rows_complete'=>'required|in:1','fees'=>'nullable|array|max:30','fees.*.id'=>'nullable|integer','fees.*.label'=>'required|string|max:150','fees.*.session_label'=>'nullable|string|max:40',
            'fees.*.notes'=>'nullable|string|max:1000','fees.*.approved'=>'required|boolean',
            'coupons'=>'nullable|array|max:30','coupons.*.id'=>'nullable|integer','coupons.*.code'=>'required|string|max:40|regex:/^[A-Za-z0-9_-]+$/D',
            'coupons.*.discount'=>'required|numeric|min:0.01|max:10000000|regex:/^\d+(?:\.\d{1,2})?$/D','coupons.*.valid_until'=>'nullable|date_format:Y-m-d','coupons.*.active'=>'required|boolean',
        ];
        foreach(['admission','tuition','registration'] as $k) $rules['fees.*.'.$k]='required|numeric|min:0|max:10000000|regex:/^\d+(?:\.\d{1,2})?$/D';
        foreach(Pages::fields() as $key=>$field) {
            if(array_key_exists($key,Pages::GROUPS['digital'])) continue; // retired section: preserve its stored data
            $rules[$key]=match($field[1]) {
                'boolean'=>'nullable|boolean',
                'rich'=>'nullable|string|max:30000',
                'textarea'=>'nullable|string|max:4000',
                'image','url','pdf'=>'nullable|string|max:1000',
                default=>'nullable|string|max:500',
            };
            if($field[1]==='image') $rules[$key.'_upload']='nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
            if($field[1]==='pdf') $rules[$key.'_upload']='nullable|file|mimes:pdf|max:15360';
        }
        foreach(Pages::SECTIONS as $key=>$label) {
            if($key==='digital') continue;
            $rules[$key]='nullable|array|max:30';
            $rules[$key.'.*.title']='required|string|max:500';
            $rules[$key.'.*.text']='nullable|string|max:15000';
            $rules[$key.'.*.image']='nullable|string|max:1000';
            $rules[$key.'.*.alt']='nullable|string|max:500';
            $rules[$key.'.*.subtitle']='nullable|string|max:500';
            $rules[$key.'.*.upload']='nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }
        $d=$r->validate($rules);
        if ($entry && $d['slug']!==$entry->slug) throw ValidationException::withMessages(['slug'=>'Existing slugs are preserved to keep published URLs working.']);
        $codes=array_map(fn($c)=>strtoupper($c['code']),$d['coupons']??[]);
        if(count($codes)!==count(array_unique($codes))) throw ValidationException::withMessages(['coupons'=>'Coupon codes must be unique within a programme.']);
        $base=$entry?Programs::forRow($entry):Programs::fromRow((object)['id'=>0,'slug'=>$d['slug'],'content'=>json_encode(array_intersect_key($d,array_flip(['title','exam','class','duration','subjects','hours']))),'active'=>false]);
        $profile=array_intersect_key($base,Pages::defaults($base));
        $uploads=[];
        $pending=[];
        foreach(Pages::fields() as $key=>$field) {
            if(array_key_exists($key,Pages::GROUPS['digital'])) continue; // retired section: preserve its stored data
            // Missing optional fields retain current values; an explicitly cleared field remains empty.
            if(array_key_exists($key,$d)) $profile[$key]=match($field[1]) {
                'boolean'=>(bool)$d[$key], 'rich'=>BlogHtml::clean($d[$key]??''), default=>$d[$key]??'',
            };
            if(in_array($field[1],['image','url','pdf'],true) && !empty($profile[$key]) && !Programs::safeUrl($profile[$key])) {
                throw ValidationException::withMessages([$key=>'Use a site-relative URL or an HTTPS URL.']);
            }
            if($r->hasFile($key.'_upload')) $pending[]=[$key,$r->file($key.'_upload')];
        }
        foreach(Pages::IMAGE_ALTS as $key=>$alt) {
            if($key==='digital_image') continue;
            if((!empty($profile[$key]) || $r->hasFile($key.'_upload')) && trim((string)($profile[$alt]??''))==='') {
                throw ValidationException::withMessages([$alt=>'Enter alt text for this image.']);
            }
        }
        foreach(['target_year','session_label'] as $key) if(array_key_exists($key,$d)) $profile[$key]=$d[$key]??'';
        if($r->boolean('fee_notes_complete')) {
            $profile['fee_note_lines']=array_values(array_map(fn($row)=>['text'=>trim($row['text'])],$d['fee_note_lines']??[]));
        }
        foreach(Pages::SECTIONS as $key=>$label) {
            if($key==='digital' || ($key==='result_banners' && !$r->boolean('results_complete'))) continue;
            $profile[$key]=[];
            foreach($d[$key]??[] as $index=>$row) {
                $image=$row['image']??'';
                if($key==='result_banners' && !$image && !$r->hasFile($key.'.'.$index.'.upload')) throw ValidationException::withMessages([$key.'.'.$index.'.image'=>'Upload a result banner or enter its image URL.']);
                if ($image && !Programs::safeUrl($image)) throw ValidationException::withMessages([$key.'.'.$index.'.image'=>'Use a site-relative image URL or HTTPS URL.']);
                if (($image || $r->hasFile($key.'.'.$index.'.upload')) && empty(trim($row['alt']??''))) throw ValidationException::withMessages([$key.'.'.$index.'.alt'=>'Enter alt text for this image.']);
                $i=count($profile[$key]);
                $profile[$key][]=['title'=>$row['title'],'text'=>BlogHtml::clean($row['text']??''),'image'=>$image,'alt'=>$row['alt']??'','subtitle'=>$row['subtitle']??''];
                if($r->hasFile($key.'.'.$index.'.upload')) $pending[]=[$key.'.'.$i.'.image',$r->file($key.'.'.$index.'.upload')];
            }
        }
        if(isset($d['upload_count']) && (int)$d['upload_count']!==count($pending)) {
            throw ValidationException::withMessages(['uploads'=>'Some uploads did not reach the server. Reduce the number or size of files and try again.']);
        }
        try {
            foreach($pending as [$key,$file]) {
                $path=$file->store('publications','public');
                if(!$path) throw ValidationException::withMessages(['uploads'=>'Could not save an uploaded file.']);
                $uploads[]=$path;
                data_set($profile,$key,'/storage/'.$path);
            }
        DB::transaction(function() use($d,$r,$entry,$profile) {
            $existing=$entry ? DB::table('batches')->where('id',$entry->id)->lockForUpdate()->first() : null;
            abort_if($entry && !$existing,404);
            $c=$existing ? json_decode($existing->content,true) : [];
            foreach(['title','exam','class','duration','subjects','hours','seo_title','seo_description'] as $k) $c[$k]=$d[$k]??'';
            // Preserve the existing course metadata for other catalogue/SEO consumers.
            // V2 content is authoritative for classroom detail pages.
            $c['description']=$profile['description'];
            $data=['slug'=>$d['slug'],'content'=>json_encode($c,JSON_THROW_ON_ERROR),'active'=>$r->boolean('active'),'updated_at'=>now()];
            if ($existing) { $id=$existing->id; DB::table('batches')->where('id',$id)->update($data); }
            else $id=DB::table('batches')->insertGetId($data+['created_at'=>now()]);
            $oldProfile=DB::table('classroom_page_contents')->where('batch_id',$id)->exists();
            $values=['content'=>json_encode($profile,JSON_THROW_ON_ERROR),'updated_at'=>now()];
            if ($oldProfile) DB::table('classroom_page_contents')->where('batch_id',$id)->update($values);
            else DB::table('classroom_page_contents')->insert($values+['batch_id'=>$id,'created_at'=>now()]);
            $this->syncRows('classroom_fee_options',$id,$d['fees']??[],function($f){
                $values=['label'=>$f['label'],'session_label'=>$f['session_label']??null,'notes'=>$f['notes']??null,'approved'=>(bool)$f['approved']];
                foreach(['admission','tuition','registration'] as $key) $values[$key.'_paise']=(int)round((float)$f[$key]*100);
                return $values;
            });
            if($r->boolean('dates_complete')) $this->syncRows('classroom_batch_dates',$id,$d['dates']??[],fn($date)=>[
                'label'=>$date['label'],'starts_on'=>$date['starts_on'],'session_label'=>$date['session_label']??null,'active'=>(bool)$date['active']
            ]);
            // Recreate coupon definitions atomically; previous registrations retain their immutable snapshots.
            DB::table('classroom_coupons')->where('batch_id',$id)->delete();
            foreach($d['coupons']??[] as $coupon) DB::table('classroom_coupons')->insert([
                'batch_id'=>$id,'code'=>strtoupper($coupon['code']),'discount_paise'=>(int)round((float)$coupon['discount']*100),
                'valid_until'=>$coupon['valid_until']??null,'active'=>(bool)$coupon['active'],'created_at'=>now(),'updated_at'=>now(),
            ]);
        });
        } catch (\Throwable $e) {
            // Never remove previously saved media; clean only files created by this failed save.
            if($uploads) Storage::disk('public')->delete($uploads);
            throw $e;
        }
        return redirect()->route('courses.index')->with('success','Programme saved. Published page content and fee rows are visible on the website.');
    }

    private function syncRows(string $table,int $id,array $rows,callable $map): void {
        $keep=[];
        foreach($rows as $row) {
            $values=$map($row)+['updated_at'=>now()];
            if(!empty($row['id'])) {
                $key=(int)$row['id'];
                if(in_array($key,$keep,true) || !DB::table($table)->where('batch_id',$id)->where('id',$key)->exists()) throw ValidationException::withMessages(['rows'=>'A row is invalid. Reload the programme.']);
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
