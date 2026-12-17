@extends('exam.student-layout')
@section('title','Test Instructions')
@section('content')
<div class="stack" style="max-width:900px;margin:auto">
    <a href="{{ url('/student/tests') }}" class="small">← My examinations</a>
    <div class="card stack">
        <div class="row between"><h1>{{ $a->name }}</h1><span class="status {{ $a->state }}">{{ $a->state==='available'?'Ready to start':ucfirst($a->state) }}</span></div>
        <div class="grid four">@foreach(['Duration'=>$a->duration.' min','Questions'=>$count,'Maximum marks'=>number_format((float)$maximum,2),'Sections'=>$sections->count()] as $label=>$val)<div class="instruction-note"><div class="small muted">{{ $label }}</div><strong>{{ $val }}</strong></div>@endforeach</div>
        <div class="instruction-note"><strong>Examination window</strong><div class="small">Starts: {{ \Illuminate\Support\Carbon::parse($a->opens_at)->format('d M Y, h:i A') }} · Last entry: {{ \Illuminate\Support\Carbon::parse($a->last_entry_at)->format('d M Y, h:i A') }} · Closes: {{ \Illuminate\Support\Carbon::parse($a->closes_at)->format('d M Y, h:i A') }}</div><span class="small muted">{{ config('app.timezone') }}</span></div>
        <h2>Test instructions</h2>
        @if(trim(strip_tags($a->instructions??''))!=='')<div class="instructions">{!! $a->instructions !!}</div>@endif
        <ol class="instructions">
            <li>The countdown starts when you enter the test. It continues during disconnection and stops at the earlier of your allowed duration or the scheduled closing time.</li>
            <li>Use the section tabs and question navigator to move between questions. Answered questions marked for review are included in evaluation.</li>
            <li>Responses save automatically on a working connection. Check the save status before submitting; responses that do not reach the server by the deadline cannot be counted.</li>
            <li>Submit once finished. You cannot change answers after submission. Results appear only after your centre publishes them.</li>
        </ol>
        @if($a->state==='available')
        <form action="{{ url('/student/tests/'.$a->id.'/start') }}" method="post" class="stack">@csrf
            <label class="row" style="align-items:flex-start"><input type="checkbox" name="acknowledged" value="1" required style="margin-top:5px"> I have read the instructions and am ready to start.</label>
            <button type="submit" class="btn blue">Start examination</button>
        </form>
        @else<div class="alert warning">{{ $a->state==='upcoming'?'This examination has not opened yet.':'The entry window has closed.' }}</div>@endif
    </div>
</div>
@endsection
