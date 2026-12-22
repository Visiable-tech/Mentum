@php($items = array_values($items ?? []))
<div class="mc-admin-repeater" data-mc-repeater="{{ $name }}" data-next="{{ count($items) }}">
    <div data-mc-rows>
        @foreach($items as $i=>$item)
            @include('admin.classroom-programs.repeater-row',['item'=>$item,'index'=>$i])
        @endforeach
    </div>
    <template>@include('admin.classroom-programs.repeater-row',['item'=>[],'index'=>'NEW_INDEX'])</template>
    <button type="button" class="btn btn-sm btn-outline-primary" data-mc-add>+ Add {{ $rowLabel ?? 'item' }}</button>
</div>
