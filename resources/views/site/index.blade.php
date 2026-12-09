<?php echo view('site.common.header', get_defined_vars())->render();

$date = new DateTime();
$date->modify('+7 days');
$new_date = $date->format('d M Y');
?>

    <section class="hero-banner">
        <div class="container">
           
            <div class="hero-slider owl-carousel owl-theme">
                <div class="item">
                    <a href="#" ><img src="/images/banner4.png" alt=""></a>
                </div>
				<div class="item">
                    <a href="#" ><img src="/images/banner3.png" alt=""></a>
                </div>
				<div class="item">
                    <a href="#" target="_blank" ><img src="/images/banner2.png" alt=""></a>
                </div>
				<div class="item">
                    <a href="#" target="_blank" ><img src="/images/banner1.png" alt=""></a>
                </div>
				
            </div>
        </div>
    </section>

    <section class="courses-section">
        <div class="container">
            <h2 class="section-heading wow fadeIn" data-wow-duration="1.0s">Courses We Provide</h2>
            <div class="row">
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.5s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-layer-group"></i>
</div>
                        <div class="inner-content">
                            <h4>IIT JEE</h4>
                            <p>Engineering aspirants preparing for IITJEE, WBJEE, BITSAT, COMEDK etc.</p>
                            <a href="#" class="knowmore-btn">Know More <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.6s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-signal"></i>
</div>
                        <div class="inner-content">
                            <h4>NEET</h4>
                            <p>Medical aspirants aiming to get into AIIMS and Govt Medical college.</p>
                            <a href="#" class="knowmore-btn">Know More <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.8s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-users"></i>
