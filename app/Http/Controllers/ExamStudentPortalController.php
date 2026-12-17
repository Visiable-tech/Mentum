<?php

namespace App\Http\Controllers;

use App\Support\ExamStudentTests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ExamStudentPortalController extends Controller
{
    private function page(string $page,array $data=[])
    {
        return response()->view('exam.portal',['page'=>$page]+$data)
            ->header('Cache-Control','private, no-store');
    }

    public function login()
    {
        if (Auth::guard('student')->check()&&Auth::guard('student')->user()->active) {
            return redirect('/student/dashboard');
        }
        return $this->page('login');
    }

    public function authenticate(Request $r)
    {
        $d=$r->validate(['login'=>'required|string|max:60','password'=>'required|string|max:255']);
        $guard=Auth::guard('student');
        foreach (['registration_no','mobile'] as $field) {
            if ($guard->attempt([$field=>$d['login'],'password'=>$d['password'],'active'=>true])) {
                $r->session()->regenerate();
                return redirect($guard->user()->must_change_password?'/student/password':'/student/dashboard');
            }
        }
        return back()->withErrors(['login'=>'Invalid registration number, mobile or password.'])->onlyInput('login');
    }

    public function dashboard()
    {
        $student=Auth::guard('student')->user();
        $tests=ExamStudentTests::listing((int)$student->id);
        $class=DB::table('exam_classes')->where('id',$student->class_id)->value('name');
        $session=DB::table('exam_academic_sessions')->where('id',$student->academic_session_id)->value('name');
        $available=$tests->whereIn('state',['available','in_progress'])->values();
        $upcoming=$tests->where('state','upcoming')->sortBy('opens_at')->values();
        return $this->page('dashboard',[
            'student'=>$student,'className'=>$class,'sessionName'=>$session,
            'tests'=>$tests,'available'=>$available,'upcoming'=>$upcoming,
        ]);
    }

    public function profile()
    {
        $student=Auth::guard('student')->user();
        return $this->page('profile',[
            'student'=>$student,
            'className'=>DB::table('exam_classes')->where('id',$student->class_id)->value('name'),
            'sessionName'=>DB::table('exam_academic_sessions')->where('id',$student->academic_session_id)->value('name'),
        ]);
    }

    public function password(){return $this->page('password');}

    public function changePassword(Request $r)
    {
        $d=$r->validate(['current_password'=>'required|string','password'=>'required|string|min:12|max:72|confirmed|different:current_password']);
        $s=Auth::guard('student')->user();
        if(!Hash::check($d['current_password'],$s->password))return back()->withErrors(['current_password'=>'Incorrect current password.']);
        $s->update(['password'=>$d['password'],'must_change_password'=>false]);
        $r->session()->regenerate();
        return redirect('/student/dashboard')->with('success','Password updated.');
    }

    public function logout(Request $r)
    {
        Auth::guard('student')->logout();
        $r->session()->regenerate();
        $r->session()->regenerateToken();
        return redirect('/student/login');
    }
}
