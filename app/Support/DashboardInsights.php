<?php
namespace App\Support;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class DashboardInsights {
    public static function visitors(): ?array {
        if (!Schema::hasTable('analytics_sessions') || !Schema::hasTable('analytics_hits')) return null;
        $today = now()->startOfDay();
        $since = $today->copy()->subDays(6);
        $sessions = DB::table('analytics_sessions');
        $hits = DB::table('analytics_hits')->where('kind','page');
        $recent = (clone $hits)->join('analytics_sessions','analytics_sessions.id','=','analytics_hits.session_id')
            ->select('analytics_hits.path','analytics_hits.created_at','analytics_sessions.source','analytics_sessions.device')
            ->orderByDesc('analytics_hits.id')->limit(10)->get();
        $daily = [];
        for ($i=0;$i<7;$i++) {
            $day = $since->copy()->addDays($i);
            $daily[] = ['label'=>$day->format('D d'), 'total'=>(clone $hits)->where('created_at','>=',$day)->where('created_at','<',$day->copy()->addDay())->count()];
        }
        return [
            'metrics'=>['Visitors today'=>(clone $sessions)->where('updated_at','>=',$today)->distinct()->count('visitor'),
                'Active sessions (30 min)'=>(clone $sessions)->where('updated_at','>=',now()->subMinutes(30))->count(),
                'Page views today'=>(clone $hits)->where('created_at','>=',$today)->count(),
                'Visitors (7 days)'=>(clone $sessions)->where('updated_at','>=',$since)->distinct()->count('visitor')],
            'daily'=>$daily, 'recent'=>$recent,
            'sources'=>(clone $sessions)->where('created_at','>=',$since)->select('source',DB::raw('count(*) as total'))->groupBy('source')->orderByDesc('total')->limit(6)->get(),
        ];
    }
    public static function activities(): ?array {
        if (!Schema::hasTable('admin_activities')) return null;
        return ['recent'=>DB::table('admin_activities')->latest('id')->limit(12)->get(),
            'today'=>DB::table('admin_activities')->where('created_at','>=',now()->startOfDay())->count(),
            'users'=>DB::table('admin_activities')->where('created_at','>=',now()->subMinutes(30))->distinct()->count('user_id')];
    }
}
