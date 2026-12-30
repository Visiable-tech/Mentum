@extends('admin.layout')
@section('content')
<div class="mc-admin">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><a href="{{ route('courses.index') }}" class="text-secondary">← All programmes</a><h1 class="mt-2">{{ $entry?'Edit classroom programme':'Create classroom programme' }}</h1></div>@if($entry?->active)<a class="btn btn-outline-primary" href="{{ route('classroom.batch',$p['slug']) }}" target="_blank" rel="noopener">View public page</a>@endif</div>
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" id="mc-admin-form" enctype="multipart/form-data" action="{{ route('courses.save',[$entry?->id]) }}">
        @csrf
        @php($groups=['banner'=>'Banner','enquiry'=>'Counselling form','overview'=>'Page & highlights','planner'=>'Planner','fees'=>'Fees & dates','teaching'=>'Teaching','app_features'=>'Learning app','result_banners'=>'Student results','testimonials'=>'Reviews','scholarship'=>'MSAT banner'])
        <div class="mc-admin-jump"><a href="#mc-basic">Programme</a>@foreach($groups as $key=>$label)<a href="#mc-edit-{{ $key }}">{{ $label }}</a>@endforeach<a href="#mc-seo-admin">SEO</a></div>
        <section class="card p-4 mb-3" id="mc-basic">
            <h2 class="h4 mb-3">Programme identity</h2>
            <div class="row g-3">
                @foreach(['title'=>'Programme title','slug'=>'URL slug','session_label'=>'Academic session','duration'=>'Course duration','hours'=>'Teaching hours','subjects'=>'Subjects'] as $key=>$label)
                    <div class="col-md-6"><label class="form-label w-100">{{ $label }}<input class="form-control" name="{{ $key }}" value="{{ old($key,$p[$key]??'') }}" @if(in_array($key,['slug','title'])) required @endif @if($key==='slug' && $entry) readonly @endif></label></div>
                @endforeach
                @foreach(['exam'=>\App\Support\ClassroomPrograms::STREAMS,'class'=>\App\Support\ClassroomPrograms::CLASSES] as $key=>$options)
                    <div class="col-md-4"><label class="form-label w-100">{{ $key==='exam'?'Stream':'Class' }}<select name="{{ $key }}" class="form-select" required><option value="">Select</option>@foreach($options as $v)<option value="{{ $v }}" @selected((string)old($key,$p[$key])===$v)>{{ $key==='class'?\App\Support\ClassroomPrograms::classLabel($v):$v }}</option>@endforeach</select></label></div>
                @endforeach
                <div class="col-md-4"><label class="form-label w-100">Target exam year<input type="number" min="2000" max="2100" class="form-control" name="target_year" value="{{ old('target_year',$p['target_year']) }}"></label></div>
            </div>
        </section>
        @php($sectionFields=['title'=>['Heading / highlighted text','text',true],'text'=>['Description','rich'],'image'=>['Image URL (optional)','text'],'alt'=>['Image alt text','text'],'upload'=>['Upload image','file']])
        @foreach($groups as $group=>$label)
            <section id="mc-edit-{{ $group }}" class="card p-4 mb-3">
                <h2 class="h4 mb-3">{{ $label }}</h2>
                @if($group==='banner')<p class="text-secondary">Upload complete artwork (recommended 1920 × 750 px). Keep the rightmost 30% clear for the counselling form. Turn off the live headline if it is already part of the artwork. Optional mobile artwork should use a mobile-friendly crop. Included sample photos are illustrations, not actual Mentum student photography; replace as needed.</p>@endif
                @if($group==='scholarship')<p class="text-secondary">Upload a complete MSAT banner with its own artwork and lettering, then enter its destination URL. The entire banner is clickable. Turn off the live text overlay when the artwork contains all wording. If no image is uploaded the text version is shown.</p>@endif
                @if($group==='result_banners')<p class="text-secondary">Upload approved result artwork only. Add as many banners as needed (up to 30), in display order. Use the same aspect ratio for best results. The section is hidden if disabled or empty. Use accurate alt text and only authorised student information.</p>@endif
                @if($group==='app_features')<p class="text-secondary">Add only actual available Mentum app features. This section is hidden until it has an image, introduction or feature rows.</p>@endif
                @include('admin.classroom-programs.page-fields',['group'=>$group])
                @if($group==='overview')
                    <hr><h3 class="h5">Course highlights</h3>
                    @include('admin.classroom-programs.repeater',['name'=>'highlights','items'=>old('highlights',session()->hasOldInput()?[]:$p['highlights']),'fields'=>$sectionFields,'rowLabel'=>'highlight'])
                @elseif($group==='result_banners')
                    <hr><h3 class="h5">Result banners</h3>
                    @include('admin.classroom-programs.repeater',['name'=>'result_banners','items'=>old('result_banners',session()->hasOldInput()?[]:$p['result_banners']),'fields'=>['title'=>['Banner label (admin reference)','text',true],'image'=>['Banner image URL (or upload below)','text'],'alt'=>['Banner alt text','text',true],'upload'=>['Upload banner (JPG, PNG, WebP; max 5 MB)','file']],'rowLabel'=>'result banner'])
                @elseif(array_key_exists($group,\App\Support\ClassroomPageContent::SECTIONS))
                    <hr><h3 class="h5">{{ $label }} rows</h3>
                    @php($fields=$group==='testimonials'?array_merge($sectionFields,['subtitle'=>['Student class / course / role','text']]):$sectionFields)
                    @include('admin.classroom-programs.repeater',['name'=>$group,'items'=>old($group,session()->hasOldInput()?[]:$p[$group]),'fields'=>$fields,'rowLabel'=>$group==='testimonials'?'review':'item'])
                    @if($group==='testimonials')<small class="text-secondary">Use genuine, approved student feedback and authorised photos only.</small>@endif
                @elseif($group==='fees')
                    <hr><h3 class="h5">Fee options</h3>
                    <p class="text-secondary">Enter amounts in INR. Only Published rows appear on the website. Totals are calculated automatically.</p>
                    @include('admin.classroom-programs.fee-editor',['items'=>old('fees',session()->hasOldInput()?[]:$fees)])
                    <hr><h3 class="h5">Fee notes below the fee card</h3>
                    <p class="text-secondary">Add one approved line per note. These appear as separate bullet lines below the action button. Leave the general fee terms field blank if you only want these notes. Pay now is automatic when this programme has an enabled Razorpay option; otherwise the registration action is used.</p>
                    @include('admin.classroom-programs.repeater',['name'=>'fee_note_lines','items'=>old('fee_note_lines',session()->hasOldInput()?[]:$p['fee_note_lines']),'fields'=>['text'=>['Fee note (single line)','text',true]],'rowLabel'=>'fee note'])
                    <hr><h3 class="h5">Upcoming batch dates</h3>
                    @include('admin.classroom-programs.repeater',['name'=>'dates','items'=>old('dates',session()->hasOldInput()?[]:$dates),'fields'=>['id'=>['ID','hidden'],'label'=>['Batch name','text',true],'starts_on'=>['Start date','date',true],'session_label'=>['Session','text'],'active'=>['Publish this date','checkbox']],'rowLabel'=>'batch date'])
                    <input type="hidden" name="dates_complete" value="1">
                    <hr><h3 class="h5">Registration coupons</h3>
                    @include('admin.classroom-programs.repeater',['name'=>'coupons','items'=>old('coupons',session()->hasOldInput()?[]:$coupons),'fields'=>['id'=>['ID','hidden'],'code'=>['Coupon code','text',true],'discount'=>['Discount (INR)','number',true],'valid_until'=>['Valid until (optional)','date'],'active'=>['Activate coupon','checkbox']],'rowLabel'=>'coupon'])
                @endif
            </section>
        @endforeach
        <section class="card p-4 mb-3" id="mc-seo-admin"><h2 class="h4">Search engine settings</h2><label class="form-label">SEO title<input class="form-control" name="seo_title" value="{{ old('seo_title',$p['seo_title']) }}"></label><label class="form-label">SEO description<textarea class="form-control" name="seo_description" rows="3">{{ old('seo_description',$p['seo_description']) }}</textarea></label></section>
        <div class="mc-admin-save card p-3 d-flex flex-row flex-wrap justify-content-between gap-2 align-items-center"><label><input type="hidden" name="active" value="0"><input type="checkbox" name="active" value="1" @checked(old('active',$p['active']))> Publish on website</label><div><a class="btn btn-outline-secondary" href="{{ route('courses.index') }}">Cancel</a> <button class="btn btn-primary" type="submit">Save programme</button></div></div>
        <input type="hidden" name="fee_notes_complete" value="1"><input type="hidden" name="results_complete" value="1"><input type="hidden" name="fee_rows_complete" value="1"><input type="hidden" name="page_v2_complete" value="1"><input type="hidden" name="upload_count" value="">
    </form>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.css">
<style>.mc-admin-jump{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}.mc-admin-jump a{background:#eaf0f7;color:#143b64;border-radius:6px;padding:8px 12px;text-decoration:none}.mc-admin .form-label{width:100%}.mc-admin-row{background:#f7f9fc}.mc-admin-save{position:sticky;bottom:0;z-index:5;box-shadow:0 -5px 15px #152f4e12}.mc-admin section{scroll-margin-top:20px}</style>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.js" defer></script>
<script src="{{ asset('js/mentum-classroom-admin.js') }}?v=15" defer></script>
@endsection
