<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Shared writer for manual papers and reviewed imports. All writes are atomic. */
final class ExamPaperWriter
{
    public function save(array $paper, array $sections, ?int $id = null, bool $activateDrafts = false): int
    {
        return DB::transaction(function () use ($paper, $sections, $id, $activateDrafts) {
            $publishing = $paper['status'] === 'published';
            if (!DB::table('exam_classes')->where('id',$paper['class_id'])->where('active',true)->exists()
                || !DB::table('exam_types')->where('id',$paper['type_id'])->where('active',true)->exists()) {
                throw ValidationException::withMessages(['class_id'=>'Select an active class and examination type.']);
            }
            if ($id !== null) {
                $old = DB::table('exam_papers')->where('id',$id)->lockForUpdate()->first();
                abort_unless($old,404);
                abort_if($old->status==='published',409,'Published papers are locked.');
            }
            if (!$sections || count($sections)>30) {
                throw ValidationException::withMessages(['sections'=>'Add 1–30 sections.']);
            }

            // Lock selected bank rows in a deterministic order; preserve
            // actual section/question order when writing the snapshots below.
            $questionIds = [];
            foreach ($sections as $section) {
                if (!DB::table('exam_class_subjects as m')->join('exam_subjects as s','s.id','=','m.subject_id')
                    ->where('m.class_id',$paper['class_id'])->where('m.subject_id',$section['subject_id'])->where('s.active',true)->exists()) {
                    throw ValidationException::withMessages(['sections'=>'Each section must use an active subject mapped to the selected class.']);
                }
                $questions = $section['questions'] ?? [];
                if (($publishing && !$questions) || count($questions)>300) {
                    throw ValidationException::withMessages(['sections'=>'Every published section must contain 1–300 questions.']);
                }
                foreach ($questions as $item) {
                    $qid = (int)$item['question_id'];
                    if (isset($questionIds[$qid])) {
                        throw ValidationException::withMessages(['sections'=>'The same bank question cannot be selected twice in a test.']);
                    }
                    $questionIds[$qid] = true;
                }
            }
            if ($publishing && !$questionIds) {
                throw ValidationException::withMessages(['sections'=>'Select questions before publishing.']);
            }
            $questionsById = DB::table('exam_questions as q')->join('exam_class_subjects as m','m.id','=','q.class_subject_id')
                ->whereIn('q.id',array_keys($questionIds))->orderBy('q.id')->select('q.*','m.class_id as bank_class_id','m.subject_id as bank_subject_id')
                ->lockForUpdate()->get()->keyBy('id');
            $optionsById = DB::table('exam_question_options')->whereIn('question_id',array_keys($questionIds))
                ->orderBy('question_id')->orderBy('position')->get()->groupBy('question_id');

            // Validate all references before writing. Draft papers may include
            // draft questions; publication never silently activates them.
            $snapshots = [];
            foreach ($sections as $section) {
                foreach ($section['questions'] ?? [] as $item) {
                    $qid = (int)$item['question_id'];
                    $q = $questionsById->get($qid);
                    if (!$q || (int)$q->bank_class_id !== (int)$paper['class_id'] || (int)$q->bank_subject_id !== (int)$section['subject_id']) {
                        throw ValidationException::withMessages(['sections'=>'Question #'.$qid.' is unavailable or does not match the section class and subject.']);
                    }
                    $options = $optionsById->get($qid,collect())->values();
                    if ($publishing) {
                        $this->assertPublishable($q,$options->all());
                        if (!$q->active) {
                            if (!$activateDrafts) {
                                throw ValidationException::withMessages(['sections'=>'Question #'.$qid.' is Draft. Activate the reviewed questions in the bank, or tick the explicit activation confirmation before publishing.']);
                            }
                            DB::table('exam_questions')->where('id',$qid)->update(['active'=>true,'updated_at'=>now()]);
                            $q->active = true;
                            $q->updated_at = now();
                        }
                    }
                    $snapshotQuestion = (array)$q;
                    unset($snapshotQuestion['bank_class_id'],$snapshotQuestion['bank_subject_id']);
                    $snapshots[$qid] = json_encode(['question'=>$snapshotQuestion,'options'=>$options],JSON_THROW_ON_ERROR);
                }
            }
            $paper['updated_at'] = now();
            if ($id !== null) {
                DB::table('exam_papers')->where('id',$id)->update($paper);
                // Published papers have already been rejected under a row lock.
                DB::table('exam_sections')->where('paper_id',$id)->delete();
            } else {
                $id = DB::table('exam_papers')->insertGetId($paper+['created_at'=>now()]);
            }
            foreach (array_values($sections) as $i=>$section) {
                $sid = DB::table('exam_sections')->insertGetId(['paper_id'=>$id,'name'=>$section['name'],'subject_id'=>$section['subject_id'],'position'=>$i]);
                foreach (array_values($section['questions'] ?? []) as $j=>$item) {
                    $qid = (int)$item['question_id'];
                    DB::table('exam_paper_questions')->insert([
                        'section_id'=>$sid,'question_id'=>$qid,'position'=>$j,
                        'positive_marks'=>$item['positive_marks'],'negative_marks'=>$item['negative_marks'],
                        'snapshot'=>$snapshots[$qid],
                    ]);
                }
            }
            return (int)$id;
        },3);
    }

    private function assertPublishable(object $q, array $options): void
    {
        $valid = ExamImportHtml::meaningful(ExamImportHtml::clean($q->description));
        if ($q->type==='numeric') {
            $valid = $valid && is_numeric($q->numeric_answer) && is_finite((float)$q->numeric_answer);
        } elseif ($q->type!=='descriptive') {
            $valid = $valid && in_array($q->type,['single','multiple','assertion','match','boolean'],true)
                && count($options)>=2 && count($options)<=12;
            $correct = 0;
            foreach ($options as $i=>$option) {
                $valid = $valid && (int)$option->position===$i && ExamImportHtml::meaningful(ExamImportHtml::clean($option->content));
                if ($option->correct) ++$correct;
            }
            $valid = $valid && $correct>=1 && ($q->type==='multiple'||$correct===1);
        }
        if (!$valid) {
            throw ValidationException::withMessages(['sections'=>'Question #'.$q->id.' has incomplete content or an invalid answer. Correct it in the Question Bank before publishing.']);
        }
    }
}
