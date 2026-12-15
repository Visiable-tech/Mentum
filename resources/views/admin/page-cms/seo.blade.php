@extends('admin.layout')
@section('content')
<h1>SEO Management</h1>
<p><a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener">XML Sitemap</a> · <a href="{{ url('/robots.txt') }}" target="_blank" rel="noopener">Robots.txt</a></p>
<div class="card p-3 mb-3"><h2>Page SEO overview</h2><div class="table-responsive"><table class="table"><thead><tr><th>Page</th><th>Title length</th><th>Description length</th><th>Robots</th><th>Canonical</th><th>Action</th></tr></thead><tbody>
@foreach(\App\Support\PageCms::PAGES as $key=>$name)
@php($s=\App\Support\PageCms::record($key)['seo']??[])
<tr><td>{{ $name }}</td><td>{{ mb_strlen($s['title']??'') ?: 'Default' }}</td><td>{{ mb_strlen($s['description']??'') ?: 'Default' }}</td><td>{{ $s['index']??'index' }}, {{ $s['follow']??'follow' }}</td><td>{{ $s['canonical']??'Automatic' }}</td><td><a href="{{ route('pagecms.edit',$key) }}">Edit</a></td></tr>
@endforeach
</tbody></table></div><small>Lengths reflect saved overrides, not a ranking score.</small></div>
<div class="card p-3"><h2>URL redirects</h2><form method="post" action="{{ route('website-seo.save') }}">@csrf<div class="row g-2"><div class="col-md-5"><label>Old path</label><input class="form-control" name="source" placeholder="/old-page" required></div><div class="col-md-5"><label>New path</label><input class="form-control" name="destination" placeholder="/about" required></div><div class="col-md-2"><label>Status</label><select name="status" class="form-select"><option>301</option><option>302</option></select></div></div><button class="btn btn-primary mt-3">Save redirect</button></form>
<table class="table mt-3"><thead><tr><th>Source</th><th>Destination</th><th>Status</th><th></th></tr></thead><tbody>@foreach($redirects as $row)<tr><td>{{ $row->source }}</td><td>{{ $row->destination }}</td><td>{{ $row->status }}</td><td><form method="post" action="{{ route('website-seo.delete',$row->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@endforeach</tbody></table>{{ $redirects->links() }}</div>
@endsection
