<section class="mb-enquiry" aria-labelledby="mb-enquiry-heading">
    <h2 id="mb-enquiry-heading">Admission enquiry</h2>
    <p>Speak with our team about the right course for you.</p>
    <form method="POST" action="{{ route('enquiry') }}">
        @csrf
        <input type="hidden" name="page_url" value="{{ route('publication.article', $row->slug) }}">
        <label for="mb-enquiry-name">Student name <span aria-hidden="true">*</span></label>
        <input id="mb-enquiry-name" name="std_name" autocomplete="name" value="{{ old('std_name') }}" maxlength="150" placeholder="Enter name" required>
        <label for="mb-enquiry-phone">Mobile number <span aria-hidden="true">*</span></label>
        <input id="mb-enquiry-phone" name="std_ph" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('std_ph') }}" maxlength="20" placeholder="Enter mobile number" required>
        <label for="mb-enquiry-email">Email (optional)</label>
        <input id="mb-enquiry-email" name="std_email" type="email" autocomplete="email" value="{{ old('std_email') }}" maxlength="190" placeholder="Enter email">
        <label for="mb-enquiry-class">Class</label>
        <select id="mb-enquiry-class" name="std_class">
            <option value="">Select class</option>
            @foreach(['Class 8','Class 9','Class 10','Class 11','Class 12','12th Pass'] as $option)
                <option value="{{ $option }}" @selected(old('std_class') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <label for="mb-enquiry-course">Interested course</label>
        <select id="mb-enquiry-course" name="std_course">
            <option value="">Select course</option>
            @foreach(['IIT-JEE','NEET','Foundation'] as $option)
                <option value="{{ $option }}" @selected(old('std_course') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <button class="mb-button mb-button-full" type="submit">Submit enquiry <span aria-hidden="true">→</span></button>
    </form>
</section>
