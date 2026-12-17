@can('exam.manage')
    <small>EXAMINATION MANAGEMENT</small>
    <details class="blog-nav" @if(request()->is('admin/examinations/master/*')||request()->is('admin/examinations')) open @endif>
        <summary>Exam setup</summary>
        <div class="blog-nav-items">
            <a href="{{ url('/admin/examinations') }}">Examination dashboard</a>
            @foreach(\App\Http\Controllers\ExamFoundationController::KINDS as $key=>$label)
                <a href="{{ url('/admin/examinations/master/'.$key) }}">{{ $label }}</a>
            @endforeach
        </div>
    </details>
    <details class="blog-nav" @if(request()->is('admin/examinations/students*')) open @endif>
        <summary>Student management</summary>
        <div class="blog-nav-items">
            <a href="{{ url('/admin/examinations/students') }}">All students</a>
            <a href="{{ url('/admin/examinations/students/create') }}">Add student</a>
            <a href="{{ url('/student/login') }}" target="_blank" rel="noopener">Student login ↗</a>
        </div>
    </details>
    <details class="blog-nav" @if(request()->is('admin/examinations/questions*','admin/examinations/question-import*')) open @endif>
        <summary>Question Bank</summary>
        <div class="blog-nav-items">
            <a href="{{ url('/admin/examinations/questions') }}">All Questions</a>
            <a href="{{ url('/admin/examinations/questions/create') }}">Add New Question</a>
            <a href="{{ route('exam.import.index') }}">Import PDF / Excel</a>
        </div>
    </details>
    <details class="blog-nav" @if(request()->is('admin/examinations/tests*','admin/examinations/schedules*','admin/examinations/results*')) open @endif>
        <summary>Test management</summary>
        <div class="blog-nav-items">
            <a href="{{ url('/admin/examinations/tests') }}">All examinations</a>
            <a href="{{ url('/admin/examinations/tests/create') }}">Create manual test</a>
            <a href="{{ route('exam.import.index',['create_test'=>1]) }}">Create from PDF / Excel</a>
            <a href="{{ url('/admin/examinations/schedules') }}">Schedule &amp; assign</a>
            <a href="{{ url('/admin/examinations/results') }}">Examination results</a>
        </div>
    </details>
@endcan
