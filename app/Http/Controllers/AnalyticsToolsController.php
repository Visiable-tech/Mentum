<?php
namespace App\Http\Controllers;
use App\Support\PageCms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AnalyticsToolsController extends Controller {
 private function authorizeAnalytics(Request $r, bool $write=false): void {
    abort_unless($r->user()->hasRole('Super Admin') || $r->user()->can($write?'cms.manage':'analytics.view'),403);
 }
 public function edit(Request $r) {
    $this->authorizeAnalytics($r,true);
    return view('admin.analytics-settings',['settings'=>PageCms::record('_tracking')]);
 }
 public function save(Request $r) {
    $this->authorizeAnalytics($r,true);
    $v=$r->validate(['ga4'=>'nullable|regex:/^G-[A-Z0-9]{4,20}$/D','gtm'=>'nullable|regex:/^GTM-[A-Z0-9]{4,20}$/D','mode'=>'required|in:off,ga4,gtm']);
    if($v['mode']!=='off' && empty($v[$v['mode']])) return back()->withErrors(['mode'=>'Enter the ID for the selected tracking mode.'])->withInput();
    DB::table('website_page_settings')->updateOrInsert(['page'=>'_tracking'],['settings'=>json_encode($v,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
    return back()->with('success','Tracking settings saved.');
 }
 public function export(Request $r) {
    $this->authorizeAnalytics($r);
    $v=$r->validate(['days'=>'nullable|integer|in:1,7,30,90','report'=>'required|in:daily,source,medium,campaign,device,pages,conversions','format'=>'nullable|in:csv']);
    $since=now()->startOfDay()->subDays(($v['days']??30)-1);
    $report=$v['report'];
    $h=DB::table('analytics_hits')->where('created_at','>=',$since);
    $s=DB::table('analytics_sessions')->where('created_at','>=',$since);
    if(in_array($report,['source','medium','campaign','device'],true)){
        $headers=[$report,'Sessions']; $q=$s->select($report,DB::raw('COUNT(*) AS total'))->groupBy($report)->orderByDesc('total');
    } elseif($report==='daily'){
        $headers=['Date','Event','Total']; $q=$h->selectRaw('DATE(created_at) AS day, kind, COUNT(*) AS total')->groupByRaw('DATE(created_at), kind')->orderBy('day')->orderBy('kind');
    } elseif($report==='pages'){
        $headers=['Page','Views']; $q=$h->where('kind','page')->select('path',DB::raw('COUNT(*) AS total'))->groupBy('path')->orderByDesc('total');
    } else {
        $headers=['Page','Event','Total']; $q=$h->whereIn('kind',['conversion','whatsapp','phone','enquiry_click'])->select('path','kind',DB::raw('COUNT(*) AS total'))->groupBy('path','kind')->orderByDesc('total');
    }
    // CSV is Excel-compatible; escape spreadsheet formula prefixes.
    return response()->streamDownload(function() use($q,$headers){
        $out=fopen('php://output','w'); fwrite($out,"\xEF\xBB\xBF"); fputcsv($out,$headers,',','"','');
        foreach($q->cursor() as $row){
            $cells=array_map(function($x){$x=(string)$x;return preg_match('/^[\s\x00-\x1f]*[=+\-@]|^[\t\r\n]/u',$x)?"'".$x:$x;},array_values((array)$row));
            fputcsv($out,$cells,',','"','');
        }
        fclose($out);
    },'mentum-'.$report.'-'.now()->format('Ymd').'.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
 }
}
