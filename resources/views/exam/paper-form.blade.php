@extends('admin.layout')
@section('content')
<style>
.test-builder{--ink:#173451;--line:#e0e8f1;--muted:#64748b;color:var(--ink);max-width:1400px;margin:auto}.test-builder h1{font-size:clamp(25px,3vw,34px);font-weight:750;letter-spacing:-.03em}.test-builder h2{font-size:18px;font-weight:700}.test-builder .tb-card{border:1px solid var(--line);background:white;border-radius:14px;padding:18px;margin-bottom:16px;box-shadow:0 4px 18px #143b5c05}.test-builder label{font-size:13px;font-weight:650;color:#334c65}.test-builder .tb-muted{color:var(--muted);font-size:13px}.test-builder .tb-section{border-top:3px solid #245785}.test-builder .tb-question{display:grid;grid-template-columns:minmax(180px,1fr) 100px 100px auto;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid #ebf0f6}.test-builder .tb-question:last-child{border-bottom:0}.test-builder .tb-stem{font-weight:600;line-height:1.45;overflow-wrap:anywhere}.test-builder .tb-question .form-control{max-width:100%}.test-builder .tb-question small{font-size:11px;display:block;color:var(--muted);margin-top:3px}.test-builder .tb-actions{display:flex;gap:6px;flex-wrap:wrap;align-items:center}.test-builder .tb-summary{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;position:sticky;bottom:0;z-index:5;background:#fff;border:1px solid var(--line);border-radius:13px;padding:14px 16px;box-shadow:0 -5px 18px #102b4d10}.test-builder .tb-status{font-size:11px;font-weight:700;display:inline-block;border-radius:20px;padding:4px 8px;color:#885e10;background:#fff1d5}.test-builder .tb-status.active{color:#16683e;background:#e1f5e8}.test-builder .tb-status.unavailable{color:#ab2e2e;background:#ffe7e7}.test-builder .tb-bank-dialog{width:min(950px,calc(100vw - 24px));max-height:88dvh;padding:0;border:1px solid var(--line);border-radius:16px;box-shadow:0 20px 70px #0e274344;color:#19344f}.test-builder .tb-bank-dialog::backdrop{background:#10243f88}.test-builder .tb-dialog-inner{display:flex;flex-direction:column;max-height:87dvh}.test-builder .tb-dialog-head,.test-builder .tb-dialog-foot{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}.test-builder .tb-dialog-head{border-bottom:1px solid var(--line)}.test-builder .tb-dialog-foot{border-top:1px solid var(--line)}.test-builder .tb-bank-filters{padding:14px 20px;display:grid;grid-template-columns:1fr 150px;gap:10px}.test-builder .tb-bank-results{padding:0 20px;overflow:auto;min-height:100px;flex:1}.test-builder .tb-bank-row{display:flex;gap:12px;align-items:flex-start;padding:12px 0;border-bottom:1px solid var(--line)}.test-builder .tb-bank-row label{font-weight:500;flex:1;cursor:pointer}.test-builder .tb-bank-row .tb-stem{display:block}.test-builder .tb-bank-row .form-check-input{flex-shrink:0;margin-top:4px}.test-builder .tb-selection{font-weight:650;font-size:13px}.test-builder .tb-empty{padding:20px;text-align:center;background:#f6f9fc;border-radius:10px;color:var(--muted);margin:10px 0}.test-builder .tb-dialog-tools{padding:0 20px 10px;display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap}
@media(max-width:900px){.test-builder .tb-question{grid-template-columns:1fr 1fr;gap:8px}.test-builder .tb-question>div:first-child,.test-builder .tb-question>.tb-actions{grid-column:1/-1}.test-builder .tb-bank-filters{grid-template-columns:1fr}.test-builder .tb-dialog-head,.test-builder .tb-dialog-foot{padding:12px}.test-builder .tb-bank-results{padding:0 12px}}
</style>
<div class="test-builder">
    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-3">
        <div>
            <a class="small text-decoration-none" href="{{ url('/admin/examinations/tests') }}">Examinations / All tests</a>
            <h1 class="mt-2 mb-1">{{ $p ? 'Edit draft examination' : 'Create examination' }}</h1>
            <p class="tb-muted mb-0">Choose questions from the bank or prepare a test from an imported paper.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('exam.import.index',['create_test'=>1]) }}">Create test from PDF / Excel</a>
    </div>
    <form method="post" id="paper-form" action="{{ url('/admin/examinations/tests/save'.($p?'/'.$p->id:'')) }}">
        @csrf
        <div class="tb-card">
            <h2 class="mb-3">Examination details</h2>
            <div class="mb-3"><label for="exam-name">Examination name</label><input id="exam-name" class="form-control" name="name" maxlength="255" required value="{{ old('name',$p->name??'') }}"></div>
            <div class="row g-3">
                @foreach(['class_id'=>$classes,'type_id'=>$types] as $f=>$choices)
                    <div class="col-md-4"><label for="{{ $f }}">{{ $f==='class_id'?'Class':'Exam type' }}</label>
                        <select class="form-select" name="{{ $f }}" id="{{ $f }}" required><option value="">Select</option>
                            @foreach($choices as $c)
                                @if($c->active || old($f,$p->$f??null)==$c->id)
                                    <option value="{{ $c->id }}" @selected(old($f,$p->$f??null)==$c->id)>{{ $c->name }}{{ $c->active?'':' (inactive)' }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                @endforeach
                <div class="col-md-4"><label for="duration">Duration (minutes)</label><input id="duration" class="form-control" type="number" min="1" max="1440" name="duration" value="{{ old('duration',$p->duration??120) }}" required></div>
            </div>
            <label for="instructions" class="mt-3">Instructions</label><textarea name="instructions" id="instructions" class="form-control" rows="4">{{ old('instructions',$p->instructions??'') }}</textarea>
        </div>

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div><h2 class="mb-1">Test sections</h2><p class="tb-muted mb-0">Select a class and subject to browse Active and Draft questions. Drafts can be used in an unpublished test.</p></div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-primary" href="{{ url('/admin/examinations/questions') }}" target="_blank" rel="noopener">Question Bank</a>
                <a class="btn btn-sm btn-outline-secondary" href="{{ url('/admin/examinations/questions/create') }}" target="_blank" rel="noopener">Add manual question</a>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshBank">Refresh bank</button>
            </div>
        </div>
        <div id="sections"></div>
        <button type="button" class="btn btn-outline-primary mb-3" id="addSection">+ Add Section</button>
        <div class="tb-card">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="activate_drafts" value="1" id="activate-drafts">
                <label class="form-check-label" for="activate-drafts">When publishing, activate the selected Draft questions after I have verified their answers.</label>
            </div>
            <div class="tb-muted mt-2">Saving as Draft never activates questions or makes the test available to students.</div>
        </div>
        <div class="tb-summary">
            <div><strong id="totals">Total questions: 0</strong><div class="tb-muted" id="draft-count"></div></div>
            <div class="d-flex gap-2 flex-wrap"><button class="btn btn-outline-secondary" name="status" value="draft">Save Draft</button><button class="btn btn-primary" name="status" value="published">Publish &amp; Lock</button></div>
        </div>
    </form>

    <dialog class="tb-bank-dialog" id="bank-dialog" aria-labelledby="bank-title">
        <div class="tb-dialog-inner">
            <div class="tb-dialog-head">
                <div><h2 class="mb-1" id="bank-title">Select bank questions</h2><div class="tb-muted" id="bank-subject"></div></div>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="bank-close">Close</button>
            </div>
            <div class="tb-bank-filters">
                <input class="form-control" type="search" id="bank-search" placeholder="Search question, title or ID" aria-label="Search bank questions">
                <select class="form-select" id="bank-status" aria-label="Question status"><option value="">All statuses</option><option value="active">Active</option><option value="draft">Draft</option></select>
            </div>
            <div class="tb-dialog-tools"><button class="btn btn-sm btn-outline-secondary" type="button" id="bank-select-all">Select matching</button><span class="tb-muted" id="bank-results-count"></span></div>
            <div class="tb-bank-results" id="bank-results"></div>
            <div class="tb-dialog-foot"><strong class="tb-selection" id="bank-selected-count">0 selected</strong><div class="d-flex gap-2"><button type="button" class="btn btn-outline-secondary" id="bank-cancel">Cancel</button><button type="button" class="btn btn-primary" id="bank-add">Add selected questions</button></div></div>
        </div>
    </dialog>
</div>
@include('exam.editor')
<script>
(()=>{
    let bank={{ \Illuminate\Support\Js::from($bank) }};
    const subjects={{ \Illuminate\Support\Js::from($subjects) }};
    const mappings={{ \Illuminate\Support\Js::from($mappings) }};
    const initial={{ \Illuminate\Support\Js::from(old('sections',$sections)) }};
    const bankUrl={{ \Illuminate\Support\Js::from(url('/admin/examinations/question-bank-data')) }};
    const editBase={{ \Illuminate\Support\Js::from(url('/admin/examinations/questions')) }};
    const root=document.getElementById('sections'),cls=document.getElementById('class_id'),form=document.getElementById('paper-form');
    const dialog=document.getElementById('bank-dialog'),results=document.getElementById('bank-results');
    const search=document.getElementById('bank-search'),status=document.getElementById('bank-status');
    const activate=document.getElementById('activate-drafts');
    let selectingSection=null,chosen=new Set(),currentMatches=[],submitting=false;
    let byId=new Map();
    const reindex=()=>{byId=new Map(bank.map(q=>[String(q.id),q]));};
    reindex();
    if(window.jQuery&&window.jQuery.fn.summernote) initEditor(document.getElementById('instructions'));
    const idOf=q=>String(q.id);
    const isActive=q=>q&&([true,1,'1'].includes(q.active));
    function textOf(q){
        return q?(q.title||q.description||(q.has_image?'Image question':'Untitled question')):'Unavailable question';
    }
    function option(select,value,label){const o=document.createElement('option');o.value=String(value);o.textContent=label;select.append(o);}
    function availableSubjects(){
        const ids=new Set(mappings.filter(m=>String(m.class_id)===cls.value).map(m=>String(m.subject_id)));
        return subjects.filter(s=>isActive(s)&&ids.has(String(s.id)));
    }
    function setSubject(s,value){
        const select=s.querySelector('.subject');
        select.replaceChildren();option(select,'','Select subject');
        availableSubjects().forEach(sub=>option(select,sub.id,sub.name));
        if(value&&!Array.from(select.options).some(o=>o.value===String(value)))option(select,value,'Unavailable subject — choose another');
        select.value=value?String(value):'';
        s.querySelector('.choose-questions').disabled=!cls.value||!availableSubjects().some(sub=>String(sub.id)===select.value);
    }
    function allSelected(){
        return new Set(Array.from(root.querySelectorAll('.question_id')).map(el=>el.value));
    }
    function bankMatch(q,s){return q&&String(q.class_id)===cls.value&&String(q.subject_id)===s.querySelector('.subject').value;}
    function refreshRow(s,r){
        const q=byId.get(r.querySelector('.question_id').value), badge=r.querySelector('.tb-status');
        const valid=bankMatch(q,s);
        r.querySelector('.tb-stem').textContent=textOf(q);
        badge.textContent=!valid?'Unavailable':(isActive(q)?'Active':'Draft');
        badge.className='tb-status'+(!valid?' unavailable':(isActive(q)?' active':''));
        r.dataset.available=valid?'yes':'no';
    }
    function update(){
        let count=0,total=0,drafts=0,unavailable=0;
        [...root.children].forEach((s,i)=>{
            s.querySelector('.section-name').name='sections['+i+'][name]';
            s.querySelector('.subject').name='sections['+i+'][subject_id]';
            const list=s.querySelector('.tb-questions');
            [...list.children].forEach((r,j)=>{
                r.querySelector('.tb-number').textContent=(j+1)+'.';
                ['question_id','positive_marks','negative_marks'].forEach(f=>r.querySelector('.'+f).name='sections['+i+'][questions]['+j+']['+f+']');
                refreshRow(s,r);
                const q=byId.get(r.querySelector('.question_id').value);
                count++;total+=Number(r.querySelector('.positive_marks').value)||0;
                if(!bankMatch(q,s))unavailable++;else if(!isActive(q))drafts++;
            });
            s.querySelector('.tb-section-count').textContent=list.children.length+' questions';
            s.querySelector('.tb-section-empty').hidden=list.children.length>0;
        });
        document.getElementById('totals').textContent='Total questions: '+count+' | Maximum marks: '+total.toFixed(2);
        document.getElementById('draft-count').textContent=drafts+' draft question(s)'+(unavailable?' · '+unavailable+' unavailable — remove or correct mapping':'');
        return {count,drafts,unavailable};
    }
    function addQuestion(s,data){
        const q=byId.get(String(data.question_id)),r=document.createElement('div');
        r.className='tb-question';
        r.innerHTML='<div><input type="hidden" class="question_id"><div><span class="tb-number"></span> <span class="tb-status"></span></div><div class="tb-stem mt-1"></div><a class="small tb-edit" target="_blank" rel="noopener">Open in bank</a></div><div><label class="small">Positive marks</label><input class="form-control form-control-sm positive_marks" type="number" min="0.01" max="1000" step="0.01" required></div><div><label class="small">Negative marks</label><input class="form-control form-control-sm negative_marks" type="number" min="0" max="1000" step="0.01" required></div><div class="tb-actions"><button type="button" class="btn btn-sm btn-outline-secondary up" aria-label="Move question up">↑</button><button type="button" class="btn btn-sm btn-outline-secondary down" aria-label="Move question down">↓</button><button type="button" class="btn btn-sm btn-outline-danger remove">Remove</button></div>';
        r.querySelector('.question_id').value=String(data.question_id);
        r.querySelector('.positive_marks').value=data.positive_marks??q?.positive_marks??1;
        r.querySelector('.negative_marks').value=data.negative_marks??q?.negative_marks??0;
        r.querySelector('.tb-edit').href=editBase+'/'+encodeURIComponent(String(data.question_id))+'/edit';
        r.querySelector('.up').onclick=()=>{if(r.previousElementSibling)r.parentNode.insertBefore(r,r.previousElementSibling);update();};
        r.querySelector('.down').onclick=()=>{if(r.nextElementSibling)r.parentNode.insertBefore(r.nextElementSibling,r);update();};
        r.querySelector('.remove').onclick=()=>{r.remove();update();};
        r.oninput=update;
        s.querySelector('.tb-questions').append(r);
        refreshRow(s,r);
    }
    function addSection(data={}){
        if(root.children.length>=30){alert('A test can contain up to 30 sections.');return;}
        const s=document.createElement('div');s.className='tb-card tb-section';
        s.innerHTML='<div class="row g-2 mb-3 align-items-end"><div class="col-md-5"><label>Section name</label><input class="form-control section-name" maxlength="255" placeholder="e.g. Physics" required></div><div class="col-md-5"><label>Subject</label><select class="form-select subject" required></select></div><div class="col-md-2"><button type="button" class="btn btn-outline-danger remove-section">Remove section</button></div></div><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2"><strong class="tb-section-count"></strong><button type="button" class="btn btn-outline-primary choose-questions">+ Select questions</button></div><div class="tb-section-empty tb-empty">Select a class and subject, then choose questions from the bank.</div><div class="tb-questions"></div>';
        root.append(s);
        s.querySelector('.section-name').value=data.name||'';
        setSubject(s,data.subject_id??'');
        const select=s.querySelector('.subject');
        select.onchange=()=>{
            const list=s.querySelector('.tb-questions');
            if(list.children.length&&!confirm('Changing subject clears the selected questions in this section. Continue?')){
                select.value=select.dataset.previous||'';return;
            }
            list.replaceChildren();select.dataset.previous=select.value;
            const name=s.querySelector('.section-name');
            if(!name.value)name.value=select.selectedOptions[0]?.textContent||'';
            setSubject(s,select.value);update();
        };
        select.dataset.previous=select.value;
        s.querySelector('.remove-section').onclick=()=>{if(!s.querySelector('.tb-questions').children.length||confirm('Remove this section and its selected questions?')){s.remove();update();}};
        s.querySelector('.choose-questions').onclick=()=>openBank(s);
        Object.values(data.questions||{}).forEach(q=>addQuestion(s,q));
        update();
    }
    function updatePickerCount(){
        document.getElementById('bank-selected-count').textContent=chosen.size+' selected';
        const add=document.getElementById('bank-add');add.disabled=chosen.size===0;
    }
    function filterBank(){
        if(!selectingSection)return;
        const already=allSelected(),term=search.value.trim().toLowerCase();
        currentMatches=bank.filter(q=>bankMatch(q,selectingSection)&&!already.has(idOf(q))&&
            (!status.value||(status.value==='active'?isActive(q):!isActive(q)))&&
            (!term||(''+q.id+' '+textOf(q)+' '+(q.description||'')).toLowerCase().includes(term)));
        results.replaceChildren();
        document.getElementById('bank-results-count').textContent=currentMatches.length+' matching question(s)';
        for(const q of currentMatches){
            const line=document.createElement('div');line.className='tb-bank-row';
            const check=document.createElement('input');check.type='checkbox';check.className='form-check-input';check.id='bank-choice-'+q.id;check.checked=chosen.has(idOf(q));
            check.onchange=()=>{
                const room=300-selectingSection.querySelector('.tb-questions').children.length;
                if(check.checked&&chosen.size>=room){check.checked=false;alert('A section can contain at most 300 questions.');return;}
                if(check.checked)chosen.add(idOf(q));else chosen.delete(idOf(q));updatePickerCount();
            };
            const label=document.createElement('label');label.htmlFor=check.id;
            const stem=document.createElement('span');stem.className='tb-stem';stem.textContent='#'+q.id+' · '+textOf(q);
            const info=document.createElement('span');info.className='tb-muted d-block mt-1';info.textContent=(q.difficulty||'')+' · +'+q.positive_marks+' / −'+q.negative_marks+(q.has_image?' · Illustration':'');
            label.append(stem,info);
            const badge=document.createElement('span');badge.className='tb-status'+(isActive(q)?' active':'');badge.textContent=isActive(q)?'Active':'Draft';
            line.append(check,label,badge);results.append(line);
        }
        if(!currentMatches.length){const none=document.createElement('div');none.className='tb-empty';none.textContent='No unselected questions match. Check the class/subject mapping or add/import questions, then refresh.';results.append(none);}
        updatePickerCount();
    }
    function openBank(s){
        if(!cls.value||!availableSubjects().some(sub=>String(sub.id)===s.querySelector('.subject').value)){alert('Select a class and subject first.');return;}
        selectingSection=s;chosen=new Set();search.value='';status.value='';
        document.getElementById('bank-subject').textContent=cls.selectedOptions[0].textContent+' / '+s.querySelector('.subject').selectedOptions[0].textContent;
        filterBank();dialog.showModal();search.focus();
    }
    const closeBank=()=>dialog.close();
    document.getElementById('bank-close').onclick=closeBank;
    document.getElementById('bank-cancel').onclick=closeBank;
    dialog.addEventListener('close',()=>{selectingSection=null;chosen.clear();});
    search.oninput=filterBank;status.onchange=filterBank;
    document.getElementById('bank-select-all').onclick=()=>{
        if(!selectingSection)return;
        const room=300-selectingSection.querySelector('.tb-questions').children.length;
        if(new Set([...chosen,...currentMatches.map(idOf)]).size>room){alert('Too many matches. Narrow the search to select up to '+room+' more questions.');return;}
        currentMatches.forEach(q=>chosen.add(idOf(q)));filterBank();
    };
    document.getElementById('bank-add').onclick=()=>{
        if(!selectingSection)return;
        const already=allSelected();
        for(const id of chosen){const q=byId.get(id);if(q&&!already.has(id)&&bankMatch(q,selectingSection)){addQuestion(selectingSection,{question_id:id});already.add(id);}}
        update();closeBank();
    };
    let previousClass=cls.value;
    cls.onchange=()=>{
        if(previousClass!==cls.value&&allSelected().size&&!confirm('Changing class removes all selected questions. Continue?')){cls.value=previousClass;return;}
        if(previousClass!==cls.value)[...root.children].forEach(s=>{s.querySelector('.tb-questions').replaceChildren();setSubject(s,'');s.querySelector('.subject').dataset.previous='';});
        previousClass=cls.value;update();
    };
    document.getElementById('addSection').onclick=()=>addSection();
    document.getElementById('refreshBank').onclick=async function(){
        const button=this;button.disabled=true;button.textContent='Refreshing…';
        try{const response=await fetch(bankUrl,{headers:{Accept:'application/json'},cache:'no-store'});if(!response.ok)throw Error();bank=await response.json();reindex();update();}
        catch(e){alert('Unable to refresh the question bank.');}
        finally{button.disabled=false;button.textContent='Refresh bank';}
    };
    form.addEventListener('submit',event=>{
        if(submitting){event.preventDefault();return;}
        const counts=update(),publishing=event.submitter?.value==='published';
        if(counts.unavailable||(publishing&&(!counts.count||[...root.children].some(s=>!s.querySelector('.tb-questions').children.length)))){
            event.preventDefault();alert('Remove unavailable questions and complete the test sections.');return;
        }
        if(publishing&&counts.drafts&&!activate.checked){event.preventDefault();alert('There are '+counts.drafts+' Draft questions. Verify them and tick the activation confirmation, or save as Draft.');return;}
        if(publishing&&!confirm('Publish and lock this test?'+(counts.drafts?' '+counts.drafts+' reviewed Draft questions will become Active in the bank.':''))){event.preventDefault();return;}
        submitting=true;
    });
    Object.values(initial||{}).forEach(addSection);
    if(!root.children.length)addSection();
    update();
})();
</script>
@endsection
