<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class MentumAnalytics {
    public function handle(Request $r, Closure $next) {
        $response=$next($r);
        if ($r->is('admin','admin/*','up','api/*') || $r->cookie('mentum_analytics_consent')!=='yes' || preg_match('/bot|crawler|spider|headless/i',$r->userAgent()??'')) return $response;
        $page=$r->isMethod('GET') && $response->getStatusCode()===200 && str_contains($response->headers->get('Content-Type',''),'text/html');
        $conversion=$r->isMethod('POST') && $r->is('enquiry') && $response->isRedirection() && $r->session()->has('success') && !$r->session()->has('errors');
        if (!$page && !$conversion) return $response;
        try {
            $id=$r->session()->get('analytics_id');
            $visitor=$r->session()->get('analytics_visitor')??(Str::isUuid($r->cookie('mentum_visitor') ?? '') ? $r->cookie('mentum_visitor') : (string)Str::uuid());
            $existing=$id?DB::table('analytics_sessions')->where('id',$id)->where('updated_at','>=',now()->subMinutes(30))->first():null;
            if (!$existing) {
                $id=(string)Str::uuid();
                $host=parse_url($r->headers->get('referer',''),PHP_URL_HOST);
                $source=$r->query('utm_source');
                $medium=$r->query('utm_medium');
                if (!$source && $host && $host!==$r->getHost()) {
                    if (preg_match('/(^|\\.)google\\.[a-z.]+$/i',$host)) {$source='google'; $medium=$medium?:'organic';}
                    elseif (preg_match('/(^|\\.)(facebook\\.com|instagram\\.com)$/i',$host)) {$source=str_contains($host,'instagram')?'instagram':'facebook'; $medium=$medium?:'social';}
                    else {$medium=$medium?:'referral';}
                }
                if (!$source && (!$host || $host===$r->getHost())) $medium=$medium?:'direct';
                if (!$source && is_string($r->query('gclid'))) {$source='google';$medium='cpc';}
                if (!$source && is_string($r->query('msclkid'))) {$source='bing';$medium='cpc';}
                if (is_string($source) && !$medium) $medium='unspecified';
                $campaign=$r->query('utm_campaign');
                $clean=fn($v,$n)=>is_string($v)?Str::limit($v,$n,''):null;
                $ua=$r->userAgent()??'';
                DB::table('analytics_sessions')->insert(['id'=>$id,'visitor'=>$visitor,'source'=>$clean($source,190)?:($host && $host!==$r->getHost()?Str::limit($host,190,''):'direct'),'medium'=>$clean($medium,100),'campaign'=>$clean($campaign,190),'device'=>preg_match('/ipad|tablet/i',$ua)?'tablet':(preg_match('/mobile|android|iphone/i',$ua)?'mobile':'desktop'),'landing_path'=>Str::limit('/'.ltrim($r->path(),'/'),500,''),'created_at'=>now(),'updated_at'=>now()]);
                $r->session()->put(['analytics_id'=>$id,'analytics_visitor'=>$visitor]);
                \Illuminate\Support\Facades\Cookie::queue('mentum_visitor',$visitor,43200,null,null,true,true,false,'lax');
            }
            $path='/'.ltrim($r->path(),'/');
            if ($conversion) {
                $ref=$r->headers->get('referer','');
                if (parse_url($ref,PHP_URL_HOST)===$r->getHost()) $path=parse_url($ref,PHP_URL_PATH)?:'/';
            }
            if($r->is('batch-details.php') && is_string($r->query('batch')) && preg_match('/^[a-z0-9-]+$/D',$r->query('batch'))) $path.='?batch='.$r->query('batch');
            DB::table('analytics_hits')->insert(['session_id'=>$id,'kind'=>$conversion?'conversion':'page','path'=>Str::limit($path,500,''),'created_at'=>now()]);
            DB::table('analytics_sessions')->where('id',$id)->update(['updated_at'=>now()]);
        }
        catch (\Throwable $e) {
            report($e);
        }
        return $response;
    }
}

