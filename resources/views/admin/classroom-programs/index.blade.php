@extends('admin.layout')
@section('content')
<div class="mc-admin">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1>Classroom Programmes</h1><p class="text-secondary mb-0">Manage the catalogue, programme pages, fees and admissions.</p></div>
        @can('courses.manage')<div>@can('leads.view')<a class="btn btn-outline-primary" href="{{ route('courses.registrations') }}">Registrations</a>@endcan <a class="btn btn-primary" href="{{ route('courses.create') }}">Add programme</a></div>@endcan
    </div>
    <div class="row g-3 mb-4">@foreach(['Total programmes'=>$total,'Published'=>$published,'Draft / archived'=>$total-$published] as $label=>$n)<div class="col-md-4"><div class="card p-3"><span class="text-secondary">{{ $label }}</span><strong class="fs-3">{{ $n }}</strong></div></div>@endforeach</div>
    <div class="card p-3">
        <form class="row g-2 mb-3" method="get"><div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search programme"></div><div class="col-md-4"><select name="exam" class="form-select"><option value="">All streams</option>@foreach(\App\Support\ClassroomPrograms::STREAMS as $e)<option @selected(request('exam')===$e)>{{ $e }}</option>@endforeach</select></div><div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form>
        <div class="table-responsive"><table class="table align-middle table-hover"><thead><tr><th>Programme</th><th>Stream / class</th><th>Session / target</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @forelse($rows as $p)<tr><td><strong>{{ $p['title'] }}</strong><br><small class="text-secondary">{{ $p['slug'] }}</small></td><td>{{ $p['exam'] }}<br>{{ \App\Support\ClassroomPrograms::classLabel($p['class']) }}</td><td>{{ $p['session_label'] ?: '—' }} @if($p['target_year'])<br>{{ $p['target_year'] }}@endif</td><td><span class="badge text-bg-{{ $p['active']?'success':'secondary' }}">{{ $p['active']?'Published':'Draft / archived' }}</span></td><td class="text-nowrap">
        @if($p['active'])<a class="btn btn-sm btn-outline-primary" href="{{ route('classroom.batch',$p['slug']) }}" target="_blank" rel="noopener">View</a>@endif
        @can('courses.manage')<a class="btn btn-sm btn-primary" href="{{ route('courses.edit',$p['id']) }}">Edit</a>
        @if($p['active'])<form method="post" action="{{ route('courses.delete',$p['id']) }}" class="d-inline" onsubmit="return confirm('Archive this programme? Existing registrations will be retained.');">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-secondary">Archive</button></form>@endif @endcan
        </td></tr>@empty <tr><td colspan="5">No programmes found.</td></tr>@endforelse
        </tbody></table></div>
    </div>
</div>
@endsection
