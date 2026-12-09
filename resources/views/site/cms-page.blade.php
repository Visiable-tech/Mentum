@php($c=json_decode($entry->content,true))
@include('site.common.header',['pageTitle'=>$entry->title.' | Mentum'])
<main class="container py-5">
<h1>{{ $entry->title }}</h1>
<div style="white-space:pre-wrap">{{ $c['body']??'' }}</div>@if(!empty($c['url']))<a href="{{ $c['url'] }}">Learn more</a>@endif</main>
@include('site.common.footer')
