<?php

namespace App\Support;

/** Page layout content only. Course identity, fees, registrations and enrolments remain separate. */
final class ClassroomPageContent
{
    public const SECTIONS = [
        'highlights'=>'Course highlights', 'planner'=>'Planner', 'teaching'=>'Classroom teaching',
        'digital'=>'Retired learning support (preserved)', 'app_features'=>'Online learning app',
        'result_banners'=>'Student result banners', 'testimonials'=>'Student reviews',
    ];
    // [Admin label, type, default]. Image fields each have an independently editable alt field.
    public const GROUPS = [
        'banner'=>[
            'batch_name'=>['Batch name / fallback banner headline','text',''],
            'hero_prefix'=>['Optional headline first line','text',''],
            'hero_accent'=>['Optional highlighted orange line','text',''],
            'hero_suffix'=>['Optional headline last line','text',''], 'tagline'=>['Banner description','textarea',''],
            'hero_kicker'=>['Target year label','text','Target year'],
            'hero_show_text'=>['Overlay live headline and description on banner','boolean',true],
            'hero_image'=>['Full-width desktop banner','image','/assets/mentum-classroom-v2/hero-illustration.jpg'], 'hero_alt'=>['Desktop banner alt text','text','Illustrative student studying with books in a classroom'],
            'hero_mobile_image'=>['Optional mobile banner','image','/assets/mentum-classroom-v2/student-illustration.jpg'], 'hero_mobile_alt'=>['Mobile banner alt text','text','Illustrative student studying with books'],
        ],
        'enquiry'=>[
            'enquiry_title'=>['Form title','text','Free counselling'],
            'enquiry_text'=>['Form description','textarea','& scholarship guidance'],
            'enquiry_name_label'=>['Student name label','text','Student name'],
            'enquiry_email_label'=>['Email label','text','Email address'],
            'enquiry_mobile_label'=>['Mobile label','text','Mobile number'],
            'enquiry_class_label'=>['Class label','text','Class'],
            'enquiry_course_label'=>['Course label','text','Course'],
            'enquiry_state_label'=>['State label','text','State'],
            'enquiry_states'=>['State options (one per line)','textarea',"West Bengal\nOther"],
            'enquiry_submit_label'=>['Submit button','text','Submit now'],
            'enquiry_success'=>['Enquiry confirmation message','text','Thank you. Our team will contact you.'],
        ],
        'overview'=>[
            'page_title'=>['Page heading','text',''], 'page_intro'=>['Page introduction','textarea',''],
            'filter_title'=>['Filter heading','text','Filter by programme'],
            'filter_all_label'=>['All programmes link','text','All programmes'],
            'tab_overview'=>['Overview tab','text','Course description'],
            'tab_planner'=>['Planner tab','text','Planner'],
            'tab_fees'=>['Fee tab','text','Fee structure'],
            'tab_teaching'=>['Teaching tab','text','Teaching approach'],
            'tab_digital'=>['Learning app tab','text','Learning app'],
            'tab_results'=>['Optional results tab','text','Results'],
            'tab_reviews'=>['Optional reviews tab','text',''],
            'description_title'=>['Description heading','text','Course description'],
            'description'=>['Course description','rich',''],
            'highlights_title'=>['Highlights heading','text','Course highlights'],
        ],
        'planner'=>[
            'planner_title'=>['Planner heading','text','Planner'],
            'planner_intro'=>['Planner introduction','textarea',''],
            'planner_enrol_label'=>['Enrol button label','text','Enrol now'], 'planner_enrol_url'=>['Enrol button URL (blank = registration)','url',''],
            'planner_pdf_label'=>['Planner PDF button label','text','Planner PDF'], 'planner_url'=>['Planner PDF URL','pdf',''],
        ],
        'fees'=>[
            'fees_title'=>['Fee section heading','text','Course fees'],
            'fees_subtitle'=>['Fee section subtitle','text','Offline classroom programme'],
            'fees_badge'=>['Fee card label','text','Classroom programme'],
            'fees_intro'=>['Fee card description','textarea','Offline learning at the Mentum centre'],
            'fees_col_duration'=>['Duration/option column','text','Course duration / option'],
            'fees_col_admission'=>['Admission fee column','text','Admission / kit fee'],
            'fees_col_tuition'=>['Tuition column','text','Tuition fee'],
            'fees_col_registration'=>['Registration column','text','Registration fee'],
            'fees_col_total'=>['Total column','text','Total fee'],
            'fees_empty'=>['No fees message','textarea','Contact the Mentum centre for the current programme fee structure.'],
            'fee_notes'=>['Additional general fee terms (optional)','rich','Contact the centre for the approved fee schedule and applicable terms.'],
            'fees_button_label'=>['Fee action label','text','Register now'], 'fees_button_url'=>['Fee action URL (blank = registration)','url',''],
            'dates_button_label'=>['Batch dates button','text','View batch dates'],
            'dates_title'=>['Batch dates heading','text','Upcoming batch dates'], 'dates_empty'=>['No dates message','text','New batch dates will be announced by the centre.'],
        ],
        'teaching'=>[
            'teaching_kicker'=>['Banner caption','text','Classroom programme'], 'teaching_title'=>['Section title','text','Learn with Mentum'],
            'teaching_intro'=>['Introduction','textarea',''], 'teaching_image'=>['Section banner image','image','/assets/mentum-classroom-v2/classroom-illustration.jpg'], 'teaching_alt'=>['Banner alt text','text','Illustration of classroom teaching'],
        ],
        'digital'=>[
            'digital_kicker'=>['Banner caption','text','Learning support'], 'digital_title'=>['Section title','text','Study beyond the classroom'],
            'digital_intro'=>['Introduction','textarea',''], 'digital_image'=>['Section banner image','image','/assets/mentum-classroom-v2/learning-illustration.jpg'], 'digital_alt'=>['Banner alt text','text','Illustrative digital learning dashboard'],
        ],
        'app_features'=>[
            'app_kicker'=>['Banner caption','text','Digital learning'], 'app_title'=>['Section title','text','Learn with the Mentum learning app'],
            'app_intro'=>['Introduction','textarea',''], 'app_image'=>['Section banner image','image','/assets/mentum-classroom-v2/learning-illustration.jpg'], 'app_alt'=>['Banner alt text','text','Illustrative learning app dashboard, not an actual Mentum screenshot'],
        ],
        'result_banners'=>[
            'results_enabled'=>['Show student results when banners are available','boolean',true],
            'results_title'=>['Result section heading','text','Student results'],
        ],
        'testimonials'=>[
            'testimonials_title'=>['Heading','text','Why students choose Mentum'],
            'testimonials_empty'=>['Empty review heading','text','Student testimonials'],
            'testimonials_empty_text'=>['Empty review message','text','Verified student feedback will be displayed here.'],
        ],
        'scholarship'=>[
            'scholarship_kicker'=>['MSAT banner small heading','text','Mentum Scholarship Test'],
            'scholarship_headline'=>['MSAT banner large heading','text','MSAT'],
            'scholarship_title'=>['MSAT banner subtitle','text','Your talent. Your opportunity.'],
            'scholarship_text'=>['MSAT banner description','textarea','Explore scholarship opportunities at Mentum.'],
            'scholarship_image'=>['Full-width MSAT banner artwork','image','/assets/mentum-classroom-v2/msat-illustration.jpg'], 'scholarship_alt'=>['MSAT banner alt text','text','Illustrative student holding books'],
            'scholarship_show_text'=>['Overlay live heading, description and button on artwork','boolean',true],
            'scholarship_button_label'=>['MSAT button / link label','text','Register for MSAT'],
            'scholarship_url'=>['MSAT banner destination URL','url','/msat'],
        ],
    ];
    public const IMAGE_ALTS = ['hero_image'=>'hero_alt','hero_mobile_image'=>'hero_mobile_alt','teaching_image'=>'teaching_alt',
        'digital_image'=>'digital_alt','app_image'=>'app_alt','scholarship_image'=>'scholarship_alt'];

