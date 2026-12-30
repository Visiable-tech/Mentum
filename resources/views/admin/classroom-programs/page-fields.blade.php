<div class="row g-3">
@foreach(\App\Support\ClassroomPageContent::GROUPS[$group] as $key=>$field)
    @php($value=old($key,$p[$key]??$field[2]))
    <div class="{{ in_array($field[1],['rich','textarea','image','pdf','boolean'])?'col-12':'col-md-6' }}">
        @if($field[1]==='boolean')
            <label class="form-check"><input type="hidden" name="{{ $key }}" value="0"><input type="checkbox" name="{{ $key }}" value="1" class="form-check-input" @checked($value)> {{ $field[0] }}</label>
        @else
            <label class="form-label">{{ $field[0] }}
            @if(in_array($field[1],['textarea','rich']))
                <textarea class="form-control {{ $field[1]==='rich'?'mc-admin-rich':'' }}" name="{{ $key }}" rows="3">{{ $value }}</textarea>
            @else
                <input class="form-control" name="{{ $key }}" value="{{ $value }}" @if(in_array($field[1],['url','image','pdf'])) placeholder="/storage/publications/… or https://…" @endif>
            @endif
            </label>
            @if(in_array($field[1],['image','pdf']))
                <label class="form-label text-secondary">Upload {{ $field[1]==='pdf'?'PDF (max 15 MB)':'JPG, PNG or WebP (max 5 MB)' }}<input class="form-control" type="file" name="{{ $key }}_upload" accept="{{ $field[1]==='pdf'?'application/pdf':'image/jpeg,image/png,image/webp' }}"></label>
                @if(\App\Support\ClassroomPrograms::safeUrl($value))
                    @if($field[1]==='image')<img src="{{ $value }}" alt="{{ old(\App\Support\ClassroomPageContent::IMAGE_ALTS[$key],$p[\App\Support\ClassroomPageContent::IMAGE_ALTS[$key]]??'') }}" class="rounded img-fluid d-block" style="max-height:160px;width:auto" loading="lazy">@else<a href="{{ $value }}" target="_blank" rel="noopener">Current planner PDF</a>@endif
                @endif
                <small class="text-secondary d-block">Leave upload empty to keep the URL. Clear the URL to remove the media. A new upload replaces the URL.</small>
            @endif
        @endif
    </div>
@endforeach
</div>
