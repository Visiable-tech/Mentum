@extends('exam.student-layout')
@section('title','My Results')
@section('content')
<div class="stack">
    <div><h1>My results</h1><p class="muted">View your published scores, performance and question-wise solutions.</p></div>
    @if($rows->isEmpty())
        <div class="empty">No examination results have been published for your account yet. Your scorecards will appear here after your centre releases the results.</div>
    @else
        <div class="grid two">
            @foreach($rows as $r)
                <article class="card stack">
                    <div class="row between"><span class="status completed">Published</span><span class="small muted">{{ \Illuminate\Support\Carbon::parse($r->results_published_at)->format('d M Y') }}</span></div>
                    <h3>{{ $r->paper }}</h3>
                    <div class="row between"><div><strong style="font-size:31px">{{ $r->score }}</strong><span class="muted"> / {{ $r->maximum }} marks</span></div><div class="small muted">{{ (float)$r->maximum>0?number_format(100*(float)$r->score/(float)$r->maximum,2).'%':'—' }}</div></div>
                    <a href="{{ url('/student/results/'.$r->id) }}" class="btn secondary">View scorecard &amp; solutions</a>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
