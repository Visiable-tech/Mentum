@php
$cmsValues=\App\Support\PageCms::values('results');
$cmsDefaults=\App\Support\PageCms::fields('results');
$pageTitle='Student Results | Mentum';
@endphp
@include('site.common.header')
<main class="mentum-results">
<section class="mr-hero"><div class="container"><h1>{{ $cmsValues['heading']??$cmsDefaults['heading']['default'] }}</h1><p>{{ $cmsValues['intro']??$cmsDefaults['intro']['default'] }}</p></div></section>
<section class="container py-5">
<form method="get" class="row g-3 mb-4"><div class="col-md-5"><label for="exam">Exam</label><select id="exam" class="form-select" name="exam"><option value="">All exams</option>@foreach($exams as $exam)<option @selected(request('exam')===$exam)>{{ $exam }}</option>@endforeach</select></div><div class="col-md-5"><label for="year">Year</label><select id="year" class="form-select" name="year"><option value="">All years</option>@foreach($years as $year)<option @selected((string)request('year')===(string)$year)>{{ $year }}</option>@endforeach</select></div><div class="col-md-2 align-self-end"><button class="btn mr-button w-100">View results</button></div></form>
<div class="row g-4">@forelse($results as $r)<div class="col-12 col-sm-6 col-lg-4"><article class="mr-card h-100">@if($r->featured)<span class="mr-feature">Featured achievement</span>@endif
@if($r->photo)<img src="{{ asset('storage/'.$r->photo) }}" alt="{{ $r->name }}" loading="lazy">@endif
<div class="mr-info"><small>{{ $r->exam }} · {{ $r->year }}</small><h2>{{ $r->name }}</h2>@if($r->rank)<strong>Rank {{ $r->rank }}</strong>@endif @if($r->score)<p>Score: {{ $r->score }}</p>@endif @if($r->course)<p>{{ $r->course }}</p>@endif</div></article></div>@empty<div class="col-12 text-center py-5">{{ $cmsValues['empty']??$cmsDefaults['empty']['default'] }}</div>@endforelse</div>
<div class="mt-4">{{ $results->links() }}</div></section></main>
<style>.mentum-results .mr-hero{background:#11243c;color:white;padding:65px 0;text-align:center}.mentum-results .mr-hero h1{color:white;font-size:clamp(30px,5vw,52px)}.mentum-results .mr-card{position:relative;border:1px solid #e1e6ec;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 8px 24px #11243c12}.mentum-results .mr-card img{width:100%;height:240px;object-fit:contain;background:#f2f5f8}.mentum-results .mr-info{padding:24px}.mentum-results .mr-info h2{font-size:24px;color:#11243c}.mentum-results .mr-info strong{font-size:24px;color:#c54f00}.mentum-results .mr-feature{display:block;background:#ff6c00;color:#fff;padding:8px 16px}.mentum-results .mr-button{background:#ff6c00;color:#fff}</style>
@include('site.common.footer')
