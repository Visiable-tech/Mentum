@extends('admin.layout')

@section('content')
@php
    $bankUrl = url('/admin/examinations/questions');
    $search = is_string(request('search')) ? request('search') : '';
    $mapping = is_scalar(request('mapping')) ? (string) request('mapping') : '';
    $hasFilters = trim($search) !== '' || $mapping !== '';
    $pageRows = $rows->getCollection();
    $activeCount = $pageRows->filter(fn($question) => (bool) $question->active)->count();
    $draftCount = $pageRows->count() - $activeCount;
    $lastPage = max(1, (int) $rows->lastPage());
    $currentPage = max(1, (int) $rows->currentPage());
    // Keep the pagination compact even for very large question banks.
    $pageAnchor = min($currentPage, $lastPage);
    $pageNumbers = array_values(array_unique(array_merge(
        [1],
        range(max(1, $pageAnchor - 1), min($lastPage, $pageAnchor + 1)),
        [$lastPage]
    )));
    sort($pageNumbers);
    $questionTypes = [
        'single' => 'Single choice',
        'multiple' => 'Multiple choice',
        'numeric' => 'Numerical',
        'descriptive' => 'Descriptive',
        'assertion' => 'Assertion & reason',
        'match' => 'Match the pairs',
        'boolean' => 'True / False',
    ];
    $plainText = static function ($value) {
        // Add boundaries for adjacent HTML blocks before removing markup.
        $value = preg_replace('~</?(?:p|div|br|li|tr|td|th|h[1-6])\b[^>]*>~i', ' ', (string) $value);
        $value = html_entity_decode(strip_tags($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    };
    $formatMark = static function ($value) {
        return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    };
@endphp

<style>
    /* Scoped Question Bank styling; no changes to the shared admin shell. */
    .qb-page {
        --qb-ink: #172d48;
        --qb-muted: #64758b;
        --qb-line: #e2e9f1;
        --qb-navy: #123458;
        --qb-blue: #205f9f;
        --qb-soft: #f5f8fc;
        min-width: 0;
        color: var(--qb-ink);
    }
    .qb-page * {box-sizing: border-box;}
    .qb-page .qb-heading {
        display: flex; align-items: flex-end; justify-content: space-between;
        flex-wrap: wrap; gap: 18px; margin-bottom: 24px;
    }
    .qb-page .qb-breadcrumb {font-size: 12px; color: var(--qb-muted);}
    .qb-page .qb-breadcrumb a {color: var(--qb-blue); text-decoration: none;}
    .qb-page .qb-heading h1 {
        font-size: clamp(26px, 2.5vw, 34px); line-height: 1.2;
        letter-spacing: -.035em; font-weight: 750; margin: 6px 0 4px;
        color: var(--qb-ink);
    }
    .qb-page .qb-heading p {margin: 0; font-size: 13px; color: var(--qb-muted);}
    .qb-page .qb-top-actions {display: flex; align-items: center; gap: 9px; flex-wrap: wrap;}
    .qb-page .qb-button {
        min-height: 40px; display: inline-flex; align-items: center; justify-content: center;
        gap: 6px; padding: 9px 15px; border: 1px solid var(--qb-line);
        border-radius: 9px; background: #fff; color: var(--qb-navy);
        font-size: 13px; font-weight: 650; line-height: 1.35;
        text-decoration: none; white-space: nowrap; cursor: pointer;
        transition: background .15s, border-color .15s, color .15s;
    }
    .qb-page .qb-button:hover {background: #f2f6fb; border-color: #aabed4; color: #123458;}
    .qb-page .qb-button--primary {background: var(--qb-navy); border-color: var(--qb-navy); color: #fff;}
    .qb-page .qb-button--primary:hover {background: #205688; border-color: #205688; color: #fff;}
    .qb-page .qb-button--small {min-height: 32px; padding: 6px 10px; font-size: 12px; border-radius: 7px;}
    .qb-page .qb-button--edit {background: #eaf2fc; border-color: #d4e4f8; color: #205691;}
    .qb-page .qb-button:focus-visible, .qb-page .qb-page-link:focus-visible, .qb-page a:focus-visible {
        outline: 3px solid #8eb8f0; outline-offset: 2px;
    }
    .qb-page .qb-metrics {
        display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px; margin-bottom: 20px;
    }
    .qb-page .qb-metric {
        border: 1px solid var(--qb-line); border-radius: 13px;
        background: #fff; padding: 16px 18px; box-shadow: 0 3px 10px #16365305;
        min-width: 0;
    }
    .qb-page .qb-metric-label {display: flex; align-items: center; gap: 7px; font-size: 12px; font-weight: 650; color: var(--qb-muted);}
    .qb-page .qb-metric-value {display: block; margin-top: 6px; font-size: 28px; font-weight: 750; line-height: 1.15; font-variant-numeric: tabular-nums;}
    .qb-page .qb-dot {display: inline-block; flex: 0 0 7px; width: 7px; height: 7px; border-radius: 50%; background: #6684a4;}
    .qb-page .qb-dot--active {background: #22a16c;}
    .qb-page .qb-dot--draft {background: #d79b24;}
    .qb-page .qb-card {background: #fff; border: 1px solid var(--qb-line); border-radius: 15px; box-shadow: 0 5px 20px #17375907; min-width: 0;}
    .qb-page .qb-filters {
        display: grid; grid-template-columns: minmax(180px, 1.35fr) minmax(190px, 1fr) auto;
        align-items: end; gap: 12px; padding: 18px 20px; margin: 0;
        border-bottom: 1px solid var(--qb-line);
    }
    .qb-page .qb-field {min-width: 0;}
    .qb-page .qb-field label {display: block; margin: 0 0 6px; font-size: 12px; font-weight: 700; color: #52657b;}
    .qb-page .qb-field .form-control, .qb-page .qb-field .form-select {
        width: 100%; height: 40px; min-height: 40px; font-size: 13px;
        border-color: #d9e2ec; border-radius: 8px; color: var(--qb-ink); background-color: #fff;
    }
    .qb-page .qb-field .form-control:focus, .qb-page .qb-field .form-select:focus {
        border-color: #7fa9d7; box-shadow: 0 0 0 3px #c9e1fd80;
    }
    .qb-page .qb-filter-actions {display: flex; gap: 8px; align-items: center;}
    .qb-page .qb-table-summary {
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
        gap: 8px; padding: 16px 20px 12px;
    }
    .qb-page .qb-table-summary h2 {font-size: 15px; font-weight: 750; margin: 0;}
    .qb-page .qb-table-summary small {color: var(--qb-muted); font-size: 12px;}
    .qb-page .qb-scroll {overflow-x: auto; max-width: 100%; scrollbar-width: thin; padding: 0;}
    .qb-page .qb-table {width: 100%; margin: 0; min-width: 900px; table-layout: fixed; border-collapse: collapse; font-size: 13px;}
    .qb-page .qb-table col.qb-col-no {width: 54px;}
    .qb-page .qb-table col.qb-col-class {width: 126px;}
    .qb-page .qb-table col.qb-col-type {width: 122px;}
    .qb-page .qb-table col.qb-col-marks {width: 92px;}
    .qb-page .qb-table col.qb-col-status {width: 90px;}
    .qb-page .qb-table col.qb-col-actions {width: 166px;}
    .qb-page .qb-table thead th {
        background: #f0f5fa; color: #50647d; font-size: 11px; letter-spacing: .035em;
        text-transform: uppercase; font-weight: 750; padding: 12px 12px;
        border-top: 1px solid var(--qb-line); border-bottom: 1px solid var(--qb-line);
        vertical-align: middle; white-space: nowrap;
    }
    .qb-page .qb-table tbody td {
        padding: 14px 12px; border: 0; border-bottom: 1px solid #eaf0f6;
        color: var(--qb-ink); background: #fff; vertical-align: middle;
        overflow-wrap: anywhere;
    }
    .qb-page .qb-table tbody tr:hover td {background: #f8fbff;}
    .qb-page .qb-table tbody tr:last-child td {border-bottom: 0;}
    .qb-page .qb-table th:first-child, .qb-page .qb-table td:first-child {text-align: center;}
    .qb-page .qb-number {font-size: 12px; color: #708096; font-variant-numeric: tabular-nums;}
    .qb-page .qb-stem {
        display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
        color: #203955; font-weight: 600; text-decoration: none; line-height: 1.5;
    }
    .qb-page .qb-stem:hover {color: #1c64a9; text-decoration: underline;}
    .qb-page .qb-stem-note {display: block; color: var(--qb-muted); font-size: 12px; margin-top: 4px; overflow-wrap: anywhere; line-height: 1.4;}
    .qb-page .qb-has-image {color: #2863a3; font-size: 11px; font-weight: 650;}
    .qb-page .qb-subject {display: block; font-weight: 650; color: #2b4766; line-height: 1.35;}
    .qb-page .qb-secondary {display: block; font-size: 11px; color: var(--qb-muted); margin-top: 4px;}
    .qb-page .qb-marks {display: inline-flex; gap: 5px; align-items: center; font-variant-numeric: tabular-nums; white-space: nowrap; font-weight: 700; font-size: 12px;}
    .qb-page .qb-positive {color: #14764e;}
    .qb-page .qb-negative {color: #b34b42;}
    .qb-page .qb-mark-divider {color: #a6b3c2; font-weight: 400;}
    .qb-page .qb-zero {color: var(--qb-muted);}
    .qb-page .qb-status {
        display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        border-radius: 999px; font-size: 11px; font-weight: 700;
        padding: 5px 8px; white-space: nowrap;
    }
    .qb-page .qb-status--active {background: #e5f5ec; color: #166841;}
    .qb-page .qb-status--draft {background: #fff3d9; color: #8b5c0c;}
    .qb-page .qb-status .qb-dot {width: 6px; height: 6px; flex-basis: 6px;}
    .qb-page .qb-row-actions {display: flex; gap: 6px; flex-wrap: nowrap; align-items: center;}
    .qb-page .qb-row-actions form {margin: 0;}
    .qb-page .qb-empty {padding: 44px 20px !important; text-align: center !important;}
    .qb-page .qb-empty strong {display: block; color: var(--qb-ink); font-size: 17px; margin-bottom: 7px;}
    .qb-page .qb-empty p {color: var(--qb-muted); margin: 0 0 16px; font-size: 13px;}
    .qb-page .qb-footer {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 12px; border-top: 1px solid var(--qb-line);
        padding: 15px 20px; min-width: 0;
    }
    .qb-page .qb-range {font-size: 12px; color: var(--qb-muted); line-height: 1.4;}
    .qb-page .qb-range strong {color: var(--qb-ink); font-weight: 650;}
    .qb-page .qb-pages {display: flex; align-items: center; flex-wrap: wrap; gap: 4px;}
    .qb-page .qb-page-link {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 34px; min-height: 34px; padding: 5px 9px; border-radius: 7px;
        border: 1px solid var(--qb-line); background: #fff;
        color: #3a536e; text-decoration: none; font-size: 12px; font-weight: 650;
        line-height: 1.2;
    }
    .qb-page a.qb-page-link:hover {border-color: #a6bdd7; background: #edf4fd;}
    .qb-page .qb-page-link--current {color: #fff; background: var(--qb-navy); border-color: var(--qb-navy);}
    .qb-page .qb-page-link--disabled {color: #98a6b5; background: #f5f7fa;}
    .qb-page .qb-page-dots {color: #7b8b9d; padding: 0 3px; font-size: 12px;}
    @media (max-width: 1120px) {
        .qb-page .qb-filters {grid-template-columns: repeat(2, minmax(0, 1fr));}
        .qb-page .qb-filter-actions {grid-column: 1/-1; justify-content: flex-end;}
    }
    @media (max-width: 600px) {
        .qb-page .qb-heading {margin-bottom: 16px; align-items: flex-start;}
        .qb-page .qb-heading p {font-size: 12px;}
        .qb-page .qb-top-actions {width: 100%;}
        .qb-page .qb-top-actions .qb-button {flex: 1;}
        .qb-page .qb-metrics {gap: 7px; margin-bottom: 12px;}
        .qb-page .qb-metric {padding: 12px 9px;}
        .qb-page .qb-metric-label {font-size: 11px; align-items: flex-start;}
        .qb-page .qb-metric-label .qb-dot {margin-top: 4px;}
        .qb-page .qb-metric-value {font-size: 23px;}
        .qb-page .qb-filters {grid-template-columns: 1fr; padding: 14px; gap: 10px;}
        .qb-page .qb-filter-actions {justify-content: flex-start;}
        .qb-page .qb-filter-actions .qb-button {flex: 1;}
        .qb-page .qb-table-summary, .qb-page .qb-footer {padding: 13px 14px;}
        .qb-page .qb-pages {width: 100%;}
    }
</style>

<div class="qb-page">
    <div class="qb-heading">
        <div>
            <div class="qb-breadcrumb"><a href="{{ url('/admin/examinations') }}">Examinations</a> / Question Bank</div>
            <h1>Question Bank</h1>
            <p>Manage your questions, correct answers and marking scheme.</p>
        </div>
        <div class="qb-top-actions">
            <a class="qb-button" href="{{ route('exam.import.index') }}">Import PDF / Excel</a>
            <a class="qb-button qb-button--primary" href="{{ url('/admin/examinations/questions/create') }}">+ Add New Question</a>
        </div>
    </div>

    <div class="qb-metrics" aria-label="Question counts">
        <div class="qb-metric">
            <span class="qb-metric-label"><i class="qb-dot" aria-hidden="true"></i>{{ $hasFilters ? 'Matching questions' : 'Total questions' }}</span>
            <strong class="qb-metric-value">{{ number_format($rows->total()) }}</strong>
        </div>
        <div class="qb-metric">
            <span class="qb-metric-label"><i class="qb-dot qb-dot--active" aria-hidden="true"></i>Active on this page</span>
            <strong class="qb-metric-value">{{ number_format($activeCount) }}</strong>
        </div>
        <div class="qb-metric">
            <span class="qb-metric-label"><i class="qb-dot qb-dot--draft" aria-hidden="true"></i>Draft on this page</span>
            <strong class="qb-metric-value">{{ number_format($draftCount) }}</strong>
        </div>
    </div>

    <div class="qb-card">
        <form class="qb-filters" method="get" action="{{ $bankUrl }}">
            <div class="qb-field">
                <label for="qb-search">Search questions</label>
                <input class="form-control" id="qb-search" name="search" value="{{ $search }}" placeholder="Search by question or title">
            </div>
            <div class="qb-field">
                <label for="qb-mapping">Class / Subject</label>
                <select class="form-select" id="qb-mapping" name="mapping">
                    <option value="">All classes / subjects</option>
                    @foreach($mappings as $m)
                        <option value="{{ $m->id }}" @selected($mapping === (string) $m->id)>{{ $m->class_name }} / {{ $m->subject_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="qb-filter-actions">
                @if($hasFilters)
                    <a class="qb-button" href="{{ $bankUrl }}">Reset</a>
                @endif
                <button class="qb-button qb-button--primary" type="submit">Apply filters</button>
            </div>
        </form>
        <div class="qb-table-summary">
            <h2>{{ $hasFilters ? 'Search results' : 'All questions' }}</h2>
            <small>{{ number_format($rows->total()) }} {{ $rows->total() === 1 ? 'question' : 'questions' }}</small>
        </div>

        <div class="table-responsive qb-scroll" role="region" aria-label="Question bank table" tabindex="0">
            <table class="table qb-table align-middle">
                <caption class="visually-hidden">Question Bank, with class, subject, type, marks, status and available actions.</caption>
                <colgroup>
                    <col class="qb-col-no">
                    <col>
                    <col class="qb-col-class">
                    <col class="qb-col-type">
                    <col class="qb-col-marks">
                    <col class="qb-col-status">
                    <col class="qb-col-actions">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">Sr No.</th>
                        <th scope="col">Question</th>
                        <th scope="col">Class / Subject</th>
                        <th scope="col">Type</th>
                        <th scope="col">Marks</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $q)
                        @php
                            $serial = $rows->firstItem() + $loop->index;
                            $description = $plainText($q->description ?? '');
                            $title = $plainText($q->title ?? '');
                            $hasImage = preg_match('/<img\b/i', (string) ($q->description ?? '')) === 1;
                            $stem = $title !== '' ? $title : ($description !== '' ? $description : ($hasImage ? 'Image question' : 'Untitled question'));
                            $editUrl = url('/admin/examinations/questions/'.$q->id.'/edit');
                            $positive = $formatMark($q->positive_marks ?? 0);
                            $negative = $formatMark(abs((float) ($q->negative_marks ?? 0)));
                        @endphp
                        <tr>
                            <td><span class="qb-number">{{ $serial }}</span></td>
                            <td>
                                <a class="qb-stem" href="{{ $editUrl }}" title="{{ \Illuminate\Support\Str::limit($stem, 800) }}">{{ \Illuminate\Support\Str::limit($stem, 220) }}</a>
                                @if($title !== '' && $description !== '' && $title !== $description)
                                    <span class="qb-stem-note">{{ \Illuminate\Support\Str::limit($description, 120) }}</span>
                                @endif
                                @if($hasImage)
                                    <span class="qb-stem-note qb-has-image">Contains illustration</span>
                                @endif
                            </td>
                            <td>
                                <span class="qb-subject">{{ $q->subject_name }}</span>
                                <span class="qb-secondary">{{ $q->class_name }}</span>
                            </td>
                            <td>
                                <span>{{ $questionTypes[$q->type] ?? ucfirst((string) $q->type) }}</span>
                                @if(!empty($q->difficulty))
                                    <span class="qb-secondary">{{ $q->difficulty }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="qb-marks" aria-label="Positive {{ $positive }}, negative {{ $negative }}">
                                    <span class="qb-positive">+{{ $positive }}</span>
                                    <span class="qb-mark-divider">/</span>
                                    <span class="{{ $negative === '0' ? 'qb-zero' : 'qb-negative' }}">{{ $negative === '0' ? '0' : '−'.$negative }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="qb-status {{ $q->active ? 'qb-status--active' : 'qb-status--draft' }}">
                                    <i class="qb-dot {{ $q->active ? 'qb-dot--active' : 'qb-dot--draft' }}" aria-hidden="true"></i>{{ $q->active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td>
                                <div class="qb-row-actions">
                                    <a class="qb-button qb-button--small qb-button--edit" href="{{ $editUrl }}" aria-label="Edit question {{ $serial }}">Edit</a>
                                    <form method="post" action="{{ url('/admin/examinations/questions/'.$q->id.'/duplicate') }}">
                                        @csrf
                                        <button class="qb-button qb-button--small" type="submit" aria-label="Duplicate question {{ $serial }}">Duplicate</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="qb-empty">
                                <strong>{{ $rows->total() > 0 ? 'No questions on this page' : ($hasFilters ? 'No matching questions' : 'Your question bank is empty') }}</strong>
                                <p>{{ $rows->total() > 0 ? 'Choose another page to view your questions.' : ($hasFilters ? 'Try a different search or clear the filters.' : 'Add your first question or import an existing paper.') }}</p>
                                @if($rows->total() > 0)
                                    <a class="qb-button qb-button--primary" href="{{ $rows->url(1) }}">Go to first page</a>
                                @elseif($hasFilters)
                                    <a class="qb-button" href="{{ $bankUrl }}">Clear filters</a>
                                @else
                                    <a class="qb-button qb-button--primary" href="{{ url('/admin/examinations/questions/create') }}">Add New Question</a>
                                    <a class="qb-button" href="{{ route('exam.import.index') }}">Import PDF / Excel</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="qb-footer">
            <div class="qb-range">
                @if($rows->count())
                    Showing <strong>{{ number_format($rows->firstItem()) }}–{{ number_format($rows->lastItem()) }}</strong> of <strong>{{ number_format($rows->total()) }}</strong> questions
                @else
                    Showing 0 of <strong>{{ number_format($rows->total()) }}</strong> questions
                @endif
            </div>
            @if($lastPage > 1)
                <div class="qb-pages" role="navigation" aria-label="Question bank pagination">
                    @if($currentPage > 1)
                        <a class="qb-page-link" href="{{ $rows->url(max(1, min($currentPage - 1, $lastPage))) }}" rel="prev" aria-label="Previous page">Previous</a>
                    @else
                        <span class="qb-page-link qb-page-link--disabled" aria-disabled="true">Previous</span>
                    @endif
                    @php $previousPageNumber = 0; @endphp
                    @foreach($pageNumbers as $pageNumber)
                        @if($previousPageNumber && $pageNumber > $previousPageNumber + 1)
                            <span class="qb-page-dots" aria-hidden="true">…</span>
                        @endif
                        @if($pageNumber === $currentPage)
                            <span class="qb-page-link qb-page-link--current" aria-current="page" aria-label="Page {{ $pageNumber }}, current page">{{ $pageNumber }}</span>
                        @else
                            <a class="qb-page-link" href="{{ $rows->url($pageNumber) }}" aria-label="Go to page {{ $pageNumber }}">{{ $pageNumber }}</a>
                        @endif
                        @php $previousPageNumber = $pageNumber; @endphp
                    @endforeach
                    @if($currentPage < $lastPage)
                        <a class="qb-page-link" href="{{ $rows->url($currentPage + 1) }}" rel="next" aria-label="Next page">Next</a>
                    @else
                        <span class="qb-page-link qb-page-link--disabled" aria-disabled="true">Next</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
