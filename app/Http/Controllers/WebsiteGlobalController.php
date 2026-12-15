<?php
namespace App\Http\Controllers;
use App\Support\WebsiteGlobal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class WebsiteGlobalController extends Controller {
 public function edit(){return view('admin.website-global.edit',['g'=>WebsiteGlobal::settings()]);}
 public function save(Request $r){
 $rules=[];
 foreach(['logo_alt','cta','footer_about','address','phone','phone2','email','facebook','instagram','linkedin','whatsapp','copyright','popup_title','popup_submit','popup_exclude','cta_url'] as $k) $rules[$k]='nullable|string|max:3000';
 $rules+=['email'=>'nullable|email|max:255'];
 $rules['email']='nullable|email|max:255';
 $rules['popup_enabled']='required|boolean'; $rules['popup_delay']='required|integer|min:0|max:120';
 foreach(['logo','favicon'] as $k) $rules[$k]='nullable|image|mimes:png,jpg,jpeg,webp|max:4096';
 foreach(['header_links','footer_links','testimonials'] as $k) $rules[$k]='nullable|array|max:100';
 foreach(['header_links','footer_links'] as $k){$rules[$k.'.*.label']='required|string|max:150';$rules[$k.'.*.url']='required|string|max:2048';}
 $rules['header_links.*.group']='nullable|string|max:100';
 foreach(['name','course','location','review'] as $k) $rules['testimonials.*.'.$k]=($k==='name'||$k==='review'?'required':'nullable').'|string|max:3000';
 $rules['testimonials.*.rating']='required|integer|min:1|max:5';
 $rules['testimonials.*.photo']='nullable|image|mimes:png,jpg,jpeg,webp|max:4096';
 $rules['testimonials.*.existing']='nullable|string|max:2048';
 $rules['testimonials.*.published']='required|boolean';
 $v=$r->validate($rules); $g=WebsiteGlobal::settings();
 foreach(['cta_url','facebook','instagram','linkedin'] as $k) if(!empty($v[$k])&&!WebsiteGlobal::safeLink($v[$k])) throw ValidationException::withMessages([$k=>'Enter a safe HTTP(S) or internal URL.']);
 foreach(['header_links','footer_links'] as $k) foreach($v[$k]??[] as $row) if(!WebsiteGlobal::safeLink($row['url'])) throw ValidationException::withMessages([$k=>'Invalid menu URL.']);
 foreach(WebsiteGlobal::defaults() as $k=>$default) if(!in_array($k,['logo','favicon','header_links','footer_links','testimonials'])) $g[$k]=$v[$k]??'';
 foreach(['logo','favicon'] as $k) if($r->hasFile($k)) $g[$k]='/storage/'.$r->file($k)->store('website-global','public');
 foreach(['header_links','footer_links'] as $k) $g[$k]=array_values($v[$k]??[]);
 $oldPhotos=array_column($g['testimonials'],'photo'); $g['testimonials']=[];
 foreach($v['testimonials']??[] as $i=>$row){
 $photo=$row['existing']??''; if(!in_array($photo,$oldPhotos,true)) $photo='';
 if($r->hasFile("testimonials.$i.photo")) $photo='/storage/'.$r->file("testimonials.$i.photo")->store('website-global','public');
 unset($row['existing']); $row['photo']=$photo; $g['testimonials'][]=$row;
 }
 DB::table('website_page_settings')->updateOrInsert(['page'=>'_global'],['settings'=>json_encode($g,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
 return back()->with('success','Website settings saved.');
 }
}
