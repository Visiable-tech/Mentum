@php
$target=request()->routeIs('classroom.batch')?request()->route('batch'): (request()->is('classroom')?'classroom':(request()->path()==='/'?'home':request()->path()));
$entries=\Illuminate\Support\Facades\DB::table('cms_entries')->where('active',true)->whereIn('kind',['banners','faqs','menus','settings','categories'])->orderBy('id')->get();
@endphp
<div class="container py-3">
@foreach($entries as $item)
@php($data=json_decode($item->content,true))
@if(in_array($item->kind,['banners','faqs']) && in_array($data['target']??'',['all',$target]))
@if($item->kind==='faqs')<details class="mb-2">
<summary>{{ $item->title }}</summary>
<p>{{ $data['body']??'' }}</p>
</details>
@else<section class="p-4 mb-3 rounded" style="background:#14294b;color:white">
<h2>{{ $item->title }}</h2>
<p>{{ $data['body']??'' }}</p>@if(!empty($data['url']))<a class="btn btn-light" href="{{ $data['url'] }}">Learn more</a>@endif</section>@endif
@elseif($item->kind==='menus' && ($data['target']??'')==='footer' && !empty($data['url']))<a class="me-3" href="{{ $data['url'] }}">{{ $item->title }}</a>
@elseif($item->kind==='settings' && ($data['target']??'')==='footer')<p>{{ $item->title }}: {{ $data['body']??'' }}</p>
@elseif($item->kind==='categories' && $target==='classroom')<p><strong>{{ $item->title }}</strong> {{ $data['body']??'' }}</p>
@endif
@endforeach
</div>
