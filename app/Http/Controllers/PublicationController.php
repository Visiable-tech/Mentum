<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class PublicationController extends Controller {
    private function kind($kind){
        abort_unless(in_array($kind,['blog','gallery'],true),404);
        return $kind;
    }
    private function rows($kind){
        return DB::table('publications')->where('kind',$this->kind($kind));
    }
    private function categories($kind){
        return DB::table('publication_categories')->where('kind',$kind);
    }
    private function published($kind){
        return $this->rows($kind)->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function admin(Request $r,$kind){
        if ($kind === 'blog') {
            return $r->filled('edit') ? redirect()->route('blog.admin.edit', $r->integer('edit')) : redirect()->route('blog.admin.index');
        }
        $rows=$this->rows($kind)->latest()->paginate(20);
        $edit=$r->filled('edit')?$this->rows($kind)->where('id',$r->integer('edit'))->first():null;
        $items=$edit?DB::table('publication_items')->where('publication_id',$edit->id)->orderBy('position')->get():collect();
        return view('admin.publications', ['kind'=>$kind,'rows'=>$rows,'edit'=>$edit,'items'=>$items,'categories'=>$this->categories($kind)->get()]);
    }
    public function category(Request $r,$kind){
        $this->kind($kind);
        $d=$r->validate(['name'=>'required|string|max:200','slug'=>['required','alpha_dash','max:180',Rule::unique('publication_categories')->where('kind',$kind)]]);
        DB::table('publication_categories')->insert($d+['kind'=>$kind,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','Category added');
    }
    public function save(Request $r,$kind,$id=null){
        $this->kind($kind);
        abort_if($kind === 'blog', 404);
        $old=$id?$this->rows($kind)->where('id',$id)->first():null;
        abort_if($id&&!$old,404);
        $d=$r->validate(['title'=>'required|string|max:200','slug'=>['required','alpha_dash','max:180',Rule::unique('publications')->where('kind',$kind)->ignore($id)],'category_id'=>['nullable',Rule::exists('publication_categories','id')->where('kind',$kind)],'description'=>'nullable|string|max:3000','body'=>'nullable|string|max:100000','alt'=>'nullable|string|max:255','academic_year'=>'nullable|string|max:20','tags'=>'nullable|string|max:255','meta_title'=>'nullable|string|max:255','meta_description'=>'nullable|string|max:1000','published_at'=>'nullable|date','cover'=>'nullable|image|mimes:jpeg,png,webp|max:5120','photos'=>'nullable|array|max:20','photos.*'=>'image|mimes:jpeg,png,webp|max:5120','video_id'=>'nullable|regex:/^[A-Za-z0-9_-]{11}$/']);
        $data=collect($d)->except(['cover','photos','video_id'])->all();
        $data['kind']=$kind;
        $data['updated_at']=now();
        $data['author_id']=$old->author_id??$r->user()->id;
        if($r->hasFile('cover'))$data['cover']=$r->file('cover')->store('publications','public');
        if($old){
            $this->rows($kind)->where('id',$id)->update($data);
            if(isset($data['cover'])&&$old->cover)Storage::disk('public')->delete($old->cover);
        }
        else {
            $id=DB::table('publications')->insertGetId($data+['created_at'=>now()]);
        }
        if($kind==='gallery'){
            foreach($r->file('photos',[]) as $photo) DB::table('publication_items')->insert(['publication_id'=>$id,'path'=>$photo->store('publications','public'),'created_at'=>now(),'updated_at'=>now()]);
            if(!empty($d['video_id']))DB::table('publication_items')->insert(['publication_id'=>$id,'video_id'=>$d['video_id'],'created_at'=>now(),'updated_at'=>now()]);
        }
        return redirect()->route('publication.admin',['kind'=>$kind,'edit'=>$id])->with('success','Saved');
    }
    public function delete($kind,$id){
        $row=$this->rows($kind)->where('id',$id)->first();
        abort_unless($row,404);
        $paths=DB::table('publication_items')->where('publication_id',$id)->pluck('path')->filter()->all();
        $this->rows($kind)->where('id',$id)->delete();
        if($row->cover)$paths[]=$row->cover;
        Storage::disk('public')->delete($paths);
        return redirect()->route('publication.admin',$kind)->with('success','Deleted');
    }
    public function deleteItem($id){
        $row=DB::table('publication_items')->where('id',$id)->first();
        abort_unless($row,404);
        DB::table('publication_items')->where('id',$id)->delete();
        if($row->path)Storage::disk('public')->delete($row->path);
        return back()->with('success','Removed');
    }
    public function blog(Request $r){
        return $this->listing($r,'blog');
    }
    public function gallery(Request $r){
        return $this->listing($r,'gallery');
    }
    private function listing(Request $r,$kind){
        $q=$this->published($kind);
        if($r->filled('category'))$q->where('category_id',$r->integer('category'));
        if($r->filled('q'))$q->where('title','like','%'.substr((string)$r->input('q'),0,100).'%');
        if($kind==='gallery'&&$r->filled('year'))$q->where('academic_year',$r->input('year'));
        return view('site.publications.index',['kind'=>$kind,'rows'=>$q->orderByDesc('published_at')->paginate(12)->withQueryString(),'categories'=>$this->categories($kind)->get(),'years'=>$this->published($kind)->whereNotNull('academic_year')->distinct()->pluck('academic_year')]);
    }
    public function article($slug){
        return $this->detail('blog',$slug);
    }
    public function album($slug){
        return $this->detail('gallery',$slug);
    }
    private function detail($kind,$slug){
        $row=$this->published($kind)->where('slug',$slug)->first();
        abort_unless($row,404);
        return view('site.publications.detail',['kind'=>$kind,'row'=>$row,'sections'=>$kind==='blog'?DB::table('blog_sections')->where('publication_id',$row->id)->orderBy('position')->get():collect(),'items'=>DB::table('publication_items')->where('publication_id',$row->id)->orderBy('position')->get(),'related'=>$this->published($kind)->where('id','!=',$row->id)->where('category_id',$row->category_id)->limit(3)->get()]);
    }
}

