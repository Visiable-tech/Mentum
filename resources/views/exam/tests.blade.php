@extends('admin.layout')
@section('content')
<style>
.exam-admin{max-width:1550px;margin:auto;color:#183450}.exam-admin h1{font-size:clamp(26px,3vw,34px);font-weight:750;letter-spacing:-.035em}.exam-admin .sub{font-size:14px;color:#66788b}.exam-admin .tile,.exam-admin .panel{background:white;border:1px solid #e0e8ef;border-radius:15px;padding:18px;box-shadow:0 3px 12px #16345006}.exam-admin .metric{font-size:30px;font-weight:750;line-height:1.15}.exam-admin .metric-label{font-size:13px;color:#66788b;margin-bottom:8px}.exam-admin .tile-icon{width:40px;height:40px;border-radius:12px;background:#edf4ff;color:#245785;display:grid;place-items:center;font-size:21px;font-weight:bold}.exam-admin .table{margin:0}.exam-admin .table th{font-size:12px;font-weight:700;color:#63778b;background:#f6f8fb;white-space:nowrap;padding:13px 12px}.exam-admin .table td{padding:15px 12px;vertical-align:middle}.exam-admin .paper-name{font-size:15px;font-weight:700;color:#183450}.exam-admin .chip{display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:30px;font-size:12px;font-weight:650;white-space:nowrap}.exam-admin .chip::before{content:'';width:7px;height:7px;background:currentColor;border-radius:50%}.exam-admin .published{background:#e4f5ea;color:#166534}.exam-admin .draft{background:#fff2d9;color:#885b09}.exam-admin .actions{display:flex;gap:6px;flex-wrap:wrap}.exam-admin .empty{padding:45px;text-align:center;color:#64748b}.exam-admin .small-link{font-size:12px;color:#245785}.exam-admin .panel-footer{border-top:1px solid #e0e8ef;display:flex;justify-content:space-between;align-items:center;padding:13px 18px;gap:10px;flex-wrap:wrap}.exam-admin .pagination{margin-bottom:0}.exam-admin .panel-footer:empty{display:none}
</style>
<div class="exam-admin">
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div><div class="sub">Examination management</div><h1 class="mt-1 mb-1">All Examinations</h1><p class="sub mb-0">Build, publish and assign tests to your students.</p></div>
        <div class="d-flex flex-wrap gap-2"><a href="{{ url('/student/login') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary">Student portal ↗</a><a href="{{ route('exam.import.index',['create_test'=>1]) }}" class="btn btn-outline-primary">Import PDF / Excel</a><a href="{{ url('/admin/examinations/tests/create') }}" class="btn btn-primary">+ Create test</a></div>
    </div>
    <div class="row g-3 mb-4">
        @foreach([['Total tests',$counts->sum(),'≡'],['Published',$counts->get('published',0),'✓'],['Drafts',$counts->get('draft',0),'✎'],['Schedules',$totalSchedules,'◷']] as [$label,$value,$symbol])
            <div class="col-6 col-xl-3"><div class="tile d-flex justify-content-between align-items-center gap-2"><div><div class="metric-label">{{ $label }}</div><div class="metric">{{ number_format($value) }}</div></div><span class="tile-icon" aria-hidden="true">{{ $symbol }}</span></div></div>
        @endforeach
    </div>
    <div class="panel p-0 overflow-hidden">
        <div class="p-3">
            <form method="get" class="row g-2 align-items-end">
                <div class="col-lg-5"><label class="form-label small fw-semibold" for="exam-search">Search examination</label><input class="form-control" id="exam-search" name="q" value="{{ request('q') }}" placeholder="Examination name"></div>
                <div class="col-sm-4 col-lg-3"><label class="form-label small fw-semibold" for="class_id">Class</label><select class="form-select" id="class_id" name="class_id"><option value="">All classes</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(request('class_id')==$class->id)>{{ $class->name }}</option>@endforeach</select></div>
                <div class="col-sm-4 col-lg-2"><label class="form-label small fw-semibold" for="status">Status</label><select class="form-select" name="status" id="status"><option value="">All statuses</option><option value="published" @selected(request('status')==='published')>Published</option><option value="draft" @selected(request('status')==='draft')>Draft</option></select></div>
                <div class="col-sm-4 col-lg-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Filter</button><a class="btn btn-outline-secondary" href="{{ url('/admin/examinations/tests') }}">Reset</a></div>
            </form>
        </div>
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>#</th><th>Examination</th><th>Questions / marks</th><th>Duration</th><th>Status</th><th>Schedules</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($rows as $p)
                    <tr><td class="text-muted">{{ $rows->firstItem()+$loop->index }}</td><td><div class="paper-name">{{ $p->name }}</div><div class="sub">{{ $p->class_name }} · {{ $p->type_name }}</div></td>
                        <td><strong>{{ $p->questions_count }}</strong><div class="sub">{{ number_format((float)$p->maximum_marks,2) }} marks</div></td>
                        <td>{{ $p->duration }} min</td><td><span class="chip {{ $p->status==='published'?'published':'draft' }}">{{ ucfirst($p->status) }}</span></td>
                        <td><strong>{{ $p->schedule_count }}</strong>@if($p->schedule_count)<div><a class="small-link" href="{{ url('/admin/examinations/schedules') }}?paper_id={{ $p->id }}">View schedules</a></div>@endif</td>
                        <td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="{{ url('/admin/examinations/tests/'.$p->id.'/preview') }}">Preview</a>
                            @if($p->status==='draft')<a class="btn btn-sm btn-primary" href="{{ url('/admin/examinations/tests/'.$p->id.'/edit') }}">Edit</a>
                            @elseif($p->status==='published')<a class="btn btn-sm btn-primary" href="{{ url('/admin/examinations/schedules') }}?paper_id={{ $p->id }}">Schedule / assign</a>@endif
                        </div></td></tr>
                @empty
                    <tr><td colspan="7"><div class="empty"><strong>No examinations match your filters.</strong><div class="mt-2"><a href="{{ url('/admin/examinations/tests/create') }}">Create an examination</a></div></div></td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="panel-footer"><span class="sub">Showing {{ $rows->firstItem()??0 }}–{{ $rows->lastItem()??0 }} of {{ $rows->total() }} examinations</span>@if($rows->hasPages()){{ $rows->links('pagination::bootstrap-5') }}@endif</div>
    </div>
    <div class="row g-3 mt-1"><div class="col-md-6"><div class="tile"><h6>Student management</h6><p class="sub">Create student accounts, set passwords and organize students into groups.</p><a href="{{ url('/admin/examinations/students') }}" class="btn btn-outline-primary btn-sm">Manage students</a></div></div><div class="col-md-6"><div class="tile"><h6>Examination results</h6><p class="sub">Review submitted attempts, evaluate descriptive answers and publish results.</p><a href="{{ url('/admin/examinations/results') }}" class="btn btn-outline-primary btn-sm">Manage results</a></div></div></div>
</div>
@endsection
