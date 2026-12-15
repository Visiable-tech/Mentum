<?php
namespace App\Http\Controllers;
use App\Support\PageCms;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class WebsiteSeoController extends Controller {
 public function index(){return view('admin.page-cms.seo',['redirects'=>DB::table('website_seo_redirects')->orderBy('source')->paginate(30)]);}
 public function sitemap(){
  $urls=[];
  foreach(PageCms::PATHS as $key=>$path){
   $s=PageCms::record($key)['seo']??[];
   if(($s['index']??'index')==='noindex'||($s['sitemap']??'1')=='0'||(!empty($s['canonical'])&&rtrim($s['canonical'],'/')!==rtrim(url($path),'/')))continue;
   $urls[url($path)]=DB::table('website_page_settings')->where('page',$key)->value('updated_at');
  }
  foreach(['/classroom','/blog','/gallery'] as $path)$urls[url($path)]=null;
  foreach(DB::table('batches')->where('active',1)->get(['slug','updated_at']) as $batch)$urls[url('/classroom/'.rawurlencode($batch->slug))]=$batch->updated_at;
  foreach(DB::table('publications')->whereNotNull('published_at')->where('published_at','<=',now())->where('noindex',0)->get() as $row){
   $u=url('/'.$row->kind.'/'.rawurlencode($row->slug));
   if(empty($row->canonical_url)||rtrim($row->canonical_url,'/')===rtrim($u,'/'))$urls[$u]=$row->updated_at??$row->published_at;
  }
  $sources=DB::table('website_seo_redirects')->pluck('source')->map(fn($x)=>url($x))->all();
  $urls=array_diff_key($urls,array_flip($sources));
  $xml='<?xml version="1.0" encoding="UTF-8"?>'.'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
  foreach($urls as $u=>$modified){$xml.='<url><loc>'.htmlspecialchars($u,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc>'; if($modified)$xml.='<lastmod>'.\Illuminate\Support\Carbon::parse($modified)->toDateString().'</lastmod>'; $xml.='</url>';}
  return response($xml.'</urlset>',200,['Content-Type'=>'application/xml; charset=UTF-8','Cache-Control'=>'no-cache, max-age=0, must-revalidate']);
 }
 public function robots(){return response("User-agent: *\nDisallow: /admin/\nDisallow: /admin\nSitemap: ".url('/sitemap.xml')."\n",200,['Content-Type'=>'text/plain; charset=UTF-8']);}
 public function save(Request $r){
  $d=$r->validate(['source'=>'required|string|max:190|regex:~^/[A-Za-z0-9_-][A-Za-z0-9/_.-]*$~D','destination'=>'required|string|max:190|regex:~^/(?:[A-Za-z0-9_-][A-Za-z0-9/_.-]*)?$~D','status'=>'required|in:301,302']);
  foreach(['source','destination'] as $k)if(preg_match('~(?:^|/)(?:\\.{1,2})(?:/|$)|^/(?:admin|storage|api)(?:/|$)~i',$d[$k]))return back()->withErrors(['source'=>'Reserved or invalid path.']);
  if(in_array($d['source'],['/robots.txt','/sitemap.xml'])||$d['source']===$d['destination']||DB::table('website_seo_redirects')->where('source',$d['destination'])->exists()||DB::table('website_seo_redirects')->where('destination',$d['source'])->exists())return back()->withErrors(['source'=>'Reserved path, redirect chain or loop.']);
  DB::table('website_seo_redirects')->updateOrInsert(['source'=>$d['source']],['destination'=>$d['destination'],'status'=>$d['status']]);
  return back()->with('success','Redirect saved.');
 }
 public function delete($id){DB::table('website_seo_redirects')->where('id',$id)->delete();return back()->with('success','Redirect removed.');}
}
