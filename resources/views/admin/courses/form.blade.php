@extends('admin.layout')
@section('content')
<div class="course-admin">
    <a href="{{ route('courses.index') }}" class="text-secondary">← All courses</a>
    <h1 class="mt-3">{{ $entry?'Edit Course':'Create Course' }}</h1>
    <p class="text-secondary">Manage the public course page without writing code.</p>
    <form method="post" action="{{ route('courses.save',[$entry?->id]) }}" id="course-form">
        @csrf
        <div class="course-panel mb-3">
            <div class="course-tabs" role="tablist">
                @foreach(['Basic details','Highlights','Study ecosystem','About batch','Fees','FAQs','SEO'] as $i=>$tab)
                    <button type="button" data-tab="{{ $i }}" class="{{ $i===0?'selected':'' }}">{{ $tab }}</button>
                @endforeach
            </div>
            <section data-pane="0" class="course-pane">
                <h2>Basic course information</h2>
                <div class="row g-3">
                    @foreach(['title'=>'Course title','slug'=>'Page slug','duration'=>'Duration','hours'=>'Teaching hours','subjects'=>'Subjects','fee'=>'Display fee / enquiry text','card_title'=>'Card title','button_text'=>'Card button text'] as $key=>$label)
                        <div class="col-md-6"><label class="form-label">{{ $label }}</label><input class="form-control" name="{{ $key }}" value="{{ old($key,$key==='slug'?$entry?->slug:($c[$key]??'')) }}" @if(in_array($key,['title','slug','duration','hours','subjects'])) required @endif></div>
                    @endforeach
                    @foreach(['exam'=>['IIT-JEE','NEET','Board','Foundation'],'class'=>['7','8','9','10','11','12','Dropper']] as $key=>$options)
                        <div class="col-md-6"><label class="form-label">{{ ucfirst($key) }}</label><select class="form-select" name="{{ $key }}">@foreach($options as $option)<option @selected(old($key,$c[$key]??'')===$option)>{{ $option }}</option>@endforeach</select></div>
                    @endforeach
                    <div class="col-12">
                        <label class="form-label">Course description</label>
                        <textarea class="form-control course-rich" name="description" rows="6">{{ old('description',$c['description']??'') }}</textarea>
                    </div>
                    <div class="col-12"><label class="form-label">Card highlights (one per line)</label><textarea class="form-control" name="card_features" rows="4">{{ old('card_features',implode("\n",$c['card_features']??[])) }}</textarea></div>
                </div>
            </section>
            @foreach(['Classroom highlights','Mentum study ecosystem','About this batch'] as $i=>$heading)
                <section data-pane="{{ $i+1 }}" class="course-pane" hidden>
                    <h2>{{ $heading }}</h2><p class="text-secondary">Add, remove or edit each feature individually.</p>
                    @include('admin.courses.rows',['key'=>'sections['.$i.']','items'=>old('sections.'.$i,$c['sections'][$i]??[]),'fields'=>['Title','Description'],'types'=>['text','textarea']])
                </section>
            @endforeach
            <section data-pane="4" class="course-pane" hidden><h2>Fee structure</h2><p class="text-secondary">Enter approved fee amounts only. Leave empty to hide the table.</p>@include('admin.courses.rows',['key'=>'fees','items'=>old('fees',$c['fees']??[]),'fields'=>['Fee head','Amount (INR)'],'types'=>['text','number']])<hr><h2>Installment details</h2>@include('admin.courses.rows',['key'=>'installments','items'=>old('installments',$c['installments']??[]),'fields'=>['Installment','Amount (INR)','Due date'],'types'=>['text','number','date']])</section>
            <section data-pane="5" class="course-pane" hidden><h2>Frequently asked questions</h2>@include('admin.courses.rows',['key'=>'faqs','items'=>old('faqs',$c['faqs']??[]),'fields'=>['Question','Answer'],'types'=>['text','textarea']])</section>
            <section data-pane="6" class="course-pane" hidden><h2>SEO settings</h2><label class="form-label">SEO title</label><input class="form-control mb-3" name="seo_title" value="{{ old('seo_title',$c['seo_title']??'') }}"><label class="form-label">SEO description</label><textarea class="form-control" name="seo_description" rows="4">{{ old('seo_description',$c['seo_description']??'') }}</textarea></section>
        </div>
        <div class="course-panel d-flex align-items-center justify-content-between flex-wrap gap-3"><label><input type="hidden" name="active" value="0"><input type="checkbox" name="active" value="1" @checked(old('active',$entry?->active??false))> Publish on website</label><div><a class="btn btn-outline-secondary" href="{{ route('courses.index') }}">Cancel</a> <button class="btn course-primary">Save Course</button></div></div>
    </form>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.js" defer></script>
<script src="{{ asset('js/course-admin.js') }}?v={{ filemtime(public_path('js/course-admin.js')) }}" defer></script>
@endsection
