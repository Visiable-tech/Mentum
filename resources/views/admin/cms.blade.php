@extends('admin.layout')
@section('content')
<h1>{{ ucfirst($kind) }} management</h1>
<p class="text-muted">Only published entries appear in supported website sections.</p>
@php($entries=collect([null])->concat($rows->items()))
@foreach($entries as $entry)
@php($c=$entry ? json_decode($entry->content,true) : [])
<details class="card mb-3 p-3" @if(!$entry) open @endif>
<summary class="fw-bold">{{ $entry?->title ?? 'Add new entry' }} @if($entry) — {{ $entry->active?'Published':'Draft' }} @endif</summary>
<form class="row g-3 mt-1" method="post" enctype="multipart/form-data" action="{{ route('cms.save',[$kind,$entry?->id]) }}">@csrf
<div class="col-md-6">
<label>Title</label>
<input class="form-control" name="title" required value="{{ $entry?->title }}">
</div>
<div class="col-md-6">
<label>Slug (unique)</label>
<input class="form-control" name="slug" required value="{{ $entry?->slug }}">
</div>
<div class="col-12">
<label>Content / description</label><textarea class="form-control" rows="5" name="body">{{ $c['body']??'' }}</textarea>
</div>
<div class="col-md-6">
<label>Target (classroom, all, header, footer or batch slug)</label>
<input class="form-control" name="target" value="{{ $c['target']??'' }}">
</div>
<div class="col-md-6">
<label>Link / media URL</label>
<input class="form-control" name="url" value="{{ $c['url']??'' }}">
</div>
@if($kind==='media')<div class="col-12">
<input type="file" class="form-control" name="file" accept="image/jpeg,image/png,image/webp,application/pdf">
</div>@endif
<div class="col-12">
<label>
<input type="checkbox" name="active" value="1" @checked($entry?->active)> Published</label>
</div>
<div>
<button class="btn btn-primary">Save</button>
</div>
</form>
@if($entry)<form method="post" action="{{ route('cms.delete',[$kind,$entry->id]) }}" class="mt-2" onsubmit="return confirm('Delete this entry?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button>
</form>@endif
</details>
@endforeach
{{ $rows->links() }}
@endsection
