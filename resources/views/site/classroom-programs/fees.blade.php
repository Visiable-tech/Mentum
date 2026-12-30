<div class="mv-fee-heading"><h2>{{ $pr['fees_title'] }}</h2>@if($pr['fees_subtitle'])<p>{{ $pr['fees_subtitle'] }}</p>@endif</div>
<div class="mv-card mv-fee-card">
    @if($pr['fees_badge'])<span class="mv-fee-badge">{{ $pr['fees_badge'] }}</span>@endif
    @if($pr['fees_intro'])<p class="mv-fee-intro">{{ $pr['fees_intro'] }}</p>@endif
    @if($fees->isEmpty())<p class="mv-fee-empty">{{ $pr['fees_empty'] }}</p>
    @else
        @php($showRegistration=$fees->contains(fn($f)=>(int)$f->registration_paise!==0))
        <div class="mv-fee-table-wrap" tabindex="0" role="region" aria-label="Course fees">
            <table class="mv-fee-table" data-fee-registration="{{ $showRegistration?'1':'0' }}">
                <thead><tr><th scope="col">{{ $pr['fees_col_duration'] }}</th><th scope="col">{{ $pr['fees_col_admission'] }}</th><th scope="col">{{ $pr['fees_col_tuition'] }}</th>@if($showRegistration)<th scope="col">{{ $pr['fees_col_registration'] }}</th>@endif<th scope="col">{{ $pr['fees_col_total'] }}</th></tr></thead>
                <tbody>
                    @foreach($fees as $f)
                        <tr><th scope="row">{{ $f->label }}@if($f->session_label)<small>{{ $f->session_label }}</small>@endif</th>
                            <td>{{ \App\Support\ClassroomPrograms::money((int)$f->admission_paise) }}</td>
                            <td>{{ \App\Support\ClassroomPrograms::money((int)$f->tuition_paise) }}</td>
                            @if($showRegistration)<td>{{ \App\Support\ClassroomPrograms::money((int)$f->registration_paise) }}</td>@endif
                            <td class="mv-fee-total">{{ \App\Support\ClassroomPrograms::money(\App\Support\ClassroomPrograms::total($f)) }}</td>
                        </tr>
                        @if($f->notes)<tr class="mv-fee-note"><td colspan="{{ $showRegistration?5:4 }}">{{ $f->notes }}</td></tr>@endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    @php($feeAction=\App\Support\ClassroomFeeAction::resolve($pr))
    @if($feeAction['label'])<div class="mv-fee-action"><a class="mv-btn" href="{{ $feeAction['url'] }}">{{ $feeAction['label'] }}</a></div>@endif
</div>
@if(count($pr['fee_note_lines']??[]))
    <ul class="mv-fee-note-lines">
        @foreach($pr['fee_note_lines'] as $note)
            @if(!empty($note['text']))<li>{{ $note['text'] }}</li>@endif
        @endforeach
    </ul>
@endif
@if($pr['fee_notes'])<div class="mv-fee-terms mv-rich">{!! \App\Support\BlogHtml::clean($pr['fee_notes']) !!}</div>@endif