</div>
                        <div class="inner-content">
                            <h4>Foundation</h4>
                            <p>This course is apt for students aspiring for Engineering & Medical Entrance Exams.</p>
                            <a href="#" class="knowmore-btn">Know More <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="counters">
                <div class="row g-0">
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="far fa-calendar-alt"></i>
                            </div>
                            <div class="py-2 count">
                                <span>15</span>+ Years
                            </div>
                            <div>
                                Combined Faculty Teaching Experience
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="py-2 count">
                                <span>Small Batches</span>+
                            </div>
                            <div>
                                Focused 1-on-1 Doubt Resolution
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div class="py-2 count">
                                <span>Weekly Tests</span>+
                            </div>
                            <div>
                                NTA-Pattern Mock Exams & Analysis
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="py-2 count">
                                <span>Up to 90%</span>+
                            </div>
                            <div>
                                Merit Scholarship via MSAT
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-4 col-lg-7 wow fadeIn" data-wow-duration="1.2s">
                    <img src="/images/about.png" alt="" class="img-fluid">
                </div>
                <div class="col-md-8 col-lg-5 wow fadeIn" data-wow-duration="1.2s">
                    <h2>At Mentum, We Turn Potential into Consistent Performance</h2>
                    <p>Mentum Education is a dedicated academic coaching institute in Howrah built to mentor students preparing for <strong>NEET-UG, IIT JEE (Main + Advanced)</strong>, School <strong>Boards (CBSE & ICSE)</strong>, and national <strong>Olympiads (NSEJS & IOQM)</strong>. Rather than overcrowded classrooms where students get lost, we focus on personal academic tracking, conceptfirst teaching, and disciplined daily practice. From early Foundation learners in Classes 6–10 to serious Class 11, 12, and Repeater aspirants, our faculty walks beside every student at every step of their preparation.</p>
                    <a href="/about.php" class="btn btn-enquire">About Us</a>
                </div>
            </div>
        </div>
    </section>

    <section class="why-Mentum-section">
		<div class="container">

			<h2 class="section-heading wow fadeIn" data-wow-duration="1.2s">
				Why Mentum Stands Out?
			</h2>

			<div class="whyMentum-slider owl-carousel owl-theme">

				<!-- 1. Focused Classroom Mentorship -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="/images/unique-1.png" 
							 alt="Focused Classroom Mentorship">

						<h4>Focused Classroom Mentorship</h4>

						<p>
							Limited batch sizes ensure every student receives 
							individual attention and direct doubt-clearing 
							support from senior faculty.
						</p>
					</div>
				</div>

				<!-- 2. Weekly Parent Progress Updates -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="/images/unique-2.png" 
							 alt="Weekly Parent Progress Updates">

						<h4>Weekly Parent Progress Updates</h4>

						<p>
							Transparent communication with parents through 
							regular attendance alerts, test scorecards, 
							and one-on-one PTM reviews.
						</p>
					</div>
				</div>

				<!-- 3. Exam-Pattern Test Series & DPPs -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="/images/unique-3.png" 
							 alt="Exam-Pattern Test Series and DPPs">

						<h4>Exam-Pattern Test Series &amp; DPPs</h4>

						<p>
							Daily Practice Problems (DPPs) and full-length 
							CBT/OMR mock tests designed strictly on the 
							latest NTA and Board patterns.
						</p>
					</div>
				</div>

				<!-- 4. Hybrid Learning Support -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="/images/unique-4.png" 
							 alt="Hybrid Learning Support">

						<h4>Hybrid Learning Support</h4>

						<p>
							Complete offline classroom discipline backed 
							by recorded lecture access and digital revision 
							notes so no topic is ever missed.
						</p>
					</div>
				</div>

				<!-- 5. Performance-Driven Analytics -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="/images/unique-5.png" 
							 alt="Performance-Driven Analytics">

						<h4>Performance-Driven Analytics</h4>

						<p>
							Detailed post-test error analysis that pinpoints 
							weak chapters early and helps students improve 
							accuracy and speed.
						</p>
					</div>
				</div>

				<!-- 6. Rationalised NCERT Material -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="/images/unique-6.png" 
							 alt="Rationalised NCERT Material">

						<h4>Rationalised NCERT Material</h4>

						<p>
							Crisp, well-researched study modules and question 
							banks tailored strictly to current NCERT and 
							competitive exam syllabi.
						</p>
					</div>
				</div>

			</div>
		</div>
	</section>

    <section class="batch-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row justify-content-center">
                        <div class="col-md-6 col-lg-5 wow fadeIn" data-wow-duration="1.0s">
                            <ul class="nav nav-pills mb-3 align-items-center" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-jee-tab" data-bs-toggle="pill" data-bs-target="#pills-jee" type="button" role="tab" aria-controls="pills-jee" aria-selected="true">JEE</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-neet-tab" data-bs-toggle="pill" data-bs-target="#pills-neet" type="button" role="tab" aria-controls="pills-neet" aria-selected="false">NEET</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-foundation-tab" data-bs-toggle="pill" data-bs-target="#pills-foundation" type="button" role="tab" aria-controls="pills-foundation" aria-selected="false">Foundation</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-jee" role="tabpanel" aria-labelledby="pills-jee-tab">
                            <div class="jee-row row justify-content-center pt-5">
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_1">
                                        <div class="batch_head">
                                            <h4 class="batch_title">JEE Nurture</h4>
                                            <p class="batch_txt">Batch</p>
                                            <p class="for_class">For Class 11th </p>
                                        </div>
                                        <div class="batch_footer">
                                            <!--<h4 class="batch_footer_title">Batch Date</h4>-->
											
                                            <p class="batch_footer_txt">Admission Open</p>
                                            <p class="targeting">Session - 2027-29</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_2">
                                        <div class="batch_head">
                                            <h4 class="batch_title">JEE Enthuse</h4>
                                            <p class="batch_txt">Batch</p>
                                            <p class="for_class">For Class 12th </p>
                                        </div>
                                        <div class="batch_footer">
                                            <h4 class="batch_footer_title">Batch Date</h4>
                                            <p class="batch_footer_txt">5 April 2027</p>
                                            <p class="targeting">Target Year - 2028</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_3">
                                        <div class="batch_head">
                                            <h4 class="batch_title">JEE Dropper</h4>
                                            <p class="batch_txt">Batch</p>
                                            <p class="for_class">For Class 12th Pass </p>
                                        </div>
                                        <div class="batch_footer">
                                            <!--<h4 class="batch_footer_title">Batch Date</h4>-->
                                            <p class="batch_footer_txt">Admission Open</p>
                                            <p class="targeting">Target Year - 2028</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-neet" role="tabpanel" aria-labelledby="pills-neet-tab">
                            <div class="neet-row row justify-content-center pt-5">
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_found_1">
                                        <div class="batch_head">
                                            <h4 class="batch_title">NEET Nurture</h4>
                                            <p class="batch_txt">Batch</p>
                                            <p class="for_class">For Class 11th </p>
                                        </div>
                                        <div class="batch_footer">
                                            <h4 class="batch_footer_title">