    public static function fields(): array {
        return array_merge(...array_values(self::GROUPS));
    }

    public static function defaults(array $base): array {
        $p=[];
        foreach(self::fields() as $key=>$field) $p[$key]=$field[2];
        $p['page_title']=$base['title']??'';
        $p['page_intro']=$base['tagline']??'';
        foreach(['batch_name','tagline','description','planner_intro','fee_notes','teaching_intro','digital_intro','scholarship_title','scholarship_text'] as $k) {
            if (isset($base[$k]) && is_string($base[$k])) $p[$k]=$base[$k];
        }
        $p['session_label']=''; $p['target_year']=null;
        foreach(self::SECTIONS as $key=>$label) $p[$key]=self::rows($base[$key]??[]);
        $p['fee_note_lines']=[];
        // Draft, neutral copy (no unverified lecture counts, fees, ranks or app capabilities).
        if (!$p['app_features']) $p['app_features']=self::rows([
            ['Access to video lectures','Ask the centre about available live sessions and recorded lessons for your programme.'],
            ['Instant doubt resolution','Ask your mentors about the available academic doubt-support channels.'],
            ['Performance statistics','Review available mock test and practice feedback with your mentors.'],
        ]);
        return $p;
    }

    public static function rows(array $rows): array {
        $out=[];
        foreach($rows as $row) {
            if(!is_array($row)) continue;
            $title=(string)($row['title']??$row[0]??'');
            $image=(string)($row['image']??$row[2]??'');
            if($title==='') continue;
            $out[]=['title'=>$title,'text'=>(string)($row['text']??$row[1]??''),'image'=>$image,
                'alt'=>(string)($row['alt']??($image!==''?$title:'')), 'subtitle'=>(string)($row['subtitle']??'')];
        }
        return $out;
    }

