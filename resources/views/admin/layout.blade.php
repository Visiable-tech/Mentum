<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>Mentum Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/mentum-admin.css') }}" rel="stylesheet"><style>
    .blog-nav summary { cursor: pointer; padding: 12px 16px; color: inherit; list-style: none; }
    .blog-nav summary::-webkit-details-marker { display: none; }
    .blog-nav summary::after { content: "▸"; float: right; }
    .blog-nav[open] summary::after { content: "▾"; }
    .blog-nav-items { padding-left: 14px; }
    .blog-nav-items a[aria-current="page"] { background: rgba(255,255,255,.12); font-weight: 600; }
</style><link rel="stylesheet" href="{{ asset('css/course-admin.css') }}"><link rel="stylesheet" href="{{ asset('css/admin-modern.css') }}?v=9.1">
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=9">
</head>
<body class="modern-admin">
<div class="shell">
<aside><a class="brand" href="{{ url('/admin') }}"><img src="{{ asset('images/mentum-admin-logo.png') }}" alt="Mentum"><small>ADMIN PORTAL</small></a>
<nav aria-label="Administration">@can('dashboard.view')<a href="{{ url('/admin') }}" @if(request()->is('admin')) aria-current="page" @endif><span class="nav-symbol">⌂</span> Overview</a>@endcan @canany(['courses.view','courses.manage'])
<details class="blog-nav" @if(request()->is('admin/courses*','admin/batches','admin/batch-editor*')) open @endif>
    <summary><span class="nav-symbol">▤</span> Course Management</summary>
    <div class="blog-nav-items">
        @can('courses.view')<a href="{{ route('courses.index') }}">All Courses & Batches</a>@endcan
        @can('courses.manage')<a href="{{ route('courses.create') }}">Add New Course</a>@endcan
        @can('courses.manage') @can('leads.view')<a href="{{ route('courses.registrations') }}">Classroom Registrations</a>@endcan @endcan
    </div>
</details>
@endcanany @can('leads.view')<a href="{{ url('/admin/leads') }}"><span class="nav-symbol">✉</span> Admission enquiries</a>@endcan @can('users.manage')<a href="{{ url('/admin/users') }}"><span class="nav-symbol">♙</span> Users & roles</a>@endcan  @can('cms.manage')<small>CONTENT MANAGEMENT</small>

    <details class="blog-nav" @if(request()->routeIs('blog.admin.*') || request()->is('admin/publications/blog*')) open @endif>
        <summary><span class="nav-symbol">▧</span> Blog Management</summary>
        <div class="blog-nav-items">
            <a href="{{ route('blog.admin.index') }}" @if(request()->routeIs('blog.admin.index')) aria-current="page" @endif>All Blogs</a>
            <a href="{{ route('blog.admin.create') }}" @if(request()->routeIs('blog.admin.create')) aria-current="page" @endif>Create New Blog</a>
            <a href="{{ route('blog.admin.categories') }}" @if(request()->routeIs('blog.admin.categories')) aria-current="page" @endif>Blog Categories</a>
        </div>
    </details>

    <a href="{{ route('publication.admin','gallery') }}">
        Gallery Management
    </a><small>WEBSITE CMS</small><details class="blog-nav" @if(request()->is('admin/page-management*')) open @endif><summary>Page Management</summary><div class="blog-nav-items"><a href="{{ route('pagecms.index') }}">All Website Pages</a>@foreach(\App\Support\PageCms::PAGES as $key=>$name)<a href="{{ route('pagecms.edit',$key) }}">{{ $name }}</a>@endforeach</div></details><a href="{{ route('results.admin.index') }}">Student Results</a><a href="{{ route('website-global.edit') }}">Global Website Settings</a><a href="{{ route('website-seo.index') }}">SEO Management</a><a href="{{ route('cms.index','media') }}" @if(request()->is('admin/cms/media*')) aria-current="page" @endif><span class="nav-symbol">▧</span> Media Library</a>
<details class="blog-nav" @if(request()->is('admin/cms/*') && !request()->is('admin/cms/media*')) open @endif>
    <summary><span class="nav-symbol">⚙</span> Legacy CMS</summary>
    <div class="blog-nav-items">
        @foreach(\App\Http\Controllers\CmsController::KINDS as $kind)
            @if($kind !== 'media')
                <a href="{{ route('cms.index',$kind) }}" @if(request()->is('admin/cms/'.$kind)) aria-current="page" @endif>{{ ucfirst($kind) }}</a>
            @endif
        @endforeach
    </div>
</details> @endcan @if(auth()->user()->hasRole('Super Admin') || auth()->user()->can('analytics.view'))
@if(\Illuminate\Support\Facades\Schema::hasTable('analytics_sessions') && \Illuminate\Support\Facades\Schema::hasTable('analytics_hits'))
<small>INSIGHTS</small><a href="{{ url('/admin/analytics') }}">Visitor analytics</a>
@endif
@endif
@include('exam.sidebar')
</nav>
</aside>
<main>
<header><div class="admin-top-left"><button type="button" class="btn btn-outline-secondary admin-menu-toggle" aria-label="Toggle navigation" aria-expanded="false" onclick="var open=document.body.classList.toggle('nav-open');this.setAttribute('aria-expanded',open)">☰</button><span class="admin-top-title">Management workspace</span></div><a class="admin-site-link" href="{{ url('/') }}" target="_blank" rel="noopener">View website ↗</a>
<div>{{ auth()->user()->name }} <form method="post" action="{{ url('/admin/logout') }}" class="d-inline">@csrf <button class="btn btn-sm btn-outline-secondary">Logout</button>
</form>
</div>
</header>
<section class="workspace">@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif @yield('content')</section>
</main>
</div></body></html>