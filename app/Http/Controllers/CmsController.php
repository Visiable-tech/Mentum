<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class CmsController extends Controller {
    const KINDS=['pages','categories','banners','faqs','menus','settings','media'];
    public function index($kind){
        abort_unless(in_array($kind,self::KINDS),404);
        return view('admin.cms',['kind'=>$kind,'rows'=>DB::table('cms_entries')->where('kind',$kind)->orderBy('title')->paginate(25)]);
    }
    public function save(Request $r,$kind, $id=null){
        abort_unless(in_array($kind,self::KINDS),404);
        if($id) abort_unless(DB::table('cms_entries')->where('kind',$kind)->where('id',$id)->exists(),404);
        $d=$r->validate(['slug'=>['required','alpha_dash','max:120',Rule::unique('cms_entries')->where('kind',$kind)->ignore($id)],'title'=>'required|string|max:255','body'=>'nullable|string|max:50000','target'=>'nullable|string|max:255','url'=>'nullable|string|max:255','file'=>'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240','active'=>'nullable|boolean']);
        if(!empty($d['url']) && !preg_match('~^(https?://|/(?!/))~i',$d['url'])) return back()->withErrors(['url'=>'Use an HTTP(S) URL or local path.'])->withInput();
        $c=['body'=>$d['body']??'','target'=>$d['target']??'','url'=>$d['url']??''];
        if($kind==='media' && $r->hasFile('file')) $c['url']='/storage/'.$r->file('file')->store('cms','public');
        $v=['kind'=>$kind,'slug'=>$d['slug'],'title'=>$d['title'],'content'=>json_encode($c,JSON_THROW_ON_ERROR),'active'=>$r->boolean('active'),'updated_at'=>now()];
        if($id) DB::table('cms_entries')->where('id',$id)->update($v);
        else DB::table('cms_entries')->insert($v+['created_at'=>now()]);
        return back()->with('success','Saved successfully');
    }
    public function delete($kind,$id){
        DB::table('cms_entries')->where('kind',$kind)->where('id',$id)->delete();
        return back()->with('success','Removed');
    }
    public function batches(){
        return view('admin.batch-editor',['rows'=>DB::table('batches')->orderBy('slug')->paginate(20)]);
    }
    public function batchSave(Request $r,$id=null){
        if($id) abort_unless(DB::table('batches')->where('id',$id)->exists(),404);
        $d=$r->validate(['slug'=>['required','alpha_dash','max:120',Rule::unique('batches')->ignore($id)],'title'=>'required|string|max:255','exam'=>'required|in:IIT-JEE,NEET,Board,Foundation','class'=>'required|in:7,8,9,10,11,12,Dropper','duration'=>'required|string|max:100','hours'=>'required|string|max:50','subjects'=>'required|string|max:255','sections'=>'required|json','fee'=>'nullable|string|max:100','card_title'=>'nullable|string|max:255','button_text'=>'nullable|string|max:80','card_features'=>'nullable|string|max:2000','active'=>'nullable|boolean']);
        $s=json_decode($d['sections'],true);
        if(!is_array($s)||!array_is_list($s)||count($s)!==3) return back()->withErrors(['sections'=>'Provide three feature groups.'])->withInput();
        foreach($s as $group){
            if(!is_array($group)||!array_is_list($group)) return back()->withErrors(['sections'=>'Invalid feature group.']);
            foreach($group as $row) if(!is_array($row)||!array_is_list($row)||count($row)!==2||!is_string($row[0])||!is_string($row[1])) return back()->withErrors(['sections'=>'Each feature needs a title and description.']);
        }
        $c=\Illuminate\Support\Arr::only($d,['title','exam','class','duration','hours','subjects','fee']);
        $c['sections']=$s;
        foreach (['card_title','button_text'] as $field) {
            if (!empty($d[$field])) $c[$field]=$d[$field];
        }
        if (!empty($d['card_features'])) $c['card_features']=array_values(array_filter(array_map('trim',preg_split('/\R/',$d['card_features']))));
        $v=['slug'=>$d['slug'],'content'=>json_encode($c,JSON_THROW_ON_ERROR),'active'=>$r->boolean('active'),'updated_at'=>now()];
        if($id) DB::table('batches')->where('id',$id)->update($v);
        else DB::table('batches')->insert($v+['created_at'=>now()]);
        return back()->with('success','Batch saved');
    }
}

