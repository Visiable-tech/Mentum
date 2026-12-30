<div class="mc-admin-row border rounded p-3 mb-3" data-mc-row>
    <div class="d-flex justify-content-end mb-2"><button type="button" class="btn btn-sm btn-outline-danger" data-mc-remove>Remove</button></div>
    <div class="row g-3">
        @foreach($fields as $key=>$field)
        @php($fieldName=$name.'['.$index.']['.$key.']')
        @if($field[1]==='hidden')
            <input type="hidden" name="{{ $fieldName }}" value="{{ $item[$key]??'' }}">
        @elseif($field[1]==='checkbox')
            <div class="col-12"><label class="form-check"><input type="hidden" name="{{ $fieldName }}" value="0"><input class="form-check-input" type="checkbox" name="{{ $fieldName }}" value="1" @checked($item[$key]??false)> {{ $field[0] }}</label></div>
        @else
            <div class="{{ $field[1]==='textarea' || $field[1]==='rich' ? 'col-12' : 'col-md-6' }}">
                <label class="form-label">{{ $field[0] }}
                @if(in_array($field[1],['textarea','rich']))
                    <textarea class="form-control {{ $field[1]==='rich'?'mc-admin-rich':'' }}" name="{{ $fieldName }}" rows="3">{{ $item[$key]??'' }}</textarea>
                @elseif($field[1]==='file')
                    <input class="form-control" type="file" accept="image/jpeg,image/png,image/webp" name="{{ $fieldName }}">
                    @if(\App\Support\ClassroomPrograms::safeUrl($item['image']??null))
                    <img src="{{ $item['image'] }}" alt="{{ $item['alt']??'' }}" class="rounded mt-2" style="max-width:100%;max-height:100px" loading="lazy">
                    @endif
                @else
                    <input class="form-control" type="{{ $field[1] }}" name="{{ $fieldName }}" value="{{ $item[$key]??($field[1]==='number'?'0':'') }}" @if($field[1]==='number') min="0" max="10000000" step="0.01" @endif @if(!empty($field[2])) required @endif>
                @endif
                </label>
            </div>
        @endif
        @endforeach
    </div>
</div>
