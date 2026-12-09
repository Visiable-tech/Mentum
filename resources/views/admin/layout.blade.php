<!doctype html><html><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>Mentum Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/mentum-admin.css') }}" rel="stylesheet"></head><body>
<div class="shell">
<aside><a class="brand" href="{{ url('/admin') }}">MENTUM <small>ADMIN PORTAL</small></a>
<nav>@can('dashboard.view')<a href="{{ url('/admin') }}">Overview</a>@endcan @can('courses.view')<a href="{{ url('/admin/batches') }}">Courses & batches</a>@endcan @can('leads.view')<a href="{{ url('/admin/leads') }}">Admission enquiries</a>@endcan @can('users.manage')<a href="{{ url('/admin/users') }}">Users & roles</a>@endcan @can('courses.manage')<a href="{{ route('cms.batches') }}">Edit courses & batches</a>@endcan @can('cms.manage')<small>CONTENT MANAGEMENT</small>

    <a href="{{ route('publication.admin','blog') }}">
        Blog Management
    </a>

    <a href="{{ route('publication.admin','gallery') }}">
        Gallery Management
    </a><small>WEBSITE CMS</small>@foreach(\App\Http\Controllers\CmsController::KINDS as $kind)<a href="{{ route('cms.index',$kind) }}">{{ ucfirst($kind) }}</a>@endforeach @endcan <small>COMING IN NEXT PHASES</small><span>SEO management</span><span>Visitor analytics</span><span>Blog & gallery</span>
</nav>
</aside>
<main>
<header><a href="{{ url('/') }}">View website ↗</a>
<div>{{ auth()->user()->name }} <form method="post" action="{{ url('/admin/logout') }}" class="d-inline">@csrf <button class="btn btn-sm btn-outline-secondary">Logout</button>
</form>
</div>
</header>
<section class="workspace">@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif @yield('content')</section>
</main>
</div></body></html>