<div class="mc-feature-grid">
    @foreach($items as $item)
        <article class="mc-feature">
            @if(!empty($item[2]) && \App\Support\ClassroomPrograms::safeUrl($item[2]))<img loading="lazy" src="{{ $item[2] }}" alt="{{ $item[0] }}">@endif
            <h3>{{ $item[0] }}</h3>
            <div class="mc-rich">{!! \App\Support\BlogHtml::clean($item[1]??'') !!}</div>
        </article>
    @endforeach
</div>
