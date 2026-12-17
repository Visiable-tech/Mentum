@extends('admin.layout')
@section('content')
<h2>{{ \App\Http\Controllers\ExamFoundationController::KINDS[$kind] }}</h2>
@foreach(collect([null])->concat($rows->items()) as $item)
<form class="card p-3 mb-2" method="post" action="{{ url('/admin/examinations/master/'.$kind.($item?'/'.$item->id:'')) }}">@csrf
<div class="row g-2 align-items-end"><div class="col-md-2">{{ $item?'#'.$item->id:'Add new' }}</div>
@if($kind==='class_subjects')
@foreach(['class_id'=>$classes,'subject_id'=>$subjects] as $field=>$choices)<div class="col-md-3"><label>{{ ucfirst(str_replace('_id','',$field)) }}</label><select name="{{ $field }}" class="form-select" required><option value="">Select</option>@foreach($choices as $choice)<option value="{{ $choice->id }}" @selected(($item->$field??null)==$choice->id)>{{ $choice->name }}</option>@endforeach</select></div>@endforeach
@else
@if($kind==='chapters')<div class="col-md-3"><label>Class / subject</label><select name="class_subject_id" class="form-select" required><option value="">Select</option>@foreach($mappings as $m)<option value="{{ $m->id }}" @selected(($item->class_subject_id??null)==$m->id)>{{ $m->class_name }} / {{ $m->subject_name }}</option>@endforeach</select></div>@endif
<div class="col-md-3"><label>Name</label><input class="form-control" name="name" value="{{ $item->name??'' }}" required maxlength="150"></div><div class="col-md-2"><label>Status</label><select class="form-select" name="active"><option value="1" @selected($item->active??true)>Active</option><option value="0" @selected(!($item->active??true))>Inactive</option></select></div>
@endif
<div class="col-md-2"><button class="btn btn-primary">{{ $item?'Update':'Add' }}</button></div></div></form>
@endforeach
{{ $rows->links() }}
@endsection
