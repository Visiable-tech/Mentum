@php
    $isBlogPreview = request()->routeIs('blog.admin.preview');
    $articleContent = \App\Support\MentumBlog::articleContent($row, $sections);
    $articleCover = \App\Support\MentumBlog::cover($row);
    $articleUrl = $row->canonical_url ?: route('publication.article', $row->slug);
    $articleDescription = $row->meta_description ?: \App\Support\MentumBlog::summary($row, 160);
    $articleCategory = $row->category_name ?? null;
    if (!$articleCategory && $row->category_id) {
        $articleCategory = \Illuminate\Support\Facades\DB::table('publication_categories')->where('kind','blog')->where('id',$row->category_id)->value('name');
    }
    $articleSchema = null;
    if (!$isBlogPreview && empty($row->noindex)) {
        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $row->title,
            'description' => $articleDescription,
            'mainEntityOfPage' => $articleUrl,
            'datePublished' => \Illuminate\Support\Carbon::parse($row->published_at)->toIso8601String(),
            'dateModified' => \Illuminate\Support\Carbon::parse($row->updated_at ?? $row->published_at)->toIso8601String(),
            'publisher' => ['@type' => 'Organization', 'name' => 'Mentum', 'url' => url('/')],
        ];
        if ($articleCover) $articleSchema['image'] = $articleCover;
    }
@endphp
@include('site.common.header', [
    'pageTitle' => $row->meta_title ?: $row->title.' | Mentum',
    'pageDescription' => $articleDescription,
    'pageStylesheet' => asset('css/mentum-blog.css'),
    'pageCanonical' => $articleUrl,
    'pageRobots' => ($isBlogPreview || !empty($row->noindex)) ? 'noindex, follow' : 'index, follow, max-image-preview:large',
    'pageOgType' => 'article',
    'pageOgImage' => $articleCover,
    'pageStructuredData' => $articleSchema,
])
<link rel="stylesheet" href="{{ asset('css/mentum-blog-toc.css') }}?v=13a">
<main class="mb-scope mb-article-page">
    <section class="mb-banner mb-banner-small">
        <div class="container">
            <nav class="mb-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span>
                <a href="{{ route('publication.blog') }}">Blog</a><span aria-hidden="true">/</span>
                <span aria-current="page">Article</span>
            </nav>
            <h2>Mentum <span>Blog</span></h2>
        </div>
    </section>
    <div class="container mb-detail-container">
        @if($isBlogPreview)<p class="mb-preview-notice">Admin preview — this article may not be publicly available.</p>@endif
        <div class="mb-detail-grid">
            <article class="mb-article">
                <div class="mb-article-meta">
                    @if($articleCategory)<span class="mb-category">{{ $articleCategory }}</span>@endif
                    @if($row->published_at)<time datetime="{{ \Illuminate\Support\Carbon::parse($row->published_at)->toDateString() }}"><i class="far fa-calendar" aria-hidden="true"></i> {{ \Illuminate\Support\Carbon::parse($row->published_at)->format('d F Y') }}</time>@endif
                    <span><i class="far fa-clock" aria-hidden="true"></i> {{ $articleContent['minutes'] }} min read</span>
                </div>
                <h1>{{ $row->title }}</h1>
                @if($articleCover)
                    <img class="mb-article-cover" src="{{ $articleCover }}" alt="{{ $row->alt ?: $row->title }}" decoding="async" fetchpriority="high">
                @endif
                @if(!empty($articleContent['toc']))
                    <details class="mb-mobile-toc">
                        <summary>Table of contents</summary>
                        @include('site.blog.toc', ['toc' => $articleContent['toc']])
                    </details>
                @endif
                <div class="mb-prose">
                    {!! $articleContent['html'] !!}
                </div>
                @if(!empty($row->tags))
                    <div class="mb-tags" aria-label="Article tags">
                        @foreach(array_filter(array_map('trim', explode(',', $row->tags))) as $tag)
                            <span>{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif
                <a class="mb-back" href="{{ route('publication.blog') }}">← Back to all blogs</a>
            </article>
            <aside class="mb-sidebar" aria-label="Article navigation and enquiry">
                @if(!empty($articleContent['toc']))
                    <div class="mb-toc-box">
                        <h2>Table of contents</h2>
                        @include('site.blog.toc', ['toc' => $articleContent['toc']])
                    </div>
                @endif
                @unless($isBlogPreview)
                    @include('site.blog.enquiry')
                @endunless
            </aside>
        </div>
        @if(!$isBlogPreview && $related->isNotEmpty())
            <section class="mb-recent" aria-labelledby="mb-recent-heading">
                <div class="mb-section-heading">
                    <div><h2 id="mb-recent-heading">Recent <span>posts</span></h2></div>
                    <a class="mb-button mb-button-outline" href="{{ route('publication.blog') }}">View all blogs <span aria-hidden="true">→</span></a>
                </div>
                <div class="mb-grid">
                    @foreach($related as $post)
                        @include('site.blog.card', ['post' => $post, 'compact' => true])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</main>
@if(!empty($articleContent['toc']))
    <script src="{{ asset('js/mentum-blog-toc.js') }}?v=13a" defer></script>
@endif
@include('site.common.footer')
