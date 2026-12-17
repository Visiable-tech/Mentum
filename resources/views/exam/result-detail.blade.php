<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow,noarchive">
    <title>Examination Scorecard | Mentum</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/mentum-student.css') }}?v=12L1">
    <link rel="stylesheet" href="{{ asset('css/mentum-scorecard.css') }}?v=12M">
    <script defer src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js"></script>
</head>
<body>
    @php
        $groups=collect($details)->groupBy('section');
        $stats=collect($details);
        $html=function($v)use($admin,$r){
            $v=\App\Support\ExamImportHtml::clean($v??'');
            return $admin?$v:str_replace('/admin/examinations/editor-image/','/student/results/'.$r->id.'/image/',$v);
        };
        $pending=(int)($r->pending??0);
        $scoreReady=$r->score!==null;
        $final=$r->results_published_at!==null;
        $stateLabels=['correct'=>'Correct','incorrect'=>'Incorrect','unattempted'=>'Not attempted','evaluated'=>'Evaluated','pending'=>'Pending evaluation'];
    @endphp
    <header class="sitebar row between">
        <a class="brand" href="{{ url($admin?'/admin/examinations/results':'/student/dashboard') }}"><img src="{{ asset('images/mentum-admin-logo.png') }}" alt="Mentum"><span class="brand-label">Examination Scorecard</span></a>
        <div class="row no-print"><a href="{{ url($admin?'/admin/examinations/results?schedule_id='.$r->schedule_id:'/student/results') }}" class="btn secondary sm">← Results</a><button type="button" onclick="window.print()" class="btn blue sm">Print / Save PDF</button></div>
    </header>
    <main class="scorecard-page">
        @include('exam.student-alerts')
        <section class="score-head">
            <div><span class="status {{ $final?'completed':($pending?'upcoming':'in_progress') }}">{{ $final?'Published':($pending?'Evaluation pending':'Unpublished scorecard') }}</span><h1 class="mt-2" style="margin-top:10px">{{ $r->paper }}</h1><p>{{ $r->name }} · {{ $r->registration_no }}</p><p class="small">Schedule #{{ $r->schedule_id }} @if($r->submitted_at) · Submitted {{ \Illuminate\Support\Carbon::parse($r->submitted_at)->format('d M Y, h:i A') }} @endif</p></div>
            <div><div class="score-value">{{ $scoreReady?$r->score:'—' }} <small>/ {{ $r->maximum??'—' }}</small></div><div class="score-value-label">{{ $pending?'Provisional marks':'Total marks' }}</div></div>
        </section>
        @if($pending>0)<div class="alert warning">{{ $pending }} descriptive answer(s) require manual evaluation. Marks are provisional.</div>@endif
        @if(!$final&&$admin)<div class="alert">This is an administrative scorecard. Students can view it only after results are published.</div>@endif
        <div class="grid four">
            @foreach([['Correct',$stats->where('status','correct')->count()],['Incorrect',$stats->where('status','incorrect')->count()],['Unattempted',$stats->where('status','unattempted')->count()],['Percentage',$scoreReady&&(float)$r->maximum>0?number_format(100*(float)$r->score/(float)$r->maximum,2).'%':'—']] as [$label,$number])
            <div class="card stat"><div class="small muted">{{ $label }}</div><div class="metric">{{ $number }}</div></div>
            @endforeach
        </div>
        @if($scoreReady&&$pending===0&&$total>0)
            <div class="card row between"><div><span class="small muted">{{ $final?'Rank':'Provisional rank' }}</span><h2>{{ $rank }} / {{ $total }}</h2></div><div><span class="small muted">{{ $final?'Percentile':'Provisional percentile' }}</span><h2>{{ number_format($percentile,2) }}</h2></div><p class="small muted">Among fully evaluated attempts in this schedule.</p></div>
        @endif
        <section class="card stack"><h2>Subject-wise performance</h2><div class="table-wrap"><table class="portal-table"><thead><tr><th>Section</th><th>Marks</th><th>Maximum</th><th>Correct</th><th>Incorrect</th><th>Unattempted</th><th>Pending</th></tr></thead><tbody>
            @forelse($groups as $name=>$g)<tr><td><strong>{{ $name }}</strong></td><td>{{ number_format($g->sum('marks'),2) }}</td><td>{{ number_format($g->sum('maximum'),2) }}</td><td>{{ $g->where('status','correct')->count() }}</td><td>{{ $g->where('status','incorrect')->count() }}</td><td>{{ $g->where('status','unattempted')->count() }}</td><td>{{ $g->where('status','pending')->count() }}</td></tr>@empty<tr><td colspan="7" class="muted">No calculated section results.</td></tr>@endforelse
        </tbody></table></div></section>
        <section class="stack"><div class="row between"><h2>Question review &amp; solutions</h2><span class="small muted">{{ count($details) }} questions</span></div>
        @foreach($details as $i=>$d)
            @php
                $item=$items->get($d['id']);
                $s=$item?json_decode($item->snapshot,true):null;
                $type=$d['type'];$status=$d['status'];$chosen=array_map('intval',(array)($d['answer']??[]));
                $evaluation=$evaluations->get($d['id']);
            @endphp
            @if(!$s) @continue @endif
            <article class="review-question">
                <div class="question-meta"><div><strong>Question {{ $i+1 }}</strong> <span class="small muted">· {{ $d['section'] }}</span></div><div class="row"><span class="question-state {{ $status }}">{{ $stateLabels[$status]??ucfirst($status) }}</span><strong>{{ $d['marks'] }} / {{ $d['maximum'] }}</strong></div></div>
                <div class="instructions">{!! $html($s['question']['description']??'') !!}</div>
                @foreach($s['options'] as $o)
                    @php $selected=in_array((int)$o['id'],$chosen,true);$correct=(bool)$o['correct']; @endphp
                    <div class="review-option {{ $correct?'correct':($selected?'wrong':'') }}"><span class="choice-letter">{{ chr(65+$loop->index) }}</span><div class="instructions">{!! $html($o['content']) !!}<div>@if($selected)<span class="answer-tag">Your answer</span>@endif @if($correct)<span class="answer-tag correct">Correct answer</span>@endif</div></div></div>
                @endforeach
                @if(in_array($type,['numeric','descriptive'],true))
                    <div><div class="small muted">Student answer</div><div class="response-text">{{ $d['answer']??'Not attempted' }}</div></div>
                @endif
                @if($type==='numeric')<p><strong>Correct answer:</strong> {{ $s['question']['numeric_answer'] }}</p>@endif
                <div class="solution instructions"><h3>Answer explanation</h3>@if(trim(strip_tags($s['question']['solution']??''))!==''||str_contains($s['question']['solution']??'','<img')){!! $html($s['question']['solution']) !!}@else<span class="small muted">No explanation added.</span>@endif</div>
                @if($type==='descriptive'&&$evaluation&&!empty($evaluation->feedback))<div class="response-text"><strong>Evaluator feedback</strong><div>{{ $evaluation->feedback }}</div></div>@endif
                @if($admin&&!$final&&$type==='descriptive'&&$status!=='unattempted')
                    <form method="post" action="{{ url('/admin/examinations/results/'.$r->id.'/evaluate/'.$d['id']) }}" class="evaluation stack no-print">@csrf
                        <h3>Manual evaluation</h3>
                        <div><label class="label" for="marks-{{ $d['id'] }}">Award marks (0–{{ $d['maximum'] }})</label><input id="marks-{{ $d['id'] }}" name="marks" type="number" step="0.01" min="0" max="{{ $d['maximum'] }}" required class="field" value="{{ $evaluation->marks??$d['marks'] }}"></div>
                        <div><label class="label" for="feedback-{{ $d['id'] }}">Feedback</label><textarea class="field" rows="3" maxlength="5000" name="feedback" id="feedback-{{ $d['id'] }}">{{ $evaluation->feedback??'' }}</textarea></div>
                        <button type="submit" class="btn blue sm" style="justify-self:start">Save evaluation</button>
                    </form>
                @endif
            </article>
        @endforeach</section>
    </main>
</body>
</html>
