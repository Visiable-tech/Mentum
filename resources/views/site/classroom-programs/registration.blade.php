@include('site.common.header',['pageTitle'=>'Classroom Registration | Mentum Howrah','pageDescription'=>'Request classroom registration at Mentum Howrah.','pageCanonical'=>route('classroom.registration'),'pageRobots'=>'noindex, follow'])
<main class="mc mc-registration">
    <section class="mc-reg-banner"><div class="container"><h1>Classroom registration</h1><p>Choose your programme and share your details with the Mentum admissions team.</p></div></section>
    <div class="container mc-spaced">
        @if(session('registration_reference'))
            <div class="mc-success mc-confirmation" role="status"><h2>Registration request received</h2><p>Your reference: <strong>{{ session('registration_reference') }}</strong></p><p>Our team will contact you to confirm admission and fee arrangements. No payment has been collected.</p><a class="mc-outline" href="{{ route('classroom.index') }}">Back to programmes</a></div>
        @elseif($programs->isEmpty())
            <div class="mc-empty">Registration is currently unavailable. Please contact the centre.</div>
        @else
        @php($selectedId = (string)old('batch_id',$selected['id']??''))
        <form id="mc-registration-form" method="post" action="{{ route('classroom.register') }}" class="mc-reg-layout mc-reg-single">
            @csrf
            <div class="mc-reg-card">
                @if($errors->any())<div class="mc-error" role="alert"><strong>Please check the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <h2>Student details</h2>
                <div class="mc-form-grid">
                    <label>Student name *<input name="student_name" autocomplete="name" required maxlength="150" value="{{ old('student_name') }}"></label>
                    <label>Mobile number *<input type="tel" name="mobile" autocomplete="tel" required maxlength="20" value="{{ old('mobile') }}"></label>
                    <label>Email<input type="email" name="email" autocomplete="email" maxlength="190" value="{{ old('email') }}"></label>
                    <label>Parent / guardian mobile<input type="tel" name="guardian_mobile" maxlength="20" value="{{ old('guardian_mobile') }}"></label>
                    <label>Gender<select name="gender"><option value="">Select (optional)</option>@foreach(['Male','Female','Other','Prefer not to say'] as $v)<option @selected(old('gender')===$v)>{{ $v }}</option>@endforeach</select></label>
                    <label>Date of birth<input type="date" name="dob" max="{{ now('Asia/Kolkata')->toDateString() }}" value="{{ old('dob') }}"></label>
                </div>
                <h2>Programme and academic details</h2>
                <div class="mc-form-grid">
                    <label>Stream<select id="mc-reg-stream"><option value="">All streams</option>@foreach(\App\Support\ClassroomPrograms::STREAMS as $stream)<option>{{ $stream }}</option>@endforeach</select></label>
                    <label>Class<select id="mc-reg-class"><option value="">All classes</option>@foreach(\App\Support\ClassroomPrograms::CLASSES as $class)<option value="{{ $class }}">{{ \App\Support\ClassroomPrograms::classLabel($class) }}</option>@endforeach</select></label>
                    <label class="mc-wide">Programme *<select id="mc-reg-program" name="batch_id" required><option value="">Select programme</option>@foreach($programs as $p)<option value="{{ $p['id'] }}" data-stream="{{ $p['exam'] }}" data-class="{{ $p['class'] }}" data-session="{{ $p['session_label'] }}" @selected($selectedId===(string)$p['id'])>{{ $p['title'] }} — {{ \App\Support\ClassroomPrograms::classLabel($p['class']) }}</option>@endforeach</select></label>
                    <label>Board *<input name="board" list="mc-boards" required maxlength="80" value="{{ old('board') }}"><datalist id="mc-boards"><option>CBSE</option><option>ICSE / ISC</option><option>West Bengal Board</option><option>Other</option></datalist></label>
                    <label>Medium *<input name="medium" list="mc-mediums" required maxlength="80" value="{{ old('medium') }}"><datalist id="mc-mediums"><option>English</option><option>Hindi</option><option>Bengali</option></datalist></label>
                    <label>Mode<input value="Offline classroom" readonly></label>
                    <label>Academic session<input id="mc-reg-session" value="{{ $selected['session_label']??'' }}" placeholder="To be confirmed" readonly></label>
                    <label class="mc-wide">Preferred centre<input value="Mentum Howrah" readonly></label>
                    <label>State *<input name="state" required maxlength="80" value="{{ old('state') }}"></label>
                    <label>City *<input name="city" required maxlength="80" value="{{ old('city') }}"></label>
                </div>
                <label class="mc-consent"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))><span>I confirm that the information provided is accurate and agree to be contacted regarding admission. For a minor, the parent or guardian must give consent. <a href="{{ url('/privacy-policy.php') }}" target="_blank" rel="noopener">Privacy policy</a> and <a href="{{ url('/terms-conditions.php') }}" target="_blank" rel="noopener">terms &amp; conditions</a>.</span></label>
                <div class="mc-reg-actions">
                    <p class="mc-note">The Mentum admissions team will confirm fees and admission after receiving your request. No payment is collected here.</p>
                    <button type="submit" class="mc-primary">Submit registration</button>
                </div>
            </div>
        </form>
        @endif
    </div>
</main>
@include('site.common.footer')
