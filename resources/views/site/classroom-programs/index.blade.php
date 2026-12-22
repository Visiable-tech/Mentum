@include('site.common.header',['pageTitle'=>'Classroom Programmes | Mentum Howrah','pageDescription'=>'Explore IIT-JEE, NEET and Foundation classroom programmes at Mentum.','pageCanonical'=>route('classroom.index'),'pageRobots'=>request()->hasAny(['exam','class'])?'noindex, follow':'index, follow'])
<main class="mc">
    <section class="mc-catalog-hero"><div class="container mc-catalog-intro">
        <div><nav class="mc-crumb"><a href="{{ url('/') }}">Home</a> / Classroom</nav><h1>Build your future.<br>One classroom at a time.</h1><p>Explore structured learning for JEE, NEET and school foundation subjects.</p><a class="mc-primary" href="{{ route('classroom.registration') }}">Register for a programme →</a></div>
        <div class="mc-catalog-photo"><img src="{{ asset('images/about.png') }}" alt="Mentum classroom students"></div>
    </div></section>
    <section class="container mc-spaced">
        <div class="mc-heading"><h2>Explore classroom programmes</h2><span>{{ $programs->count() }} programmes</span></div>
        <form method="get" class="mc-filter-form">
            <label>Stream<select name="exam"><option value="">All streams</option>@foreach(\App\Support\ClassroomPrograms::STREAMS as $stream)<option @selected(($selection['exam']??'')===$stream)>{{ $stream }}</option>@endforeach</select></label>
            <label>Class<select name="class"><option value="">All classes</option>@foreach(\App\Support\ClassroomPrograms::CLASSES as $class)<option value="{{ $class }}" @selected(($selection['class']??'')===$class)>{{ \App\Support\ClassroomPrograms::classLabel($class) }}</option>@endforeach</select></label>
            <button class="mc-primary" type="submit">Apply filters</button><a href="{{ route('classroom.index') }}" class="mc-link">Clear</a>
        </form>
        <div class="mc-grid">@forelse($programs as $p) @include('site.classroom-programs.card',['p'=>$p]) @empty <p>No matching programmes. Try a different class or stream.</p> @endforelse</div>
    </section>
</main>
@include('site.common.footer')
