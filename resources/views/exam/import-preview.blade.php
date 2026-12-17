@extends('admin.layout')
@section('content')
<style>
.q-import{max-width:1250px;margin:auto}.q-import h2{margin:.5rem 0}.q-import .muted{color:#64748b}.q-import .review-card{background:#fff;border:1px solid #e0e7f0;border-radius:14px;margin-bottom:12px;overflow:hidden}.q-import .review-card.has-error{border-color:#dc3545;box-shadow:0 0 0 1px #dc354544}.q-import .review-header{display:flex;align-items:center;gap:.8rem;padding:.9rem 1rem}.q-import .review-header .open-question{border:0;background:none;text-align:left;flex:1;min-width:0;color:#24334e;font-weight:600;padding:0;cursor:pointer}.q-import .question-summary{display:block;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.q-import .review-body{border-top:1px solid #e2e8f0;padding:1.2rem;background:#f8fafc}.q-import label{font-size:.88rem;font-weight:600;color:#344054}.q-import .rich-block{background:#fff;border:1px solid #e1e7ef;border-radius:10px;padding:.85rem;margin-top:1rem}.q-import .note-editor{margin-top:7px}.q-import .note-editor img{max-width:100%;height:auto}.q-import .review-actions{position:sticky;bottom:0;background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:1rem;box-shadow:0 -4px 18px #0f172a0b;z-index:5;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}.q-import .option-rich{margin-top:.75rem}.q-import .option-heading{display:flex;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:.35rem}.q-import .option-heading label{margin:0}.q-import .remove-option{white-space:nowrap}.q-import .hint{font-size:.85rem;color:#64748b}.q-import .error-list{font-size:.85rem;padding:0 1rem;color:#b42318}.q-import .row-number{font-size:.8rem;color:#64748b;display:block}.subject-card{background:#fff;border:1px solid #dce5ef;border-radius:14px;padding:1rem;height:100%}.subject-card .subject-count{font-size:1.6rem;font-weight:700;color:#1e3a8a}.subject-card .subject-status{font-size:.8rem;color:#64748b}.pdf-crop-box{background:#fff;border:1px solid #cbd5e1;border-radius:12px;padding:1rem;margin-top:1rem}.pdf-canvas-wrap{max-height:540px;overflow:auto;background:#edf2f7;border:1px solid #cbd5e1;border-radius:8px;text-align:center}.pdf-canvas-wrap canvas{max-width:100%;height:auto;display:block;margin:auto;touch-action:none;cursor:crosshair}.q-import .pending{color:#996000;font-weight:600;font-size:.77rem}
</style>
<div class="q-import">
    <a href="{{ route('exam.import.index') }}" class="small text-decoration-none">Question Bank / Import</a>
    <h2>Review extracted questions</h2>
    <p class="muted">Correct the imported content, choose the correct answers, and select which questions to save.</p>
    @if(in_array($source,['pdf','text']))
        <div class="alert alert-warning">PDF extraction is a starting point only. Check every question against the original paper, including equations, diagram placements, options and answer keys. Check automatically attached pictures, and use the source-page crop tool or editor picture button for anything missing.</div>
    @endif
    @if($source==='pdf')
        <div class="alert alert-info border d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div><strong>{{ $imageInfo['count'] }} embedded diagram(s) attached automatically</strong>
                <div class="small">Check every attachment against the source paper. Vector drawings and ambiguous or decorative images are not auto-attached.</div>
                @if(!empty($imageInfo['warning']))<div class="small text-danger">{{ $imageInfo['warning'] }}</div>@endif
                @if($sourcePreview)<div class="small">Open a question and choose <strong>Crop from PDF page</strong> to attach an exact part of the original page.</div>@endif
            </div>
        </div>
    @endif
    @if($answerInfo)
        <div class="review-card p-3">
            <h5 class="mb-1">Separate answer key</h5>
            <p class="muted small mb-3">Matched by {{ $answerInfo['mode']==='order' ? 'review order' : 'source number and subject' }}. Review all answers before import.</p>
            <div class="row g-2 mb-3">
                @foreach(['entries'=>'Key entries','matched'=>'Answers matched','review'=>'Need review','missing'=>'No match','unused'=>'Unused key entries'] as $key=>$label)
                    <div class="col-6 col-md"><div class="subject-card py-2"><div class="subject-count">{{ $answerInfo[$key] }}</div><div class="subject-status">{{ $label }}</div></div></div>
                @endforeach
            </div>
            @if($answerInfo['mode']==='order' && !$answerInfo['order_valid'])
                <div class="alert alert-warning">The key does not have an exact 1–N sequence with compatible subject boundaries. No separate answers were applied. Enter them manually or restart with source-number matching.</div>
            @elseif($answerInfo['mode']==='order')
                <div class="alert alert-warning">Review number is being used instead of the extracted source number. Compare every visible question number and its answer to both original PDFs.</div>
            @endif
            <div class="form-check">
                <input type="checkbox" id="confirm-key-review" class="form-check-input">
                <label for="confirm-key-review" class="form-check-label">I have verified the selected questions and their correct answers against the original paper and answer key.</label>
            </div>
        </div>
    @endif
    <div class="alert alert-light border">Questions are Draft by default. Activate only fully verified questions. Bank-only imports skip matching question stems. When creating a test, identical existing questions are reused; conflicting matches must be reviewed. Existing bank questions are never overwritten.</div>
    <div class="review-card p-3" id="test-settings">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div><h5 class="mb-1">Import destination</h5><p class="muted small mb-0">Save reviewed questions to the bank, or build a test in the same step.</p></div>
            <div class="form-check form-switch"><input type="checkbox" class="form-check-input" id="create-test" @checked($createTest ?? false)><label class="form-check-label" for="create-test">Create draft test</label></div>
        </div>
        <div id="test-fields" class="border-top mt-3 pt-3" hidden>
            <div class="row g-3">
                <div class="col-12"><label class="form-label" for="paper-name">Examination name</label><input id="paper-name" class="form-control" maxlength="255" required placeholder="e.g. Class X Science Part Test"></div>
                <div class="col-md-5"><label class="form-label" for="paper-type">Exam type</label><select class="form-select" id="paper-type" required><option value="">Select exam type</option>@foreach($paperTypes as $type)<option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label" for="paper-duration">Duration (minutes)</label><input type="number" class="form-control" id="paper-duration" min="1" max="1440" step="1" value="120" required></div>
                <div class="col-md-4"><label class="form-label">Class (from questions)</label><div class="form-control bg-light" id="paper-class" role="status">Select mapped questions</div></div>
                <div class="col-12"><label class="form-label" for="paper-instructions">Instructions (optional)</label><textarea id="paper-instructions" class="form-control" rows="3" maxlength="20000"></textarea></div>
            </div>
            <div class="alert alert-light border mb-0 mt-3"><strong>Automatic sections:</strong> <span id="paper-sections">Select mapped questions.</span><div class="small muted mt-1">Only selected questions will be included. All questions must belong to one class. The test will be saved as a draft; publishing is a separate step.</div></div>
        </div>
    </div>
    @if($multi)
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-4 mb-2">
            <div><h5 class="mb-1">Detected paper sections</h5><p class="muted small mb-0">Review the suggested subject mappings or assign an entire section at once.</p></div>
            <a href="{{ url('/admin/examinations/master/class_subjects') }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">Manage class / subject mappings</a>
        </div>
        <div id="subject-groups" class="row g-3 mb-3"></div>
        <div class="alert alert-warning py-2" id="unmapped-warning" hidden>Some questions have no subject assignment. Create missing subject mappings if necessary, then start the import again, or select an existing subject below. Unassigned questions cannot be saved.</div>
        <div class="mb-3" style="max-width:360px"><label for="section-filter" class="form-label">Show questions from</label><select id="section-filter" class="form-select"><option value="">All sections</option></select></div>
    @endif
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 my-3">
        <strong id="count"></strong>
        <div class="d-flex gap-2"><button type="button" id="select-all" class="btn btn-sm btn-outline-primary">Select all</button><button type="button" id="clear-all" class="btn btn-sm btn-outline-secondary">Clear selection</button></div>
    </div>
    <div id="global-error" role="alert" class="alert alert-danger" hidden></div>
    <div id="editor-warning" class="alert alert-warning" hidden>Rich-text editor could not load. Text fields remain editable; reconnect to the editor CDN for formatted editing and image upload.</div>
    <div id="question-list"></div>
    <div class="review-actions"><div><strong id="selected-count"></strong><div class="hint">Review your selection before saving. Validation runs on the server.</div></div>
        <div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-secondary" href="{{ route('exam.import.index') }}" onclick="return confirm('Discard this unsaved preview?')">Cancel</a><button class="btn btn-primary" type="button" id="commit">Import selected questions</button></div></div>
</div>
<template id="question-header">
    <article class="review-card"><div class="review-header"><input class="form-check-input include" type="checkbox" checked><button class="open-question" type="button" aria-expanded="false"><span class="row-number"></span><span class="question-summary"></span><span class="pending"></span></button><button class="btn btn-sm btn-outline-secondary edit-question" type="button">Edit</button></div><div class="error-list" role="alert"></div><div class="review-body" hidden></div></article>
</template>
<template id="question-body">
    <div class="row g-3">
        <div class="col-lg-6"><label>Class / Subject</label><select class="form-select" data-field="class_subject_id"></select></div>
        <div class="col-lg-6"><label>Chapter</label><select class="form-select" data-field="chapter_id"></select></div>
        <div class="col-md-3"><label>Question type</label><select class="form-select" data-field="type"></select></div>
        <div class="col-md-3"><label>Difficulty</label><select class="form-select" data-field="difficulty"></select></div>
        <div class="col-md-3"><label>Language</label><select class="form-select" data-field="language"></select></div>
        <div class="col-md-3"><label>Status after import</label><select class="form-select" data-field="active"><option value="0">Draft</option><option value="1">Active</option></select></div>
        <div class="col-12"><label>Internal title (optional)</label><input class="form-control" data-field="title" maxlength="255"></div>
    </div>
    @if($sourcePreview)
    <div class="mt-3">
        <button type="button" class="btn btn-outline-primary show-crop">Crop from PDF page</button>
        <div class="pdf-crop-box" hidden>
            <div class="d-flex justify-content-between align-items-center mb-2"><strong>Extract illustration from the original page</strong><button type="button" class="btn btn-sm btn-outline-secondary hide-crop">Close crop tool</button></div>
            <div class="row g-2 mb-2">
                <div class="col-md-3"><label>PDF page</label><select class="form-select crop-page">@for($n=1;$n<=$sourcePreview['pages'];$n++)<option value="{{ $n }}">{{ $n }}</option>@endfor</select></div>
                <div class="col-md-5"><label>Insert the selected image into</label><select class="form-select crop-target"><option value="description">Question description</option>@foreach(range('A','L') as $letter)<option value="option_{{ strtolower($letter) }}">Option {{ $letter }}</option>@endforeach<option value="solution">Correct answer explanation</option></select></div>
                <div class="col-md-4"><label>Selection</label><div><button type="button" class="btn btn-primary crop-insert" disabled>Attach selected area</button> <button type="button" class="btn btn-outline-secondary crop-reset">Reset</button></div></div>
            </div>
            <p class="hint crop-status" role="status">Drag a rectangle around only the required diagram, graph, equation or option on the page.</p>
            <div class="pdf-canvas-wrap"><canvas class="crop-canvas" width="1" height="1" aria-label="PDF source page. Drag to select a rectangular image."></canvas></div>
            <small class="hint">Crop only the required visual; do not include other questions or answers.</small>
        </div>
    </div>
    @endif
    <div class="rich-block"><label>Question description</label><textarea class="form-control rich" rows="4" data-field="description"></textarea></div>
    <div class="alert alert-light border mt-3 key-detail" hidden><strong>Separate key entry</strong><div class="key-entry mt-1"></div><div class="key-message small"></div><pre class="key-solution mb-0 mt-2" style="white-space:pre-wrap;overflow-wrap:anywhere"></pre></div>
    <div class="rich-block option-panel"><div class="d-flex justify-content-between align-items-center"><strong>Answer options</strong><button type="button" class="btn btn-sm btn-outline-primary add-option">Add option</button></div><div class="option-list"></div><div class="form-text">Keep at least two options. Removing a choice renumbers the remaining options and adjusts valid answer letters.</div><div class="alert alert-warning py-2 mt-2 option-change-notice" role="status" hidden></div><label class="mt-3">Correct answer option(s)</label><input data-field="correct_answer" class="form-control" placeholder="A or A,C"><div class="form-text">Enter letters separated by commas. Never infer an answer from an incomplete PDF key.</div></div>
    <div class="rich-block numeric-panel" hidden><label>Correct numerical answer</label><input class="form-control" data-field="numeric_answer" placeholder="e.g. 2.5"></div>
    <div class="rich-block"><label>Correct answer description / solution</label><textarea class="form-control rich" rows="4" data-field="solution"></textarea></div>
    <div class="row g-3 mt-1"><div class="col-md-6"><label>Positive marks</label><input type="number" class="form-control" step=".01" min=".01" max="1000" data-field="positive_marks"></div><div class="col-md-6"><label>Negative marks</label><input type="number" class="form-control" step=".01" min="0" max="1000" data-field="negative_marks"></div></div>
    <button type="button" class="btn btn-outline-primary mt-3 close-question">Done editing</button>
</template>
@include('exam.editor')
<script>
(() => {
    const rows = {{ \Illuminate\Support\Js::from($rows) }};
    const mappings = {{ \Illuminate\Support\Js::from($mappings) }};
    const chapters = {{ \Illuminate\Support\Js::from($chapters) }};
    const types = {{ \Illuminate\Support\Js::from($types) }};
    const endpoint = {{ \Illuminate\Support\Js::from(route('exam.import.commit')) }};
    const csrf = {{ \Illuminate\Support\Js::from(csrf_token()) }};
    const sourcePageBase = {{ \Illuminate\Support\Js::from($sourcePreview ? url('/admin/examinations/question-import/source/'.$sourcePreview['token'].'/page') : null) }};
    const imageUploadUrl = {{ \Illuminate\Support\Js::from(url('/admin/examinations/editor-image')) }};
    const list = document.getElementById('question-list');
    const globalError = document.getElementById('global-error');
    const save = document.getElementById('commit');
    const createTest=document.getElementById('create-test');
    const testFields=document.getElementById('test-fields');
    const paperName=document.getElementById('paper-name');
    const paperType=document.getElementById('paper-type');
    const paperDuration=document.getElementById('paper-duration');
    const paperInstructions=document.getElementById('paper-instructions');
    const cards=[];
    const confirmKey=document.getElementById('confirm-key-review');
    const groups=new Map();
    const groupViews=new Map();
    const subjectGroups=document.getElementById('subject-groups');
    const sectionFilter=document.getElementById('section-filter');
    const mappingChoices=[['','Select mapping'],...mappings.map(m=>[m.id,m.class_name+' / '+m.subject_name])];
    const sectionKey=row=>String(row.source_section??'unlabelled');
    function mappingName(value){const m=mappings.find(x=>String(x.id)===String(value));return m?m.class_name+' / '+m.subject_name:'Unassigned';}

    let opened=-1;
    let busy=false;
    let pendingUploads=0;
    const canEdit=!!(window.jQuery && window.jQuery.fn.summernote);
    document.getElementById('editor-warning').hidden=canEdit;

    function editor(el) {
        if(!canEdit) return;
        // Use the existing private examination image endpoint and track ongoing uploads.
        window.jQuery(el).summernote({
            height:120,
            toolbar:[['style',['style']],['font',['bold','italic','underline','superscript','subscript','clear']],['para',['ul','ol','paragraph']],['insert',['table','picture']],['view',['fullscreen','codeview']]],
            callbacks:{onImageUpload:async function(files){
                for(const file of files){
                    pendingUploads++;updateCount();
                    try{
                        const fd=new FormData();fd.append('image',file);fd.append('_token',csrf);
                        const response=await fetch({{ \Illuminate\Support\Js::from(url('/admin/examinations/editor-image')) }},{method:'POST',body:fd,headers:{Accept:'application/json'}});
                        if(!response.ok)throw Error();
                        const data=await response.json();
                        window.jQuery(el).summernote('insertImage',data.url);
                        if(confirmKey)confirmKey.checked=false;
                    }catch(e){alert('Image upload failed. Use JPG, PNG or WEBP up to 5 MB.');}
                    finally{pendingUploads--;updateCount();}
                }
            }}
        });
    }
    function htmlValue(el){return canEdit && window.jQuery(el).data('summernote') ? window.jQuery(el).summernote('code') : el.value;}
    function text(html){
        const doc=new DOMParser().parseFromString(html||'','text/html');
        return (doc.body.textContent||'').trim().replace(/\s+/g,' ');
    }
    function fill(select, choices, value){
        select.replaceChildren();
        for(const [id,label] of choices){
            const option=document.createElement('option');option.value=String(id);option.textContent=label;select.append(option);
        }
        if(!Array.from(select.options).some(o=>o.value===String(value))){
            const unknown=document.createElement('option');unknown.value=String(value??'');unknown.textContent='Invalid / unavailable: '+String(value??'');select.append(unknown);
        }
        select.value=String(value??'');
    }
    // Use the same answer-key grammar as the import controller. Only remap
    // valid option indices; if a selected choice is removed, clear the whole
    // key (including multiple-answer keys) rather than infer a new answer.
    function remapCorrectAnswer(value,removed,count){
        const key=String(value??'').trim().toUpperCase();
        if(!key)return {value:'',review:false};
        if(!/^[A-L](?:\s*[,;\/+]\s*[A-L])*$/.test(key))return {value:'',review:true};
        const indices=key.split(/[,;\/+]/).map(part=>part.trim().charCodeAt(0)-65);
        if(indices.some(index=>!Number.isInteger(index)||index<0||index>=count||index===removed))return {value:'',review:true};
        const shifted=indices.map(index=>String.fromCharCode(65+(index>removed?index-1:index)));
        return {value:Array.from(new Set(shifted)).join(','),review:false};
    }
    function summary(i){
        const row=rows[i],card=cards[i];
        card.querySelector('.question-summary').textContent=row.title || text(row.description) || 'Question description requires review';
        card.querySelector('.row-number').textContent='Review question '+(i+1)+' · Source '+(row.source_row??(i+1))+(row.source_page?' · Page '+row.source_page:'')+' · '+mappingName(row.class_subject_id);
        const pending=card.querySelector('.pending');
        const flags=[];
        if(mappingName(row.class_subject_id)==='Unassigned')flags.push('Subject mapping required');
        if(Array.isArray(row.warnings))flags.push(...row.warnings);
        if(!['numeric','descriptive'].includes(row.type)&&!String(row.correct_answer||'').trim())flags.push('Answer key required');
        if(row.answer_key){
            const meta=row.answer_key;
            if(meta.status==='matched')flags.push(row.option_edit_notice?'Original key '+meta.number+': '+meta.answer+' (options edited)':'Key '+meta.number+': '+meta.answer+' matched');
            else flags.push('Separate key: '+meta.message);
        }
        if(row.option_edit_notice)flags.push(row.option_edit_notice);
        if(row.imported_images)flags.push(row.imported_images+' PDF image(s) attached');
        if(row.notice)flags.push('PDF review required');
        if(row.possible_duplicate)flags.push('Possible duplicate in original import');
        pending.textContent=flags.join(' · ');
    }
    function selectedMappings(){
        return rows.filter((row,i)=>cards[i]?.querySelector('.include').checked)
            .map(row=>mappings.find(m=>String(m.id)===String(row.class_subject_id)));
    }
    function syncTestSettings(){
        testFields.hidden=!createTest.checked;
        createTest.disabled=busy;
        if(!busy)save.textContent=createTest.checked?'Import & create draft test':'Import selected questions';
        const selected=selectedMappings();
        const valid=selected.filter(Boolean);
        const classes=new Map(valid.map(m=>[String(m.class_id),m.class_name]));
        const subjects=new Map();
        valid.forEach(m=>subjects.set(m.subject_name,(subjects.get(m.subject_name)||0)+1));
        document.getElementById('paper-class').textContent=!selected.length?'Select questions':selected.length!==valid.length?'Unmapped questions':classes.size!==1?'Multiple classes selected':[...classes.values()][0];
        document.getElementById('paper-sections').textContent=[...subjects].map(([name,n])=>name+' ('+n+')').join(' · ')||'Select mapped questions.';
        return selected.length>0&&selected.length===valid.length&&classes.size===1;
    }
    function updateCount(){
        const n=cards.filter(c=>c.querySelector('.include').checked).length;
        document.getElementById('count').textContent=rows.length+' extracted question(s)';
        document.getElementById('selected-count').textContent=n+' selected'+(pendingUploads?' · Uploading image…':'');
        syncTestSettings();
        save.disabled=busy||n===0||pendingUploads>0||!!(confirmKey&&!confirmKey.checked);
        if(opened>=0){
            const body=cards[opened]?.querySelector('.review-body');
            const options=body?.querySelector('.option-list');
            if(options){
                const locked=busy||pendingUploads>0;
                body.querySelector('.add-option').disabled=locked||options.children.length>=12;
                options.querySelectorAll('.remove-option').forEach(button=>{
                    button.disabled=locked||options.children.length<=2;
                });
            }
        }
        if(subjectGroups){
            let missing=0;
            for(const [key,indices] of groups){
                const mapped=indices.filter(i=>mappingName(rows[i].class_subject_id)!=='Unassigned').length;
                missing+=indices.length-mapped;
                const selected=indices.filter(i=>cards[i]?.querySelector('.include').checked).length;
                const view=groupViews.get(key);
                if(view)view.querySelector('.subject-status').textContent=mapped+' / '+indices.length+' mapped · '+selected+' selected';
            }
            document.getElementById('unmapped-warning').hidden=missing===0;
        }
    }
    // Summernote creates its own textarea.note-codable inside each editor.
    // It is NOT an answer option. Read only the explicit original textarea,
    // one per visible option wrapper, in current DOM order.
    function optionEditor(wrapper){
        return Array.from(wrapper.children).find(el=>el.matches('textarea[data-option-editor]'));
    }
    function optionEditors(body){
        const list=body.querySelector('.option-list');
        return list?Array.from(list.children).filter(wrapper=>wrapper.classList.contains('option-rich')).map(optionEditor).filter(Boolean):[];
    }
    function serialize(i){
        if(i<0||i!==opened)return;
        const body=cards[i].querySelector('.review-body');
        if(body.hidden)return;
        body.querySelectorAll('[data-field]').forEach(el=>{
            const k=el.dataset.field;
            rows[i][k]=k==='active'?el.value==='1':(el.classList.contains('rich')?htmlValue(el):el.value);
        });
        // Replace the saved array, rather than merging with the source PDF.
        rows[i].options=optionEditors(body).map(htmlValue);
        summary(i);updateCount();
    }
    function close(){
        if(opened<0)return true;
        if(pendingUploads){alert('Wait for the image upload to finish.');return false;}
        const i=opened,card=cards[i],body=card.querySelector('.review-body');
        // Commit the current values before destroying the rich text editors.
        serialize(i);
        const editors=[...body.querySelectorAll('textarea.rich[data-field]'),...optionEditors(body)];
        // Ignore any synchronous change/blur event caused by Summernote teardown.
        opened=-1;
        body.hidden=true;
        try{
            if(canEdit)editors.forEach(el=>{
                if(window.jQuery(el).data('summernote'))window.jQuery(el).summernote('destroy');
            });
        }finally{
            body.replaceChildren();
            card.querySelector('.open-question').setAttribute('aria-expanded','false');
            card.querySelector('.edit-question').textContent='Edit';
            updateCount();
        }
        return true;
    }
    function initCrop(body,row,targetEditor,onAttached){
        const panel=body.querySelector('.pdf-crop-box');
        const page=body.querySelector('.crop-page');
        const canvas=body.querySelector('.crop-canvas');
        const ctx=canvas.getContext('2d');
        const status=body.querySelector('.crop-status');
        const attach=body.querySelector('.crop-insert');
        const image=new Image();
        let ready=false,drag=false,start=null,rect=null,version=0;
        if(row.source_page&&Array.from(page.options).some(o=>o.value===String(row.source_page)))page.value=String(row.source_page);
        function draw(){
            if(!ready)return;
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.drawImage(image,0,0);
            if(rect){
                ctx.fillStyle='rgba(30,110,220,.15)';ctx.fillRect(rect.x,rect.y,rect.w,rect.h);
                ctx.strokeStyle='#1d4ed8';ctx.lineWidth=Math.max(2,canvas.width/500);ctx.strokeRect(rect.x,rect.y,rect.w,rect.h);
            }
        }
        function coords(event){
            const b=canvas.getBoundingClientRect();
            return {x:Math.max(0,Math.min(canvas.width,(event.clientX-b.left)*canvas.width/b.width)),
                y:Math.max(0,Math.min(canvas.height,(event.clientY-b.top)*canvas.height/b.height))};
        }
        function reset(){rect=null;drag=false;start=null;attach.disabled=true;draw();}
        async function load(){
            const generation=++version;ready=false;reset();canvas.width=1;canvas.height=1;status.textContent='Rendering source page…';
            try{
                image.src=sourcePageBase+'/'+encodeURIComponent(page.value);
                await image.decode();
                if(generation!==version)return;
                if(!image.naturalWidth||!image.naturalHeight)throw Error();
                canvas.width=image.naturalWidth;canvas.height=image.naturalHeight;
                ready=true;draw();status.textContent='Drag a rectangle around the required diagram or equation.';
            }catch(e){
                if(generation===version)status.textContent='Could not render this page. Check pdftoppm, or upload a screenshot using the editor picture button.';
            }
        }
        body.querySelector('.show-crop').onclick=()=>{panel.hidden=false;if(!ready)load();};
        body.querySelector('.hide-crop').onclick=()=>{if(!pendingUploads)panel.hidden=true;};
        page.onchange=load;
        body.querySelector('.crop-reset').onclick=reset;
        canvas.addEventListener('pointerdown',event=>{
            if(!ready||pendingUploads)return;
            drag=true;start=coords(event);rect={x:start.x,y:start.y,w:0,h:0};attach.disabled=true;
            canvas.setPointerCapture(event.pointerId);event.preventDefault();
        });
        canvas.addEventListener('pointermove',event=>{
            if(!drag||!start)return;const end=coords(event);
            rect={x:Math.min(start.x,end.x),y:Math.min(start.y,end.y),w:Math.abs(end.x-start.x),h:Math.abs(end.y-start.y)};draw();
        });
        canvas.addEventListener('pointerup',event=>{
            if(!drag)return;drag=false;
            if(canvas.hasPointerCapture(event.pointerId))canvas.releasePointerCapture(event.pointerId);
            attach.disabled=!rect||rect.w<12||rect.h<12;
            status.textContent=attach.disabled?'Draw a larger rectangle around the diagram.':'Selected area '+Math.round(rect.w)+' × '+Math.round(rect.h)+' pixels. Choose where to insert it.';
        });
        canvas.addEventListener('pointercancel',reset);
        attach.onclick=async()=>{
            if(!ready||!rect||pendingUploads||rect.w<12||rect.h<12)return;
            const editorArea=targetEditor();if(!editorArea)return;
            const crop=document.createElement('canvas');crop.width=Math.ceil(rect.w);crop.height=Math.ceil(rect.h);
            crop.getContext('2d').drawImage(image,rect.x,rect.y,rect.w,rect.h,0,0,crop.width,crop.height);
            attach.disabled=true;pendingUploads++;updateCount();status.textContent='Uploading selected area…';
            try{
                let blob=await new Promise(resolve=>crop.toBlob(resolve,'image/png'));
                let name='diagram.png';
                if(blob&&blob.size>5*1024*1024){blob=await new Promise(resolve=>crop.toBlob(resolve,'image/jpeg',.92));name='diagram.jpg';}
                if(!blob||blob.size>5*1024*1024)throw Error();
                const fd=new FormData();fd.append('image',blob,name);fd.append('_token',csrf);
                const response=await fetch(imageUploadUrl,{method:'POST',body:fd,headers:{Accept:'application/json'}});
                if(!response.ok)throw Error();
                const data=await response.json();
                if(!/^\/admin\/examinations\/editor-image\/[a-f0-9-]+\.(png|jpg|webp)$/.test(data.url))throw Error();
                const html=htmlValue(editorArea)+'<p><img src="'+data.url+'" width="'+Math.min(crop.width,560)+'" alt="PDF illustration"></p>';
                if(canEdit&&window.jQuery(editorArea).data('summernote'))window.jQuery(editorArea).summernote('code',html);
                else editorArea.value=html;
                onAttached();reset();status.textContent='Image attached. Review it in the selected editor below.';
            }catch(e){status.textContent='Image upload failed. Select a smaller region and retry.';attach.disabled=false;}
            finally{pendingUploads--;updateCount();}
        };
    }
    function show(i){
        if(opened===i){close();return;}
        if(!close())return;
        opened=i;
        const row=rows[i],card=cards[i],body=card.querySelector('.review-body');
        body.append(document.getElementById('question-body').content.cloneNode(true));body.hidden=false;
        card.querySelector('.edit-question').textContent='Close';card.querySelector('.open-question').setAttribute('aria-expanded','true');
        const meta=row.answer_key;
        if(meta){
            const panel=body.querySelector('.key-detail');
            panel.hidden=false;
            panel.querySelector('.key-entry').textContent=(row.option_edit_notice?'Original key number ':'Key number ')+meta.number+(meta.answer?' · Answer '+meta.answer:' · No unique answer');
            panel.querySelector('.key-message').textContent=meta.message+(meta.status==='review'?' Compare with the PDF before manually entering anything.':'')+(row.option_edit_notice?' Option letters may have changed; verify against the original paper.':'');
            panel.querySelector('.key-solution').textContent=meta.solution?'Key explanation: '+meta.solution:'';
        }
        const field=k=>body.querySelector('[data-field="'+k+'"]');
        fill(field('class_subject_id'),mappingChoices,row.class_subject_id);
        function setChapter(value){fill(field('chapter_id'),[['','No chapter'],...chapters.filter(c=>String(c.class_subject_id)===field('class_subject_id').value).map(c=>[c.id,c.name])],value);}
        setChapter(row.chapter_id);field('class_subject_id').onchange=()=>setChapter('');
        fill(field('type'),Object.entries(types),row.type);
        fill(field('difficulty'),['Easy','Medium','Hard'].map(v=>[v,v]),row.difficulty);
        fill(field('language'),['English','Hindi','Bengali'].map(v=>[v,v]),row.language);
        field('active').value=row.active?'1':'0';
        ['title','description','solution','numeric_answer','correct_answer','positive_marks','negative_marks'].forEach(k=>field(k).value=row[k]??'');
        body.querySelectorAll('.rich').forEach(editor);
        const options=body.querySelector('.option-list');
        const optionNotice=body.querySelector('.option-change-notice');
        function refreshOptionNotice(){
            optionNotice.textContent=row.option_edit_notice||'';
            optionNotice.hidden=!row.option_edit_notice;
            if(row.option_edit_notice&&meta){
                body.querySelector('.key-entry').textContent='Original key number '+meta.number+(meta.answer?' · Answer '+meta.answer:' · No unique answer');
                body.querySelector('.key-message').textContent=meta.message+' Option letters may have changed; verify against the original paper.';
            }
        }
        function renumber(){
            Array.from(options.children).forEach((n,index)=>{
                const letter=String.fromCharCode(65+index);
                n.querySelector('label').textContent='Option '+letter;
                n.querySelector('label').htmlFor='review-'+i+'-option-'+letter;
                optionEditor(n).id='review-'+i+'-option-'+letter;
                n.querySelector('.remove-option').setAttribute('aria-label','Remove option '+letter);
            });
            updateCount();
        }
        function removeOption(wrapper){
            if(busy||pendingUploads||options.children.length<=2)return;
            const count=options.children.length;
            const removed=Array.from(options.children).indexOf(wrapper);
            if(removed<0)return;
            const letter=String.fromCharCode(65+removed);
            const answer=field('correct_answer');
            const next=remapCorrectAnswer(answer.value,removed,count);
            const explanation=next.review?' The correct answer will be cleared; select it again.':' Remaining options and valid answer letters will be renumbered.';
            if(!confirm('Remove option '+letter+'?'+explanation))return;

            const area=optionEditor(wrapper);
            if(canEdit&&window.jQuery(area).data('summernote'))window.jQuery(area).summernote('destroy');
            wrapper.remove();
            answer.value=next.value;
            // Keep a selected crop target pointing to the same surviving choice.
            // If it was removed, reset to the question description.
            const target=body.querySelector('.crop-target');
            if(target&&/^option_[a-l]$/.test(target.value)){
                const index=target.value.slice(-1).charCodeAt(0)-97;
                if(index===removed)target.value='description';
                else if(index>removed&&index<count)target.value='option_'+String.fromCharCode(97+index-1);
            }
            row.option_edit_notice=next.review?'Option removed. The previous answer was cleared; verify the current correct answer against the original paper.':'Option removed. Remaining choices renumbered; verify the correct answer.';
            if(confirmKey)confirmKey.checked=false;
            renumber();
            refreshOptionNotice();
            serialize(i);
        }
        function appendOption(value=''){
            if(options.children.length>=12)return;
            const wrapper=document.createElement('div');wrapper.className='option-rich';
            const heading=document.createElement('div');heading.className='option-heading';
            const label=document.createElement('label');
            const remove=document.createElement('button');remove.type='button';remove.className='btn btn-sm btn-outline-danger remove-option';remove.textContent='Remove';
            remove.onclick=()=>removeOption(wrapper);
            heading.append(label,remove);
            const area=document.createElement('textarea');area.rows=2;area.className='form-control';area.dataset.optionEditor='1';area.value=value;
            wrapper.append(heading,area);options.append(wrapper);renumber();editor(area);
        }
        (row.options||[]).forEach(value=>appendOption(value));
        while(options.children.length<2)appendOption();
        refreshOptionNotice();
        body.querySelector('.add-option').onclick=()=>{
            if(busy||pendingUploads||options.children.length>=12)return;
            appendOption();if(confirmKey)confirmKey.checked=false;serialize(i);
        };
        if(sourcePageBase && body.querySelector('.show-crop')){
            initCrop(body,row,()=>{
                const target=body.querySelector('.crop-target').value;
                if(target==='description'||target==='solution')return field(target);
                const index=target.slice(-1).charCodeAt(0)-97;
                while(options.children.length<=index&&options.children.length<12)appendOption();
                return options.children[index]?optionEditor(options.children[index]):null;
            },()=>{row.imported_images=(row.imported_images||0)+1;if(confirmKey)confirmKey.checked=false;serialize(i);});
        }
        function toggle(){body.querySelector('.option-panel').hidden=['numeric','descriptive'].includes(field('type').value);body.querySelector('.numeric-panel').hidden=field('type').value!=='numeric';}
        field('type').onchange=toggle;toggle();
        body.querySelector('.close-question').onclick=close;
        body.querySelectorAll('[data-field]').forEach(el=>el.addEventListener('change',()=>{if(confirmKey)confirmKey.checked=false;serialize(i);}));
    }
    rows.forEach((row,i)=>{
        const card=document.getElementById('question-header').content.firstElementChild.cloneNode(true);cards.push(card);list.append(card);
        const key=sectionKey(row);
        if(!groups.has(key))groups.set(key,[]);
        groups.get(key).push(i);
        card.querySelector('.include').setAttribute('aria-label','Include question '+(i+1));
        card.querySelector('.include').onchange=()=>{if(confirmKey)confirmKey.checked=false;updateCount();};
        card.querySelector('.open-question').onclick=()=>show(i);
        card.querySelector('.edit-question').onclick=()=>show(i);
        summary(i);
    });
    if(subjectGroups){
        for(const [key,indices] of groups){
            const row=rows[indices[0]];
            const name=row.source_subject||row.section_label||'Unlabelled section';
            const opt=document.createElement('option');opt.value=key;opt.textContent=name+' ('+indices.length+')';sectionFilter.append(opt);
            const col=document.createElement('div');col.className='col-lg-4 col-md-6';
            const card=document.createElement('div');card.className='subject-card';col.append(card);subjectGroups.append(col);
            groupViews.set(key,card);
            const heading=document.createElement('h6');heading.className='fw-semibold mb-1';heading.textContent=name;
            const number=document.createElement('div');number.className='subject-count';number.textContent=indices.length;
            const detail=document.createElement('div');detail.className='subject-status mb-2';
            const label=document.createElement('label');label.className='form-label';label.textContent='Assign subject';
            const select=document.createElement('select');select.className='form-select form-select-sm';select.setAttribute('aria-label','Mapping for '+name);
            const unique=Array.from(new Set(indices.map(i=>String(rows[i].class_subject_id??''))));
            fill(select,mappingChoices,unique.length===1?unique[0]:'');
            const apply=document.createElement('button');apply.type='button';apply.className='btn btn-sm btn-outline-primary mt-2 w-100';apply.textContent='Apply to entire section';
            apply.onclick=()=>{
                if(busy||pendingUploads)return;
                if(!select.value)return alert('Select a class / subject mapping first.');
                if(!close())return;
                if(indices.some(i=>rows[i].class_subject_id&&String(rows[i].class_subject_id)!==select.value)&&
                    !confirm('Replace the subject assignment for every question in '+name+'? Chapters from changed mappings will be cleared.'))return;
                if(confirmKey)confirmKey.checked=false;
                indices.forEach(i=>{
                    if(String(rows[i].class_subject_id)!==select.value){rows[i].class_subject_id=select.value;rows[i].chapter_id='';rows[i].possible_duplicate=false;}
                    summary(i);
                });
                updateCount();
            };
            card.append(heading,number,detail,label,select,apply);
        }
        sectionFilter.onchange=()=>{
            if(busy||pendingUploads){sectionFilter.value='';return;}
            if(!close())return;
            cards.forEach((card,i)=>card.hidden=sectionFilter.value!==''&&sectionKey(rows[i])!==sectionFilter.value);
        };
    }
    createTest.addEventListener('change',updateCount);
    if(confirmKey)confirmKey.addEventListener('change', updateCount);
    document.getElementById('select-all').onclick=()=>{cards.forEach(c=>c.querySelector('.include').checked=true);if(confirmKey)confirmKey.checked=false;updateCount();};
    document.getElementById('clear-all').onclick=()=>{cards.forEach(c=>c.querySelector('.include').checked=false);if(confirmKey)confirmKey.checked=false;updateCount();};
    save.onclick=async()=>{
        if(busy||pendingUploads|| (confirmKey&&!confirmKey.checked))return;
        serialize(opened);
        const selected=rows.map((row,i)=>({row,i})).filter(({i})=>cards[i].querySelector('.include').checked);
        if(!selected.length)return;
        const payload={rows:selected.map(x=>x.row)};
        if(createTest.checked){
            if(!syncTestSettings()){
                globalError.textContent='For a direct test, assign every selected question to a subject in the same class.';
                globalError.hidden=false;
                document.getElementById('test-settings').scrollIntoView({block:'center',behavior:'smooth'});
                return;
            }
            if(!paperName.value.trim()){paperName.value='';paperName.reportValidity();return;}
            if(!paperName.reportValidity()||!paperType.reportValidity()||!paperDuration.reportValidity()||!paperInstructions.reportValidity())return;
            payload.test={name:paperName.value.trim(),type_id:Number(paperType.value),duration:Number(paperDuration.value),instructions:paperInstructions.value};
            if(!confirm('Create a draft test from '+selected.length+' reviewed question(s)? New questions will be saved to the bank and identical existing questions reused.'))return;
        }else if(!confirm('Save '+selected.length+' reviewed question(s)? Duplicates will be skipped.'))return;
        cards.forEach(c=>{c.classList.remove('has-error');c.querySelector('.error-list').textContent='';});
        globalError.hidden=true;busy=true;updateCount();save.textContent='Importing…';
        try{
            const response=await fetch(endpoint,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify(payload)});
            const result=await response.json().catch(()=>({}));
            if(response.ok&&result.redirect){location.assign(result.redirect);return;}
            if(response.status===422){
                const others=[];let first=-1;
                for(const [name,errors] of Object.entries(result.errors||{})){
                    const match=name.match(/^rows\.(\d+)/);
                    if(match&&selected[Number(match[1])]){
                        const i=selected[Number(match[1])].i;
                        const card=cards[i];card.classList.add('has-error');
                        const target=card.querySelector('.error-list');
                        for(const message of errors){const p=document.createElement('div');p.textContent=message;target.append(p);}
                        if(first<0)first=i;
                    }else others.push(...errors);
                }
                globalError.textContent=others.join(' ')||'Some selected questions need correction. Open the highlighted rows and retry.';
                globalError.hidden=false;
                if(first>=0){if(sectionFilter&&cards[first].hidden){sectionFilter.value='';cards.forEach(c=>c.hidden=false);}if(opened!==first)show(first);cards[first].scrollIntoView({block:'center',behavior:'smooth'});}
            }else{
                globalError.textContent=response.status===419?'Your session expired. Open a new import after signing in again.':'Import failed. No success was confirmed. Check the question bank or contact your administrator before retrying.';
                globalError.hidden=false;
            }
        }catch(e){globalError.textContent='Network error. Check the question bank before retrying.';globalError.hidden=false;}
        finally{busy=false;save.textContent='Import selected questions';updateCount();}
    };
    updateCount();if(rows.length)show(0);
})();
</script>
@endsection
