@extends('admin.layout')
@section('content')
<style>
.import-panel{max-width:1180px;margin:auto}.import-head{display:flex;justify-content:space-between;gap:1rem;align-items:flex-start;flex-wrap:wrap;margin-bottom:1.5rem}.import-card{border:1px solid #e2e8f0;border-radius:16px;background:#fff;padding:1.5rem;margin-bottom:1rem;box-shadow:0 4px 16px #0f172a07}.import-card label{font-weight:600;color:#344054}.import-types{display:grid;grid-template-columns:repeat(auto-fit,minmax(145px,1fr));gap:.75rem}.import-types label{position:relative;margin:0;cursor:pointer;display:flex;flex-direction:column;gap:.3rem;border:1px solid #dbe3ee;border-radius:12px;padding:1rem;font-size:1rem}.import-types label:has(input:checked){border-color:#2458d3;background:#eff5ff;color:#123fa4}.import-types small{font-weight:400;color:#64748b}.import-muted{color:#64748b}.import-code{white-space:pre-wrap;background:#f6f8fc;color:#334155;border-radius:12px;padding:1rem;font-size:.88rem}
</style>
<div class="import-panel">
    <div class="import-head">
        <div><a href="{{ url('/admin/examinations/questions') }}" class="text-decoration-none small">Question Bank / Import</a>
            <h2 class="mt-2 mb-1">Import questions</h2><p class="import-muted mb-0">Turn question papers or spreadsheets into editable question bank entries.</p></div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary" href="{{ route('exam.import.xlsx') }}">Excel template</a>
            <a class="btn btn-outline-secondary" href="{{ route('exam.import.csv') }}">CSV template</a>
        </div>
    </div>
    @if($mappings->isEmpty())
        <div class="alert alert-warning">Create a <a href="{{ url('/admin/examinations/master/class_subjects') }}">class / subject mapping</a> before importing questions. Classes and subjects must be active.</div>
    @endif
    <form action="{{ route('exam.import.preview') }}" method="post" enctype="multipart/form-data" id="import-form">
        @csrf
        <div class="import-card">
            <h5 class="mb-2">Import destination</h5>
            <input type="hidden" name="create_test" value="0">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="create-test" name="create_test" value="1" @checked(old('create_test', request()->boolean('create_test')))>
                <label class="form-check-label" for="create-test">Create a draft test after import</label>
            </div>
            <p class="import-muted small mb-0 mt-2">Questions will also be saved to the Question Bank. Set the exam details and review every question on the next screen. Leave unchecked to import into the bank only.</p>
        </div>
        <div class="import-card">
            <h5 class="mb-3">Import source</h5>
            <div class="import-types">
                @foreach(['xlsx'=>['Excel workbook','.xlsx file'],'csv'=>['CSV spreadsheet','UTF-8 CSV'],'pdf'=>['PDF paper','Extract selectable text'],'text'=>['Paste PDF text','Copy text or OCR output']] as $key=>$item)
                    <label><input type="radio" name="source" value="{{ $key }}" class="form-check-input" @checked(old('source',request()->boolean('create_test')?'pdf':'xlsx')===$key)> {{ $item[0] }}<small>{{ $item[1] }}</small></label>
                @endforeach
            </div>
            <div id="file-panel" class="mt-4">
                <label for="file" class="form-label">Choose your question file</label>
                <input class="form-control" type="file" name="file" id="file" accept=".xlsx">
                <div class="form-text">Up to 10 MB and 100 questions. The first worksheet is imported from Excel.</div>
                @if(!$zipAvailable)<div class="alert alert-warning py-2 mt-2" id="zip-warning">PHP Zip is unavailable. Enable it or use CSV.</div>@endif
                @if(!$processAvailable)<div class="alert alert-warning py-2 mt-2" id="process-warning">PDF extraction is unavailable because PHP process functions are disabled. Use Paste PDF text.</div>@endif
            </div>
            <div id="text-panel" class="mt-4" hidden>
                <label for="text" class="form-label">Question paper text</label>
                <textarea id="text" name="text" rows="10" class="form-control" placeholder="1. Enter question here&#10;(A) First option&#10;(B) Second option&#10;Answer: A&#10;Solution: Explanation">{{ old('text') }}</textarea>
            </div>
            <div class="alert alert-light border mt-3 mb-0" id="pdf-info" hidden><strong>Review PDF extraction carefully.</strong> Subject headings can be mapped automatically. Embedded images will be matched automatically where possible. Use the original-page crop tool for vector diagrams, equations and uncertain image placement. Scanned text still requires OCR. No answer is guessed. Add missing content and image attachments during review.</div>
        </div>
        <div class="import-card" id="answer-panel" hidden>
            <h5 class="mb-1">Separate answer key (optional)</h5>
            <p class="import-muted small mb-3">Upload the answer PDF separately from the question paper. Numbered answers are matched before review.</p>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="answer-source">Answer source</label>
                    <select name="answer_source" id="answer-source" class="form-select">
                        <option value="none" @selected(old('answer_source','none')==='none')>No separate key / answers in question paper</option>
                        <option value="pdf" @selected(old('answer_source')==='pdf')>Upload answer-key PDF</option>
                        <option value="text" @selected(old('answer_source')==='text')>Paste answer-key text</option>
                    </select>
                </div>
                <div id="answer-match-panel" class="col-md-6" hidden>
                    <label class="form-label" for="answer-match">Match answers by</label>
                    <select name="answer_match" id="answer-match" class="form-select">
                        <option value="number" @selected(old('answer_match','number')==='number')>Source question number (recommended)</option>
                        <option value="order" @selected(old('answer_match')==='order')>Review order (1 to total questions)</option>
                    </select>
                    <div class="form-text">Review order requires an exact 1–N key and matching subject headings when available. Use only when the visible PDF questions are in that order but their extracted numbers are incorrect.</div>
                </div>
                <div class="col-12" id="answer-file-panel" hidden>
                    <label class="form-label" for="answer-file">Choose answer-key PDF</label>
                    <input type="file" name="answer_file" id="answer-file" class="form-control" accept=".pdf,application/pdf">
                    <div class="form-text">Maximum 10 MB. Supports numbered MCQ keys in subject-wise tables.</div>
                </div>
                <div class="col-12" id="answer-text-panel" hidden>
                    <label class="form-label" for="answer-text">Answer-key text</label>
                    <textarea name="answer_text" id="answer-text" class="form-control" rows="6" placeholder="Physics&#10;1-B  2-C  3-A&#10;Chemistry&#10;4-D  5-A">{{ old('answer_text') }}</textarea>
                </div>
            </div>
            <div id="answer-hint" class="alert alert-light border mb-0 mt-3" hidden>
                Example: <strong>1-B &nbsp; 2-C &nbsp; 3-A</strong>. Use explicit subject headings for combined papers. Label explanations as <strong>Solution:</strong>. Unrecognized or conflicting answers are not guessed; you can correct them in review.
            </div>
        </div>
        <div class="import-card">
            <h5 class="mb-1">Default question settings</h5>
            <p class="import-muted small mb-3">Choose a single subject or detect the sections of a combined paper. Every question can be edited in the next step.</p>
            <div class="row g-3">
                <div class="col-12" id="scope-panel">
                    <label class="form-label" for="scope">Paper type</label>
                    <select class="form-select" name="scope" id="scope">
                        <option value="single" @selected(old('scope','single')==='single')>Single-subject paper</option>
                        <option value="multi" @selected(old('scope')==='multi')>Multi-subject paper (detect headings)</option>
                    </select>
                    <div class="form-text">For a combined Physics / Chemistry / Biology or JEE paper, select multi-subject and choose only the class.</div>
                </div>
                <div class="col-md-6" id="class-panel" hidden><label class="form-label" for="class_id">Class</label><select class="form-select" name="class_id" id="class_id"><option value="">Select class</option>@foreach($mappings->unique('class_id') as $m)<option value="{{ $m->class_id }}" @selected(old('class_id')==$m->class_id)>{{ $m->class_name }}</option>@endforeach</select><div class="form-text">Sections will be mapped to active subjects for this class. Unknown sections can be mapped in review.</div></div>
                <div id="multi-tip" class="col-md-6" hidden><div class="alert alert-light border mb-0">Check the <a href="{{ url('/admin/examinations/master/class_subjects') }}" target="_blank" rel="noopener">Class subject mapping</a> for each subject before uploading. Set chapter per question during review.</div></div>
                <div class="col-md-6" id="mapping-panel"><label class="form-label" for="mapping">Class / Subject</label><select class="form-select" name="mapping" id="mapping" required><option value="">Select class and subject</option>@foreach($mappings as $m)<option value="{{ $m->id }}" @selected(old('mapping')==$m->id)>{{ $m->class_name }} / {{ $m->subject_name }}</option>@endforeach</select></div>
                <div class="col-md-6" id="chapter-panel"><label class="form-label" for="chapter">Chapter</label><select class="form-select" id="chapter" name="chapter"><option value="">No chapter</option>@foreach($chapters as $c)<option data-mapping="{{ $c->class_subject_id }}" value="{{ $c->id }}" @selected(old('chapter')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label" for="difficulty">Difficulty</label><select name="difficulty" id="difficulty" class="form-select">@foreach(['Easy','Medium','Hard'] as $v)<option @selected(old('difficulty','Medium')===$v)>{{ $v }}</option>@endforeach</select></div>
                <div class="col-md-3"><label class="form-label" for="language">Language</label><select name="language" id="language" class="form-select">@foreach(['English','Hindi','Bengali'] as $v)<option @selected(old('language','English')===$v)>{{ $v }}</option>@endforeach</select></div>
                @foreach(['positive_marks'=>['Positive marks',4,'0.01'],'negative_marks'=>['Negative marks',1,'0']] as $k=>$v)
                <div class="col-md-3"><label class="form-label" for="{{ $k }}">{{ $v[0] }}</label><input class="form-control" id="{{ $k }}" name="{{ $k }}" type="number" min="{{ $v[2] }}" max="1000" step="0.01" value="{{ old($k,$v[1]) }}" required></div>
                @endforeach
            </div>
            <p class="form-text mt-3 mb-0">Check positive and negative marks against your paper; these defaults are not extracted automatically.</p>
        </div>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <small class="import-muted">Nothing is saved until you confirm the reviewed questions.</small>
            <button class="btn btn-primary px-4" @disabled($mappings->isEmpty())>Preview questions</button>
        </div>
    </form>
    <div class="import-card">
        <h5>Formatting guide</h5>
        <div class="row g-4 mt-1"><div class="col-md-6"><h6>PDF or pasted text</h6><pre class="import-code">1. Which gas is released during photosynthesis?
(A) Oxygen
(B) Nitrogen
(C) Hydrogen
(D) Helium
Answer: A
Solution: Photosynthesis releases oxygen.</pre><p class="form-text">A numbered answer key (e.g. 1. A, 2. B) is also supported. Review every extracted row.</p></div>
        <div class="col-md-6"><h6>Spreadsheet</h6><ul class="small import-muted ps-3"><li>Use the template's header names. The question column is required.</li><li>Use option_a through option_l for MCQ answers and correct_answer as A or A,C.</li><li>Use single, multiple, numeric, descriptive, assertion, match or boolean as type.</li><li>For numeric questions, fill numeric_answer; for descriptive questions, enter the solution.</li><li>Leave mapping IDs, difficulty, language and marks blank to use defaults. Do not use Excel formulas. Images are attached in the review editor.</li></ul></div></div>
    </div>
</div>
<script>
(() => {
    const file = document.getElementById('file');
    const scope=document.getElementById('scope');
    const mapping=document.getElementById('mapping');
    const chapter=document.getElementById('chapter');
    const classId=document.getElementById('class_id');
    let previousScope=scope.value;
    let previousSource=document.querySelector('[name=source]:checked').value;
    function mode(){
        const isPdf=['pdf','text'].includes(document.querySelector('[name=source]:checked').value);
        if(!isPdf){scope.value='single';document.getElementById('scope-panel').hidden=true;}
        else document.getElementById('scope-panel').hidden=false;
        const multi=isPdf&&scope.value==='multi';
        document.getElementById('mapping-panel').hidden=multi;
        document.getElementById('chapter-panel').hidden=multi;
        document.getElementById('class-panel').hidden=!multi;
        document.getElementById('multi-tip').hidden=!multi;
        mapping.disabled=multi;mapping.required=!multi;chapter.disabled=multi;
        classId.disabled=!multi;classId.required=multi;
    }
    scope.addEventListener('change',()=>{previousScope=scope.value;mode();});
    const txt = document.getElementById('text');
    const answerSource=document.getElementById('answer-source');
    const answerMatch=document.getElementById('answer-match');
    const answerFile=document.getElementById('answer-file');
    const answerText=document.getElementById('answer-text');
    function answerMode(){
        const supported=['pdf','text'].includes(document.querySelector('[name=source]:checked').value);
        const hasKey=supported&&answerSource.value!=='none';
        const pdf=hasKey&&answerSource.value==='pdf',paste=hasKey&&answerSource.value==='text';
        document.getElementById('answer-panel').hidden=!supported;
        answerSource.disabled=!supported;
        document.getElementById('answer-match-panel').hidden=!hasKey;
        answerMatch.disabled=!hasKey;
        document.getElementById('answer-file-panel').hidden=!pdf;
        answerFile.disabled=!pdf;answerFile.required=pdf;
        document.getElementById('answer-text-panel').hidden=!paste;
        answerText.disabled=!paste;answerText.required=paste;
        document.getElementById('answer-hint').hidden=!hasKey;
    }
    answerSource.addEventListener('change',answerMode);
    function source() {
        const selected = document.querySelector('[name=source]:checked').value;
        const isPdf=['pdf','text'].includes(selected),wasPdf=['pdf','text'].includes(previousSource);
        if(isPdf&&!wasPdf)scope.value='multi';
        else if(isPdf&&wasPdf)scope.value=previousScope;
        previousSource=selected;
        if(isPdf)previousScope=scope.value;
        mode();answerMode();
        const paste=selected==='text';
        document.getElementById('file-panel').hidden=paste;
        document.getElementById('text-panel').hidden=!paste;
        file.disabled=paste;file.required=!paste;file.accept='.'+selected;
        txt.disabled=!paste;txt.required=paste;
        document.getElementById('pdf-info').hidden=!['pdf','text'].includes(selected);
        const z=document.getElementById('zip-warning'),p=document.getElementById('process-warning');
        if(z) z.hidden=selected!=='xlsx';if(p) p.hidden=selected!=='pdf';
    }
    document.querySelectorAll('[name=source]').forEach(el=>el.addEventListener('change',()=>{file.value='';source();}));
    function chapters(){Array.from(chapter.options).forEach(o=>{o.hidden=!!o.dataset.mapping&&o.dataset.mapping!==mapping.value;if(o.hidden&&o.selected)chapter.value='';});}
    mapping.addEventListener('change',chapters);chapters();source();
})();
</script>
@endsection
