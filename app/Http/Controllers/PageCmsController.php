<?php
namespace App\Http\Controllers;
use App\Support\PageCms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class PageCmsController extends Controller {
 private static function safeUrl(string $v,string $kind):bool {
  if(preg_match('/[\\x00-\\x20\\x7f]/',$v)||str_contains($v,chr(92))||str_contains($v,chr(34))||str_contains($v,chr(39))||str_contains($v,'(')||str_contains($v,')'))return false;
  if($kind==='url' && ($v==='#'||$v==='privacy-policy.php'||preg_match('~^tel:\\+?[0-9]{7,15}$~D',$v)))return true;
  if(str_starts_with($v,'/')&&!str_starts_with($v,'//'))return true;
  return filter_var($v,FILTER_VALIDATE_URL)!==false && in_array(parse_url($v,PHP_URL_SCHEME),['http','https'],true);
 }
 private static function validSchema(string $json):bool {
  $v=json_decode($json);
  if(is_object($v))return true;
  return is_array($v)&&count($v)>0&&count(array_filter($v,'is_object'))===count($v);
 }
 public function index(){return view('admin.page-cms.index');}
 public function edit($page){abort_unless(isset(PageCms::PAGES[$page]),404);return view('admin.page-cms.edit',['page'=>$page,'fields'=>PageCms::fields($page),'record'=>PageCms::record($page)]);}
 public function save(Request $r,$page){
  abort_unless(isset(PageCms::PAGES[$page]),404);
  $d=$r->validate(['content'=>'nullable|array','content.*'=>'nullable|string|max:12000','images'=>'nullable|array','images.*'=>'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096','seo'=>'required|array','seo.title'=>'nullable|string|max:255','seo.description'=>'nullable|string|max:1000','seo.keywords'=>'nullable|string|max:1000','seo.canonical'=>'nullable|url:http,https|max:2048','seo.index'=>'required|in:index,noindex','seo.follow'=>'required|in:follow,nofollow','seo.og_title'=>'nullable|string|max:255','seo.og_description'=>'nullable|string|max:1000','seo.schema'=>'nullable|json|max:30000','seo.og_image'=>'nullable|url:http,https|max:2048','seo.twitter_card'=>'required|in:summary,summary_large_image','seo.twitter_title'=>'nullable|string|max:255','seo.twitter_description'=>'nullable|string|max:1000','seo.sitemap'=>'required|in:0,1','og_upload'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
  $previous=PageCms::record($page);
  $content=[];
  foreach(PageCms::fields($page) as $key=>$f){
   $v=array_key_exists($key,$d['content']??[])?($d['content'][$key]??''):($previous['content'][$key]??$f['default']);
   if($f['kind']==='image' && $r->hasFile('images.'.$key)) $v='/storage/'.$r->file('images.'.$key)->store('page-cms','public');
   if($f['kind']==='image' && $v==='') $v=$f['default'];
   if(in_array($f['kind'],['image','url']) && $v!=='' && !self::safeUrl($v,$f['kind'])) return back()->withInput()->withErrors(['content.'.$key=>'Invalid URL: '.$f['label']]);
   $content[$key]=$v;
  }
  $seo=$d['seo'];
  if($r->hasFile('og_upload')) $seo['og_image']=url('/storage/'.$r->file('og_upload')->store('page-cms','public'));
  if(!empty($seo['schema']) && !self::validSchema($seo['schema'])) return back()->withInput()->withErrors(['seo.schema'=>'Schema must be a JSON object or array.']);
  DB::table('website_page_settings')->upsert([['page'=>$page,'settings'=>json_encode(['content'=>$content,'seo'=>$seo],JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]],['page'],['settings','updated_at']);
  return back()->with('success','Page settings saved.');
 }
}