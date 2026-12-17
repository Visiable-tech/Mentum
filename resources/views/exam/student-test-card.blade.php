@php $labels=['available'=>'Ready to start','in_progress'=>'In progress','upcoming'=>'Upcoming','completed'=>'Completed','closed'=>'Closed']; @endphp
<article class="card test-card">
    <div class="row between"><span class="status {{ $test->state }}">{{ $labels[$test->state]??'Closed' }}</span><span class="small muted">{{ $test->duration }} min</span></div>
    <h3>{{ $test->name }}</h3>
    <div class="test-meta"><span>{{ $test->question_count }} questions</span><span>Opens {{ \Illuminate\Support\Carbon::parse($test->opens_at)->format('d M, h:i A') }}</span></div>
    <div class="test-footer"><div class="small muted">
        @if($test->state==='in_progress')Ends {{ \Illuminate\Support\Carbon::parse($test->expires_at)->format('d M, h:i A') }}
        @elseif($test->state==='available')Enter by {{ \Illuminate\Support\Carbon::parse($test->last_entry_at)->format('d M, h:i A') }}
        @elseif($test->state==='upcoming')Starts {{ \Illuminate\Support\Carbon::parse($test->opens_at)->format('d M, h:i A') }}
        @elseif($test->state==='completed'){{ $test->result_ready?'Result published':'Awaiting result' }}
        @else Entry window closed @endif
    </div>
    @if($test->state==='available')
        <a class="btn blue sm" href="{{ url('/student/tests/'.$test->id.'/instructions') }}">Start test</a>
    @elseif($test->state==='in_progress')
        <a class="btn blue sm" href="{{ url('/student/tests/attempt/'.$test->attempt_id) }}">Resume test</a>
    @elseif($test->state==='completed'&&$test->result_ready)
        <a class="btn secondary sm" href="{{ url('/student/results/'.$test->attempt_id) }}">Scorecard</a>
    @elseif($test->state==='completed')
        <a class="btn secondary sm" href="{{ url('/student/tests/attempt/'.$test->attempt_id) }}">View status</a>
    @else
        <span class="small muted">{{ $test->state==='upcoming'?'Not open yet':'Not available' }}</span>
    @endif
    </div>
</article>
