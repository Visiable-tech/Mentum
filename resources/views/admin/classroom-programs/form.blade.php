@extends('admin.layout')
@section('content')
<div class="mc-admin">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><a href="{{ route('courses.index') }}" class="text-secondary">← All programmes</a><h1 class="mt-2">{{ $entry?'Edit classroom programme':'Create classroom programme' }}</h1></div>@if($entry?->active)<a class="btn btn-outline-primary" href="{{ route('classroom.batch',$p['slug']) }}" target="_blank" rel="noopener">View public page</a>@endif</div>
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" id="mc-admin-form" enctype="multipart/form-data" action="{{ route('courses.save',[$entry?->id]) }}">
        @csrf
        <div class="mc-admin-jump"><a href="#mc-basic">Programme</a><a href="#mc-highlights">Highlights</a><a href="#mc-planner-admin">Planner</a><a href="#mc-fees-admin">Course fees</a><a href="#mc-teaching-admin">Teaching &amp; digital</a><a href="#mc-results-admin">Results &amp; reviews</a><a href="#mc-faq-admin">FAQ / scholarship</a><a href="#mc-seo-admin">SEO</a></div>
        <section class="card p-4 mb-3" id="mc-basic">
            <h2 class="h4 mb-3">Programme and banner</h2>
            <div class="row g-3">
                @foreach(['title'=>'Programme title','slug'=>'URL slug','batch_name'=>'Batch name (optional)','session_label'=>'Academic session','duration'=>'Course duration','hours'=>'Teaching hours','subjects'=>'Subjects'] as $key=>$label)
                    <div class="col-md-6"><label class="form-label w-100">{{ $label }}<input class="form-control" name="{{ $key }}" value="{{ old($key,$p[$key]??'') }}" @if(in_array($key,['slug','title'])) required @endif @if($key==='slug' && $entry) readonly @endif></label></div>
                @endforeach
                @foreach(['exam'=>\App\Support\ClassroomPrograms::STREAMS,'class'=>\App\Support\ClassroomPrograms::CLASSES] as $key=>$options)
                    <div class="col-md-4"><label class="form-label w-100">{{ $key==='exam'?'Stream':'Class' }}<select name="{{ $key }}" class="form-select" required><option value="">Select</option>@foreach($options as $v)<option value="{{ $v }}" @selected((string)old($key,$p[$key])===$v)>{{ $key==='class'?\App\Support\ClassroomPrograms::classLabel($v):$v }}</option>@endforeach</select></label></div>
                @endforeach
                <div class="col-md-4"><label class="form-label w-100">Target exam year<input type="number" min="2026" max="2100" class="form-control" name="target_year" value="{{ old('target_year',$p['target_year']) }}"></label></div>
                <div class="col-12"><label class="form-label w-100">Banner tagline<textarea class="form-control" name="tagline" rows="2">{{ old('tagline',$p['tagline']) }}</textarea></label></div>
                <div class="col-md-6"><label class="form-label w-100">Full-width banner artwork URL<input class="form-control" name="hero_image" value="{{ old('hero_image',$p['hero_image']) }}" placeholder="/storage/publications/example.webp"></label>@if(\App\Support\ClassroomPrograms::safeUrl($p['hero_image']))<img src="{{ $p['hero_image'] }}" class="img-fluid rounded mt-2" style="max-height:180px;width:auto" alt="Current full-width banner">@endif</div>
                <div class="col-md-6"><label class="form-label w-100">Upload complete banner artwork<input type="file" name="hero_upload" accept="image/jpeg,image/png,image/webp" class="form-control"></label><span class="text-secondary small">Recommended: 1920 × 900 px, WebP/JPG/PNG, maximum 5 MB. Include your Mentum course headline and approved student artwork on the left; keep the rightmost 35% clear for the counselling card. The full image is displayed without cropping. Remove the URL to use the live text banner.</span></div>
                <div class="col-12"><label class="form-label w-100">Course description<textarea class="form-control mc-admin-rich" name="description" rows="6">{{ old('description',$p['description']) }}</textarea></label></div>
            </div>
        </section>
        @php($sectionFields=[['Title / heading','text',true],['Description','rich'],['Image URL (optional)','text']])
        <section id="mc-highlights" class="card p-4 mb-3"><h2 class="h4">Course highlights</h2>@include('admin.classroom-programs.repeater',['name'=>'highlights','items'=>old('highlights',session()->hasOldInput()?[]:$p['highlights']),'fields'=>$sectionFields,'rowLabel'=>'highlight'])</section>
        <section id="mc-planner-admin" class="card p-4 mb-3"><h2 class="h4">Academic planner</h2><p class="text-secondary">Enter approved lecture counts, subject breakdown, practice questions, tests, and schedule information.</p><label class="form-label">Planner introduction<textarea class="form-control" name="planner_intro" rows="2">{{ old('planner_intro',$p['planner_intro']) }}</textarea></label><label class="form-label">Planner PDF URL<input class="form-control" name="planner_url" value="{{ old('planner_url',$p['planner_url']) }}"></label>@include('admin.classroom-programs.repeater',['name'=>'planner','items'=>old('planner',session()->hasOldInput()?[]:$p['planner']),'fields'=>$sectionFields,'rowLabel'=>'planner item'])</section>
        <section id="mc-fees-admin" class="card p-4 mb-3">
            <h2 class="h4">Fee structure</h2>
            <p class="text-secondary">Enter amounts in rupees (for example, 15000). Set Visibility to Published for the rows you want to show, then save the programme. Draft rows are not visible to students.</p>
            @include('admin.classroom-programs.fee-editor',['items'=>old('fees',session()->hasOldInput()?[]:$fees)])
            <label class="form-label w-100 mt-3">General fee terms<textarea class="form-control" name="fee_notes" rows="3" placeholder="Enter confirmed fee terms, validity, kit fee or tax information if applicable.">{{ old('fee_notes',$p['fee_notes']) }}</textarea></label>
            <hr><h2 class="h4">Registration coupons</h2><p class="text-secondary">Optional fixed discounts on approved course totals. A coupon is usable only when active and not expired.</p>
            @include('admin.classroom-programs.repeater',['name'=>'coupons','items'=>old('coupons',session()->hasOldInput()?[]:$coupons),'fields'=>['id'=>['ID','hidden'],'code'=>['Coupon code','text',true],'discount'=>['Discount (INR)','number',true],'valid_until'=>['Valid until (optional)','date'],'active'=>['Activate coupon','checkbox']],'rowLabel'=>'coupon'])
        </section>
        <section class="card p-4 mb-3" id="mc-teaching-admin"><h2 class="h4">Teaching methodology</h2><label class="form-label">Introduction<textarea class="form-control" name="teaching_intro" rows="2">{{ old('teaching_intro',$p['teaching_intro']) }}</textarea></label>@include('admin.classroom-programs.repeater',['name'=>'teaching','items'=>old('teaching',session()->hasOldInput()?[]:$p['teaching']),'fields'=>$sectionFields,'rowLabel'=>'method'])
            <hr><h2 class="h4">Digital learning and support</h2><label class="form-label">Introduction<textarea class="form-control" name="digital_intro" rows="2">{{ old('digital_intro',$p['digital_intro']) }}</textarea></label>@include('admin.classroom-programs.repeater',['name'=>'digital','items'=>old('digital',session()->hasOldInput()?[]:$p['digital']),'fields'=>$sectionFields,'rowLabel'=>'support item'])
        </section>
        <section class="card p-4 mb-3" id="mc-results-admin"><h2 class="h4">Results and achievements</h2><p class="text-secondary">Add only verified Mentum results and authorised student images.</p>@include('admin.classroom-programs.repeater',['name'=>'results','items'=>old('results',session()->hasOldInput()?[]:$p['results']),'fields'=>$sectionFields,'rowLabel'=>'result'])
            <hr><h2 class="h4">Testimonials</h2>@include('admin.classroom-programs.repeater',['name'=>'testimonials','items'=>old('testimonials',session()->hasOldInput()?[]:$p['testimonials']),'fields'=>$sectionFields,'rowLabel'=>'testimonial'])
        </section>
        <section class="card p-4 mb-3" id="mc-faq-admin"><h2 class="h4">FAQs</h2>@include('admin.classroom-programs.repeater',['name'=>'faqs','items'=>old('faqs',session()->hasOldInput()?[]:$p['faqs']),'fields'=>[['Question','text',true],['Answer','rich']],'rowLabel'=>'FAQ'])
            <hr><h2 class="h4">Scholarship section</h2><label class="form-label">Title<input class="form-control" name="scholarship_title" value="{{ old('scholarship_title',$p['scholarship_title']) }}"></label><label class="form-label">Description<textarea class="form-control" name="scholarship_text" rows="3">{{ old('scholarship_text',$p['scholarship_text']) }}</textarea></label>
        </section>
        <section class="card p-4 mb-3" id="mc-seo-admin"><h2 class="h4">Search engine settings</h2><label class="form-label">SEO title<input class="form-control" name="seo_title" value="{{ old('seo_title',$p['seo_title']) }}"></label><label class="form-label">SEO description<textarea class="form-control" name="seo_description" rows="3">{{ old('seo_description',$p['seo_description']) }}</textarea></label></section>
        <div class="mc-admin-save card p-3 d-flex flex-row flex-wrap justify-content-between gap-2 align-items-center"><label><input type="hidden" name="active" value="0"><input type="checkbox" name="active" value="1" @checked(old('active',$p['active']))> Publish on website</label><div><a class="btn btn-outline-secondary" href="{{ route('courses.index') }}">Cancel</a> <button class="btn btn-primary" type="submit">Save programme</button></div></div>
        <input type="hidden" name="fee_rows_complete" value="1">
    </form>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.css">
<style>.mc-admin-jump{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}.mc-admin-jump a{background:#eaf0f7;color:#143b64;border-radius:6px;padding:8px 12px;text-decoration:none}.mc-admin .form-label{width:100%}.mc-admin-row{background:#f7f9fc}.mc-admin-save{position:sticky;bottom:0;z-index:5;box-shadow:0 -5px 15px #152f4e12}.mc-admin section{scroll-margin-top:20px}</style>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.js" defer></script>
<script src="{{ asset('js/mentum-classroom-admin.js') }}?v=14f" defer></script>
@endsection
