@extends('admin.layout') @section('content')<h1>{{ $heading }}</h1>
<div class="panel table-responsive">
<table class="table">
<thead>
<tr>@foreach($columns as $c)<th>{{ ucfirst(str_replace('_',' ',$c)) }}</th>@endforeach</tr>
</thead>
<tbody>@foreach($rows as $r)<tr>@foreach($columns as $c)<td>{{ $r->$c }}</td>@endforeach</tr>@endforeach</tbody>
</table>{{ $rows->links() }}</div>@endsection