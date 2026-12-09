<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
Route::post('/analytics/consent',function(Request $r){
    $d=$r->validate(['consent'=>'required|in:yes,no']); if($d['consent']==='no') $r->session()->forget(['analytics_id','analytics_visitor']); return back()->withCookie(cookie('mentum_analytics_consent',$d['consent'],43200,null,null,null,true));
}
)->middleware('throttle:20,1');
Route::get('/admin/analytics',function(Request $r){
    abort_unless($r->user()->hasRole('Super Admin') || $r->user()->can('analytics.view'),403); $d=$r->validate(['days'=>'nullable|integer|in:7,30,90','journey'=>'nullable|uuid']); $days=$d['days']??30;$since=now()->subDays($days); $s=DB::table('analytics_sessions')->where('created_at','>=',$since); $h=DB::table('analytics_hits')->where('created_at','>=',$since); $counts=['Sessions'=>(clone $s)->count(),'Unique visitors'=>(clone $s)->distinct()->count('visitor'),'Page views'=>(clone $h)->where('kind','page')->count(),'Enquiries'=>(clone $h)->where('kind','conversion')->count()]; $groups=[];foreach(['source','medium','campaign','device'] as $col) $groups[$col]=(clone $s)->select($col,DB::raw('count(*) as total'))->groupBy($col)->orderByDesc('total')->limit(50)->get(); $pages=(clone $h)->where('kind','page')->select('path',DB::raw('count(*) as total'))->groupBy('path')->orderByDesc('total')->limit(50)->get(); $recent=(clone $s)->latest()->paginate(25)->withQueryString(); $journey=isset($d['journey'])?DB::table('analytics_hits')->where('session_id',$d['journey'])->orderBy('id')->limit(500)->get():collect(); return view('admin.analytics',compact('counts','groups','pages','recent','journey','days'));
}
)->middleware('auth');

