<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class WebsiteSeoRedirect {
 public function handle(Request $r,Closure $next){
  if(in_array($r->method(),['GET','HEAD'])&&!$r->is('admin','admin/*','api/*','storage/*','robots.txt','sitemap.xml')&&Schema::hasTable('website_seo_redirects')){
   $row=DB::table('website_seo_redirects')->where('source','/'.$r->path())->first();
   if($row)return redirect($row->destination,(int)$row->status);
  }
  return $next($r);
 }
}
