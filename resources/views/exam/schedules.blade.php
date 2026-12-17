@extends('admin.layout')
@section('content')
<style>
.sc{max-width:1450px;margin:auto;color:#183450}.sc h1{font-size:30px;font-weight:750}.sc .panel{padding:22px;background:#fff;border:1px solid #e0e8ef;border-radius:15px}.sc .help{color:#65768a;font-size:13px}.sc label{font-size:13px;font-weight:650}.sc .table th{font-size:12px;color:#63778b;background:#f6f8fb;white-space:nowrap}.sc .table td{vertical-align:middle;padding:13px 10px}.sc .badge-state{padding:6px 10px;border-radius:20px;display:inline-block;background:#e7effb;color:#245785;font-size:12px;font-weight:700;white-space:nowrap}.sc .badge-state.live{background:#e4f5ea;color:#166534}.sc .badge-state.closed{background:#eef1f5;color:#64748b}
</style>
<div class="sc"><div class="d-flex justify-content-between flex-wrap gap-2 align-items-start mb-3"><div><a href="{{ url('/admin/examinations/tests') }}" class="small">All examinations</a><h1 class="mt-2 mb-1">Schedule &amp; assign tests</h1><p class="help mb-0">Select a published paper and decide who can attempt it and when.</p></div><a class="btn btn-outline-primary" href="{{ url('/admin/examinations/students') }}">Manage students</a></div>
    <div class="panel mb-4">
        @if($papers->isEmpty())
            <p>No published examination is available. <a href="{{ url('/admin/examinations/tests') }}">Publish a test first.</a></p>
        @else
        <form method="post" action="{{ url('/admin/examinations/schedules') }}">@csrf
            <h5 class="mb-3">New schedule</h5>
            <div class="row g-3">
                <div class="col-md-8"><label for="paper_id" class="form-label">Published examination</label><select name="paper_id" id="paper_id" class="form-select" required><option value="">Select examination</option>@foreach($papers as $p)<option value="{{ $p->id }}" @selected(old('paper_id',$paperId)==$p->id)>{{ $p->name }} · {{ $p->duration }} min</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label">Examination class</label><div class="form-control bg-light" id="paper-class">Select a paper</div></div>
                @foreach(['opens_at'=>'Start time','last_entry_at'=>'Last entry time','closes_at'=>'Closing time'] as $k=>$v)<div class="col-md-4"><label for="{{ $k }}" class="form-label">{{ $v }}</label><input id="{{ $k }}" type="datetime-local" name="{{ $k }}" value="{{ old($k) }}" class="form-control" required></div>@endforeach
                <div class="col-12 help">All times are interpreted in {{ config('app.timezone') }}. Students must start by the last entry time; the closing time is the absolute deadline.</div>
                <div class="col-md-4"><label class="form-label" for="scope">Assign by</label><select name="scope" id="scope" class="form-select"><option value="class" @selected(old('scope')==='class')>Entire class</option><option value="group" @selected(old('scope')==='group')>Student group</option><option value="student" @selected(old('scope')==='student')>Individual student</option></select></div>
                <div class="col-md-8"><label class="form-label" for="target">Target</label><select name="target" id="target" class="form-select" required></select><div class="help mt-1">Only active students who belong to the examination class are assigned.</div></div>
            </div>
            <div class="mt-3 d-flex align-items-center gap-3 flex-wrap"><button class="btn btn-primary" id="schedule-submit">Create schedule &amp; assign</button><span class="help">Students sign in to the student portal to see their assigned examinations.</span></div>
        </form>
        @endif
    </div>
    <div class="panel p-0 overflow-hidden"><div class="p-3 d-flex align-items-center justify-content-between flex-wrap gap-2"><h5 class="mb-0">Scheduled examinations</h5>@if($paperId)<a class="btn btn-sm btn-outline-secondary" href="{{ url('/admin/examinations/schedules') }}">Show all schedules</a>@endif</div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Examination</th><th>Start / Last entry</th><th>Closing time</th><th>Assigned</th><th>Submitted</th><th>Status</th></tr></thead><tbody>
    @forelse($rows as $r)
        @php $closed=now()->gte(\Illuminate\Support\Carbon::parse($r->closes_at));$upcoming=now()->lt(\Illuminate\Support\Carbon::parse($r->opens_at)); @endphp
        <tr><td><strong>{{ $r->name }}</strong><div class="help">Class {{ $r->class_name }}</div></td><td>{{ \Illuminate\Support\Carbon::parse($r->opens_at)->format('d M Y, h:i A') }}<div class="help">Last entry {{ \Illuminate\Support\Carbon::parse($r->last_entry_at)->format('d M, h:i A') }}</div></td><td>{{ \Illuminate\Support\Carbon::parse($r->closes_at)->format('d M Y, h:i A') }}</td><td>{{ $r->assigned_count }}</td><td>{{ $r->submitted_count }}</td><td><span class="badge-state {{ $closed?'closed':($upcoming?'':'live') }}">{{ $closed?'Closed':($upcoming?'Upcoming':'In window') }}</span></td></tr>
    @empty<tr><td colspan="6" class="text-center text-muted py-4">No schedules created yet.</td></tr>@endforelse</tbody></table></div>
    @if($rows->hasPages())<div class="p-3">{{ $rows->links('pagination::bootstrap-5') }}</div>@endif
    </div>
</div>
@if($papers->isNotEmpty())
<script>
(()=>{
    const papers={{ \Illuminate\Support\Js::from($papers) }},classes={{ \Illuminate\Support\Js::from($classes) }},groups={{ \Illuminate\Support\Js::from($groups) }},students={{ \Illuminate\Support\Js::from($students) }};
    const paper=document.getElementById('paper_id'),scope=document.getElementById('scope'),target=document.getElementById('target'),button=document.getElementById('schedule-submit');
    const oldTarget={{ \Illuminate\Support\Js::from(old('target')) }};
    function fill(initial=false){
        const p=papers.find(x=>String(x.id)===paper.value),classInfo=classes.find(x=>p&&String(x.id)===String(p.class_id));
        document.getElementById('paper-class').textContent=classInfo?.name||'Select a paper';
        const opts=!p?[]:scope.value==='class'?classes.filter(c=>String(c.id)===String(p.class_id)):scope.value==='group'?groups:students.filter(s=>String(s.class_id)===String(p.class_id));
        target.replaceChildren(new Option('Select target',''),...opts.map(x=>new Option(x.name+(x.registration_no?' · '+x.registration_no:''),x.id)));
        if(initial&&oldTarget)target.value=String(oldTarget);
        else if(scope.value==='class'&&opts.length===1)target.value=String(opts[0].id);
        button.disabled=!opts.length;target.disabled=!p;
    }
    paper.onchange=()=>fill();scope.onchange=()=>fill();fill(true);
})();
</script>
@endif
@endsection
