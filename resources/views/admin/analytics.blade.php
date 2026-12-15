@extends('admin.layout')
@section('content')
<h1>Website analytics</h1>
<div class="card p-3 mb-3">
<h4>Reports & tracking</h4>
@if(auth()->user()->hasRole('Super Admin') || auth()->user()->can('cms.manage'))
<a href="{{ url('/admin/analytics/settings') }}">Google Analytics & GTM settings</a>
@endif
<form method="get" action="{{ url('/admin/analytics/export') }}" class="mt-2">
<input type="hidden" name="days" value="{{ $days }}">
<label for="report">Export report (Excel-compatible CSV)</label>
<select id="report" name="report" class="form-select w-auto d-inline">
@foreach(['daily','source','medium','campaign','device','pages','conversions'] as $report)
<option value="{{ $report }}">{{ ucfirst($report) }}</option>
@endforeach
</select>
<button class="btn btn-primary">Download CSV</button>
</form></div>
<p class="text-muted">Consenting visitors only. Active sessions are estimates, not live presence. Clicks are not completed enquiries.</p>
<form method="get" class="mb-4"><select name="days" class="form-select w-auto d-inline">@foreach([1,7,30,90] as $n)<option value="{{ $n }}" @selected($days==$n)>Last {{ $n }} day(s)</option>@endforeach</select> <button class="btn btn-primary">Filter</button></form>
@if(!$counts['Sessions'])<div class="alert alert-info">No sessions started in this period. Allow optional analytics on the public website and visit another page.</div>@endif
<div class="row g-3 mb-4">@foreach($counts as $label=>$count)<div class="col-6 col-lg-3"><div class="card p-3 h-100"><small>{{ $label }}</small><h2 class="mb-0">{{ number_format($count) }}</h2></div></div>@endforeach</div>
<div class="card p-3 mb-4"><h4>Session enquiry conversion rate: {{ $rate }}%</h4><small>Sessions started in the selected period with at least one tracked successful enquiry.</small></div>
<div class="card p-3 mb-4"><h4>Daily page views</h4>
@php
$peak=max(1,max(array_column($trend,'views')));
@endphp
<div style="display:flex;align-items:flex-end;gap:3px;height:160px;border-bottom:1px solid #ddd" role="img" aria-label="Daily page views bar chart">
@foreach($trend as $point)<div title="{{ $point['day'] }}: {{ $point['views'] }} views" style="flex:1;min-width:1px;background:#164b86;height:{{ 100*$point['views']/$peak }}%"></div>@endforeach
</div><div class="d-flex justify-content-between"><small>{{ $trend[0]['day'] }}</small><small>{{ $trend[count($trend)-1]['day'] }}</small></div>
<details class="mt-3"><summary>Daily data</summary><table class="table"><thead><tr><th>Date</th><th>Views</th><th>Enquiries</th></tr></thead><tbody>@foreach($trend as $point)<tr><td>{{ $point['day'] }}</td><td>{{ $point['views'] }}</td><td>{{ $point['enquiries'] }}</td></tr>@endforeach</tbody></table></details></div>
<div class="row g-3 mb-4">@foreach($groups as $key=>$rows)<div class="col-md-6"><div class="card p-3 h-100"><h4>{{ ucfirst($key) }}</h4>@forelse($rows as $row)<div class="d-flex justify-content-between"><span>{{ $row->$key ?: 'Unspecified' }}</span><strong>{{ $row->total }}</strong></div><div class="progress mb-2" style="height:6px"><div class="progress-bar" style="width:{{ 100*$row->total/max(1,$counts['Sessions']) }}%"></div></div>@empty<p>No data</p>@endforelse</div></div>@endforeach</div>
<div class="card p-3 mb-4"><h4>Popular pages</h4><div class="table-responsive"><table class="table"><thead><tr><th>Page</th><th>Views</th></tr></thead><tbody>@forelse($pages as $row)<tr><td>{{ $row->path }}</td><td>{{ $row->total }}</td></tr>@empty<tr><td colspan="2">No data</td></tr>@endforelse</tbody></table></div></div>
<div class="card p-3 mb-4"><h4>Page-wise conversions and interactions</h4><div class="table-responsive"><table class="table"><thead><tr><th>Page</th><th>Event</th><th>Total</th></tr></thead><tbody>@forelse($conversions as $row)<tr><td>{{ $row->path }}</td><td>{{ $row->kind }}</td><td>{{ $row->total }}</td></tr>@empty<tr><td colspan="3">No data</td></tr>@endforelse</tbody></table></div></div>
<div class="card p-3"><h4>Recent sessions</h4><div class="table-responsive"><table class="table"><thead><tr><th>Visitor</th><th>Area</th><th>Landing page</th><th>Source</th><th>Campaign</th><th>Device</th><th>Started</th><th>Journey</th></tr></thead><tbody>@forelse($recent as $row)<tr><td>{{ substr($row->visitor,0,8) }}</td><td>{{ $row->city ?? "Unknown" }}</td><td>{{ $row->landing_path ?? "Unknown" }}</td><td>{{ $row->source }}</td><td>{{ $row->campaign }}</td><td>{{ $row->device }}</td><td>{{ $row->created_at }}</td><td><a href="{{ url('/admin/analytics').'?days='.$days.'&journey='.$row->id }}">View</a></td></tr>@empty<tr><td colspan="8">No data</td></tr>@endforelse</tbody></table></div>{{ $recent->links() }}</div>
@if($journey->isNotEmpty())<div class="card p-3 mt-4"><h4>Selected journey</h4><table class="table">@foreach($journey as $hit)<tr><td>{{ $hit->created_at }}</td><td>{{ $hit->kind }}</td><td>{{ $hit->path }}</td></tr>@endforeach</table></div>@endif
@endsection
