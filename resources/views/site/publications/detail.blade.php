@if($kind === 'blog')
    @include('site.blog.detail')
@else
@include('site.common.header',['pageTitle'=>$row->meta_title?:$row->title,'pageDescription'=>$row->meta_description?:$row->description,'pageStylesheet'=>asset('css/publications.css'),'pageCanonical'=>$kind==='blog'?($row->canonical_url?:route('publication.article',$row->slug)):url()->current(),'pageRobots'=>$kind==='blog'&&($row->noindex||request()->routeIs('blog.admin.preview'))?'noindex, follow':'index, follow'])
<section class="pub-hero">
<div class="container"><a class="text-white" href="{{ route($kind==='blog'?'publication.blog':'publication.gallery') }}">Back to {{ $kind }}</a>
<h1>{{ $row->title }}</h1>
<p>{{ $row->description }}</p>
</div>
</section>
<main class="container pub-main">@if($row->cover)<img class="pub-cover" src="{{ asset('storage/'.$row->cover) }}" alt="{{ $row->alt??$row->title }}">@endif
<div class="pub-body">
    @if($kind === 'blog' && $row->rich_body)
        {!! \App\Support\BlogHtml::clean($row->body) !!}
    @else
        {{ $row->body }}
    @endif
</div>
@if($kind === 'blog')
    @foreach($sections as $section)
        <section class="pub-body mt-4">
            <h2>{{ $section->title }}</h2>
            {!! \App\Support\BlogHtml::clean($section->body) !!}
        </section>
    @endforeach
@endif
<div class="row g-3">@foreach($items as $item)<div class="col-md-6 col-lg-4">@if($item->path)<a href="{{ asset('storage/'.$item->path) }}" target="_blank" rel="noopener"><img class="pub-photo" loading="lazy" src="{{ asset('storage/'.$item->path) }}" alt="{{ $item->caption??$row->title }}"></a>@elseif($item->video_id)<div class="ratio ratio-16x9"><iframe loading="lazy" title="{{ $row->title }}" src="https://www.youtube-nocookie.com/embed/{{ $item->video_id }}" allowfullscreen></iframe>
</div>@endif</div>@endforeach</div>
@if($related->count())<h2 class="mt-5">Related {{ $kind==='blog'?'articles':'albums' }}</h2>@foreach($related as $other)<p><a href="{{ route($kind==='blog'?'publication.article':'publication.album',$other->slug) }}">{{ $other->title }}</a>
</p>@endforeach @endif</main>
@include('site.common.footer')

@endif
