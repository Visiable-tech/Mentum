<?php

namespace App\Http\Controllers;

use App\Support\ExamImportHtml;
use App\Support\ExamPaperWriter;
use App\Support\ExamAnswerKeyParser;
use App\Support\ExamAnswerKeyMatcher;
use App\Support\ExamImportReader;
use App\Support\ExamPdfQuestionParser;
use App\Support\ExamPdfIllustrations;
use App\Support\ExamPdfSource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ExamQuestionImportController extends Controller
{
    private function masters(): array
    {
        return [
            'mappings' => DB::table('exam_class_subjects as m')
                ->join('exam_classes as c','c.id','=','m.class_id')
                ->join('exam_subjects as s','s.id','=','m.subject_id')
                ->where('c.active',true)->where('s.active',true)
                ->select('m.id','c.id as class_id','s.id as subject_id','c.name as class_name','s.name as subject_name')
                ->orderBy('c.id')->orderBy('s.name')->get(),
            'chapters' => DB::table('exam_chapters')->where('active',true)->orderBy('name')->get(['id','class_subject_id','name']),
            'types' => ExamImportReader::TYPES,
            'paperTypes' => DB::table('exam_types')->where('active',true)->orderBy('name')->get(['id','name']),
        ];
    }

    public function index()
    {
        return view('exam.import-index',$this->masters() + [
            'zipAvailable' => class_exists(\ZipArchive::class),
            'processAvailable' => function_exists('proc_open'),
        ]);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output','w');
            fwrite($out,"\xef\xbb\xbf");
            fputcsv($out,ExamImportReader::headers(),',','"','');
            fclose($out);
        },'mentum-question-import-template.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }

    public function excelTemplate()
    {
        if (!class_exists(\ZipArchive::class)) {
            return redirect()->route('exam.import.csv');
        }
        $path = \App\Support\ExamImportTemplate::make();
        return response()->download($path, 'mentum-question-import-template.xlsx', [
            'Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function preview(Request $request, ExamImportReader $reader, ExamPdfQuestionParser $parser, ExamPdfIllustrations $diagrams, ExamPdfSource $pdfSource)
    {
        $request->merge(['scope'=>$request->input('scope','single')]);
        $d = $request->validate([
            'scope' => 'required|in:single,multi',
            'create_test' => 'nullable|boolean',
            'source' => 'required|in:csv,xlsx,pdf,text',
            'mapping' => 'nullable|required_if:scope,single|integer',
            'class_id' => 'nullable|required_if:scope,multi|integer',
            'chapter' => 'nullable|integer',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'language' => 'required|in:English,Hindi,Bengali',
            'positive_marks' => 'required|numeric|min:0.01|max:1000',
            'negative_marks' => 'required|numeric|min:0|max:1000',
            'file' => 'exclude_if:source,text|required|file|max:10240',
            'text' => 'exclude_unless:source,text|required|string|max:1500000',
            'answer_source' => 'nullable|in:none,pdf,text',
            'answer_match' => 'nullable|in:number,order',
            'answer_file' => 'exclude_unless:answer_source,pdf|required|file|max:10240',
            'answer_text' => 'exclude_unless:answer_source,text|required|string|max:1500000',
        ]);
        $masters = $this->masters();
        $multi = $d['scope']==='multi';
        if ($multi) {
            if (!in_array($d['source'],['pdf','text'],true)) {
                throw ValidationException::withMessages(['scope'=>'Multi-subject section detection is available for PDF and pasted text. Spreadsheets use mapping IDs in each row.']);
            }
            $masters['mappings'] = $masters['mappings']->where('class_id',$d['class_id'])->values();
            if ($masters['mappings']->isEmpty()) {
                throw ValidationException::withMessages(['class_id'=>'Create active class-subject mappings for this class first.']);
            }
        } elseif (!$masters['mappings']->contains('id',$d['mapping']) || (!empty($d['chapter']) && !$masters['chapters']->where('class_subject_id',$d['mapping'])->contains('id',$d['chapter']))) {
            throw ValidationException::withMessages(['mapping'=>'Select an active class/subject and a matching chapter.']);
        }
        try {
            if ($d['source'] === 'text') {
                $rows = $parser->parse($d['text']);
            } else {
                $f = $request->file('file');
                $ext = strtolower($f->getClientOriginalExtension());
                if ($ext !== $d['source']) {
                    throw new RuntimeException('The uploaded extension does not match the chosen import format.');
                }
                $path = $f->getRealPath();
                if ($d['source'] === 'pdf' && file_get_contents($path,false,null,0,5) !== '%PDF-') {
                    throw new RuntimeException('Invalid PDF file.');
                }
                $rows = match ($d['source']) {
                    'csv' => $reader->csv($path),
                    'xlsx' => $reader->xlsx($path),
                    'pdf' => $parser->parse($reader->pdf($path)),
                };
            }
        } catch (RuntimeException $e) {
            return back()->withErrors(['file'=>$e->getMessage()])->withInput($request->except(['file','text','answer_file','answer_text']));
        }

        // A paper with visibly different subject headings should not silently
        // be assigned to the single selected subject.
        if (!$multi && in_array($d['source'],['pdf','text'],true)) {
            $subjects = array_values(array_unique(array_filter(array_map(
                fn($r)=>ExamPdfQuestionParser::subjectKey($r['source_subject'] ?? ''),
                $rows
            ))));
            if (count($subjects)>1) {
                return back()->withErrors(['scope'=>'Multiple subjects were detected. Choose Multi-subject paper, select the class, and upload the paper again.'])
                    ->withInput(array_merge($request->except(['file','text','answer_file','answer_text']),['scope'=>'multi']));
            }
        }

        $answerInfo = null;
        $answerSource = $d['answer_source'] ?? 'none';
        if ($answerSource !== 'none') {
            if (!in_array($d['source'], ['pdf','text'], true)) {
                throw ValidationException::withMessages(['answer_source'=>'Separate answer keys are available for PDF or pasted question papers.']);
            }
            try {
                if ($answerSource === 'pdf') {
                    $answerFile = $request->file('answer_file');
                    $answerPath = $answerFile->getRealPath();
                    if (strtolower($answerFile->getClientOriginalExtension()) !== 'pdf'
                        || file_get_contents($answerPath,false,null,0,5) !== '%PDF-') {
                        throw new RuntimeException('Upload a valid answer-key PDF.');
                    }
                    // Layout order preserves the visible subject headings and
                    // rows of multi-column answer tables.
                    $answerText = $reader->pdf($answerPath, true);
                } else {
                    $answerText = $d['answer_text'];
                }
                $keys = (new ExamAnswerKeyParser())->parse($answerText);
                $result = (new ExamAnswerKeyMatcher())->match($rows, $keys, $d['answer_match'] ?? 'number');
                $rows = $result['rows'];
                $answerInfo = $result['info'];
            } catch (RuntimeException $e) {
                return back()->withErrors(['answer_file'=>$e->getMessage()])
                    ->withInput($request->except(['file','text','answer_file','answer_text']));
            }
        }

        $imageInfo=['attachments'=>[],'count'=>0,'skipped'=>0,'warning'=>''];
        $sourcePreview=null;
        if ($d['source']==='pdf') {
            try {
                $imageInfo=$diagrams->extract($path,$rows)+['warning'=>''];
            } catch (\Throwable $e) {
                // Text import must still be usable if the optional image tool
                // isn't installed or encounters an unsupported PDF.
                $imageInfo['warning']='Automatic diagram extraction is unavailable. Check pdftohtml or use the page crop tool.';
            }
            try {
                $sourcePreview=$pdfSource->keep($request,$path,max(array_column($rows,'source_page')));
            } catch (\Throwable $e) {
                $imageInfo['warning']=trim($imageInfo['warning'].' Source page crop could not be prepared.');
            }
        }
        $attachments=$imageInfo['attachments'];
        $appendPictures=static function(string $html,array $pics): string {
            foreach ($pics as $pic) {
                $html.='<p><img src="'.e($pic['url']).'" width="'.((int)$pic['width']).'" alt="Imported PDF illustration"></p>';
            }
            return $html;
        };
        $rows = array_map(function ($r,$index) use ($d,$multi,$masters,$attachments,$appendPictures) {
            $value = fn($key,$fallback='') => isset($r[$key]) && $r[$key] !== '' ? (string)$r[$key] : (string)$fallback;
            if ($multi) {
                $key = ExamPdfQuestionParser::subjectKey($r['source_subject'] ?? '');
                $candidates = $key==='' ? collect() : $masters['mappings']->filter(
                    fn($m)=>ExamPdfQuestionParser::subjectKey($m->subject_name)===$key);
                // Leave unknown or ambiguous subjects unassigned for the reviewer.
                $map = $candidates->count()===1 ? (string)$candidates->first()->id : '';
                $chapter = '';
            } else {
                $map = $value('class_subject_id',$d['mapping']);
                $chapter = $value('chapter_id', (string)$map === (string)$d['mapping'] ? ($d['chapter'] ?? '') : '');
            }
            $opts = [];
            foreach(range('a','l') as $letter) {
                $opts[] = $appendPictures(ExamImportHtml::plain($value('option_'.$letter)),$attachments[$index]['option_'.$letter]??[]);
            }
            while (count($opts)>4 && end($opts)==='') {
                array_pop($opts);
            }
            return [
                'source_row'=>$r['source_row'] ?? null, 'source_page'=>$r['source_page'] ?? null, 'notice'=>$r['notice'] ?? '',
                'imported_images'=>array_sum(array_map('count',$attachments[$index]??[])),
                'source_section'=>$r['source_section'] ?? null,
                'section_label'=>$r['section_label'] ?? '',
                'source_subject'=>$r['source_subject'] ?? '',
                'warnings'=>$r['warnings'] ?? [],
                'answer_key'=>$r['answer_key'] ?? null,
                'class_subject_id'=>$map, 'chapter_id'=>$chapter,
                'title'=>$value('title'), 'type'=>$value('type','single'),
                'difficulty'=>$value('difficulty',$d['difficulty']), 'language'=>$value('language',$d['language']),
                'description'=>$appendPictures(ExamImportHtml::plain($value('question')),$attachments[$index]['description']??[]), 'solution'=>ExamImportHtml::plain($value('solution')),
                'options'=>$opts, 'correct_answer'=>$value('correct_answer'), 'numeric_answer'=>$value('numeric_answer'),
                'positive_marks'=>$value('positive_marks',$d['positive_marks']), 'negative_marks'=>$value('negative_marks',$d['negative_marks']),
                'active'=>false,
            ];
        },$rows,array_keys($rows));
        // Provide a first-pass duplicate indicator. The transaction performs the
        // authoritative check again, using the content as corrected in review.
        $validIds = $masters['mappings']->pluck('id')->map(fn($id)=>(int)$id)->all();
        $mappingIds = array_values(array_unique(array_filter(array_map(
            fn($row)=>ctype_digit($row['class_subject_id']) ? (int)$row['class_subject_id'] : 0,
            $rows
        ),fn($id)=>in_array($id,$validIds,true))));
        $known = [];
        if ($mappingIds) {
            foreach (DB::table('exam_questions')->whereIn('class_subject_id',$mappingIds)
                ->select('class_subject_id','language','description')->cursor() as $existing) {
                $known[ExamImportHtml::fingerprint((int)$existing->class_subject_id,$existing->language,ExamImportHtml::clean($existing->description))]=true;
            }
        }
        foreach ($rows as &$row) {
            $key = ExamImportHtml::fingerprint((int)$row['class_subject_id'],$row['language'],$row['description']);
            $row['possible_duplicate'] = $row['class_subject_id'] !== '' && isset($known[$key]);
            if ($row['class_subject_id'] !== '') {
                $known[$key] = true;
            }
        }
        unset($row);
        // Limit the escaped preview, not only the original raw inputs.
        if (strlen(json_encode($rows,JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) > 2000000) {
            return back()->withErrors(['file'=>'The preview is too large. Split the file into smaller batches.']);
        }
        unset($imageInfo['attachments']);
        return response()->view('exam.import-preview',$masters+['rows'=>$rows,'source'=>$d['source'],'multi'=>$multi,
            'imageInfo'=>$imageInfo,'sourcePreview'=>$sourcePreview,'answerInfo'=>$answerInfo,'createTest'=>$request->boolean('create_test')])
            ->header('Cache-Control','private, no-store');
    }

    public function sourcePage(Request $request,string $token,int $page,ExamPdfSource $source)
    {
        return response()->file($source->page($request,$token,$page),[
            'Content-Type'=>'image/jpeg','Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff',
        ]);
    }

    private function correctKeys(string $answer): ?array
    {
        $answer = strtoupper(trim($answer));
        if ($answer === '' || !preg_match('/^[A-L](?:\s*[,;\/+]\s*[A-L])*$/D',$answer)) {
            return null;
        }
        return array_values(array_unique(array_map(fn($part)=>ord(trim($part))-65,preg_split('/[,;\/+]/',$answer))));
    }

    public function commit(Request $request)
    {
        if (strlen($request->getContent()) > 2500000) {
            throw ValidationException::withMessages(['rows'=>'The import is too large. Split it into smaller batches.']);
        }
        $payload = $request->validate([
            'rows'=>'required|array|min:1|max:100','rows.*'=>'required|array',
            'test'=>'nullable|array:name,type_id,duration,instructions|min:1',
            'test.name'=>'required_with:test|string|max:255',
            'test.type_id'=>['required_with:test','integer',Rule::exists('exam_types','id')->where('active',true)],
            'test.duration'=>'required_with:test|integer|min:1|max:1440',
            'test.instructions'=>'nullable|string|max:20000',
        ]);
        $test = $payload['test'] ?? null;
        $masters = $this->masters();
        $errors = [];
        $clean = [];

        foreach ($payload['rows'] as $i => $input) {
            $validator = Validator::make($input,[
                'class_subject_id'=>'required|integer',
                'chapter_id'=>'nullable|integer',
                'title'=>'nullable|string|max:255',
                'type'=>['required',Rule::in(array_keys(ExamImportReader::TYPES))],
                'difficulty'=>'required|in:Easy,Medium,Hard',
                'language'=>'required|in:English,Hindi,Bengali',
                'description'=>'required|string|max:200000',
                'solution'=>'nullable|string|max:200000',
                'numeric_answer'=>'nullable|required_if:type,numeric|numeric',
                'positive_marks'=>'required|numeric|min:0.01|max:1000',
                'negative_marks'=>'required|numeric|min:0|max:1000',
                'active'=>'required|boolean',
                'options'=>'nullable|array|max:12',
                'options.*'=>'nullable|string|max:200000',
                'correct_answer'=>'nullable|string|max:100',
            ]);
            if ($validator->fails()) {
                $errors["rows.$i"]=$validator->errors()->all();
                continue;
            }
            $d = $validator->validated();
            if (!$masters['mappings']->contains('id',$d['class_subject_id'])) {
                $errors["rows.$i"][]='Class / Subject mapping is invalid or inactive.';
            }
            $chapter = $d['chapter_id'] ?? null;
            if ($chapter && !$masters['chapters']->where('class_subject_id',$d['class_subject_id'])->contains('id',$chapter)) {
                $errors["rows.$i"][]='Chapter does not match this class and subject.';
            }

            $description = ExamImportHtml::clean($d['description']);
            $solution = ExamImportHtml::clean($d['solution'] ?? '');
            if (!ExamImportHtml::meaningful($description)) {
                $errors["rows.$i"][]='Question description is empty.';
            }

            $options = [];
            $keys = [];
            if (!in_array($d['type'],['numeric','descriptive'],true)) {
                $options = array_map(fn($v)=>ExamImportHtml::clean($v),array_values($d['options'] ?? []));
                while ($options && !ExamImportHtml::meaningful(end($options))) {
                    array_pop($options);
                }
                $keys = $this->correctKeys($d['correct_answer'] ?? '') ?? [];
                if (count($options)<2 || count(array_filter($options,[ExamImportHtml::class,'meaningful'])) !== count($options)) {
                    $errors["rows.$i"][]='Enter at least two consecutive, nonempty answer options (up to 12).';
                }
                if (!$keys || array_diff($keys,array_keys($options)) || ($d['type']!=='multiple' && count($keys)!==1)) {
                    $errors["rows.$i"][]='Choose valid correct option letters (e.g. A or A,C); a single-answer question needs exactly one.';
                }
            }
            if ($d['type']==='numeric' && (!is_finite((float)$d['numeric_answer']) || strlen((string)$d['numeric_answer'])>255)) {
                $errors["rows.$i"][]='Numerical answer is out of range.';
            }
            if (isset($errors["rows.$i"])) {
                continue;
            }
            $clean[] = [
                'data'=>[
                    'class_subject_id'=>(int)$d['class_subject_id'],
                    'chapter_id'=>$chapter ? (int)$chapter : null,
                    'title'=>$d['title'] ?? null,'type'=>$d['type'],'difficulty'=>$d['difficulty'],'language'=>$d['language'],
                    'description'=>$description,'solution'=>$solution,
                    'numeric_answer'=>$d['type']==='numeric' ? (string)$d['numeric_answer'] : null,
                    'positive_marks'=>$d['positive_marks'],'negative_marks'=>$d['negative_marks'],'active'=>(bool)$d['active'],
                ],
                'options'=>$options,'correct'=>$keys,'index'=>$i,
            ];
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
        // A paper may contain several subjects, but exactly one class.
        $testClass = null;
        if ($test !== null) {
            $classIds = [];
            $subjectIds = [];
            foreach ($clean as $item) {
                $mapping = $masters['mappings']->firstWhere('id',$item['data']['class_subject_id']);
                $classIds[(int)$mapping->class_id] = true;
                $subjectIds[(int)$mapping->subject_id] = true;
            }
            if (count($classIds)!==1) {
                throw ValidationException::withMessages(['test'=>'A test must belong to one class. Adjust the selected question mappings.']);
            }
            if (count($subjectIds)>30) {
                throw ValidationException::withMessages(['test'=>'A test may contain at most 30 subject sections.']);
            }
            $testClass = array_key_first($classIds);
        }
        // Lock each mapping in consistent order to serialize concurrent bulk imports.
        // Compare the stem in the same class / subject and language, including images.
        $result = DB::transaction(function () use ($clean,$test,$testClass,$masters) {
            $ids = array_values(array_unique(array_column(array_column($clean,'data'),'class_subject_id')));
            sort($ids,SORT_NUMERIC);
            $locked=DB::table('exam_class_subjects')->whereIn('id',$ids)->orderBy('id')->lockForUpdate()->pluck('id');
            if ($locked->count()!==count($ids)) {
                throw ValidationException::withMessages(['rows'=>'A class / subject mapping was removed. Start a new import.']);
            }
            $known = [];
            foreach (DB::table('exam_questions')->whereIn('class_subject_id',$ids)->select('id','class_subject_id','language','description')->orderBy('id')->cursor() as $q) {
                $key=ExamImportHtml::fingerprint((int)$q->class_subject_id,$q->language,ExamImportHtml::clean($q->description));
                // Preserve the previous skip-duplicates behaviour for bank-only imports.
                if ($test===null) $known[$key]=true;
                else $known[$key][]=(int)$q->id;
            }
            $created=0;
            $skipped=0;
            $reused=0;
            $seen=[];
            $sections=[];
            foreach ($clean as $item) {
                $d=$item['data'];
                $key=ExamImportHtml::fingerprint($d['class_subject_id'],$d['language'],$d['description']);
                if (isset($known[$key])) {
                    if ($test===null) { ++$skipped; continue; }
                    // A matching stem alone is not enough to reuse a question
                    // in a test: its answers, type and explanation must agree.
                    $id=null;
                    foreach ($known[$key] as $candidate) {
                        $existing=DB::table('exam_questions')->where('id',$candidate)->lockForUpdate()->first();
                        if ($existing && $this->sameImportedQuestion($existing,$item,$key)) {
                            $id=(int)$existing->id;
                            break;
                        }
                    }
                    if ($id===null) {
                        throw ValidationException::withMessages(['rows.'.$item['index']=>'A bank question has the same stem but different options, answer, type or solution. Review the existing Question Bank entry before creating the test; it was not overwritten.']);
                    }
                    ++$reused;
                } else {
                    $id=DB::table('exam_questions')->insertGetId($d+['created_at'=>now(),'updated_at'=>now()]);
                    foreach ($item['options'] as $position=>$content) {
                        DB::table('exam_question_options')->insert(['question_id'=>$id,'content'=>$content,'position'=>$position,'correct'=>in_array($position,$item['correct'],true)]);
                    }
                    $known[$key]=$test===null?true:[(int)$id];
                    ++$created;
                }
                if ($test!==null) {
                    if (isset($seen[$id])) {
                        throw ValidationException::withMessages(['rows.'.$item['index']=>'This question is selected more than once in the proposed test. Deselect the repeated question.']);
                    }
                    $seen[$id]=true;
                    $mapping=$masters['mappings']->firstWhere('id',$d['class_subject_id']);
                    $subject=(int)$mapping->subject_id;
                    if (!isset($sections[$subject])) {
                        $sections[$subject]=['name'=>$mapping->subject_name,'subject_id'=>$subject,'questions'=>[]];
                    }
                    // Keep the reviewed marks in the test, not the reused
                    // bank question's defaults. Preserve order within subject.
                    $sections[$subject]['questions'][]=[
                        'question_id'=>$id,'positive_marks'=>$d['positive_marks'],'negative_marks'=>$d['negative_marks'],
                    ];
                }
            }
            $paperId=null;
            if ($test!==null) {
                // Same transaction: a failure creating the draft also rolls
                // back all newly created questions and their options.
                $paperId=(new ExamPaperWriter())->save([
                    'name'=>$test['name'],'class_id'=>$testClass,'type_id'=>(int)$test['type_id'],
                    'duration'=>(int)$test['duration'],'instructions'=>ExamImportHtml::plain($test['instructions']??''),
                    'status'=>'draft',
                ],array_values($sections));
            }
            return ['created'=>$created,'skipped'=>$skipped,'reused'=>$reused,'paper_id'=>$paperId];
        },3);
        try {
            (new ExamPdfSource())->discard($request);
        } catch (\Throwable $e) {
            report($e); // A cleanup problem must not hide a successful DB commit.
        }
        if ($result['paper_id']!==null) {
            $request->session()->flash('success','Draft test created. '.$result['created'].' new bank question(s); '.$result['reused'].' matching question(s) reused.');
            return response()->json($result+['redirect'=>url('/admin/examinations/tests/'.$result['paper_id'].'/edit')]);
        }
        $request->session()->flash('success', $result['created'].' question(s) imported; '.$result['skipped'].' duplicate(s) skipped.');
        return response()->json($result+['redirect'=>url('/admin/examinations/questions')]);
    }

    private function sameImportedQuestion(object $q,array $item,string $stemKey): bool
    {
        $d=$item['data'];
        if ((int)$q->class_subject_id!==$d['class_subject_id']||$q->language!==$d['language']||$q->type!==$d['type']
            || ExamImportHtml::fingerprint((int)$q->class_subject_id,$q->language,ExamImportHtml::clean($q->description))!==$stemKey
            || trim((string)$q->numeric_answer)!==trim((string)$d['numeric_answer'])) return false;
        $canonical=fn($html)=>ExamImportHtml::fingerprint($d['class_subject_id'],$d['language'],ExamImportHtml::clean($html));
        if ($canonical($q->solution)!==$canonical($d['solution'])) return false;
        $options=DB::table('exam_question_options')->where('question_id',$q->id)->orderBy('position')->get()->values();
        if ($options->count()!==count($item['options'])) return false;
        foreach ($options as $i=>$option) {
            if ((int)$option->position!==$i || $canonical($option->content)!==$canonical($item['options'][$i])
                || (bool)$option->correct!==in_array($i,$item['correct'],true)) return false;
        }
        return true;
    }
}
