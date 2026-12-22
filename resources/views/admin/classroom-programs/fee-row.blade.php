@php($prefix="fees[".$index."]")
@php($published=(int)($item['approved']??0)===1)
<div class="mc-admin-row border rounded p-3 mb-3" data-mc-row data-mc-fee-row>
    <input type="hidden" name="{{ $prefix }}[id]" value="{{ $item['id']??'' }}">
    <div class="row g-3 align-items-end">
        <div class="col-md-5"><label class="form-label">Course duration / fee option *<input class="form-control" name="{{ $prefix }}[label]" required maxlength="150" placeholder="e.g. 1 Year" value="{{ $item['label']??'' }}"></label></div>
        <div class="col-md-3"><label class="form-label">Academic session<input class="form-control" name="{{ $prefix }}[session_label]" maxlength="40" value="{{ $item['session_label']??'' }}" placeholder="Optional"></label></div>
        <div class="col-md-3"><label class="form-label">Visibility<select class="form-select" name="{{ $prefix }}[approved]" data-mc-fee-visible required><option value="0" @selected(!$published)>Draft — hidden</option><option value="1" @selected($published)>Published — show on website</option></select></label></div>
        <div class="col-md-1 pb-2"><button type="button" class="btn btn-sm btn-outline-danger" data-mc-remove>Remove</button></div>
        @foreach(['admission'=>'Admission / kit fee (₹)','tuition'=>'Tuition fee (₹)','registration'=>'Registration fee (₹)'] as $key=>$label)
            <div class="col-md-3"><label class="form-label">{{ $label }}<input class="form-control" type="number" name="{{ $prefix }}[{{ $key }}]" value="{{ $item[$key]??0 }}" required min="0" max="10000000" step="0.01" data-mc-fee-amount></label></div>
        @endforeach
        <div class="col-md-3"><label class="form-label">Total fee (calculated)<output class="form-control bg-light fw-bold" data-mc-fee-total>{{ \App\Support\ClassroomPrograms::money((int)round(((float)($item['admission']??0)+(float)($item['tuition']??0)+(float)($item['registration']??0))*100)) }}</output></label></div>
        <div class="col-12"><label class="form-label">Fee terms / notes<textarea class="form-control" rows="2" maxlength="1000" name="{{ $prefix }}[notes]" placeholder="Optional; shown under this fee option.">{{ $item['notes']??'' }}</textarea></label></div>
    </div>
</div>
