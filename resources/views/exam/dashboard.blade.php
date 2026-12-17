@extends('admin.layout')
@section('content')
<h2>Examination Dashboard</h2><p class="text-muted">Foundation and student management</p><div class="row g-3">@foreach($counts as $key=>$count)<div class="col-md-4"><div class="card p-4"><div>{{ ucfirst(str_replace('_',' ',$key)) }}</div><h2>{{ $count }}</h2></div></div>@endforeach</div><div class="card p-4 mt-4"><h5>Getting started</h5><p>Create an academic session, configure class-subject mappings and chapters, then register students.</p><a href="{{ url('/admin/examinations/students/create') }}">Add student</a></div>
@endsection
