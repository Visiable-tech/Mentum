@extends('admin.layout')
@section('content')
<div class="dashboard-modern">
    <div class="dash-heading">
        <div><div class="dash-kicker">MENTUM / OVERVIEW</div><h1>Website overview</h1><p>Welcome back, {{ auth()->user()->name }}. Manage your website from one place.</p></div>
        <span class="dash-date">{{ now()->format('D, d M Y') }}</span>
    </div>
    <div class="dash-hero">
        <div><span class="dash-kicker">MENTUM ADMIN PORTAL</span><h2>Build. Manage. Grow.</h2><p>Keep your courses, content and admission enquiries up to date.</p></div>
        <img src="{{ asset('images/mentum-admin-mark.png') }}" alt="" aria-hidden="true">
    </div>
    <div class="dash-section-title"><h2>At a glance</h2><span>Live database totals</span></div>
    <div class="dash-metrics">
        @foreach($counts as $label => $value)
            @if($value !== null)
                <article class="dash-metric">
                    <div class="dash-metric-top"><span>{{ $label }}</span><span class="dash-metric-icon">{{ ['Active batches'=>'▤','Admission enquiries'=>'✉','Team members'=>'♙'][$label] ?? '•' }}</span></div>
                    <strong>{{ number_format($value) }}</strong>
                    <small>Current total</small>
                </article>
            @endif
        @endforeach
    </div>
    <div class="dash-section-title"><h2>Quick actions</h2><span>Manage your website</span></div>
    <div class="dash-actions">
        @can('courses.manage')
            <a href="{{ route('courses.create') }}"><span class="dash-action-icon">＋</span><div><strong>Add new course</strong><small>Create a classroom programme</small></div><span class="dash-arrow">→</span></a>
        @endcan
        @can('cms.manage')
            <a href="{{ route('blog.admin.create') }}"><span class="dash-action-icon">▧</span><div><strong>Create blog</strong><small>Publish useful content</small></div><span class="dash-arrow">→</span></a>
            <a href="{{ route('publication.admin','gallery') }}"><span class="dash-action-icon">▦</span><div><strong>Manage gallery</strong><small>Update website photographs</small></div><span class="dash-arrow">→</span></a>
        @endcan
        @can('leads.view')
            <a href="{{ url('/admin/leads') }}"><span class="dash-action-icon">✉</span><div><strong>Admission enquiries</strong><small>Review incoming leads</small></div><span class="dash-arrow">→</span></a>
        @endcan
    </div>
    @if(auth()->user()->hasRole('Super Admin') || auth()->user()->can('analytics.view'))
        @include('admin.dashboard-visitors', ['insights' => \App\Support\DashboardInsights::visitors()])
    @endif
    @if(auth()->user()->hasRole('Super Admin') || auth()->user()->can('users.manage'))
        @include('admin.dashboard-activity', ['activity' => \App\Support\DashboardInsights::activities()])
    @endif
</div>
@endsection
