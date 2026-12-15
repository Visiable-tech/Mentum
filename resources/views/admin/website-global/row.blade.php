<div class="global-row border rounded p-3 mb-2"><div class="row g-2">
@if($key==='testimonials')
@foreach(['name','course','location','review','rating'] as $field)<div class="col-md-6"><label>{{ ucfirst($field) }}</label>@if($field==='review')<textarea class="form-control" name="{{ $key }}[{{ $i }}][{{ $field }}]" required>{{ $item[$field]??'' }}</textarea>@else<input class="form-control" name="{{ $key }}[{{ $i }}][{{ $field }}]" value="{{ $item[$field]??($field==='rating'?5:'') }}" @if($field==='rating') type="number" min="1" max="5" required @elseif($field==='name') required @endif>@endif</div>@endforeach
<div class="col-md-6"><label>Photo</label>@if(!empty($item['photo']))<img src="{{ $item['photo'] }}" width="60" alt="">@endif<input type="hidden" name="{{ $key }}[{{ $i }}][existing]" value="{{ $item['photo']??'' }}"><input type="file" class="form-control" name="{{ $key }}[{{ $i }}][photo]" accept="image/png,image/jpeg,image/webp"></div>
<div class="col-12"><input type="hidden" name="{{ $key }}[{{ $i }}][published]" value="0"><label><input type="checkbox" name="{{ $key }}[{{ $i }}][published]" value="1" @checked($item['published']??false)> Published (verified review)</label></div>
@else
@foreach($key==='header_links'?['label','url','group']:['label','url'] as $field)<div class="col-md-4"><label>{{ ucfirst($field) }}</label><input class="form-control" name="{{ $key }}[{{ $i }}][{{ $field }}]" value="{{ $item[$field]??'' }}" @if($field!=='group') required @endif></div>@endforeach
@endif
</div><button type="button" data-up class="btn btn-sm btn-outline-secondary mt-2">Move up</button> <button type="button" data-remove class="btn btn-sm btn-outline-danger mt-2">Remove</button></div>
