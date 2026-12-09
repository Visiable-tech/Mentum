@extends('admin.layout')
@section('content')
<h1>Course & batch management</h1>
<p>Uncheck Published to hide a batch. Keep existing slugs to preserve links.</p>
@foreach(collect([null])->concat($rows->items()) as $entry)
@php($c=$entry?json_decode($entry->content,true):[])
<details class="card p-3 mb-3" @if(!$entry) open @endif>
<summary class="fw-bold">{{ $c['title']??'Add batch' }}</summary>
<form method="post" action="{{ route('cms.batch.save',[$entry?->id]) }}" class="row g-3 mt-1">@csrf
@foreach(['slug','title','duration','hours','subjects','fee','card_title','button_text'] as $field)
<div class="col-md-6">
<label>{{ ucfirst($field) }}</label>
<input class="form-control" name="{{ $field }}" value="{{ $field==='slug'?$entry?->slug:($c[$field]??'') }}" @if(!in_array($field,['fee','card_title','button_text'])) required @endif>
</div>
@endforeach
@foreach(['exam'=>['IIT-JEE','NEET','Board','Foundation'],'class'=>['7','8','9','10','11','12','Dropper']] as $field=>$options)
<div class="col-md-6">
<label>{{ ucfirst($field) }}</label>
<select class="form-select" name="{{ $field }}">@foreach($options as $option)<option @selected(($c[$field]??'')===$option)>{{ $option }}</option>@endforeach</select>
</div>
@endforeach
<div class="col-12">
<label>Card features (one per line; blank uses defaults)</label><textarea name="card_features" class="form-control" rows="3">{{ implode("\n", $c['card_features'] ?? []) }}</textarea>
</div>
<div class="col-12">
<label>Three feature groups (JSON: each item is [title, description])</label><textarea name="sections" class="form-control font-monospace" rows="12" required>{{ json_encode($c['sections']??[[],[],[]],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</textarea>
</div>
<div>
<label>
<input type="checkbox" name="active" value="1" @checked($entry?->active)> Published</label>
</div>
<div>
<button class="btn btn-primary">Save batch</button>
</div>
</form>
</details>
@endforeach
{{ $rows->links() }}
@endsection
