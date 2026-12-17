<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <title>@yield('title','Student Portal') | Mentum</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/mentum-student.css') }}?v=12L1">
</head>
<body>
<header class="sitebar row between">
    <a class="brand" href="{{ url(auth('student')->check()?'/student/dashboard':'/student/login') }}"><img src="{{ asset('images/mentum-admin-logo.png') }}" alt="Mentum"><span class="brand-label">Student Portal</span></a>
    @if(auth('student')->check())
        <div class="row"><span class="small muted">{{ auth('student')->user()->name }}</span><form method="post" action="{{ url('/student/logout') }}">@csrf<button class="btn secondary sm" type="submit">Sign out</button></form></div>
    @else
        <a href="{{ url('/') }}" class="btn secondary sm">Back to website</a>
    @endif
</header>
@if(auth('student')->check() && !($standalone ?? false))
    <div class="portal-shell">
        <nav class="portal-nav" aria-label="Student navigation">
            <div class="nav-heading">Learning</div>
            @foreach([['student/dashboard','Dashboard','⌂'],['student/tests','My examinations','▤'],['student/results','My results','▥'],['student/profile','My profile','◉'],['student/password','Change password','⚿']] as [$path,$name,$symbol])
                <a href="{{ url('/'.$path) }}" @class(['current'=>request()->is($path,$path.'/*')]) @if(request()->is($path,$path.'/*')) aria-current="page" @endif><span class="nav-symbol" aria-hidden="true">{{ $symbol }}</span>{{ $name }}</a>
            @endforeach
        </nav>
        <main class="portal-main">
            @include('exam.student-alerts')
            @yield('content')
        </main>
    </div>
@else
    <main class="login-page">@yield('content')</main>
@endif
</body>
</html>
