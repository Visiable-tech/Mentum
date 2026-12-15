@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h1>Student Results</h1><a class="btn btn-primary" href="{{ route('results.admin.create') }}">Add result</a></div>
<form method="get" class="mb-3"><select name="exam" class="form-select w-auto d-inline"><option value="">All exams</option>@foreach($exams as $exam)<option @selected(request('exam')===$exam)>{{ $exam }}</option>@endforeach</select> <button class="btn btn-outline-primary">Filter</button></form>
<div class="card table-responsive"><table class="table align-middle"><thead><tr><th>Student</th><th>Exam</th><th>Year</th><th>Rank</th><th>Score</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($results as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->exam }}</td><td>{{ $r->year }}</td><td>{{ $r->rank }}</td><td>{{ $r->score }}</td><td>{{ $r->published?'Published':'Draft' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('results.admin.edit',$r->id) }}">Edit</a> <form class="d-inline" method="post" action="{{ route('results.admin.destroy',$r->id) }}" onsubmit="return confirm('Delete this result?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="7">No results yet.</td></tr>@endforelse
</tbody></table></div>{{ $results->links() }}
@endsection