</h4>
                                            <p class="batch_footer_txt">Admission Open</p>
                                            <p class="targeting">Target Year - 2027</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_neet_2">
                                        <div class="batch_head">
                                            <h4 class="batch_title">NEET Early </h4>
                                            <p class="batch_txt">Batch</p>
                                            <p class="for_class">For Class 12th </p>
                                        </div>
                                        <div class="batch_footer">
                                            <h4 class="batch_footer_title">Batch Date</h4>
                                            <p class="batch_footer_txt"><?php echo $new_date; ?></p>
                                            <p class="targeting">Target Year - 2027</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_neet_3">
                                        <div class="batch_head">
                                            <h4 class="batch_title">NEET Achiever</h4>
                                            <p class="batch_txt">Batch</p>
                                            <p class="for_class">For Class 12th Pass </p>
                                        </div>
                                        <div class="batch_footer">
                                            <h4 class="batch_footer_title">
</h4>
                                            <p class="batch_footer_txt">Admission Open</p>
                                            <p class="targeting">Target Year - 2026</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-foundation" role="tabpanel" aria-labelledby="pills-foundation-tab">
                            <div class="foundation-row row justify-content-center pt-5">
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_found_2">
                                        <div class="batch_head">
                                            <h4 class="batch_title">Foundation</h4>
                                            <p class="batch_txt">Batch</p> 
                                            <p class="for_class">For Class 7th to 8th </p>
                                        </div>
                                        <div class="batch_footer">
                                            <h4 class="batch_footer_title">
</h4>
                                            <p class="batch_footer_txt">Admission Open</p>
                                            <p class="targeting">Target Year - 2027</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-4 wow fadeInUp" data-wow-duration="1.0s">
                                    <div class="batch batch_neet_1">
                                        <div class="batch_head">
                                            <h4 class="batch_title">Foundation</h4>
                                            <p class="batch_txt">Batch</p>
                                            <p class="for_class">For Class 9th &amp; 10th </p>
                                        </div>
                                        <div class="batch_footer">
                                            <h4 class="batch_footer_title">
