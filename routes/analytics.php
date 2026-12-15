<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
Route::post('/analytics/consent',function(Request $r){
    $d=$r->validate(['consent'=>'required|in:yes,no']); if($d['consent']==='no') { $r->session()->forget(['analytics_id','analytics_visitor']); \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::forget('mentum_visitor')); } return back()->withCookie(cookie('mentum_analytics_consent',$d['consent'],43200,null,null,null,true));
}
)->middleware('throttle:20,1');

Route::post('/analytics/event', function(Request $r){
    if ($r->cookie('mentum_analytics_consent') !== 'yes') return response()->noContent();
    $d=$r->validate(['kind'=>'required|in:whatsapp,phone,enquiry_click','path'=>'required|string|max:500|regex:/^\/[a-zA-Z0-9\/._%-]*$/D']);
    $id=$r->session()->get('analytics_id');
    if (!$id || !DB::table('analytics_sessions')->where('id',$id)->where('updated_at','>=',now()->subMinutes(30))->exists()) return response()->noContent();
    DB::table('analytics_hits')->insert(['session_id'=>$id,'kind'=>$d['kind'],'path'=>$d['path'],'created_at'=>now()]);
    DB::table('analytics_sessions')->where('id',$id)->update(['updated_at'=>now()]);
    return response()->noContent();
})->middleware('throttle:60,1');
Route::get('/admin/analytics', [\App\Http\Controllers\WebsiteAnalyticsController::class,'index'])->middleware('auth');

Route::middleware('auth')->group(function(){
    Route::get('/admin/analytics/settings',[\App\Http\Controllers\AnalyticsToolsController::class,'edit']);
    Route::post('/admin/analytics/settings',[\App\Http\Controllers\AnalyticsToolsController::class,'save']);
    Route::get('/admin/analytics/export',[\App\Http\Controllers\AnalyticsToolsController::class,'export']);
});

Route::post('/analytics/region', function(Request $r){
    abort_unless($r->cookie('mentum_analytics_consent') === 'yes',403);
    $d=$r->validate(['city'=>'required|in:Howrah,Kolkata,Uttarpara,Serampore,Chandannagar,Chinsurah,Durgapur,Bardhaman']);
    $id=$r->session()->get('analytics_id');
    abort_unless($id && DB::table('analytics_sessions')->where('id',$id)->where('updated_at','>=',now()->subMinutes(30))->exists(),409);
    DB::table('analytics_sessions')->where('id',$id)->update(['city'=>$d['city'],'region'=>'West Bengal','country'=>'India']);
    return response()->noContent();
})->middleware('throttle:10,1');
