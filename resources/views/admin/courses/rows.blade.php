<div data-repeater data-key="{{ $key }}" data-next="{{ count($items) }}">
    <div data-items>
        @foreach(array_values($items) as $index=>$item)
            <div class="course-feature" data-item>
                <div class="d-flex justify-content-between mb-2"><strong>Item</strong><button type="button" class="btn btn-sm btn-outline-danger" data-remove>Remove</button></div>
                @foreach($fields as $j=>$label)
                    <label class="form-label">{{ $label }}</label>
                    @if($types[$j]==='textarea')<textarea class="form-control mb-2 course-rich" rows="3" name="{{ $key }}[{{ $index }}][{{ $j }}]">{{ $item[$j]??'' }}</textarea>
                    @else<input class="form-control mb-2" type="{{ $types[$j] }}" @if($types[$j]==='number') min="0" step="0.01" @endif name="{{ $key }}[{{ $index }}][{{ $j }}]" value="{{ $item[$j]??'' }}">@endif
                @endforeach
            </div>
        @endforeach
    </div>
    <template><div class="course-feature" data-item><div class="d-flex justify-content-between mb-2"><strong>New item</strong><button type="button" class="btn btn-sm btn-outline-danger" data-remove>Remove</button></div>@foreach($fields as $j=>$label)<label class="form-label">{{ $label }}</label>@if($types[$j]==='textarea')<textarea class="form-control mb-2 course-rich" rows="3" data-field="{{ $j }}"></textarea>@else<input class="form-control mb-2" type="{{ $types[$j] }}" @if($types[$j]==='number') min="0" step="0.01" @endif data-field="{{ $j }}">@endif @endforeach</div></template>
    <button type="button" class="btn btn-outline-primary" data-add>+ Add item</button>
</div>
