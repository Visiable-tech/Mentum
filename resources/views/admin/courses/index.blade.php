@extends('admin.layout')
@section('content')
<div class="course-admin">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div><div class="course-kicker">ACADEMIC MANAGEMENT</div><h1>Courses & Batches</h1><p class="text-secondary mb-0">Manage classroom programmes and website content.</p></div>
        @can('courses.manage')<a class="btn course-primary" href="{{ route('courses.create') }}">+ Add Course</a>@endcan
    </div>
    <div class="row g-3 mb-4">
        @foreach(['Total courses'=>$total,'Published'=>$published,'Draft'=>$total-$published] as $label=>$number)
            <div class="col-md-4"><div class="course-panel"><div class="text-secondary">{{ $label }}</div><div class="course-stat">{{ $number }}</div></div></div>
        @endforeach
    </div>
    <div class="course-panel">
        <form class="row g-2 mb-4" method="get">
            <div class="col-md-6"><input name="q" class="form-control" placeholder="Search courses" value="{{ request('q') }}"></div>
            <div class="col-md-4"><select name="exam" class="form-select"><option value="">All exams</option>@foreach(['IIT-JEE','NEET','Board','Foundation'] as $exam)<option @selected(request('exam')===$exam)>{{ $exam }}</option>@endforeach</select></div>
            <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
        </form>
        <div class="table-responsive"><table class="table align-middle course-table"><thead><tr><th>Course</th><th>Exam / Class</th><th>Duration</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @forelse($rows as $row)
            <tr><td><strong>{{ $row->data['title']??$row->slug }}</strong><div class="small text-secondary">{{ $row->slug }}</div></td><td>{{ $row->data['exam']??'' }} / {{ $row->data['class']??'' }}</td><td>{{ $row->data['duration']??'' }}</td><td><span class="badge {{ $row->active?'text-bg-success':'text-bg-secondary' }}">{{ $row->active?'Published':'Draft' }}</span></td><td><div class="d-flex gap-2 flex-wrap">
            @if($row->active)<a class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener" href="{{ route('classroom.batch',$row->slug) }}">View</a>@endif
            @can('courses.manage')<a class="btn btn-sm btn-outline-primary" href="{{ route('courses.edit',$row->id) }}">Edit</a><form method="post" action="{{ route('courses.delete',$row->id) }}" onsubmit="return confirm('Permanently delete this course? Its public URL will stop working.')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>@endcan
            </div></td></tr>
        @empty<tr><td colspan="5" class="text-center text-secondary py-5">No courses found.</td></tr>@endforelse
        </tbody></table></div>
    </div>
</div>
@endsection
