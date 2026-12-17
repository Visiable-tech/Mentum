@extends('exam.student-layout',['standalone'=>$page==='login'||($page==='password'&&auth('student')->user()?->must_change_password)])
@section('title', ['login'=>'Student Login','dashboard'=>'Dashboard','profile'=>'My Profile','password'=>'Change Password'][$page]??'Student Portal')
@section('content')
@if($page==='login')
    <div class="login-shell">
        <section class="login-info">
            <div class="accent"></div><h1>Prepare with confidence.</h1><p>Access your Mentum examinations, practice tests and performance reports in one place.</p>
            <div class="feature"><div>✓ Subject-wise online examinations</div><div>✓ Timed tests with saved responses</div><div>✓ Published scorecards and solutions</div></div>
        </section>
        <section class="login-form">
            <h2>Student login</h2><p class="muted small">Sign in using the credentials provided by Mentum.</p>
            <form method="post" action="{{ url('/student/login') }}">
                @csrf
                @include('exam.student-alerts')
                <div><label class="label" for="student-login">Registration number or mobile</label><input class="field" id="student-login" name="login" value="{{ old('login') }}" required autocomplete="username" maxlength="60" placeholder="Enter registration number or mobile"></div>
                <div><label class="label" for="student-password">Password</label><div class="input-wrap"><input class="field" id="student-password" name="password" type="password" required autocomplete="current-password" placeholder="Enter password" maxlength="255"><button type="button" id="show-password" aria-controls="student-password" aria-pressed="false">Show</button></div></div>
                <button type="submit" class="btn wide blue">Sign in</button>
                <p class="small muted">Forgot your password? Contact your Mentum centre to reset it.</p>
            </form>
        </section>
    </div>
    <script>(()=>{const b=document.getElementById('show-password'),p=document.getElementById('student-password');b.onclick=()=>{p.type=p.type==='password'?'text':'password';b.textContent=p.type==='text'?'Hide':'Show';b.setAttribute('aria-pressed',p.type==='text');};})();</script>
@elseif($page==='password')
    <div class="card stack" style="max-width:500px;width:100%">
        <h1>Change password</h1>
        @if(auth('student')->user()->must_change_password)
        <div class="alert warning">For your security, change the temporary password before entering the student portal.</div>
        @include('exam.student-alerts')
        @else<p class="muted">Use a new password with at least 12 characters.</p>@endif
        <form method="post" action="{{ url('/student/password') }}" class="stack">@csrf
            @foreach(['current_password'=>'Current password','password'=>'New password','password_confirmation'=>'Confirm new password'] as $key=>$label)
                <div><label class="label" for="{{ $key }}">{{ $label }}</label><input class="field" id="{{ $key }}" name="{{ $key }}" type="password" required autocomplete="{{ $key==='current_password'?'current-password':'new-password' }}" @if($key!=='current_password') minlength="12" maxlength="72" @endif></div>
            @endforeach
            <button class="btn blue" type="submit">Save password</button>
        </form>
    </div>
@elseif($page==='dashboard')
    <div class="stack">
        <section class="welcome"><div><div class="welcome-label">MY STUDENT DASHBOARD</div><h1>Welcome, {{ $student->name }}</h1><p>Check your next examination and continue your preparation.</p></div><div class="details"><strong>Class {{ $className??'—' }}</strong><div>{{ $sessionName??'Academic session' }}</div><div>Reg. {{ $student->registration_no }}</div></div></section>
        <div class="grid four">
            @foreach([['Assigned tests',$tests->count(),'▤',''],['Ready / in progress',$available->count(),'▶','green'],['Upcoming',$upcoming->count(),'◷','orange'],['Published results',$tests->where('result_ready',true)->count(),'▥','purple']] as [$label,$number,$symbol,$color])
                <div class="card stat"><div class="row between"><span class="muted small">{{ $label }}</span><span class="stat-icon {{ $color }}" aria-hidden="true">{{ $symbol }}</span></div><div class="metric">{{ $number }}</div></div>
            @endforeach
        </div>
        <section class="stack"><div class="row between"><h2>Ready to attempt</h2><a href="{{ url('/student/tests') }}" class="small">View all examinations →</a></div>
            @if($available->isEmpty())<div class="empty">No examinations are available to attempt right now. Check your upcoming tests below.</div>@else<div class="grid two">@foreach($available->take(4) as $test)@include('exam.student-test-card',['test'=>$test])@endforeach</div>@endif
        </section>
        <section class="stack"><div class="row between"><h2>Upcoming examinations</h2><a href="{{ url('/student/tests') }}" class="small">View schedule →</a></div>
            @if($upcoming->isEmpty())<div class="empty">No upcoming examinations have been assigned.</div>@else<div class="grid two">@foreach($upcoming->take(4) as $test)@include('exam.student-test-card',['test'=>$test])@endforeach</div>@endif
        </section>
        <section class="card"><div class="row between"><div><h2>Your performance</h2><p class="muted small">View marks and solutions once your examination results are published.</p></div><a href="{{ url('/student/results') }}" class="btn secondary">My scorecards</a></div></section>
    </div>
@else
    <section class="card stack">
        <div class="row between"><div><h1>My profile</h1><p class="muted">Your student account details.</p></div><a class="btn secondary" href="{{ url('/student/password') }}">Change password</a></div>
        <dl class="profile-grid">
            @foreach(['Name'=>$student->name,'Registration number'=>$student->registration_no,'Class'=>$className,'Academic session'=>$sessionName,'Mobile'=>$student->mobile,'Email'=>$student->email] as $label=>$value)<div><dt>{{ $label }}</dt><dd>{{ $value?:'—' }}</dd></div>@endforeach
        </dl>
        <p class="small muted">Contact your centre if any account details need to be corrected.</p>
    </section>
@endif
@endsection
