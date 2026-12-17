@extends('admin.layout')
@section('content')
<link rel="stylesheet" href="{{ asset('css/mentum-results.css') }}?v=12M">
<div class="mr">
    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
        <div><div class="muted mb-1">Examination management</div><h1>Examination Results</h1><p class="muted mt-2 mb-0">Prepare scores, review evaluations and release student scorecards by schedule.</p></div>
        <div class="d-flex gap-2 flex-wrap"><a class="btn btn-outline-secondary" href="{{ url('/admin/examinations/schedules') }}">Exam schedules</a><a class="btn btn-outline-primary" target="_blank" rel="noopener" href="{{ url('/student/results') }}">Student results ↗</a></div>
    </div>
    <div class="row g-3 mb-4">
        @foreach([['Submitted attempts',$metrics->submitted??0,'≡',''],['Not calculated',$metrics->uncalculated??0,'∑','amber'],['Pending evaluation',$metrics->pending??0,'✎','purple'],['Published results',$metrics->published??0,'✓','green']] as [$label,$value,$icon,$color])
        <div class="col-6 col-xl-3"><div class="metric"><div><div class="muted">{{ $label }}</div><div class="number">{{ number_format((int)$value) }}</div></div><div class="metric-symbol {{ $color }}" aria-hidden="true">{{ $icon }}</div></div></div>
        @endforeach
    </div>
    <div class="panel mb-4">
        <div class="panel-head">
            <div class="d-flex flex-wrap justify-content-between gap-2 align-items-center"><div><h2>Publish results</h2><p class="muted mb-0 mt-1">Publishing is available only after a schedule closes and all submitted attempts have been evaluated.</p></div><span class="muted">Server time: {{ now()->format('d M Y, h:i A') }} · {{ config('app.timezone') }}</span></div>
        </div>
        <div class="panel-body">
            <form method="get" action="{{ url('/admin/examinations/results') }}" class="row g-2 align-items-end filters mb-3">
                <div class="col-lg-9"><label for="schedule-filter">Filter by examination schedule</label><select id="schedule-filter" name="schedule_id" class="form-select"><option value="">All schedules</option>@foreach($scheduleOptions as $option)<option value="{{ $option->id }}" @selected(request('schedule_id')==$option->id)>{{ $option->name }} · #{{ $option->id }} · {{ \Illuminate\Support\Carbon::parse($option->closes_at)->format('d M Y, h:i A') }}</option>@endforeach</select></div>
                <div class="col-lg-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Apply</button><a href="{{ url('/admin/examinations/results') }}" class="btn btn-outline-secondary">Reset</a></div>
            </form>
            <div class="schedule-grid">
            @forelse($schedules as $s)
                @php
                    $st=$s->readiness;
                    $labels=['open'=>'In progress / open','upcoming'=>'Upcoming','ready'=>'Ready to publish','blocked'=>'Action required','published'=>'Published'];
                    $percent=(int)$s->submitted_count>0?min(100,round(100*(int)$s->ready_count/(int)$s->submitted_count)):0;
                    $checkLabels=['closed'=>'Schedule closed','submitted'=>'Submitted attempts exist','finalized'=>'All started attempts finalized','calculated'=>'Scores calculated','evaluated'=>'Manual evaluations complete'];
                @endphp
                <article class="release-card">
                    <div class="release-title"><div><h3>{{ $s->name }}</h3><div class="muted mt-1">Schedule #{{ $s->id }} · Class {{ $s->class_name??'—' }}</div></div><span class="chip {{ $st['state'] }}">{{ $labels[$st['state']] }}</span></div>
                    <div class="muted">Closes {{ \Illuminate\Support\Carbon::parse($s->closes_at)->format('d M Y, h:i A') }}@if($s->results_published_at)<div>Published {{ \Illuminate\Support\Carbon::parse($s->results_published_at)->format('d M Y, h:i A') }}</div>@endif</div>
                    <div class="mini-grid"><div class="mini"><span>Assigned</span><strong>{{ (int)$s->assigned_count }}</strong></div><div class="mini"><span>Submitted</span><strong>{{ (int)$s->submitted_count }}</strong></div><div class="mini"><span>Ready scores</span><strong>{{ (int)$s->ready_count }}</strong></div></div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center muted mb-2"><span>Evaluation progress</span><strong>{{ $percent }}%</strong></div>
                        <div class="meter" role="progressbar" aria-label="Submitted results fully evaluated" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $percent }}%"></span></div>
                        <div class="muted mt-2">{{ (int)$s->unfinished_count }} unfinished · {{ (int)$s->missing_count }} uncalculated · {{ (int)$s->pending_count }} pending evaluation · {{ max(0,(int)$s->assigned_count-(int)$s->attempted_count) }} not attempted</div>
                    </div>
                    <ul class="checklist">@foreach($checkLabels as $key=>$label)<li><span class="check-dot {{ $st['checks'][$key]?'done':'' }}" aria-label="{{ $st['checks'][$key]?'Complete':'Incomplete' }}">{{ $st['checks'][$key]?'✓':'!' }}</span>{{ $label }}</li>@endforeach</ul>
                    @if($st['state']==='published')
                        <div class="release-note success">Results are published and locked. Students can access their scorecards.</div>
                    @elseif($st['ready'])
                        <div class="release-note success">All publication requirements are complete.</div>
                    @else
                        <div class="release-note" role="status">{{ implode(' ',$st['messages']) }}</div>
                    @endif
                    <div class="release-actions">
                        <a class="btn btn-outline-secondary btn-sm" href="{{ url('/admin/examinations/results') }}?schedule_id={{ $s->id }}#student-results">Review students</a>
                        @if(!$s->results_published_at && $st['closed'] && ((int)$s->unfinished_count>0 || (int)$s->missing_count>0))
                            <form method="post" action="{{ url('/admin/examinations/results/prepare/'.$s->id) }}">@csrf<button type="submit" class="btn btn-outline-primary btn-sm">Prepare results</button></form>
                        @endif
                        @if(!$s->results_published_at)
                            @if($st['ready'])
                                <button type="button" class="btn btn-primary btn-sm js-publish" data-url="{{ url('/admin/examinations/results/publish/'.$s->id) }}" data-name="{{ $s->name }}" data-count="{{ (int)$s->ready_count }}">Publish results</button>
                            @else
                                <button type="button" class="btn btn-secondary btn-sm" disabled title="Complete the checklist above first">Publish results</button>
                            @endif
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty">No examination schedules found. <a href="{{ url('/admin/examinations/schedules') }}">Create a schedule.</a></div>
            @endforelse
            </div>
        </div>
        @if($schedules->hasPages())<div class="panel-footer"><span class="muted">Showing {{ $schedules->firstItem() }}–{{ $schedules->lastItem() }} of {{ $schedules->total() }} schedules</span>{{ $schedules->links('pagination::bootstrap-5') }}</div>@endif
    </div>
    <section class="panel" id="student-results">
        <div class="panel-head"><h2>Student results</h2><p class="muted mb-0 mt-1">Review calculated marks and complete descriptive evaluations.</p></div>
        <div class="panel-body">
            <form method="get" action="{{ url('/admin/examinations/results') }}#student-results" class="row g-2 filters align-items-end">
                <input type="hidden" name="schedule_id" value="{{ request('schedule_id') }}">
                <div class="col-lg-6"><label for="result-search">Search student or examination</label><input type="search" id="result-search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, registration number, examination"></div>
                <div class="col-lg-4"><label for="result-status">Result status</label><select class="form-select" name="status" id="result-status"><option value="">All statuses</option>@foreach(['uncalculated'=>'Not calculated','pending'=>'Pending evaluation','ready'=>'Evaluated / unpublished','published'=>'Published'] as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select></div>
                <div class="col-lg-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a class="btn btn-outline-secondary" href="{{ url('/admin/examinations/results') }}{{ request('schedule_id')?'?schedule_id='.request('schedule_id'):'' }}#student-results">Reset</a></div>
            </form>
        </div>
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>#</th><th>Student</th><th>Examination</th><th>Score</th><th>Result status</th><th>Submitted</th><th>Actions</th></tr></thead>
            <tbody>@forelse($rows as $r)
                @php
                    $state=$r->score===null?'uncalculated':($r->pending>0?'pending':($r->results_published_at?'published':'ready'));
                    $statusLabels=['uncalculated'=>'Not calculated','pending'=>'Manual evaluation','ready'=>'Evaluated','published'=>'Published'];
                @endphp
                <tr><td class="text-muted">{{ $rows->firstItem()+$loop->index }}</td><td><div class="name">{{ $r->name }}</div><div class="muted">{{ $r->registration_no }}</div></td>
                    <td>{{ $r->paper }}<div class="muted">Schedule #{{ $r->schedule_id }}</div></td>
                    <td>@if($r->score===null)<span class="muted">—</span>@else<span class="score">{{ $r->score }}</span><span class="muted"> / {{ $r->maximum }}</span>@endif</td>
                    <td><span class="chip {{ $state }}">{{ $statusLabels[$state] }}</span>@if((int)$r->pending>0)<div class="muted mt-1">{{ $r->pending }} answer(s) pending</div>@endif</td>
                    <td class="muted">{{ $r->submitted_at?\Illuminate\Support\Carbon::parse($r->submitted_at)->format('d M, h:i A'):'—' }}</td>
                    <td><div class="actions">
                        @if($r->score===null&&!$r->results_published_at)<form method="post" action="{{ url('/admin/examinations/results/'.$r->id.'/calculate') }}">@csrf<button class="btn btn-sm btn-outline-primary">Calculate</button></form>@endif
                        <a class="btn btn-sm {{ $state==='pending'?'btn-primary':'btn-outline-secondary' }}" href="{{ url('/admin/examinations/results/'.$r->id) }}">{{ $state==='pending'?'Evaluate':'Scorecard' }}</a>
                    </div></td>
                </tr>
            @empty<tr><td colspan="7" class="empty">No submitted results match these filters.</td></tr>@endforelse</tbody>
        </table></div>
        <div class="panel-footer"><span class="muted">Showing {{ $rows->firstItem()??0 }}–{{ $rows->lastItem()??0 }} of {{ $rows->total() }} results</span>@if($rows->hasPages()){{ $rows->links('pagination::bootstrap-5') }}@endif</div>
    </section>
    <dialog class="release-dialog" id="publish-dialog" aria-labelledby="publish-title">
        <div class="inner"><h2 id="publish-title">Publish results?</h2><p class="mt-3 mb-2"><strong id="publish-name"></strong></p><p class="mb-2"><strong id="publish-count"></strong> student scorecard(s) will become visible.</p><div class="release-note">This locks the published results. Check all marks before confirming. Students who did not attempt the examination will not receive a scorecard.</div></div>
        <div class="foot"><button class="btn btn-outline-secondary" type="button" id="publish-cancel">Cancel</button><form id="publish-form" method="post">@csrf<button type="submit" class="btn btn-primary">Confirm publication</button></form></div>
    </dialog>
</div>
<script>
(()=>{
    const modal=document.getElementById('publish-dialog'),form=document.getElementById('publish-form');
    document.querySelectorAll('.js-publish').forEach(button=>button.addEventListener('click',()=>{
        form.action=button.dataset.url;
        document.getElementById('publish-name').textContent=button.dataset.name;
        document.getElementById('publish-count').textContent=button.dataset.count;
        if(typeof modal.showModal==='function')modal.showModal();
        else if(confirm('Publish and lock '+button.dataset.count+' result(s) for '+button.dataset.name+'?'))form.submit();
    }));
    document.getElementById('publish-cancel').onclick=()=>modal.close();
    form.addEventListener('submit',()=>{form.querySelector('button[type="submit"]').disabled=true;});
})();
</script>
@endsection
