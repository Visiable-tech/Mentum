<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
class AdminActivity {
    public function handle(Request $request, Closure $next) {
        $before = $request->user();
        $response = $next($request);
        if (!$request->is('admin', 'admin/*') || $response->getStatusCode() >= 400) return $response;
        $user = $request->user() ?? $before;
        if (!$user) return $response;
        $method = $request->method();
        if (!in_array($method, ['GET','POST','PUT','PATCH','DELETE'], true)) return $response;
        if ($method === 'GET' && $response->getStatusCode() !== 200) return $response;
        if ($request->session()->has('errors')) return $response;
        $action = match (true) {
            $request->is('admin/login') && $method === 'POST' && $request->user() !== null => 'Login',
            $request->is('admin/logout') && $method === 'POST' => 'Logout',
            $method === 'GET' => 'View',
            default => $method,
        };
        try {
            if (Schema::hasTable('admin_activities')) DB::table('admin_activities')->insert([
                'user_id'=>$user->id, 'user_name'=>Str::limit($user->name,255,''),
                'action'=>$action, 'path'=>Str::limit('/'.$request->path(),255,''), 'created_at'=>now(),
            ]);
        } catch (\Throwable $e) { report($e); }
        return $response;
    }
}
