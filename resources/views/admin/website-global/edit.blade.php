@extends('admin.layout')
@section('content')
<h1>Global Website Settings</h1><p>Manage common website content. Changes are published on save.</p>
<form method="post" enctype="multipart/form-data" action="{{ route('website-global.save') }}">@csrf
@foreach(['Branding'=>['logo_alt','cta','cta_url'],'Footer & contact'=>['footer_about','address','phone','phone2','email','copyright'],'Social links'=>['facebook','instagram','linkedin','whatsapp'],'Enquiry popup'=>['popup_title','popup_submit','popup_exclude','popup_delay']] as $section=>$keys)
<div class="card p-3 mb-3"><h3>{{ $section }}</h3><div class="row">
@foreach($keys as $k)<div class="col-md-6 mb-3"><label class="form-label">{{ ucfirst(str_replace('_',' ',$k)) }}</label>
@if(in_array($k,['footer_about','address']))<textarea class="form-control" name="{{ $k }}" rows="3">{{ old($k,$g[$k]) }}</textarea>
@else<input class="form-control" name="{{ $k }}" value="{{ old($k,$g[$k]) }}" @if($k==='popup_delay') type="number" min="0" max="120" @endif>@endif
</div>@endforeach
@if($section==='Branding')@foreach(['logo','favicon'] as $k)<div class="col-md-6"><label>{{ ucfirst($k) }}</label><img src="{{ $g[$k] }}" style="max-width:150px;max-height:65px;display:block"><input class="form-control" type="file" name="{{ $k }}" accept="image/png,image/jpeg,image/webp"></div>@endforeach @endif
@if($section==='Enquiry popup')<div class="col-12"><input type="hidden" name="popup_enabled" value="0"><label><input type="checkbox" name="popup_enabled" value="1" @checked(old('popup_enabled',$g['popup_enabled']))> Enable automatic popup</label><p class="text-muted">Excluded paths: comma separated, without leading slash. Delay in seconds.</p></div>@endif
</div></div>@endforeach
@foreach(['header_links'=>'Header navigation','footer_links'=>'Footer navigation','testimonials'=>'Student testimonials'] as $key=>$title)
<div class="card p-3 mb-3"><h3>{{ $title }}</h3><div id="{{ $key }}">
@foreach(old($key,$g[$key]) as $i=>$item)
@include('admin.website-global.row',['key'=>$key,'i'=>$i,'item'=>$item])
@endforeach
</div><template id="tpl-{{ $key }}">@include('admin.website-global.row',['key'=>$key,'i'=>'__INDEX__','item'=>[]])</template>
<button type="button" class="btn btn-outline-primary align-self-start" data-add="{{ $key }}">Add item</button></div>
@endforeach
<button class="btn btn-primary">Save website settings</button></form>
<script>
document.querySelectorAll('[data-add]').forEach(b=>{let n=1000;b.addEventListener('click',()=>{const k=b.dataset.add;document.getElementById(k).insertAdjacentHTML('beforeend',document.getElementById('tpl-'+k).innerHTML.replaceAll('__INDEX__',String(n++)));});});
document.addEventListener('click',e=>{if(e.target.matches('[data-remove]'))e.target.closest('.global-row').remove();if(e.target.matches('[data-up]')){const r=e.target.closest('.global-row');if(r.previousElementSibling)r.parentNode.insertBefore(r,r.previousElementSibling);}});
</script>
@endsection
