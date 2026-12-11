@include('site.common.cms-extra')
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-5 wow fadeIn" data-wow-duration="1.0s">
                    <a href="#"><img src="/images/mentum-logo.png" width="200px" alt=""></a>
                    <p>Mentum Education has been nurturing students growth for over 18 years. As one of the leading coaching institutes for NEET, IIT JEE (Main + Advanced), KVPY & Olympiads, we have a proven legacy of guiding students towards selection & success through structured learning programs and with experienced mentors walking by our side at every step of the journey.</p>
                </div>
                <div class="col-md-3 wow fadeIn" data-wow-duration="1.0s">
                    <h3>Usefull Link</h3>
                    <ul>
                        <li><a href="#" target="_blank">JEE/NEET E-Brochure</a>
</li>
                        <li><a href="/classroom">Foundation E-Brochure</a>
</li>
                        <li><a href="#">MSAT</a>
</li>
                        <li><a href="answer-keys-solutions.php">Answer Key & Solutions</a>
</li>
                        
                        <li><a href="/about">About Us</a>
</li>
                        <li><a href="#">Result</a>
</li>
                        <li><a href="/contact">Contact Us</a>
</li>
                        
                    </ul>
                    
                </div>
                <!-- <div class="col-md-3 wow fadeIn" data-wow-duration="1.0s">
                    <h3>JEE</h3>
                    <ul>
                        <li><a href="#">JEE Class 11th</a>
</li>
                        <li><a href="#">JEE Class 12th</a>
</li>
                        <li><a href="#">JEE Class 12th Pass</a>
</li>
                    </ul>
                    <h3>NEET</h3>
                    <ul>
                        <li><a href="#">NEET Class 11th</a>
</li>
                        <li><a href="#">NEET Class 12th</a>
</li>
                        <li><a href="#">NEET Class 12th Pass</a>
</li>
                    </ul>
                    <h3>Foundation</h3>
                    <ul>
                        <li><a href="#">Study Material(Class 9th to 10th)</a>
</li>
                        <li><a href="#">Foundation Offline</a>
</li>
                    </ul>
                </div> -->
                <div class="col-md-4 wow fadeIn" data-wow-duration="1.0s">
                    <h3>Contact Us</h3>
                    <ul class="footer-contact-details">
                        <li><i class="fas fa-map-marker-alt"></i> Registered Address : 241, 31, Grand Trunk Rd, Liluah, Howrah, West Bengal 711204</li>
                        <li><i class="fas fa-phone-alt"></i> <a href="telto:9163315008">9163315008</a> / <a href="telto:9163213008">9163213008</a>
</li>
                        <li><i class="far fa-envelope"></i> <a href="mailto:mentumneetjee@gmail.com">mentumneetjee@gmail.com</a>
</li>
                    </ul>
                    <h3>FOLLOW US ON</h3>
                    <ul class="social-icon">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a>
</li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a>
</li>
                        <li><a href="#"><i class="fab fa-instagram"></i></a>
</li>
                        <li><a href="#"><i class="fab fa-whatsapp"></i></a>
</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="footer-bottom">
				<div class="row">
					<div class="col-sm-6">
						<p>© <?php echo date('Y'); ?> All right reserved by Mentum Howrah</p>
					</div>
					<div class="col-sm-6">
						<a href="privacy-policy.php" style="color:#666; padding-right:10px;">Privacy Policy</a>
						<a href="terms-conditions.php" style="color:#666;">Terms Conditions</a>
					</div>
				</div>
                
            </div>
        </div>
    </footer>
    <!-- Optional JavaScript; choose one of the two! -->

    <div class="modal fade" id="enquireModal" tabindex="-1" aria-labelledby="enquireModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-body">

                    <div class="contact-page-form ">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
</button>
                        <h4>Enquire Now</h4>
                        <form class="form" method="POST" id="form_submit" action="{{ route('enquiry') }}"> @csrf        
                            <div class="mb-2">
                                <label for="exampleInputname" class="form-label">Name <span>*</span>
</label>
                                <input type="text" placeholder="Name" name="std_name" class="form-control" id="exampleInputname">
                                <input type="hidden" class="form-control" name="mail_from" value="Popup Form">
                                <input type="hidden" class="form-control" name="page_url" value="<?php echo htmlspecialchars(url()->current()); ?>">
                            </div>
							<div class="row">
								<div class="col-md-6 mb-2">
									<label for="exampleInputphone" class="form-label">Phone No.<span>*</span>
