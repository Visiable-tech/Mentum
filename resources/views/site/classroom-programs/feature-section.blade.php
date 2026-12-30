@php($featureImage=\App\Support\ClassroomPrograms::safeUrl($pr[$key.'_image']))
<section class="mv-card mv-feature mv-feature-{{ $variant }}" id="{{ $id }}">
    <div class="mv-feature-banner{{ $featureImage?'':' mv-no-image' }}">
        <div>@if($pr[$key.'_kicker'])<p>{{ $pr[$key.'_kicker'] }}</p>@endif<h2>{{ $pr[$key.'_title'] }}</h2></div>
        @if($featureImage)<img src="{{ $featureImage }}" alt="{{ $pr[$key.'_alt'] }}" loading="lazy">@endif
    </div>
    @if($pr[$key.'_intro'])<p class="mv-feature-intro">{{ $pr[$key.'_intro'] }}</p>@endif
    @include('site.classroom-programs.rows',['items'=>$items??$pr[$key],'variant'=>'feature'])
</section>
