<div class="dash-section-title"><h2>Admin user activity</h2><span>Recent authenticated requests</span></div>
@if($activity === null)
    <div class="dash-insights">Run the admin activity migration to enable logging.</div>
@else
    <div class="dash-metrics">
        <article class="dash-metric"><span>Admin actions today</span><strong>{{ $activity['today'] }}</strong></article>
        <article class="dash-metric"><span>Active users (30 min)</span><strong>{{ $activity['users'] }}</strong></article>
    </div>
    <section class="dash-report"><h3>Recent user activity</h3><div class="table-responsive"><table class="table align-middle"><thead><tr><th>User</th><th>Action</th><th>Page / endpoint</th><th>Time</th></tr></thead><tbody>
        @forelse($activity['recent'] as $item)
            <tr><td>{{ $item->user_name }}</td><td><span class="badge text-bg-light">{{ $item->action }}</span></td><td>{{ $item->path }}</td><td>{{ $item->created_at }}</td></tr>
        @empty<tr><td colspan="4" class="text-muted">No admin activity recorded yet.</td></tr>@endforelse
    </tbody></table></div><p class="small text-muted mb-0">Request-level activity; POST/PUT/PATCH/DELETE indicate requests, not verified field changes.</p></section>
@endif
