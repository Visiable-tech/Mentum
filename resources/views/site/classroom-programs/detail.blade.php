@php
    $pr=$program;
    $classLabel=\App\Support\ClassroomPrograms::classLabel($pr['class']);
    $tone=match($pr['exam']){'NEET'=>'neet','IIT-JEE'=>'jee',default=>'foundation'};
    $cover=\App\Support\ClassroomPrograms::safeUrl($pr['hero_image'] ?? null);
@endphp
@include('site.common.header',[
    'pageTitle'=>$pr['seo_title'] ?: $pr['title'].' | Mentum Howrah',
    'pageDescription'=>$pr['seo_description'] ?: \Illuminate\Support\Str::limit(strip_tags($pr['description']),160),
    'pageCanonical'=>route('classroom.batch',$pr['slug'])
])
<main class="mc mc-program mc-{{ $tone }}">
    <section class="mc-program-hero mc-full-hero{{ $cover ? ' mc-has-artwork' : '' }}" aria-labelledby="mc-program-title">
        <div class="mc-hero-stage">
            @if($cover)
                {{-- Uploaded artwork is the entire banner, rather than a separate portrait. --}}
                <div class="mc-hero-artwork" aria-hidden="true">
                    <img src="{{ $cover }}" alt="" fetchpriority="high" decoding="async">
                </div>
            @endif
            <div class="mc-hero-info">
                <div class="mc-hero-label">{{ $pr['exam'] }} <span>·</span> {{ $classLabel }}</div>
                <h1 id="mc-program-title">{{ $pr['batch_name'] ?: $pr['title'] }}</h1>
                @if($pr['target_year'])<p class="mc-target-year">Target year {{ $pr['target_year'] }}</p>@endif
                @if($pr['tagline'])<p>{{ $pr['tagline'] }}</p>@endif
                <div class="mc-hero-meta">@if($pr['duration'])<span>{{ $pr['duration'] }}</span>@endif @if($pr['session_label'])<span>Session {{ $pr['session_label'] }}</span>@endif<span>Classroom · Howrah</span></div>
                @unless($cover)<a class="mc-primary" href="{{ route('classroom.registration',['program'=>$pr['slug']]) }}">Apply for registration →</a>@endunless
            </div>
            <div class="mc-hero-form">
                @include('site.classroom-programs.enquiry')
            </div>
        </div>
    </section>
    <div class="mc-section-nav">
        <div class="container mc-section-links" role="navigation" aria-label="Programme sections">
            <a href="#mc-overview" class="active" aria-current="location">Overview</a><a href="#mc-planner">Planner</a><a href="#mc-fees">Fees &amp; batches</a><a href="#mc-teaching">Teaching</a><a href="#mc-digital">Learning support</a><a href="#mc-results">Results &amp; reviews</a><a href="#mc-faqs">FAQs</a>
        </div>
    </div>
    <div class="container mc-content-layout mc-spaced">
        <div class="mc-article">
            <section class="mc-section" id="mc-overview">
                <span class="mc-eyebrow">{{ $pr['exam'] }} programme</span><h2>Course overview</h2>
                <div class="mc-rich">{!! \App\Support\BlogHtml::clean($pr['description']) !!}</div>
                @if($pr['subjects'])<div class="mc-subject-box"><strong>Subjects</strong><p>{{ $pr['subjects'] }}</p></div>@endif
                <h3 class="mc-subheading">Course highlights</h3>
                @include('site.classroom-programs.rows',['items'=>$pr['highlights']])
            </section>
            <section class="mc-section mc-planner" id="mc-planner">
                <div class="mc-heading"><div><span class="mc-eyebrow">Academic plan</span><h2>Your learning roadmap</h2></div>@if(\App\Support\ClassroomPrograms::safeUrl($pr['planner_url']))<a class="mc-outline" href="{{ $pr['planner_url'] }}">View planner PDF →</a>@endif</div><p>{{ $pr['planner_intro'] }}</p>
                @include('site.classroom-programs.rows',['items'=>$pr['planner']])
            </section>
            <section class="mc-section" id="mc-fees">
                <h2>Course fees &amp; upcoming batches</h2>
                @if($fees->isEmpty())<div class="mc-empty">Contact the Mentum centre for the current programme fee structure.</div>
                @else
                <div class="mc-fees-grid">@foreach($fees as $f)
                    <article class="mc-fee"><h3>{{ $f->label }}</h3>@if($f->session_label)<p>{{ $f->session_label }}</p>@endif
                        <dl><dt>Admission fee</dt><dd>{{ \App\Support\ClassroomPrograms::money($f->admission_paise) }}</dd><dt>Tuition fee</dt><dd>{{ \App\Support\ClassroomPrograms::money($f->tuition_paise) }}</dd><dt>Registration fee</dt><dd>{{ \App\Support\ClassroomPrograms::money($f->registration_paise) }}</dd></dl>
                        <div class="mc-fee-total"><span>Total</span><strong>{{ \App\Support\ClassroomPrograms::money(\App\Support\ClassroomPrograms::total($f)) }}</strong></div>
                        @if($f->notes)<p>{{ $f->notes }}</p>@endif
                        <a class="mc-primary" href="{{ route('classroom.registration',['program'=>$pr['slug'],'fee'=>$f->id]) }}">Register</a>
                    </article>
                @endforeach</div>
                @endif
                @if($pr['fee_notes'])<p class="mc-note">{{ $pr['fee_notes'] }}</p>@endif
                <h3 class="mc-subheading">Upcoming batch dates</h3>
                @forelse($dates as $date)
                <div class="mc-date"><time datetime="{{ $date->starts_on }}">{{ \Illuminate\Support\Carbon::parse($date->starts_on)->format('d M Y') }}</time><div><strong>{{ $date->label }}</strong>@if($date->session_label)<p>{{ $date->session_label }}</p>@endif</div><a href="{{ route('classroom.registration',['program'=>$pr['slug']]) }}">Register →</a></div>
                @empty <div class="mc-empty">New batch dates will be announced by the centre.</div> @endforelse
            </section>
            <section class="mc-section" id="mc-teaching"><h2>How we teach</h2><p>{{ $pr['teaching_intro'] }}</p>@include('site.classroom-programs.rows',['items'=>$pr['teaching']])</section>
            <section class="mc-section" id="mc-digital"><h2>Digital learning &amp; academic support</h2><p>{{ $pr['digital_intro'] }}</p>@include('site.classroom-programs.rows',['items'=>$pr['digital']])</section>
            <section class="mc-section" id="mc-results"><h2>Student results &amp; experiences</h2>
                @if(!empty($pr['results'])) @include('site.classroom-programs.rows',['items'=>$pr['results']]) @else <p>See the latest published student achievements.</p> @endif
                <a class="mc-outline" href="{{ url('/results') }}">View Mentum results →</a>
                @if(!empty($pr['testimonials']))<h3 class="mc-subheading">Student testimonials</h3>@include('site.classroom-programs.rows',['items'=>$pr['testimonials']])@endif
            </section>
            <section class="mc-section" id="mc-faqs"><h2>Frequently asked questions</h2>
                @forelse($pr['faqs'] as $faq)<details class="mc-faq"><summary>{{ $faq[0] }}</summary><div class="mc-rich">{!! \App\Support\BlogHtml::clean($faq[1]??'') !!}</div></details>
                @empty <p>For admission, eligibility or schedule questions, contact our counsellors.</p>@endforelse
            </section>
            <section class="mc-scholarship"><div><h2>{{ $pr['scholarship_title'] ?: 'Mentum scholarships' }}</h2><p>{{ $pr['scholarship_text'] }}</p></div><a class="mc-primary" href="{{ url('/msat') }}">Explore MSAT →</a></section>
        </div>
    </div>
</main>
@include('site.common.footer')
