<article class="mc-card" data-exam="{{ $p['exam'] }}">
    <a class="mc-card-top" href="{{ route('classroom.batch',$p['slug']) }}">
        <span class="mc-stream">{{ $p['exam'] }}</span>
        <span class="mc-target">{{ $p['target_year'] ? 'Target '.$p['target_year'] : \App\Support\ClassroomPrograms::classLabel($p['class']) }}</span>
        <strong>{{ $p['batch_name'] ?: $p['title'] }}</strong>
    </a>
    <div class="mc-card-body">
        <h3><a href="{{ route('classroom.batch',$p['slug']) }}">{{ $p['title'] }}</a></h3>
        <p>{{ \App\Support\ClassroomPrograms::classLabel($p['class']) }} @if($p['duration']) · {{ $p['duration'] }} @endif</p>
        @if($p['subjects'])<p class="mc-subjects">{{ $p['subjects'] }}</p>@endif
        <div class="mc-card-actions"><a class="mc-link" href="{{ route('classroom.batch',$p['slug']) }}">Explore programme <span aria-hidden="true">→</span></a><a class="mc-outline" href="{{ route('classroom.registration',['program'=>$p['slug']]) }}">Register</a></div>
    </div>
</article>
