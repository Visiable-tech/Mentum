<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClassroomPrograms
{
    public const STREAMS = ['IIT-JEE','NEET','Foundation','Board'];
    public const CLASSES = ['7','8','9','10','11','12','Dropper'];
    public const SECTIONS = [
        'highlights'=>'Course highlights', 'planner'=>'Academic planner', 'teaching'=>'Teaching methodology',
        'digital'=>'Digital learning and support', 'results'=>'Results and achievements',
        'testimonials'=>'Student testimonials', 'faqs'=>'Frequently asked questions',
    ];

    public static function classLabel($class): string {
        return $class === 'Dropper' ? 'Class 12 pass / Dropper' : 'Class '.$class;
    }

    public static function fromRow($row, ?array $profile = null): array {
        $legacy = json_decode($row->content, true) ?: [];
        $exam = $legacy['exam'] ?? 'Foundation';
        $class = (string)($legacy['class'] ?? '');
        $title = $legacy['title'] ?? $row->slug;
        $stream = in_array($exam, self::STREAMS, true) ? $exam : 'Foundation';
        $focus = match ($stream) {
            'IIT-JEE' => 'engineering entrance preparation, with Mathematics, Physics and Chemistry',
            'NEET' => 'medical entrance preparation, with Biology, Physics and Chemistry',
            default => 'school-level concepts, problem solving and exam preparation',
        };
        $stage = match ($class) {
            '11' => 'Build a strong base in Class 11 while developing a consistent study routine.',
            '12' => 'Strengthen Class 12 concepts and revise earlier topics through focused practice.',
            'Dropper' => 'Revisit core concepts, identify weak areas and develop examination readiness.',
            default => 'Build confidence in school subjects and strengthen analytical thinking.',
        };
        $starter = [
            'batch_name'=>'', 'target_year'=>null, 'session_label'=>'', 'tagline'=>$stage,
            'description'=>!empty($legacy['description']) && is_string($legacy['description']) ? $legacy['description'] : '<p>'.e($stage.' This Mentum classroom programme focuses on '.$focus.'.').'</p>',
            'hero_image'=>'', 'planner_url'=>'', 'planner_intro'=>'Ask our centre for the detailed teaching calendar and practice schedule.',
            'fee_notes'=>'Contact the centre for the approved fee schedule and applicable terms.',
            'teaching_intro'=>'A structured approach to concept learning and regular practice.',
            'digital_intro'=>'Explore available digital practice and academic support with the centre.',
            'scholarship_title'=>'Explore Mentum scholarships', 'scholarship_text'=>'Find out about available scholarship opportunities and eligibility.',
            'highlights'=>[['Concept-based learning','Develop a clear understanding of important topics.'],['Structured practice','Apply concepts through regular problem solving.'],['Assessment and revision','Review progress and revisit areas needing attention.']],
            'planner'=>[['Syllabus plan','Discuss the chapter sequence and completion plan with the centre.'],['Practice and revision','Set learning milestones and revision goals.'],['Test schedule','Check the programme assessment plan before enrolling.']],
            'teaching'=>[['Classroom instruction','Learn through guided concept discussion and worked examples.'],['Question practice','Practise a range of questions to strengthen application skills.'],['Doubt support','Discuss difficult concepts with the academic team.']],
            'digital'=>[['Online examination practice','Ask about CBT practice tests assigned to your programme.'],['Learning progress','Review available test results and discuss improvement areas with your mentors.'],['Academic guidance','Contact the centre to learn what digital resources and doubt support are available.']], 'results'=>[], 'testimonials'=>[], 'faqs'=>[],
        ];
        if ($profile !== null) $starter = array_replace($starter, $profile);
        return $starter + ['id'=>(int)$row->id,'slug'=>$row->slug,'title'=>$title,'exam'=>$stream,'class'=>$class,'active'=>(bool)$row->active,
            'duration'=>$legacy['duration']??'', 'subjects'=>$legacy['subjects']??'', 'hours'=>$legacy['hours']??'',
            'seo_title'=>$legacy['seo_title']??'', 'seo_description'=>$legacy['seo_description']??''];
    }

    public static function all(bool $activeOnly = true): \Illuminate\Support\Collection {
        $rows = DB::table('batches')->when($activeOnly, fn($q)=>$q->where('active',true))->orderBy('id')->get();
        $profiles = Schema::hasTable('classroom_program_profiles') ? DB::table('classroom_program_profiles')->pluck('content','batch_id') : collect();
        return $rows->map(fn($row)=>self::fromRow($row, json_decode($profiles[$row->id]??'null',true)))
            ->sortBy(fn($p)=>sprintf('%02d-%02d-%s',array_search($p['exam'],self::STREAMS,true),array_search($p['class'],self::CLASSES,true),$p['title']))->values();
    }

    public static function find(string $slug): array {
        $p = self::all()->firstWhere('slug',$slug);
        abort_unless($p,404);
        return $p;
    }

    public static function fees(int $id, bool $approved = true) {
        return DB::table('classroom_fee_options')->where('batch_id',$id)->when($approved,fn($q)=>$q->where('approved',true))->orderBy('id')->get();
    }
    public static function dates(int $id, bool $active = true) {
        return DB::table('classroom_batch_dates')->where('batch_id',$id)->when($active,fn($q)=>$q->where('active',true)->whereDate('starts_on','>=',now('Asia/Kolkata')->toDateString()))->orderBy('starts_on')->get();
    }
    public static function money(int $paise): string {
        $negative=$paise<0;
        $paise=abs($paise);
        $whole=(string)intdiv($paise,100);
        $tail=substr($whole,-3);
        $head=substr($whole,0,-3);
        $groups=[];
        while (strlen($head)>2) {
            array_unshift($groups,substr($head,-2));
            $head=substr($head,0,-2);
        }
        if ($head!=='') array_unshift($groups,$head);
        $groups[]=$tail;
        return ($negative?'-':'').'₹'.implode(',',$groups).($paise%100 ? '.'.str_pad((string)($paise%100),2,'0',STR_PAD_LEFT) : '');
    }
    public static function total($fee): int { return (int)$fee->admission_paise+(int)$fee->tuition_paise+(int)$fee->registration_paise; }

    public static function discount(int $batch, string $code, int $total): array {
        $code=strtoupper(trim($code));
        if ($code==='') return ['code'=>null,'discount_paise'=>0];
        $coupon=DB::table('classroom_coupons')->where('batch_id',$batch)->where('code',$code)->where('active',true)
            ->where(fn($q)=>$q->whereNull('valid_until')->orWhereDate('valid_until','>=',now('Asia/Kolkata')->toDateString()))->first();
        if (!$coupon) throw \Illuminate\Validation\ValidationException::withMessages(['coupon'=>'This coupon is not valid for the selected programme.']);
        return ['code'=>$coupon->code,'discount_paise'=>min((int)$coupon->discount_paise,$total)];
    }

    public static function safeUrl(?string $url): ?string {
        if (!$url) return null;
        if (preg_match('~^/(?![/\\\\])[^\s\\\\]*$~D',$url)) return $url;
        if (filter_var($url,FILTER_VALIDATE_URL) && parse_url($url,PHP_URL_SCHEME)==='https') return $url;
        return null;
    }
}
