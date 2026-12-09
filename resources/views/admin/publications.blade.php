@extends('admin.layout')
@section('content')
<h2>{{ ucfirst($kind) }} Management</h2>
<div class="row g-3">
<div class="col-lg-5">
<div class="card p-3">
<h5>{{ $edit ? 'Edit' : 'Add new' }}</h5>
<form method="post" enctype="multipart/form-data" action="{{ route('publication.save',['kind'=>$kind,'id'=>$edit->id??null]) }}">@csrf
@foreach(['title','slug','description','body','alt','tags','academic_year','meta_title','meta_description'] as $field)
<label class="form-label mt-2">{{ ucfirst(str_replace('_',' ',$field)) }}</label>
@if(in_array($field,['body','description','meta_description']))<textarea class="form-control" name="{{ $field }}" rows="{{ $field==='body'?8:3 }}">{{ old($field,$edit->$field??'') }}</textarea>
@else<input class="form-control" name="{{ $field }}" value="{{ old($field,$edit->$field??'') }}" @if(in_array($field,['title','slug'])) required @endif>@endif
@endforeach
<label class="mt-2">Category</label>
<select class="form-select" name="category_id">
<option value="">None</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id',$edit->category_id??null)==$cat->id)>{{ $cat->name }}</option>@endforeach</select>
<label class="mt-2">Publish date (blank = draft; future = scheduled)</label>
<input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at',isset($edit->published_at)?date('Y-m-d\TH:i',strtotime($edit->published_at)):'') }}">
<label class="mt-2">Cover image</label>
<input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="form-control">
@if($kind==='gallery')<label class="mt-2">Album photos</label>
<input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="form-control">
<label>YouTube video ID (11 characters)</label>
<input name="video_id" class="form-control">@endif
<button class="btn btn-primary mt-3">Save</button> <a class="btn btn-light mt-3" href="{{ route('publication.admin',$kind) }}">New</a>
</form>
</div>
@if($edit && $kind==='gallery')<div class="card p-3 mt-3">@foreach($items as $item)<div class="d-flex align-items-center gap-2 mb-2">@if($item->path)<img width="80" src="{{ asset('storage/'.$item->path) }}">@else{{ $item->video_id }}@endif<form method="post" action="{{ route('publication.item.delete',$item->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button>
</form>
</div>@endforeach</div>@endif
</div>
<div class="col-lg-7">
<div class="card p-3">
<h5>Categories</h5>
<form method="post" action="{{ route('publication.category',$kind) }}" class="row g-2">@csrf<div class="col">
<input name="name" placeholder="Name" required class="form-control">
</div>
<div class="col">
<input name="slug" placeholder="slug" required class="form-control">
</div>
<div class="col-auto">
<button class="btn btn-primary">Add</button>
</div>
</form>
<p class="mt-2">{{ $categories->pluck('name')->implode(', ') }}</p>
</div>
<div class="card p-3 mt-3 table-responsive">
<table class="table align-middle">
<thead>
<tr><th>Title</th><th>Status</th><th>Actions</th>
</tr>
</thead>
<tbody>@foreach($rows as $row)<tr><td>{{ $row->title }}</td><td>{{ !$row->published_at?'Draft':(strtotime($row->published_at)>time()?'Scheduled':'Published') }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('publication.admin',['kind'=>$kind,'edit'=>$row->id]) }}">Edit</a>
<form class="d-inline" method="post" action="{{ route('publication.delete',[$kind,$row->id]) }}" onsubmit="return confirm('Delete permanently?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button>
</form></td>
</tr>@endforeach</tbody>
</table>{{ $rows->links() }}</div>
</div>
</div>
@endsection