</h4>
                                            <p class="batch_footer_txt">Admission Open</p>
                                            <p class="targeting">Target Year - 2027</p>
                                            <a href="#" target="_blank" class="btn_explore">Explore More</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="student-review-section">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-6 col-lg-4 order-md-last wow fadeIn" data-wow-duration="1.0s">
                    <div class="inner-content">
                        <h3>Reviews from Our Beloved Students!</h3>
                        <p>We have a never ending relationship with our students, they keep coming back to us even during their college and beyond.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-5 wow fadeInUp" data-wow-duration="1.0s">
                    <div class="review-slider owl-carousel">

						<!-- Student Review 1 -->
						<div class="item">
							<div class="review-details">
								<div class="review-student">
									<img src="/images/student-icon.png" alt="Student">
									<div>
										<h4>Arjun Mukherjee</h4>
										<h5>JEE ADVANCED 2026 (AIR 156)</h5>
										<h6>Howrah, West Bengal</h6>
									</div>
								</div>
								<div class="d-flex">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p>
									"My journey with Mentum Education has been an incredible 
									learning experience. The structured classroom sessions, 
									comprehensive study materials and regular mock tests helped 
									me strengthen my concepts. The detailed performance analysis 
									allowed me to identify my weaknesses and improve consistently. 
									Mentum gave me the confidence and guidance I needed to achieve 
									my goal in JEE Advanced."
								</p>
							</div>
						</div>

						<!-- Student Review 2 -->
						<div class="item">
							<div class="review-details">
								<div class="review-student">
									<img src="/images/student-icon.png" alt="Student">
									<div>
										<h4>Ananya Chatterjee</h4>
										<h5>NEET UG 2026 (AIR 84)</h5>
										<h6>Kolkata, West Bengal</h6>
									</div>
								</div>
								<div class="d-flex">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p>
									"Becoming a doctor has always been my dream, and Mentum 
									Education helped me move closer to that dream. The supportive 
									faculty, concept-based teaching and regular doubt-clearing 
									sessions made difficult topics easier to understand. The 
									systematic test series improved my accuracy and time 
									management. I am extremely grateful to the entire Mentum 
									team for their continuous guidance and encouragement."
								</p>
							</div>
						</div>

						<!-- Student Review 3 -->
						<div class="item">
							<div class="review-details">
								<div class="review-student">
									<img src="/images/student-icon.png" alt="Student">
									<div>
										<h4>Rohan Banerjee</h4>
										<h5>JEE MAIN 2026 (99.87 Percentile)</h5>
										<h6>Hooghly, West Bengal</h6>
									</div>
								</div>
								<div class="d-flex">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p>
									"Mentum Education completely transformed my approach towards 
									competitive examination preparation. The well-planned 
									curriculum, regular practice sessions and personalised 
									academic support helped me build a strong foundation in 
									Physics, Chemistry and Mathematics. The mock examinations 
									prepared me to handle exam pressure effectively. Mentum 
									played an important role in improving my performance and 
									achieving my target percentile."
								</p>
							</div>
						</div>

						<!-- Student Review 4 -->
						<div class="item">
							<div class="review-details">
								<div class="review-student">
									<img src="/images/student-icon.png" alt="Student">
									<div>
										<h4>Priyanshi Gupta</h4>
										<h5>NEET UG 2026 (AIR 192)</h5>
										<h6>Durgapur, West Bengal</h6>
									</div>
								</div>
								<div class="d-flex">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p>
									"Preparing for NEET requires dedication, consistency and 
									the right guidance. At Mentum Education, I received all 
									three. The interactive classes helped me understand complex 
									concepts, while the regular assessments kept me focused 
									on my goals. The learning environment was motivating and 
									the academic team was always available to resolve my doubts. 
									I sincerely thank Mentum for supporting me throughout my 
									preparation journey."
								</p>
							</div>
						</div>

						<!-- Student Review 5 -->
						<div class="item">
							<div class="review-details">
								<div class="review-student">
									<img src="/images/student-icon.png" alt="Student">
									<div>
										<h4>Aditya Singh</h4>
										<h5>JEE ADVANCED 2026 (AIR 237)</h5>
										<h6>Asansol, West Bengal</h6>
									</div>
								</div>
								<div class="d-flex">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p>
									"Joining Mentum Education was an important step in my 
									academic journey. The focus on conceptual clarity, 
									problem-solving techniques and examination strategies 
									helped me prepare more effectively for JEE Advanced. 
									Regular tests and individual performance feedback encouraged 
									me to improve with every attempt. The positive learning 
									environment at Mentum kept me motivated and confident 
									throughout my preparation."
								</p>
							</div>
						</div>

					</div>
                </div>

            </div>
        </div>
    </section>
	

    


<?php echo view('site.common.footer', get_defined_vars())->render();?>