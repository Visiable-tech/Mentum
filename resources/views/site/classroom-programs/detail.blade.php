@php
    $pr=$program;
    $cover=\App\Support\ClassroomPrograms::safeUrl($pr['hero_image']);
    $mobileCover=\App\Support\ClassroomPrograms::safeUrl($pr['hero_mobile_image']);
    $registration=route('classroom.registration',['program'=>$pr['slug']]);
    $showApp=($pr['app_image'] || $pr['app_intro'] || count($pr['app_features']));
    $resultBanners=\App\Support\ClassroomPageContent::visibleResultBanners($pr);
    $tabs=['overview'=>$pr['tab_overview'],'planner'=>$pr['tab_planner'],'fees'=>$pr['tab_fees'],'teaching'=>$pr['tab_teaching']];
    if($showApp) $tabs['app']=$pr['tab_digital'];
    if(count($resultBanners)) $tabs['results']=$pr['tab_results'];
    $tabs['reviews']=$pr['tab_reviews'];
@endphp
@include('site.common.header',[
    'pageTitle'=>$pr['seo_title'] ?: $pr['title'].' | Mentum Howrah',
    'pageDescription'=>$pr['seo_description'] ?: \Illuminate\Support\Str::limit(strip_tags($pr['description']),160),
    'pageCanonical'=>route('classroom.batch',$pr['slug'])
])
<link rel="stylesheet" href="{{ asset('css/mentum-classroom-v2.css') }}?v=16.1">
<main class="mc-v2">
    <section class="mv-hero{{ ($cover||$mobileCover)?' mv-artwork':'' }}{{ ($cover||$mobileCover)&&!$pr['hero_show_text']?' mv-full-art':'' }}">
        @if($cover || $mobileCover)
            <picture class="mv-hero-picture">
                @if($mobileCover)<source media="(max-width:767px)" srcset="{{ $mobileCover }}">@endif
                <img src="{{ $cover?:$mobileCover }}" alt="{{ $cover?$pr['hero_alt']:$pr['hero_mobile_alt'] }}" @if($mobileCover) data-mobile-alt="{{ $pr['hero_mobile_alt'] }}" data-desktop-alt="{{ $cover?$pr['hero_alt']:$pr['hero_mobile_alt'] }}" @endif fetchpriority="high" decoding="async">
            </picture>
        @endif
        <div class="mv-shell mv-hero-layout">
            <div class="mv-hero-copy" @if(($cover||$mobileCover)&&!$pr['hero_show_text']) hidden @endif>
                    @if($pr['target_year'])<span class="mv-target">{{ $pr['hero_kicker'] }} {{ $pr['target_year'] }}</span>@endif
                    <h2>@if($pr['hero_prefix'] || $pr['hero_accent'] || $pr['hero_suffix'])
                        @if($pr['hero_prefix'])<span>{{ $pr['hero_prefix'] }}</span>@endif
                        @if($pr['hero_accent'])<span class="mv-hero-accent">{{ $pr['hero_accent'] }}</span>@endif
                        @if($pr['hero_suffix'])<span>{{ $pr['hero_suffix'] }}</span>@endif
                    @else{{ $pr['batch_name'] ?: $pr['title'] }}@endif</h2>
                    @if($pr['tagline'])<p>{{ $pr['tagline'] }}</p>@endif
                    @if($pr['subjects'])<small>{{ $pr['subjects'] }}</small>@endif
            </div>
            <div class="mv-hero-form">@include('site.classroom-programs.enquiry')</div>
        </div>
    </section>
    <div class="mv-shell">
        <div class="mv-page-intro">
            <h1>{{ $pr['page_title'] ?: $pr['title'] }}</h1>
            @if($pr['page_intro'])<p>{{ $pr['page_intro'] }}</p>@endif
        </div>
        <div class="mv-layout">
            <aside class="mv-filter">
                <h2>{{ $pr['filter_title'] }}</h2>
                @foreach($programs->groupBy('exam') as $exam=>$group)
                    <details @if($exam===$pr['exam']) open @endif>
                        <summary>{{ $exam }}</summary>
                        @foreach($group as $option)
                            <a href="{{ route('classroom.batch',$option['slug']) }}" @if($option['id']===$pr['id']) aria-current="page" @endif>{{ \App\Support\ClassroomPrograms::classLabel($option['class']) }}</a>
                        @endforeach
                    </details>
                @endforeach
                <a class="mv-filter-all" href="{{ route('classroom.index') }}">{{ $pr['filter_all_label'] }}</a>
            </aside>
            <div class="mv-content">
                <nav class="mv-tabs" aria-label="Course sections">
                    @foreach($tabs as $key=>$label)
                        @if($label!=='')<a href="#mv-{{ $key }}" @if($loop->first) aria-current="location" @endif>{{ $label }}</a>@endif
                    @endforeach
                </nav>
                <section class="mv-card" id="mv-overview">
                    <h2>{{ $pr['description_title'] }}</h2>
                    <div class="mv-rich">{!! \App\Support\BlogHtml::clean($pr['description']) !!}</div>
                    @if(count($pr['highlights']))
                        <h3>{{ $pr['highlights_title'] }}</h3>
                        <div class="mv-highlights">@include('site.classroom-programs.rows',['items'=>$pr['highlights'],'variant'=>'highlight'])</div>
                    @endif
                </section>
                <section class="mv-planner" id="mv-planner">
                    <h2>{{ $pr['planner_title'] }}</h2>
                    @if($pr['planner_intro'])<p class="mv-planner-intro">{{ $pr['planner_intro'] }}</p>@endif
                    <div class="mv-planner-list">@include('site.classroom-programs.rows',['items'=>$pr['planner'],'variant'=>'planner'])</div>
                    <div class="mv-planner-actions">
                        @if($pr['planner_enrol_label'])<a class="mv-btn mv-btn-white" href="{{ \App\Support\ClassroomPrograms::safeUrl($pr['planner_enrol_url']) ?: $registration }}">{{ $pr['planner_enrol_label'] }}</a>@endif
                        @if(\App\Support\ClassroomPrograms::safeUrl($pr['planner_url']) && $pr['planner_pdf_label'])<a class="mv-btn mv-btn-white" href="{{ $pr['planner_url'] }}" target="_blank" rel="noopener">{{ $pr['planner_pdf_label'] }}</a>@endif
                    </div>
                </section>
                <section class="mv-fees-section" id="mv-fees">
                    @include('site.classroom-programs.fees',['fees'=>$fees,'pr'=>$pr])
                    <details class="mv-dates">
                        <summary><strong>{{ $pr['dates_title'] }}</strong><span>{{ $pr['dates_button_label'] }}</span></summary>
                        @forelse($dates as $date)
                            <div class="mv-date"><strong>{{ $date->label }}</strong><time datetime="{{ $date->starts_on }}">{{ \Illuminate\Support\Carbon::parse($date->starts_on)->format('d M Y') }}</time>@if($date->session_label)<small>{{ $date->session_label }}</small>@endif</div>
                        @empty<p>{{ $pr['dates_empty'] }}</p>@endforelse
                    </details>
                </section>
                @include('site.classroom-programs.feature-section',['key'=>'teaching','id'=>'mv-teaching','variant'=>'navy'])
                @if($showApp)
                    @include('site.classroom-programs.feature-section',['key'=>'app','id'=>'mv-app','variant'=>'app','items'=>$pr['app_features']])
                @endif
                @if(count($resultBanners))
                    @include('site.classroom-programs.results',['banners'=>$resultBanners])
                @endif
                <section class="mv-reviews" id="mv-reviews" data-mv-reviews>
                    <h2>{{ $pr['testimonials_title'] }}</h2>
                    @forelse($pr['testimonials'] as $review)
                        <article data-mv-review @if(!$loop->first) hidden @endif>
                            @php($photo=\App\Support\ClassroomPrograms::safeUrl($review['image']))
                            @if($photo)<img class="mv-review-photo" data-mv-review-photo src="{{ $photo }}" alt="{{ $review['alt'] }}" loading="lazy">@endif
                            <span class="mv-review-avatar" data-mv-review-avatar aria-hidden="true" @if($photo) hidden @endif></span>
                            <h3>{{ $review['title'] }}</h3>
                            @if($review['subtitle'])<p class="mv-review-role">{{ $review['subtitle'] }}</p>@endif
                            <div class="mv-rich">{!! \App\Support\BlogHtml::clean($review['text']) !!}</div>
                        </article>
                    @empty
                        <span class="mv-review-avatar" aria-hidden="true"></span><h3>{{ $pr['testimonials_empty'] }}</h3><p>{{ $pr['testimonials_empty_text'] }}</p>
                    @endforelse
                    @if(count($pr['testimonials'])>1)<div class="mv-review-controls"><button type="button" data-mv-review-step="-1" aria-label="Previous testimonial">‹</button><button type="button" data-mv-review-step="1" aria-label="Next testimonial">›</button></div>@endif
                </section>
                @php($msat=\App\Support\ClassroomPrograms::safeUrl($pr['scholarship_url'])?:url('/msat'))
                <a class="mv-msat{{ \App\Support\ClassroomPrograms::safeUrl($pr['scholarship_image'])?' mv-msat-art':'' }}{{ $pr['scholarship_show_text']?' mv-msat-text':'' }}" href="{{ $msat }}" aria-label="{{ $pr['scholarship_button_label'] ?: $pr['scholarship_title'] }}">
                    @if(\App\Support\ClassroomPrograms::safeUrl($pr['scholarship_image']))
                        <img src="{{ $pr['scholarship_image'] }}" alt="{{ $pr['scholarship_alt'] }}" loading="lazy">
                    @endif
                    @if(!\App\Support\ClassroomPrograms::safeUrl($pr['scholarship_image']) || $pr['scholarship_show_text'])
                        <div>@if($pr['scholarship_kicker'])<small>{{ $pr['scholarship_kicker'] }}</small>@endif<h2>{{ $pr['scholarship_headline'] ?: $pr['scholarship_title'] }}</h2>@if($pr['scholarship_headline'] && $pr['scholarship_title'])<h3>{{ $pr['scholarship_title'] }}</h3>@endif<p>{{ $pr['scholarship_text'] }}</p>@if($pr['scholarship_button_label'])<span class="mv-btn">{{ $pr['scholarship_button_label'] }}</span>@endif</div>
                    @endif
                </a>
            </div>
        </div>
    </div>
</main>
<script src="{{ asset('js/mentum-classroom-v2.js') }}?v=16.1" defer></script>
@include('site.common.footer')
