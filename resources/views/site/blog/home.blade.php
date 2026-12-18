@php($latestMentumBlogs = \App\Support\MentumBlog::latest())
@if($latestMentumBlogs->isNotEmpty())
    <section class="mb-scope mb-home" aria-labelledby="mentum-latest-blogs">
        <div class="container">
            <div class="mb-section-heading">
                <div>
                    <h2 id="mentum-latest-blogs">Latest <span>Blogs</span></h2>
                    <p>Exam preparation, study strategies and academic guidance.</p>
                </div>
                <a class="mb-button mb-button-outline mb-home-all" href="{{ route('publication.blog') }}">View all blogs <span aria-hidden="true">→</span></a>
            </div>
            <div class="mb-grid">
                @foreach($latestMentumBlogs as $post)
                    @include('site.blog.card', ['post' => $post, 'compact' => false])
                @endforeach
            </div>
        </div>
    </section>
@endif
