@extends('admin.layout') @section('content')<p class="text-secondary">MENTUM / OVERVIEW</p>
<h1>Website overview</h1>
<p class="text-secondary">Live database totals</p>
<div class="row g-3">@foreach($counts as $label=>$value) @if($value!==null)<div class="col-md-4">
<div class="panel">
<p>{{ $label }}</p>
<div class="metric">{{ $value }}</div>
</div>
</div>@endif @endforeach</div>
<div class="panel">
<h2 class="h5">Marketing analytics</h2>
<p>Visitor tracking and campaign reports will be enabled in Phase 5. No sample traffic is displayed.</p>
</div>@endsection