<li class="mc-nav-item">
    <details class="mc-nav">
        <summary class="mc-nav-toggle"><span>{{ $link['label'] ?? 'Classroom' }}</span><i class="bx bxs-chevron-down arrow mc-nav-caret" aria-hidden="true"></i></summary>
        <div class="mc-nav-menu">
            <a class="mc-nav-register" href="{{ route('classroom.registration') }}">Registration form <span aria-hidden="true">→</span></a>
            @foreach(\App\Support\ClassroomPrograms::all()->groupBy('exam') as $stream=>$items)
                <details class="mc-nav-group">
                    <summary class="mc-nav-stream">{{ $stream }} <span class="mc-nav-chevron" aria-hidden="true">›</span></summary>
                    <div class="mc-nav-submenu">
                        @foreach($items as $item)
                            <a href="{{ route('classroom.batch',$item['slug']) }}" @if(request()->url()===route('classroom.batch',$item['slug'])) aria-current="page" @endif>
                                {{ \App\Support\ClassroomPrograms::classLabel($item['class']) }} @if($items->where('class',$item['class'])->count()>1) — {{ $item['title'] }} @endif
                            </a>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </div>
    </details>
</li>