</label>
									<input type="text" placeholder="Phone No." name="std_ph" class="form-control" id="exampleInputphone" pattern="[0-9]{10}" maxlength="10" required  title="Please enter a 10-digit phone number">
								</div>
								<div class="col-md-6 mb-2">
									<label for="exampleInputEmail1" class="form-label">Email Address </label>
									<input type="email" placeholder="Email" name="std_email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
								</div>
							</div>
                           <div class="row">
								<div class="col-md-6 mb-2">
									<label for="exampleInputEmail1" class="form-label">Select Class</label>
									<select class="form-select" aria-label="Default select example" name="std_class">
										<option selected>-- Select CLass --</option>
										<option value="7th">7th</option>
										<option value="8th">8th</option>
										<option value="9th">9th</option>
										<option value="10th">10th</option>
										<option value="11th">11th</option>
										<option value="12th">12th</option>
										<option value="13th">13th</option>
									  </select>
								</div>
								<div class="col-md-6 mb-2">
									<label for="exampleInputEmail1" class="form-label">Select Course</label>
									<select class="form-select" aria-label="Default select example" name="std_course">
										<option selected>-- Select Course --</option>
										<option value="Foundation">Foundation</option>
										<option value="IIT JEE">IIT JEE </option>
										<option value="NEET">NEET</option>
									  </select>
								</div>
							</div>
                            <div class="mb-2">
                                <label for="exampleInputname" class="form-label">Message </label>
                                <textarea class="form-control" placeholder="Message" name="message" id="exampleFormControlTextarea1" rows="3"></textarea>
                            </div>


                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <a href="https://api.whatsapp.com/send/?phone=+919163315008&amp;text=Hi+Sir%2C+I+have+a+query.+Please+help+me.&amp;app_absent=0" target="_blank" class="whatsapp-btn"><img src="/images/Whatsapp.png" class="img-fluid"></a>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/wow.min.js') }}"></script>
    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
	 <script src='https://cdnjs.cloudflare.com/ajax/libs/typed.js/1.1.1/typed.min.js'></script>
    <script src="{{ asset('js/slick.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}"></script>
	<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        new WOW().init();

        $(window).scroll(function() {
            if ($(this).scrollTop() > 120) {
                $('header').addClass('fixedheader');
            } else {
                $('header').removeClass('fixedheader');
            }
        });
    </script>
    <script>
        $(function() {
			if (window.location.pathname.includes("careers.php") || window.location.pathname.includes("thank-you.php")) {
				return false;
			}else {
				setTimeout(function() {
					$('#enquireModal').modal('show');
				}, 5000);
			}
         });
    </script>
	<script>
		$(function() {
			$(".text").typed({
				strings: ["VIDEO AND TEXT SOLUTION", "VIDEO AND TEXT SOLUTION"],
				typeSpeed: 70,
				backSpeed: 20,
				backDelay: 1500,
				showCursor: false,
				loop: true
			});
		});
	</script>
	
	
<!--==========================Most Page==========================-->

<script>
if(document.forms.leadForm) document.forms.leadForm.page_url.value = window.location.href;
 
document.getElementById('leadForm')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = 'Please wait...';
 
    const formData = new FormData(this);
 
    try {
        // Step 1: save the lead + create a Razorpay order
        const res = await fetch('most/process-lead.php', { method: 'POST', body: formData });
        const data = await res.json();
 
        if (data.error) {
            alert('Error: ' + data.error);
            btn.disabled = false;
            btn.textContent = 'Proceed to Pay ₹100';
            return;
        }
 
        // Step 2: open Razorpay Checkout
        const options = {
            key: data.key_id,
            amount: data.amount,
            currency: 'INR',
            name: 'MOST — Mentum IIT JEE',
            description: 'Registration Fee',
            order_id: data.order_id,
            prefill: {
                name: data.name,
                email: data.email,
                contact: data.phone
            },
            handler: function (response) {
                // Payment succeeded -> go upload the screenshot
                const params = new URLSearchParams({
                    lead_id: data.lead_id,
                    order_id: response.razorpay_order_id,
                    payment_id: response.razorpay_payment_id
                });
                window.location.href = 'most/upload.php?' + params.toString();
            },
            modal: {
                ondismiss: async function () {
                    // User closed the popup without paying -> send details-only mail
                    await fetch('most/cancel-mail.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'lead_id=' + encodeURIComponent(data.lead_id)
                    });
                    window.location.href = 'thank-you.php?payment=cancelled';
                }
            },
            theme: { color: '#3399cc' }
        };
 
        const rzp = new Razorpay(options);
        rzp.open();
 
    } catch (err) {
        console.error('Checkout error:', err);
        alert('Something went wrong: ' + err.message);
        btn.disabled = false;
        btn.textContent = 'Proceed to Pay ₹100';
    }
});
</script>

<script>
function changeCourse(button, title, description, image, points) {

    document.querySelectorAll('.feature-tab').forEach(function(tab) {
        tab.classList.remove('active');
    });

    button.classList.add('active');

    document.getElementById('courseTitle').innerText = title;

    document.getElementById('courseDescription').innerText = description;

    document.getElementById('courseImage').style.backgroundImage =
        "url('" + image + "')";

    document.getElementById('coursePoints').innerHTML =
        points.map(function(point) {
            return '<span><i class="bi bi-check-circle-fill"></i> ' +
                   point + '</span>';
        }).join('');
}

$('.whyMentum-slider').owlCarousel({
    loop: false,
    margin: 20,
    nav: true,
    dots: true,
    autoplay: false,
    smartSpeed: 700,
    responsive: {
        0: {
            items: 1
        },
        576: {
            items: 2
        },
        992: {
            items: 3
        },
        1200: {
            items: 3
        }
    }
});


</script>
    
</body>

</html>