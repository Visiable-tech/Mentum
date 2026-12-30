<section class="mv-card mv-results" id="mv-results" data-mv-results aria-labelledby="mv-results-title">
    <h2 id="mv-results-title">{{ $pr['results_title'] ?: 'Student results' }}</h2>
    <div class="mv-results-track" data-mv-result-track @if(count($banners)>1) tabindex="0" role="region" aria-label="Student result banners" @endif>
        @foreach($banners as $banner)
            <div class="mv-result-slide" data-mv-result-slide>
                <img src="{{ \App\Support\ClassroomPrograms::safeUrl($banner['image']) }}" alt="{{ $banner['alt'] }}" loading="lazy" decoding="async">
            </div>
        @endforeach
    </div>
    @if(count($banners)>1)
        <div class="mv-results-controls" data-mv-result-controls hidden>
            <button type="button" data-mv-result-step="-1" aria-label="Previous result banner">‹</button>
            <span data-mv-result-count aria-live="off">1 / {{ count($banners) }}</span>
            <button type="button" data-mv-result-step="1" aria-label="Next result banner">›</button>
            <button type="button" data-mv-result-pause aria-label="Pause automatic slide rotation">Pause</button>
        </div>
    @endif
</section>
