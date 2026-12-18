@php
    $filtered = $q !== '' || $category > 0;
    $blogCanonical = route('publication.blog', $rows->currentPage() > 1 ? ['page' => $rows->currentPage()] : []);
@endphp
@include('site.common.header', [
    'pageTitle' => 'Mentum Blog | JEE, NEET & Foundation Study Resources'.($rows->currentPage() > 1 ? ' – Page '.$rows->currentPage() : ''),
    'pageDescription' => 'Explore Mentum’s latest articles on JEE, NEET, foundation courses, examination preparation and study guidance.',
    'pageStylesheet' => asset('css/mentum-blog.css'),
    'pageCanonical' => $blogCanonical,
    'pageRobots' => $filtered ? 'noindex, follow' : 'index, follow',
])
<main class="mb-scope mb-page">
    <section class="mb-banner">
        <div class="container">
            <nav class="mb-breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Blog</span></nav>
            <h1>Mentum <span>Blog</span></h1>
            <p>Practical guidance for your academic journey.</p>
        </div>
    </section>
    <section class="container mb-listing">
        <div class="mb-toolbar">
            <div>
                <h2>Explore articles</h2>
                <p>{{ $rows->total() }} {{ $rows->total() === 1 ? 'article' : 'articles' }}</p>
            </div>
            <form method="GET" action="{{ route('publication.blog') }}" class="mb-filters" role="search">
                <div>
                    <label class="mb-visually-hidden" for="mb-search">Search articles</label>
                    <input id="mb-search" type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Search articles…">
                </div>
                <div>
                    <label class="mb-visually-hidden" for="mb-filter-category">Category</label>
                    <select id="mb-filter-category" name="category">
                        <option value="">All categories</option>
                        @foreach($categories as $item)
                            <option value="{{ $item->id }}" @selected($category === (int) $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="mb-button" type="submit">Search</button>
                @if($filtered)<a class="mb-reset" href="{{ route('publication.blog') }}">Clear</a>@endif
            </form>
        </div>
        @if($rows->isNotEmpty())
            <div class="mb-grid">
                @foreach($rows as $post)
                    @include('site.blog.card', ['post' => $post, 'compact' => false])
                @endforeach
            </div>
            @if($rows->hasPages())
                <div class="mb-pagination" aria-label="Article pages">{{ $rows->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
            @endif
        @else
            <div class="mb-empty">
                <i class="fas fa-book-open" aria-hidden="true"></i>
                <h3>{{ $filtered ? 'No matching articles' : 'New articles are on the way' }}</h3>
                <p>{{ $filtered ? 'Try a different keyword or category.' : 'Check back for our latest study resources.' }}</p>
                @if($filtered)<a class="mb-button" href="{{ route('publication.blog') }}">View all blogs</a>@endif
            </div>
        @endif
    </section>
</main>
@include('site.common.footer')