    public static function fromLegacy(array $base, array $legacy): array {
        $p=self::defaults($base);
        foreach(array_keys($p) as $key) {
            if(!array_key_exists($key,$legacy)) continue;
            if(isset(self::SECTIONS[$key])) $p[$key]=self::rows(is_array($legacy[$key])?$legacy[$key]:[]);
            elseif(is_scalar($legacy[$key]) || $legacy[$key]===null) $p[$key]=$legacy[$key];
        }
        if(array_key_exists('hero_image',$legacy) && empty($legacy['hero_image'])) $p['hero_image']=self::fields()['hero_image'][2];
        if(!empty($legacy['hero_image'])) {
            $p['hero_alt']=!empty($legacy['hero_alt'])?$legacy['hero_alt']:($p['batch_name'] ?: ($base['title']??'Mentum classroom programme'));
            $p['hero_show_text']=false;
            // Do not substitute the illustrative mobile portrait for an existing custom banner.
            if(!array_key_exists('hero_mobile_image',$legacy)) { $p['hero_mobile_image']=''; $p['hero_mobile_alt']=''; }
        }
        return $p;
    }

    /** Only deliberately published, valid result artwork can appear on the course page. */
    public static function visibleResultBanners(array $p): array {
        if (empty($p['results_enabled'])) return [];
        return array_values(array_filter(self::rows($p['result_banners']??[]),fn($row)=>
            ClassroomPrograms::safeUrl($row['image']) && trim($row['alt'])!==''));
    }

    public static function legacyFromV2(array $p): array {
        $legacy=array_intersect_key($p,array_flip(['batch_name','target_year','session_label','tagline','hero_image','planner_url','planner_intro','fee_notes','teaching_intro','digital_intro','scholarship_title','scholarship_text','description']));
        foreach(['highlights','planner','teaching','digital','testimonials'] as $key) {
            $legacy[$key]=array_map(fn($r)=>[$r['title'],$r['text'],$r['image']],self::rows($p[$key]??[]));
        }
        return $legacy+['results'=>[],'faqs'=>[]];
    }
}
