@php
$cmsValues = \App\Support\PageCms::values('contact');
$cmsDefaults = \App\Support\PageCms::fields('contact');
@endphp
<?php echo view('site.common.header', get_defined_vars())->render();?>

    <section class="innerpage-banner" style="background: url('{{ $cmsValues['banner'] ?? $cmsDefaults['banner']['default'] }}');background-repeat: no-repeat;background-size: cover;background-position: center;">
        <div class="container">
            <h1>{{ $cmsValues['heading'] ?? $cmsDefaults['heading']['default'] }}</h1>
            <ul>
                <li><a href="/">Home</a>
</li>
                <li>Contact</li>
            </ul>
        </div>
    </section>

    <section class="contact-details">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <h3>{{ $cmsValues['contact_heading'] ?? $cmsDefaults['contact_heading']['default'] }}</h3>
                    <ul class="contact-details-list">
                        <li><i class="fas fa-map-marker-alt"></i> {{ $cmsValues['address'] ?? $cmsDefaults['address']['default'] }}</li>
                        <li><i class="fas fa-phone-alt"></i> <a href="tel:{{ $cmsValues['phone1'] ?? $cmsDefaults['phone1']['default'] }}">{{ $cmsValues['phone1'] ?? $cmsDefaults['phone1']['default'] }}</a>/ <a href="tel:{{ $cmsValues['phone2'] ?? $cmsDefaults['phone2']['default'] }}">{{ $cmsValues['phone2'] ?? $cmsDefaults['phone2']['default'] }}</a>
</li>
                        <li><i class="far fa-envelope"></i> <a href="mailto:{{ $cmsValues['email'] ?? $cmsDefaults['email']['default'] }}">{{ $cmsValues['email'] ?? $cmsDefaults['email']['default'] }}</a>
</li>
                    </ul>
                    <h3>{{ $cmsValues['social_heading'] ?? $cmsDefaults['social_heading']['default'] }}</h3>
                    <ul class="social-icon">
                        <li><a href="{{ $cmsValues['facebook'] ?? $cmsDefaults['facebook']['default'] }}"><i class="fab fa-facebook-square"></i></a>
</li>
                        <li><a href="{{ $cmsValues['linkedin'] ?? $cmsDefaults['linkedin']['default'] }}"><i class="fab fa-linkedin"></i></a>
</li>
                        <li><a href="{{ $cmsValues['instagram'] ?? $cmsDefaults['instagram']['default'] }}"><i class="fab fa-instagram-square"></i></a>
</li>
                        <li><a href="{{ $cmsValues['whatsapp'] ?? $cmsDefaults['whatsapp']['default'] }}"><i class="fab fa-whatsapp-square"></i></a>
</li>
                    </ul>
                </div>
                <div class="col-md-5">
                    <div class="contact-page-form">
                        <h4>{{ $cmsValues['form_heading'] ?? $cmsDefaults['form_heading']['default'] }}</h4>
                        <form class="form" method="POST" id="form_submit" action="{{ route('enquiry') }}"> @csrf <input type="hidden" name="page_url" value="{{ url()->current() }}">   
                            <div class="mb-3">
                                <label for="exampleInputname" class="form-label">{{ $cmsValues['name_label'] ?? $cmsDefaults['name_label']['default'] }}<span>*</span>
</label>
                                <input type="text" placeholder="{{ $cmsValues['placeholder_name'] ?? $cmsDefaults['placeholder_name']['default'] }}" class="form-control" name="f_name" id="exampleInputname">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputphone" class="form-label">{{ $cmsValues['phone_label'] ?? $cmsDefaults['phone_label']['default'] }}<span>*</span>
</label>
                                <input type="text" placeholder="{{ $cmsValues['placeholder_phoneno'] ?? $cmsDefaults['placeholder_phoneno']['default'] }}" name="std_ph" class="form-control" id="exampleInputphone" pattern="[0-9]{10}" maxlength="10" required  title="Please enter a 10-digit phone number">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">{{ $cmsValues['email_label'] ?? $cmsDefaults['email_label']['default'] }}</label>
                                <input type="email" placeholder="{{ $cmsValues['placeholder_email'] ?? $cmsDefaults['placeholder_email']['default'] }}" name="std_email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputname" class="form-label">{{ $cmsValues['message_label'] ?? $cmsDefaults['message_label']['default'] }}</label>
                                <textarea class="form-control" placeholder="{{ $cmsValues['placeholder_message'] ?? $cmsDefaults['placeholder_message']['default'] }}" id="exampleFormControlTextarea1" rows="3" name="message"></textarea>
                            </div>
							
							<div class="form-check">
							  <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked">
							  <label class="form-check-label" for="flexCheckChecked">
								{{ $cmsValues['consent'] ?? $cmsDefaults['consent']['default'] }}
							  </label>
							</div>
	
                            <button type="submit" class="btn btn-primary">{{ $cmsValues['submit'] ?? $cmsDefaults['submit']['default'] }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>


<style>
.form-check-input{
	width: auto !important;
    height: auto !important;
    padding: 8px !important;
    min-height: 10px !important;
}
</style>
  <?php echo view('site.common.footer', get_defined_vars())->render();?>