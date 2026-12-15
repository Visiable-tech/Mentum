@extends('admin.layout')
@section('content')
<h1>{{ $result?'Edit':'Add' }} student result</h1><a href="{{ route('results.admin.index') }}">Back to results</a>
<form class="card p-4 mt-3" method="post" enctype="multipart/form-data" action="{{ $result?route('results.admin.update',$result->id):route('results.admin.store') }}">@csrf @if($result) @method('PUT') @endif
<div class="row g-3">
@foreach(['name'=>'Student name','year'=>'Result year','rank'=>'Rank','score'=>'Marks / percentile','course'=>'Course','position'=>'Display order'] as $key=>$label)
<div class="col-md-6"><label class="form-label">{{ $label }}</label><input class="form-control" name="{{ $key }}" value="{{ old($key,$result->$key??($key==='year'?date('Y'):($key==='position'?0:''))) }}" type="{{ in_array($key,['year','position'])?'number':'text' }}" @if(in_array($key,['name','year','position'])) required @endif></div>
@endforeach
<div class="col-md-6"><label>Exam</label><select class="form-select" name="exam">@foreach($exams as $exam)<option @selected(old('exam',$result->exam??'')===$exam)>{{ $exam }}</option>@endforeach</select></div>
<div class="col-md-6"><label>Student photo</label><input class="form-control" type="file" name="photo" accept="image/jpeg,image/png,image/webp">@if(!empty($result->photo))<img class="mt-2" width="100" src="{{ asset('storage/'.$result->photo) }}" alt="">@endif</div>
@foreach(['featured'=>'Featured result','published'=>'Published (verified result)'] as $key=>$label)<div class="col-md-6"><input type="hidden" name="{{ $key }}" value="0"><label><input type="checkbox" name="{{ $key }}" value="1" @checked(old($key,$result->$key??false))> {{ $label }}</label></div>@endforeach
</div><button class="btn btn-primary mt-4">Save result</button></form>
@endsection