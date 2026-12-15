@extends('admin.layout')
@section('content')
<h1>Google tracking settings</h1>
<p>Optional tracking loads only after analytics consent. Choose GA4 directly or GTM, not both.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="post" class="card p-4">@csrf
<label for="ga4">GA4 measurement ID</label>
<input id="ga4" name="ga4" class="form-control mb-3" placeholder="G-XXXXXXXXXX" value="{{ old('ga4',$settings['ga4']??'') }}">
<label for="gtm">GTM container ID</label>
<input id="gtm" name="gtm" class="form-control mb-3" placeholder="GTM-XXXXXXX" value="{{ old('gtm',$settings['gtm']??'') }}">
<label for="mode">Tracking mode</label>
<select id="mode" name="mode" class="form-select mb-3">
@foreach(['off'=>'Disabled','ga4'=>'Direct GA4','gtm'=>'Google Tag Manager'] as $key=>$label)
<option value="{{ $key }}" @selected(old('mode',$settings['mode']??'off')===$key)>{{ $label }}</option>
@endforeach
</select>
<p>In GTM mode configure your Google tag and custom event triggers in the Google Tag Manager workspace. Do not publish tags that bypass consent or collect enquiry form personal data.</p>
<div><button class="btn btn-primary">Save settings</button> <a href="{{ url('/admin/analytics') }}">Back to analytics</a></div>
</form>
@endsection
