@extends('exam.student-layout')
@section('title','My Examinations')
@section('content')
<div class="stack">
    <div class="row between"><div><h1>My examinations</h1><p class="muted">Assigned tests, entry windows and submitted attempts.</p></div><a href="{{ url('/student/dashboard') }}" class="btn secondary sm">Dashboard</a></div>
    @foreach(['available'=>'Ready to start','in_progress'=>'In progress','upcoming'=>'Upcoming examinations','completed'=>'Completed examinations','closed'=>'Closed examinations'] as $state=>$label)
        @php $group=$rows->where('state',$state); @endphp
        @if($group->isNotEmpty())<section class="stack"><h2>{{ $label }} <span class="muted small">({{ $group->count() }})</span></h2><div class="grid two">@foreach($group as $test)@include('exam.student-test-card',['test'=>$test])@endforeach</div></section>@endif
    @endforeach
    @if($rows->isEmpty())<div class="empty">No examinations have been assigned to your account. Contact your Mentum centre if you are expecting a test.</div>@endif
</div>
@endsection
