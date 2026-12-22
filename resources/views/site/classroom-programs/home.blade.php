@php($classroomPrograms = \App\Support\ClassroomPrograms::all())
<section class="mc mc-home" aria-labelledby="mc-home-title">
    <div class="mc-heading"><div><span class="mc-eyebrow">Classroom programmes</span><h2 id="mc-home-title">Find your path with Mentum</h2></div><a class="mc-outline" href="{{ route('classroom.index') }}">Explore all programmes →</a></div>
    <div class="mc-filter-buttons" aria-label="Filter classroom programmes">
        <button type="button" class="mc-filter active" data-mc-filter="" aria-pressed="true">All programmes</button>
        @foreach(\App\Support\ClassroomPrograms::STREAMS as $stream)
            @if($classroomPrograms->contains('exam',$stream))<button type="button" class="mc-filter" data-mc-filter="{{ $stream }}" aria-pressed="false">{{ $stream }}</button>@endif
        @endforeach
    </div>
    <div class="mc-grid">@forelse($classroomPrograms as $p) @include('site.classroom-programs.card',['p'=>$p]) @empty <p>No classroom programmes are currently published.</p> @endforelse</div>
</section>
