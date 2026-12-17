<!doctype html>
<html lang="en"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive"><title>{{ $t->paper_name }} | Mentum Examination</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/mentum-student.css') }}?v=12L1">
    <link rel="stylesheet" href="{{ asset('css/mentum-cbt.css') }}?v=12L1">
    <script defer src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js"></script>
</head>
<body class="cbt">
<header class="cbt-top">
    <div class="brand"><img src="{{ asset('images/mentum-admin-logo.png') }}" alt="Mentum"></div>
    <div class="cbt-test-title"><strong>{{ $t->paper_name }}</strong><span class="small muted">Online examination</span></div>
    @if($t->status==='in_progress')
        <div class="cbt-badge" id="connection">Connecting</div>
        <div class="cbt-clock" id="clock"><div><div class="small muted">Time remaining</div><div class="timer" id="timer">--:--:--</div></div></div>
        <button type="button" class="btn secondary sm" id="instructions-btn">Instructions</button>
    @else<a href="{{ url('/student/dashboard') }}" class="btn secondary sm">Student dashboard</a>@endif
</header>
@if($t->status!=='in_progress')
    <div class="finished-page"><section class="card">
        <div class="finished-icon" aria-hidden="true">✓</div><h1>Examination submitted</h1>
        <p class="muted">Your attempt is closed. Answers received by the server before the deadline have been recorded. Your result will appear after publication.</p>
        @if(request()->boolean('unsaved'))<div class="alert warning">Some recent responses could not be confirmed as saved before time expired.</div>@endif
        <div class="row" style="justify-content:center"><a href="{{ url('/student/tests') }}" class="btn secondary">My examinations</a><a href="{{ url('/student/results') }}" class="btn blue">My results</a></div>
    </section></div>
    <script>try{sessionStorage.removeItem(@json('mentum-cbt-v12l-'.$t->id.'-'.auth('student')->id()));}catch(e){}</script>
@elseif(empty($items))
    <div class="finished-page"><section class="card"><h1>Questions unavailable</h1><p>Please contact your Mentum centre.</p><a class="btn secondary" href="{{ url('/student/tests') }}">My examinations</a></section></div>
@else
    <main class="cbt-shell">
        <section class="cbt-main" aria-label="Examination questions">
            <nav id="sections" class="cbt-tabs" aria-label="Examination sections"></nav>
            <article class="question-card">
                <div class="question-head"><div><h2 id="number">Question</h2><div id="question-type" class="question-type"></div></div><div class="marks"><span class="positive" id="positive"></span><span class="negative" id="negative"></span></div></div>
                <div class="question-body"><div id="question" class="question-content"></div><span class="options-label" id="options-label">Select your answer</span><div id="options"></div><div id="answer-message" class="answer-message" role="alert"></div></div>
                <div class="cbt-actions">
                    <div class="left"><button class="btn secondary" type="button" id="previous">← Previous</button><button class="btn secondary" type="button" id="clear">Clear response</button></div>
                    <div class="right"><button class="btn ghost" type="button" id="review">Mark for review &amp; next</button><button class="btn blue" type="button" id="next">Save &amp; next →</button></div>
                </div>
            </article>
            <div class="save-status" id="sync" role="status" aria-live="polite">Loading saved responses…</div>
            <p class="cbt-footer-note">Responses are saved automatically. The timer continues if you go offline.</p>
        </section>
        <aside class="cbt-aside">
            <section class="card stack">
                <div class="candidate"><div class="avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth('student')->user()->name,0,1)) }}</div><div><strong>{{ auth('student')->user()->name }}</strong><div class="small muted">{{ auth('student')->user()->registration_no }}</div></div></div>
                <div><div class="row between small"><strong id="answered-count">0 answered</strong><span class="muted" id="progress-percent">0%</span></div><div class="progress" role="progressbar" aria-label="Questions answered" aria-valuemin="0" aria-valuemax="100" id="progress"><span id="progress-bar"></span></div></div>
                <div class="row between"><button class="btn secondary sm" type="button" id="fullscreen">Full screen</button><button class="btn secondary sm" type="button" id="status-btn">Test status</button></div>
            </section>
            <section class="card">
                <div class="navigator-head"><h3>Question navigator</h3><span class="small muted" id="palette-section"></span></div>
                <div class="legend"><span><i class="answered"></i>Answered</span><span><i class="visited"></i>Not answered</span><span><i></i>Not visited</span><span><i class="review"></i>For review</span><span><i class="reviewed"></i>Answered + review</span></div>
                <div class="palette-grid" id="palette"></div><p class="small muted" style="margin-top:13px">Answered questions marked for review count toward your result.</p>
            </section>
            <section class="card stack"><button type="button" class="btn wide blue" id="submit">Submit examination</button><span class="small muted">Submission is final. You can review your responses before confirming.</span></section>
        </aside>
    </main>
    <dialog id="instructions-dialog" class="cbt-dialog">
        <div class="dialog-head row between"><h2>Examination instructions</h2><button type="button" class="btn secondary sm" data-close="instructions-dialog">Close</button></div>
        <div class="dialog-body instructions">{!! $instructions !!}<p>Use subject tabs to navigate. Save answers before the timer expires. Marking an answered question for review does not exclude it from evaluation.</p><p>Time continues while this window is open.</p></div>
    </dialog>
    <dialog id="submit-dialog" class="cbt-dialog">
        <div class="dialog-head row between"><h2 id="dialog-title">Review your test</h2><button type="button" class="btn secondary sm" data-close="submit-dialog">Close</button></div>
        <div class="dialog-body">
            <div class="grid two"><div class="summary-stat"><span class="small muted">Answered</span><strong id="summary-answered">0</strong></div><div class="summary-stat"><span class="small muted">Unanswered</span><strong id="summary-unanswered">0</strong></div><div class="summary-stat"><span class="small muted">Marked for review</span><strong id="summary-review">0</strong></div><div class="summary-stat"><span class="small muted">Not visited</span><strong id="summary-unvisited">0</strong></div></div>
            <p class="small muted" id="dialog-note">You can close this window and continue the examination.</p>
        </div>
        <div class="dialog-foot"><button type="button" class="btn secondary" data-close="submit-dialog">Return to test</button><button type="button" class="btn blue" id="confirm-submit">Confirm submission</button></div>
    </dialog>
    <script>
    window.MentumCBT={
        questions:{{ \Illuminate\Support\Js::from($items) }},
        saved:{{ \Illuminate\Support\Js::from($saved) }},
        endpoint:{{ \Illuminate\Support\Js::from(url('/student/tests/attempt/'.$t->id)) }},
        csrf:{{ \Illuminate\Support\Js::from(csrf_token()) }},
        storageKey:{{ \Illuminate\Support\Js::from('mentum-cbt-v12l-'.$t->id.'-'.auth('student')->id()) }},
        remaining:{{ (int)$remaining }}
    };
    </script>
    <script src="{{ asset('js/mentum-cbt.js') }}?v=12L1"></script>
@endif
</body></html>
