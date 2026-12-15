@extends('admin.layout')
@section('content')
<h1>Edit {{ \App\Support\PageCms::PAGES[$page] }}</h1><p class="text-muted">Changes publish immediately. Review the live page after saving.</p><a class="btn btn-outline-secondary" target="_blank" rel="noopener" href="{{ url(\App\Support\PageCms::PATHS[$page]) }}">View page</a>
<a href="{{ route('pagecms.index') }}">Back to pages</a>
<form method="post" enctype="multipart/form-data" action="{{ route('pagecms.save',$page) }}">@csrf
@foreach(collect($fields)->groupBy('group') as $group=>$items)
<details class="card p-3 my-3" @if($loop->first) open @endif><summary class="fw-bold">{{ ucwords(str_replace('-',' ',$group)) }}</summary><div class="row g-3 mt-1">
@foreach($items as $key=>$f)
<div class="col-md-6"><label class="form-label">{{ $f['label'] }}</label>
@if($f['kind']==='text' && strlen($f['default'])>80)
<textarea class="form-control" rows="4" name="content[{{ $key }}]">{{ old('content.'.$key,$record['content'][$key]??$f['default']) }}</textarea>
@else
<input class="form-control" name="content[{{ $key }}]" value="{{ old('content.'.$key,$record['content'][$key]??$f['default']) }}">
@endif
@if($f['kind']==='image')<img src="{{ $record['content'][$key]??$f['default'] }}" alt="" style="max-width:180px;max-height:100px;object-fit:contain" class="d-block mt-2"><input type="file" class="form-control mt-2" name="images[{{ $key }}]" accept="image/png,image/jpeg,image/webp,image/gif">@endif
</div>
@endforeach
</div></details>
@endforeach
<div class="card p-3 my-3"><h2>SEO & structured data</h2>
@foreach(['title'=>'Meta title','description'=>'Meta description','keywords'=>'Meta keywords','canonical'=>'Canonical URL','og_title'=>'Open Graph title','og_description'=>'Open Graph description','schema'=>'JSON-LD schema (object or array of objects)'] as $key=>$label)
<label class="form-label mt-3">{{ $label }}</label><textarea class="form-control" rows="{{ $key==='schema'?8:2 }}" name="seo[{{ $key }}]">{{ old('seo.'.$key,$record['seo'][$key]??'') }}</textarea>
@endforeach
@foreach(['index'=>['index','noindex'],'follow'=>['follow','nofollow']] as $key=>$options)
<label class="form-label mt-3">{{ ucfirst($key) }}</label><select class="form-select" name="seo[{{ $key }}]">@foreach($options as $option)<option @selected(old('seo.'.$key,$record['seo'][$key]??$key)===$option)>{{ $option }}</option>@endforeach</select>
@endforeach
<label class="form-label mt-3">Open Graph image URL</label><input type="url" class="form-control" name="seo[og_image]" value="{{ old('seo.og_image',$record['seo']['og_image']??'') }}">
<label class="form-label mt-3">Or upload social image</label><input type="file" name="og_upload" class="form-control" accept="image/jpeg,image/png,image/webp">
<label class="form-label mt-3">Twitter card</label><select name="seo[twitter_card]" class="form-select">@foreach(['summary','summary_large_image'] as $v)<option @selected(old('seo.twitter_card',$record['seo']['twitter_card']??'summary_large_image')===$v)>{{ $v }}</option>@endforeach</select>
@foreach(['twitter_title'=>'Twitter title','twitter_description'=>'Twitter description'] as $k=>$label)<label class="form-label mt-3">{{ $label }}</label><input class="form-control" name="seo[{{ $k }}]" value="{{ old('seo.'.$k,$record['seo'][$k]??'') }}">@endforeach
<label class="form-label mt-3">Include in sitemap</label><select name="seo[sitemap]" class="form-select"><option value="1" @selected(old('seo.sitemap',$record['seo']['sitemap']??'1')=='1')>Yes</option><option value="0" @selected(old('seo.sitemap',$record['seo']['sitemap']??'1')=='0')>No</option></select>
<p class="text-muted mt-2">Noindex and non-self canonical pages are excluded automatically. Multiple schemas can be entered as a JSON array.</p>
</div><button class="btn btn-primary mb-4">Save page</button></form>
@endsection