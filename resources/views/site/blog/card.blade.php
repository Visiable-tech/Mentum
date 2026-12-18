@php
    $blogCover = \App\Support\MentumBlog::cover($post);
    $blogExcerpt = \App\Support\MentumBlog::summary($post);
    $blogUrl = route('publication.article', $post->slug);
@endphp
<article class="mb-card">
    <a class="mb-card-image" href="{{ $blogUrl }}" aria-label="{{ $post->title }}">
        @if($blogCover)
            <img src="{{ $blogCover }}" alt="{{ $post->alt ?: $post->title }}" width="640" height="360" loading="lazy" decoding="async">
        @else
            <span class="mb-image-placeholder" aria-hidden="true"><i class="fas fa-book-open"></i><span>Mentum</span></span>
        @endif
    </a>
    <div class="mb-card-body">
        <div class="mb-card-meta">
            @if($post->published_at)
                <time datetime="{{ \Illuminate\Support\Carbon::parse($post->published_at)->toDateString() }}">
                    <i class="far fa-calendar" aria-hidden="true"></i> {{ \Illuminate\Support\Carbon::parse($post->published_at)->format('d M Y') }}
                </time>
            @endif
            @if(!empty($post->category_name))
                <span class="mb-category">{{ $post->category_name }}</span>
            @endif
        </div>
        <h3><a href="{{ $blogUrl }}">{{ $post->title }}</a></h3>
        @if($blogExcerpt !== '' && empty($compact))
            <p>{{ $blogExcerpt }}</p>
        @endif
        <a href="{{ $blogUrl }}" class="mb-card-link" aria-label="Read more: {{ $post->title }}">
            Read more <span aria-hidden="true">→</span>
        </a>
    </div>
</article>
