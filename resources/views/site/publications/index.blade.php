@php($pageTitle=$kind==='blog'?'Mentum Knowledge Hub':'Life at Mentum')
@include('site.common.header',['pageTitle'=>$pageTitle,'pageDescription'=>'Explore Mentum learning and activities','pageStylesheet'=>asset('css/publications.css')])
<section class="pub-hero">
<div class="container">
<h1>{{ $pageTitle }}</h1>
<p>{{ $kind==='blog'?'Learn. Explore. Achieve.':'Moments that inspire.' }}</p>
</div>
</section>
<main class="container pub-main">
<form class="row g-2 mb-4" method="get">
<div class="col-md">
<input name="q" class="form-control" placeholder="Search" value="{{ request('q') }}">
</div>
<div class="col-md">
<select name="category" class="form-select">
<option value="">All categories</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(request('category')==$cat->id)>{{ $cat->name }}</option>@endforeach</select>
</div>@if($kind==='gallery')<div class="col-md">
<select name="year" class="form-select">
<option value="">All years</option>@foreach($years as $year)<option @selected(request('year')==$year)>{{ $year }}</option>@endforeach</select>
</div>@endif<div class="col-auto">
<button class="btn btn-dark">Filter</button>
</div>
</form>
<div class="row g-4">@forelse($rows as $row)<div class="col-md-6 col-lg-4">
<article class="pub-card">@if($row->cover)<img src="{{ asset('storage/'.$row->cover) }}" alt="{{ $row->alt??$row->title }}" loading="lazy">@endif<div class="p-4">
<h2>{{ $row->title }}</h2>
<p>{{ $row->description }}</p><a href="{{ route($kind==='blog'?'publication.article':'publication.album',$row->slug) }}">Explore &rarr;</a>
</div>
</article>
</div>@empty<p>No published content yet.</p>@endforelse</div>
<div class="mt-4">{{ $rows->links() }}</div>
</main>
@include('site.common.footer')
