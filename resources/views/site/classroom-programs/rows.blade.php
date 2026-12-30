@foreach($items as $item)
    <article class="mv-row mv-row-{{ $variant }}">
        @if(\App\Support\ClassroomPrograms::safeUrl($item['image']))
            <img class="mv-row-image" src="{{ $item['image'] }}" alt="{{ $item['alt'] }}" loading="lazy">
        @else
            <span class="mv-icon" aria-hidden="true">{{ ['▤','◎','▥','✓','▷','▧'][$loop->index%6] }}</span>
        @endif
        <div><h3>{{ $item['title'] }}</h3>@if($item['subtitle'])<p>{{ $item['subtitle'] }}</p>@endif<div class="mv-rich">{!! \App\Support\BlogHtml::clean($item['text']) !!}</div></div>
    </article>
@endforeach
