<div class="mv-enquiry">
    <div class="mv-enquiry-head"><h2>{{ $pr['enquiry_title'] }}</h2>@if($pr['enquiry_text'])<p>{{ $pr['enquiry_text'] }}</p>@endif</div>
    <form method="post" action="{{ route('classroom.enquire',$pr['slug']) }}" data-mv-enquiry>
        @csrf
        @if(session('success'))<p class="mv-success" role="status">{{ session('success') }}</p>@endif
        @if($errors->any())<div class="mv-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        <label><span>{{ $pr['enquiry_name_label'] }}</span><input name="std_name" autocomplete="name" required maxlength="150" placeholder="{{ $pr['enquiry_name_label'] }}" value="{{ old('std_name') }}"></label>
        <label><span>{{ $pr['enquiry_email_label'] }}</span><input type="email" name="std_email" autocomplete="email" maxlength="190" placeholder="{{ $pr['enquiry_email_label'] }}" value="{{ old('std_email') }}"></label>
        <label><span>{{ $pr['enquiry_mobile_label'] }}</span><input name="std_ph" type="tel" autocomplete="tel" required maxlength="20" placeholder="{{ $pr['enquiry_mobile_label'] }}" value="{{ old('std_ph') }}"></label>
        <label><span>{{ $pr['enquiry_class_label'] }}</span><select name="std_class" required>
            @foreach($programs->pluck('class')->unique() as $class)<option value="{{ $class }}" @selected(old('std_class',$pr['class'])===$class)>{{ \App\Support\ClassroomPrograms::classLabel($class) }}</option>@endforeach
        </select></label>
        <label><span>{{ $pr['enquiry_course_label'] }}</span><select name="batch_id" required>
            @foreach($programs as $course)<option data-class="{{ $course['class'] }}" value="{{ $course['id'] }}" @selected((int)old('batch_id',$pr['id'])===$course['id'])>{{ $course['title'] }}</option>@endforeach
        </select></label>
        @if($pr['enquiry_states'])
            <label><span>{{ $pr['enquiry_state_label'] }}</span><select name="std_state" autocomplete="address-level1"><option value="">{{ $pr['enquiry_state_label'] }}</option>
                @foreach(preg_split('/\R/',trim($pr['enquiry_states']),-1,PREG_SPLIT_NO_EMPTY) as $state)<option value="{{ trim($state) }}" @selected(old('std_state')===trim($state))>{{ trim($state) }}</option>@endforeach
            </select></label>
        @endif
        <button class="mv-btn mv-btn-navy" type="submit">{{ $pr['enquiry_submit_label'] }}</button>
    </form>
</div>
