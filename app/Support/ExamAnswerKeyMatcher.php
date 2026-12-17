<?php

namespace App\Support;

/** Never infer an answer from a damaged question number or an ambiguous key. */
final class ExamAnswerKeyMatcher
{
    private function matchesSubject(array $row, array $key): bool
    {
        $subject = ExamPdfQuestionParser::subjectKey($row['source_subject'] ?? '');
        return $key['subject'] === '' || $subject === '' || $subject === $key['subject'];
    }

    public function match(array $rows, array $keys, string $mode): array
    {
        $counts = [];
        $globalCounts = array_count_values(array_column($rows,'source_row'));
        foreach ($rows as $row) {
            $group = (string)($row['source_section'] ?? '');
            $n = $row['source_row'];
            $counts[$group][$n] = ($counts[$group][$n] ?? 0) + 1;
        }
        $keyByNumber = [];
        foreach ($keys as $i => $key) $keyByNumber[$key['number']][$i] = $key;

        // Review-order matching is explicit, not a fallback. It requires a
        // complete 1..N answer key and matching known subject boundaries.
        $orderValid = $mode === 'order' && count($rows) === count($keys)
            && count($keyByNumber) === count($rows);
        if ($orderValid) {
            foreach ($rows as $i => $row) {
                $candidates = $keyByNumber[$i+1] ?? [];
                if (count($candidates)!==1 || !$this->matchesSubject($row,reset($candidates))) {
                    $orderValid = false;
                    break;
                }
            }
        }
        $info = ['entries'=>count($keys),'matched'=>0,'review'=>0,'missing'=>0,'unused'=>0,'mode'=>$mode,'order_valid'=>$orderValid];
        $previous = [];
        $damaged = [];
        $used = [];
        foreach ($rows as $i => &$row) {
            $group = (string)($row['source_section'] ?? '');
            $n = $row['source_row'];
            if ($counts[$group][$n]>1 || (isset($previous[$group]) && $n!==$previous[$group]+1)) {
                $damaged[$group] = true;
            }
            $previous[$group] = $n;
            $number = $mode==='order' ? $i+1 : $n;
            $candidates = array_filter($keyByNumber[$number] ?? [], fn($k)=>$this->matchesSubject($row,$k));
            $row['answer_key'] = ['status'=>'missing','number'=>$number,'answer'=>'','solution'=>'','message'=>'No matching key entry. Enter an answer manually.'];
            if (count($candidates)!==1) {
                if ($candidates) {
                    $row['answer_key']['status']='review';
                    $row['answer_key']['message']='Multiple answer entries match this number; verify manually.';
                }
            } else {
                $id = array_key_first($candidates);
                $key = $candidates[$id];
                $meta = ['status'=>'review','number'=>$number,'answer'=>$key['answer'],'solution'=>$key['solution'],'message'=>''];
                $reason = '';
                if ($mode==='order' && !$orderValid) {
                    $reason = 'Review-order mode requires a complete key numbered 1 to the question count, with matching subject boundaries. No answer applied.';
                } elseif ($mode==='number' && isset($damaged[$group])) {
                    $reason = 'Question numbering is damaged or interrupted in this section. Verify against the original; no answer applied.';
                } elseif ($mode==='number' && $globalCounts[$n]>1) {
                    // Duplicate numbers across sections can only be resolved
                    // using an explicit, unique subject for each entry.
                    $subject = ExamPdfQuestionParser::subjectKey($row['source_subject'] ?? '');
                    $sameSubject = array_filter($rows, fn($r)=>$r['source_row']===$n && ExamPdfQuestionParser::subjectKey($r['source_subject'] ?? '')===$subject);
                    if ($subject==='' || $key['subject']!==$subject || count($sameSubject)!==1) {
                        $reason='Question number is not unique and the subject does not resolve it. No answer applied.';
                    }
                }
                if (!$reason && isset($used[$id])) $reason='Answer entry has already been matched to another question.';
                $existing = trim($row['correct_answer'] ?? '');
                $existingSolution = trim($row['solution'] ?? '');
                if (!$reason && $existing!=='' && ExamAnswerKeyParser::letters($existing)!==$key['answer']) {
                    $reason='Separate answer conflicts with the existing key; existing answer retained. Verify manually.';
                }
                if (!$reason && $key['solution']!=='' && $existingSolution!=='' && $existingSolution!==$key['solution']) {
                    $reason='Separate explanation conflicts with the existing solution; original content retained. Verify manually.';
                }
                if (!$reason && in_array($row['type'] ?? 'single',['numeric','descriptive'],true)) {
                    $reason='MCQ key cannot be applied to a numerical or descriptive question.';
                }
                if (!$reason && str_contains($key['answer'],',') && !in_array($row['type'] ?? 'single',['single','multiple'],true)) {
                    $reason='Multiple correct options conflict with the question type. Verify manually.';
                }
                if ($reason) {
                    $meta['message']=$reason;
                } else {
                    $row['correct_answer']=$key['answer'];
                    if ($key['solution']!=='') $row['solution']=$key['solution'];
                    if (str_contains($key['answer'],',')) $row['type']='multiple';
                    $meta['status']='matched';
                    $meta['message']=$mode==='order' ? 'Matched by review order; confirm the visible question number.' : 'Matched by source number and subject when available.';
                    $used[$id]=true;
                }
                $row['answer_key']=$meta;
            }
            ++$info[$row['answer_key']['status']];
        }
        unset($row);
        $info['unused']=count($keys)-count($used);
        return ['rows'=>$rows,'info'=>$info];
    }
}
