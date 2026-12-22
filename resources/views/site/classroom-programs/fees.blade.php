{{-- Fee styles live with this partial so cached versions of the classroom CSS
     cannot leave the fee comparison unstyled. Scoped to the fees section only. --}}
@once
<style>
    .mc #mc-fees.mc-course-fees {
        min-width: 0;
        max-width: 100%;
    }
    .mc #mc-fees .mc-fees-mode {
        margin: 8px 0 22px;
        font-size: .96rem;
        color: #516477;
    }
    .mc #mc-fees .mc-fee-table-wrap {
        display: block;
        box-sizing: border-box;
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        border: 1px solid #dce5ef;
        border-radius: 14px;
        background: #fff;
        scrollbar-width: thin;
        scrollbar-color: #a7b8ca #edf2f7;
    }
    .mc #mc-fees .mc-fee-table-wrap:focus-visible {
        outline: 3px solid #ffab5c;
        outline-offset: 3px;
    }
    .mc #mc-fees .mc-fee-table {
        display: table;
        width: 100%;
        min-width: 610px;
        margin: 0;
        border: 0;
        border-spacing: 0;
        border-collapse: separate;
        table-layout: auto;
        font-size: clamp(.88rem, 1.15vw, 1rem);
        line-height: 1.5;
        font-variant-numeric: tabular-nums;
    }
    .mc #mc-fees .mc-fee-table[data-fee-registration="1"] {
        min-width: 750px;
    }
    .mc #mc-fees .mc-fee-table thead {
        display: table-header-group;
    }
    .mc #mc-fees .mc-fee-table tbody {
        display: table-row-group;
    }
    .mc #mc-fees .mc-fee-table tr {
        display: table-row;
    }
    .mc #mc-fees .mc-fee-table th,
    .mc #mc-fees .mc-fee-table td {
        display: table-cell;
        padding: 20px 22px;
        border: 0;
        vertical-align: middle;
        text-align: left;
        overflow-wrap: anywhere;
    }
    .mc #mc-fees .mc-fee-table thead th {
        background: #103b6b;
        color: #fff;
        font-weight: 650;
        border-bottom: 4px solid #ff790e;
    }
    .mc #mc-fees .mc-fee-table thead th:first-child {
        width: 28%;
    }
    .mc #mc-fees .mc-fee-table thead th:not(:first-child),
    .mc #mc-fees .mc-fee-table tbody td:not([colspan]) {
        text-align: right;
    }
    .mc #mc-fees .mc-fee-table tbody th,
    .mc #mc-fees .mc-fee-table tbody td {
        background: #fff;
        color: #17354e;
        border-bottom: 1px solid #e0e8f0;
    }
    .mc #mc-fees .mc-fee-table tbody tr.mc-fee-data-row:nth-child(even) > * {
        background-color: #f5f8fc;
    }
    .mc #mc-fees .mc-fee-table tbody th {
        font-weight: 700;
    }
    .mc #mc-fees .mc-fee-table .mc-fee-session {
        display: block;
        margin-top: 4px;
        color: #65788b;
        font-size: .8rem;
        font-weight: 500;
    }
    .mc #mc-fees .mc-fee-table .mc-fee-data-row td {
        white-space: nowrap;
    }
    .mc #mc-fees .mc-fee-table .mc-fee-amount-total {
        background: #fff2e5 !important;
        color: #12365a;
        font-size: 1.12em;
        font-weight: 800;
        border-left: 1px solid #ffe1bd;
    }
    .mc #mc-fees .mc-fee-table tbody tr:last-child > * {
        border-bottom: 0;
    }
    .mc #mc-fees .mc-fee-table .mc-fee-row-note td {
        padding: 12px 22px;
        font-size: .85rem;
        background: #f4f7fb;
        color: #536779;
        white-space: pre-line;
    }
    .mc #mc-fees .mc-fee-terms {
        padding: 14px 17px;
        margin-top: 18px;
        background: #f5f8fc;
        border-left: 3px solid #f58a24;
        border-radius: 0 8px 8px 0;
        white-space: pre-line;
        overflow-wrap: anywhere;
        color: #465e73;
        font-size: .9rem;
        line-height: 1.7;
    }
    .mc #mc-fees .mc-fee-scroll-hint {
        display: none;
        margin: 8px 0 0;
        font-size: .78rem;
        color: #65788b;
    }
    .mc #mc-fees .mc-fee-register {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
    }
    .mc #mc-fees .mc-fee-register .mc-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        min-height: 48px;
        background: #ff790e;
        border-color: #ff790e;
        border-radius: 8px;
        color: #132e48 !important;
        font-weight: 700;
        text-decoration: none;
        text-align: center;
    }
    .mc #mc-fees .mc-fee-register .mc-primary:hover {
        background: #ff953d;
        border-color: #ff953d;
    }
    @media (max-width: 850px) {
        .mc #mc-fees .mc-fee-table th,
        .mc #mc-fees .mc-fee-table td { padding: 16px 14px; }
        .mc #mc-fees .mc-fee-scroll-hint { display: block; }
    }
    @media (max-width: 600px) {
        .mc #mc-fees .mc-fee-register .mc-primary { width: 100%; }
        .mc #mc-fees .mc-fee-table { font-size: .85rem; }
    }
</style>
@endonce
@if($fees->isEmpty())
    <div class="mc-empty">Contact the Mentum centre for the current programme fee structure.</div>
@else
    @php($showRegistration = $fees->contains(fn($f)=>(int)$f->registration_paise!==0))
    <p class="mc-fees-mode">Offline classroom programme</p>
    <div class="mc-fee-table-wrap" role="region" aria-label="Course fee options" tabindex="0">
        <table class="mc-fee-table" data-fee-registration="{{ $showRegistration ? '1' : '0' }}" aria-label="Course fees in Indian rupees">
            <thead>
                <tr>
                    <th scope="col">Course duration / option</th>
                    <th scope="col">Admission + kit fee</th>
                    <th scope="col">Tuition fee</th>
                    @if($showRegistration)<th scope="col">Registration fee</th>@endif
                    <th scope="col">Total fee</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fees as $f)
                    <tr class="mc-fee-data-row">
                        <th scope="row">
                            {{ $f->label }}
                            @if($f->session_label)<small class="mc-fee-session">{{ $f->session_label }}</small>@endif
                        </th>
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
    <p class="mc-fee-scroll-hint">Scroll the table horizontally to see all fees.</p>
@endif
@if($pr['fee_notes'])<div class="mc-fee-terms">{{ $pr['fee_notes'] }}</div>@endif
<div class="mc-fee-register"><a class="mc-primary" href="{{ route('classroom.registration',['program'=>$pr['slug']]) }}">Register for this programme →</a></div>
