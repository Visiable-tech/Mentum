<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ExamStudentAccess
{
    public function handle($request, Closure $next)
    {
        $student=Auth::guard('student')->user();
        if (!$student||!$student->active) {
            Auth::guard('student')->logout();
            return $request->expectsJson()?response()->json(['message'=>'Please sign in again.'],401):redirect('/student/login');
        }
        if ($student->must_change_password&&!$request->is('student/password','student/logout')) {
            return $request->expectsJson()?response()->json(['message'=>'Change your temporary password.'],403):redirect('/student/password');
        }
        $response=$next($request);
        $response->headers->set('Cache-Control','private, no-store');
        return $response;
    }
}
