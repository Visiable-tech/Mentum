@if($fees->isEmpty())
    <div class="mc-empty">Contact the Mentum centre for the current programme fee structure.</div>
@else
    @php($showRegistration = $fees->contains(fn($f)=>(int)$f->registration_paise!==0))
    <p class="mc-fees-mode">Offline classroom programme</p>
    <div class="mc-fee-table-wrap" role="region" aria-label="Course fee options" tabindex="0">
        <table class="mc-fee-table" aria-label="Course fees in Indian rupees">
            <thead>
                <tr><th scope="col">Course duration / option</th><th scope="col">Admission / kit fee</th><th scope="col">Tuition fee</th>@if($showRegistration)<th scope="col">Registration fee</th>@endif<th scope="col">Total fee</th></tr>
            </thead>
            <tbody>
                @foreach($fees as $f)
                    <tr>
                        <th scope="row">{{ $f->label }}@if($f->session_label)<small>{{ $f->session_label }}</small>@endif</th>
                        <td>{{ \App\Support\ClassroomPrograms::money((int)$f->admission_paise) }}</td>
                        <td>{{ \App\Support\ClassroomPrograms::money((int)$f->tuition_paise) }}</td>
                        @if($showRegistration)<td>{{ \App\Support\ClassroomPrograms::money((int)$f->registration_paise) }}</td>@endif
                        <td class="mc-fee-amount-total">{{ \App\Support\ClassroomPrograms::money(\App\Support\ClassroomPrograms::total($f)) }}</td>
                    </tr>
                    @if($f->notes)<tr class="mc-fee-row-note"><td colspan="{{ $showRegistration ? 5 : 4 }}"><strong>{{ $f->label }}:</strong> {{ $f->notes }}</td></tr>@endif
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@if($pr['fee_notes'])<div class="mc-fee-terms">{{ $pr['fee_notes'] }}</div>@endif
<div class="mc-fee-register"><a class="mc-primary" href="{{ route('classroom.registration',['program'=>$pr['slug']]) }}">Register for this programme →</a></div>
