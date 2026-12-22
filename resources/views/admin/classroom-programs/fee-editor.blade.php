@php($items = array_values($items ?? []))
<div class="mc-admin-repeater mc-fee-editor" data-mc-repeater="fees" data-next="{{ count($items) }}">
    <div class="d-flex align-items-center flex-wrap justify-content-between gap-2 mb-3">
        <div class="small" aria-live="polite"><strong data-mc-fee-published>{{ collect($items)->where('approved',1)->count() }}</strong> published · <strong data-mc-fee-drafts>{{ count($items)-collect($items)->where('approved',1)->count() }}</strong> draft</div>
        <button type="button" class="btn btn-outline-primary btn-sm" data-mc-add>+ Add fee option</button>
    </div>
    <p class="text-secondary small" data-mc-fee-empty @if(count($items)) hidden @endif>No fee options yet. Add an option to enter the course fees.</p>
    <div data-mc-rows>
        @foreach($items as $i=>$item)
            @include('admin.classroom-programs.fee-row',['item'=>$item,'index'=>$i])
        @endforeach
    </div>
    <template>@include('admin.classroom-programs.fee-row',['item'=>[],'index'=>'NEW_INDEX'])</template>
    <div class="small text-secondary">Publish only fees confirmed by the centre. Save the programme to apply your changes.</div>
</div>
