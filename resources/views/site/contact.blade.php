<?php echo view('site.common.header', get_defined_vars())->render();?>

    <section class="innerpage-banner" style="background: url('images/banner.jpg');background-repeat: no-repeat;background-size: cover;background-position: center;">
        <div class="container">
            <h1>Contact Us</h1>
            <ul>
                <li><a href="#">Home</a>
</li>
                <li>Contact</li>
            </ul>
        </div>
    </section>

    <section class="contact-details">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <h3>Contact Us</h3>
                    <ul class="contact-details-list">
                        <li><i class="fas fa-map-marker-alt"></i> Registered Address : 241, 31, Grand Trunk Rd, Liluah, Howrah, West Bengal 711204</li>
                        <li><i class="fas fa-phone-alt"></i> <a href="telto:9163315008">9163315008</a>/ <a href="telto:9163213008">9163213008</a>
</li>
                        <li><i class="far fa-envelope"></i> <a href="mailto:studycenter_howrah@motion.ac.in">studycenter_howrah@motion.ac.in</a>
</li>
                    </ul>
                    <h3>Follow Us On</h3>
                    <ul class="social-icon">
                        <li><a href="#"><i class="fab fa-facebook-square"></i></a>
</li>
                        <li><a href="#"><i class="fab fa-linkedin"></i></a>
</li>
                        <li><a href="#"><i class="fab fa-instagram-square"></i></a>
</li>
                        <li><a href="#"><i class="fab fa-whatsapp-square"></i></a>
</li>
                    </ul>
                </div>
                <div class="col-md-5">
                    <div class="contact-page-form">
                        <h4>Get In Touch</h4>
                        <form class="form" method="POST" id="form_submit" action="{{ route('enquiry') }}"> @csrf   
                            <div class="mb-3">
                                <label for="exampleInputname" class="form-label">Name <span>*</span>
</label>
                                <input type="text" placeholder="Name" class="form-control" name="f_name" id="exampleInputname">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputphone" class="form-label">Phone No.<span>*</span>
</label>
                                <input type="text" placeholder="Phone No." name="std_ph" class="form-control" id="exampleInputphone" pattern="[0-9]{10}" maxlength="10" required  title="Please enter a 10-digit phone number">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Email Address </label>
                                <input type="email" placeholder="Email" name="std_email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputname" class="form-label">Message </label>
                                <textarea class="form-control" placeholder="Message" id="exampleFormControlTextarea1" rows="3" name="message"></textarea>
                            </div>
							
							<div class="form-check">
							  <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked">
							  <label class="form-check-label" for="flexCheckChecked">
								I agree to be contacted by Mentum Howrah Ads via WhatsApp, SMS, RCS SMS,  Email or Call regarding my enquiry and related services. I also agree to the terms &amp; conditions and privacy policy as mentioned above the form.
							  </label>
							</div>
	
                            <button type="submit" class="btn btn-primary">Submit</button>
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