<div class="dash-section-title"><h2>Visitor analytics</h2><a href="{{ url('/admin/analytics') }}">Full report →</a></div>
@if($insights === null)
    <div class="dash-insights">Visitor analytics tables are missing. Run the analytics migration.</div>
@else
    <p class="text-muted small">Recorded consenting visitors only. Active sessions reflect activity within 30 minutes, not live connections.</p>
    <div class="dash-metrics">
        @foreach($insights['metrics'] as $label => $value)
            <article class="dash-metric"><span>{{ $label }}</span><strong>{{ number_format($value) }}</strong></article>
        @endforeach
    </div>
    <div class="dash-report-grid">
        <section class="dash-report"><h3>Page views · Last 7 days</h3>
            @php($max = max(1, max(array_column($insights['daily'], 'total'))))
            @foreach($insights['daily'] as $day)
                <div class="dash-bar-row"><span>{{ $day['label'] }}</span><div class="dash-track"><div style="width: {{ $day['total'] / $max * 100 }}%"></div></div><strong>{{ $day['total'] }}</strong></div>
            @endforeach
        </section>
        <section class="dash-report"><h3>Traffic sources · Last 7 days</h3>
            @forelse($insights['sources'] as $source)
                <div class="dash-source"><span>{{ $source->source }}</span><strong>{{ $source->total }}</strong></div>
            @empty<p class="text-muted">No recorded traffic yet.</p>@endforelse
        </section>
    </div>
    <section class="dash-report"><h3>Recent visitor activity</h3><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Page</th><th>Source</th><th>Device</th><th>Time</th></tr></thead><tbody>
        @forelse($insights['recent'] as $hit)
            <tr><td>{{ $hit->path }}</td><td>{{ $hit->source }}</td><td>{{ ucfirst($hit->device) }}</td><td>{{ $hit->created_at }}</td></tr>
        @empty<tr><td colspan="4" class="text-muted">No visitor activity recorded yet.</td></tr>@endforelse
    </tbody></table></div></section>
@endif
