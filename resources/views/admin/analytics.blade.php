@extends('admin.layout')
@section('content')
<h1>Visitor analytics</h1>
<p>Consenting visitors only. Unique visitors are browser-session estimates.</p>
<form method="get" class="mb-3">
<select name="days" class="form-select w-auto d-inline">@foreach([7,30,90] as $n)<option value="{{ $n }}" @selected($days==$n)>Last {{ $n }} days</option>@endforeach</select> <button class="btn btn-primary">Filter</button>
</form>
<div class="row g-3 mb-4">@foreach($counts as $label=>$count)<div class="col-md-3">
<div class="card p-3"><small>{{ $label }}</small>
<h2>{{ $count }}</h2>
</div>
</div>@endforeach</div>
<div class="row g-3">@foreach($groups as $key=>$rows)<div class="col-md-6">
<div class="card p-3">
<h4>{{ ucfirst($key) }}</h4>
<table class="table">@foreach($rows as $row)<tr><td>{{ $row->$key ?? 'Unspecified' }}</td><td>{{ $row->total }}</td>
</tr>@endforeach</table>
</div>
</div>@endforeach</div>
<h3 class="mt-4">Popular pages</h3>
<table class="table">@foreach($pages as $row)<tr><td>{{ $row->path }}</td><td>{{ $row->total }}</td>
</tr>@endforeach</table>
<h3>Recent sessions</h3>
<table class="table">
<thead>
<tr><th>Source</th><th>Device</th><th>Started</th><th>Journey</th>
</tr>
</thead>@foreach($recent as $row)<tr><td>{{ $row->source }}</td><td>{{ $row->device }}</td><td>{{ $row->created_at }}</td><td><a href="{{ url('/admin/analytics').'?days='.$days.'&journey='.$row->id }}">View</a></td>
</tr>@endforeach</table>{{ $recent->links() }}
@if($journey->isNotEmpty())<h3>Selected journey</h3>
<table class="table">@foreach($journey as $hit)<tr><td>{{ $hit->created_at }}</td><td>{{ $hit->kind }}</td><td>{{ $hit->path }}</td>
</tr>@endforeach</table>@endif
@endsection