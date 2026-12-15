<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class WebsiteAnalyticsController extends Controller {
 public function index(Request $r) {
    abort_unless($r->user()->hasRole('Super Admin') || $r->user()->can('analytics.view'),403);
    $d=$r->validate(['days'=>'nullable|integer|in:1,7,30,90','journey'=>'nullable|uuid']);
    $days=(int)($d['days']??30); $since=now()->startOfDay()->subDays($days-1);
    $s=DB::table('analytics_sessions')->where('created_at','>=',$since);
    $h=DB::table('analytics_hits')->where('created_at','>=',$since);
    $counts=['Sessions'=>(clone $s)->count(),'Unique visitors'=>(clone $s)->distinct()->count('visitor'),'Page views'=>(clone $h)->where('kind','page')->count(),'Enquiries'=>(clone $h)->where('kind','conversion')->count(),'Active sessions (5 min)'=>DB::table('analytics_sessions')->where('updated_at','>=',now()->subMinutes(5))->count(),'WhatsApp clicks'=>(clone $h)->where('kind','whatsapp')->count(),'Phone clicks'=>(clone $h)->where('kind','phone')->count(),'Enquiry clicks'=>(clone $h)->where('kind','enquiry_click')->count()];
    $returning=(clone $s)->whereExists(function($q){$q->selectRaw('1')->from('analytics_sessions as prior')->whereColumn('prior.visitor','analytics_sessions.visitor')->whereColumn('prior.created_at','<','analytics_sessions.created_at');})->distinct()->count('visitor');
    $counts['Returning visitors']=$returning;
    $counts['New visitors']=max(0,$counts['Unique visitors']-$returning);
    $groups=[]; foreach(['source','medium','campaign','device','city','region','country'] as $col) $groups[$col]=(clone $s)->select($col,DB::raw('count(*) as total'))->groupBy($col)->orderByDesc('total')->limit(20)->get();
    $pages=(clone $h)->where('kind','page')->select('path',DB::raw('count(*) as total'))->groupBy('path')->orderByDesc('total')->limit(30)->get();
    $daily=(clone $h)->selectRaw('DATE(created_at) as day, kind, COUNT(*) as total')->groupByRaw('DATE(created_at), kind')->get()->groupBy('day');
    $trend=[]; for($i=0;$i<$days;$i++){ $day=$since->copy()->addDays($i)->toDateString(); $rows=$daily->get($day,collect())->pluck('total','kind'); $trend[]=['day'=>$day,'views'=>(int)$rows->get('page',0),'enquiries'=>(int)$rows->get('conversion',0)]; }
    $recent=(clone $s)->latest()->paginate(25)->withQueryString();
    $journey=isset($d['journey'])?DB::table('analytics_hits')->where('session_id',$d['journey'])->orderBy('id')->limit(500)->get():collect();
    $converted=(clone $h)->where('kind','conversion')->whereIn('session_id',(clone $s)->select('id'))->distinct()->count('session_id');
    $rate=$counts['Sessions']?round(100*$converted/$counts['Sessions'],2):0;
    $conversions=(clone $h)->whereIn('kind',['conversion','whatsapp','phone','enquiry_click'])->select('path','kind',DB::raw('count(*) as total'))->groupBy('path','kind')->orderByDesc('total')->limit(50)->get();
    return view('admin.analytics',compact('counts','groups','pages','recent','journey','days','trend','rate','conversions'));
 }
}
