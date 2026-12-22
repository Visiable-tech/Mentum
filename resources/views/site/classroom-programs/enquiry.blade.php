<div class="mc-counsel">
    <div class="mc-counsel-heading">
        <h2>Request counselling</h2>
        <p>{{ $program['exam'] }} · {{ \App\Support\ClassroomPrograms::classLabel($program['class']) }}</p>
    </div>
    <div class="mc-counsel-body">
        @if(session('success'))<div class="mc-success" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="mc-error" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        <form method="post" action="{{ route('enquiry') }}">
            @csrf
            <input type="hidden" name="std_class" value="{{ $program['class'] }}">
            <input type="hidden" name="std_course" value="{{ $program['title'] }}">
            <input type="hidden" name="page_url" value="{{ route('classroom.batch',$program['slug']) }}">
            <label>Student name<input name="std_name" autocomplete="name" placeholder="Enter student name" required maxlength="150" value="{{ old('std_name') }}"></label>
            <label>Mobile number<input name="std_ph" type="tel" autocomplete="tel" placeholder="Enter mobile number" required maxlength="20" value="{{ old('std_ph') }}"></label>
            <label>Email (optional)<input type="email" name="std_email" autocomplete="email" placeholder="Enter email address" maxlength="190" value="{{ old('std_email') }}"></label>
            <button class="mc-primary" type="submit">Request counselling</button>
        </form>
        <a class="mc-counsel-register" href="{{ route('classroom.registration',['program'=>$program['slug']]) }}">Ready to enrol? Register for this programme →</a>
    </div>
</div>
