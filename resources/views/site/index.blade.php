@php($cmsValues = \App\Support\PageCms::values('index'))
<?php echo view('site.common.header', get_defined_vars())->render();

$date = new DateTime();
$date->modify('+7 days');
$new_date = $date->format('d M Y');
?>

    <section class="hero-banner">
        <div class="container">
           
            <div class="hero-slider owl-carousel owl-theme">
                <div class="item">
                    <a href="{{ $cmsValues['f001'] ?? '#' }}" ><img src="{{ $cmsValues['f002'] ?? '/images/banner4.png' }}" alt="{{ $cmsValues['f097'] ?? '' }}"></a>
                </div>
				<div class="item">
                    <a href="{{ $cmsValues['f003'] ?? '#' }}" ><img src="{{ $cmsValues['f004'] ?? '/images/banner3.png' }}" alt="{{ $cmsValues['f098'] ?? '' }}"></a>
                </div>
				<div class="item">
                    <a href="{{ $cmsValues['f005'] ?? '#' }}" target="_blank" ><img src="{{ $cmsValues['f006'] ?? '/images/banner2.png' }}" alt="{{ $cmsValues['f099'] ?? '' }}"></a>
                </div>
				<div class="item">
                    <a href="{{ $cmsValues['f007'] ?? '#' }}" target="_blank" ><img src="{{ $cmsValues['f008'] ?? '/images/banner1.png' }}" alt="{{ $cmsValues['f100'] ?? '' }}"></a>
                </div>
				
            </div>
        </div>
    </section>

    <section class="courses-section">
        <div class="container">
            <h2 class="section-heading wow fadeIn" data-wow-duration="1.0s">{{ $cmsValues['f009'] ?? 'Courses We Provide' }}</h2>
            <div class="row">
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.5s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-layer-group"></i>
</div>
                        <div class="inner-content">
                            <h4>{{ $cmsValues['f010'] ?? 'IIT JEE' }}</h4>
                            <p>{{ $cmsValues['f011'] ?? 'Engineering aspirants preparing for IITJEE, WBJEE, BITSAT, COMEDK etc.' }}</p>
                            <a href="{{ $cmsValues['f012'] ?? '#' }}" class="knowmore-btn"> {{ $cmsValues['f094'] ?? 'Know More' }} <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.6s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-signal"></i>
</div>
                        <div class="inner-content">
                            <h4>{{ $cmsValues['f013'] ?? 'NEET' }}</h4>
                            <p>{{ $cmsValues['f014'] ?? 'Medical aspirants aiming to get into AIIMS and Govt Medical college.' }}</p>
                            <a href="{{ $cmsValues['f015'] ?? '#' }}" class="knowmore-btn"> {{ $cmsValues['f095'] ?? 'Know More' }} <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.8s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-users"></i>
</div>
                        <div class="inner-content">
                            <h4>{{ $cmsValues['f016'] ?? 'Foundation' }}</h4>
                            <p>{{ $cmsValues['f017'] ?? 'This course is apt for students aspiring for Engineering & Medical Entrance Exams.' }}</p>
                            <a href="{{ $cmsValues['f018'] ?? '#' }}" class="knowmore-btn"> {{ $cmsValues['f096'] ?? 'Know More' }} <i class="bx bx-right-arrow-alt"></i></a>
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
                                <span>{{ $cmsValues['f019'] ?? '15' }}</span>+ Years
                            </div>
                            <div>{{ $cmsValues['f020'] ?? 'Combined Faculty Teaching Experience' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="py-2 count">
                                <span>{{ $cmsValues['f021'] ?? 'Small Batches' }}</span>+
                            </div>
                            <div>{{ $cmsValues['f022'] ?? 'Focused 1-on-1 Doubt Resolution' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div class="py-2 count">
                                <span>{{ $cmsValues['f023'] ?? 'Weekly Tests' }}</span>+
                            </div>
                            <div>{{ $cmsValues['f024'] ?? 'NTA-Pattern Mock Exams & Analysis' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="py-2 count">
                                <span>{{ $cmsValues['f025'] ?? 'Up to 90%' }}</span>+
                            </div>
                            <div>{{ $cmsValues['f026'] ?? 'Merit Scholarship via MSAT' }}</div>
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
                    <img src="{{ $cmsValues['f027'] ?? '/images/about.png' }}" alt="{{ $cmsValues['f101'] ?? '' }}" class="img-fluid">
                </div>
                <div class="col-md-8 col-lg-5 wow fadeIn" data-wow-duration="1.2s">
                    <h2>{{ $cmsValues['f028'] ?? 'At Mentum, We Turn Potential into Consistent Performance' }}</h2>
                    <p>{{ $cmsValues['f029'] ?? 'Mentum Education is a dedicated academic coaching institute in Howrah built to mentor students preparing for' }}<strong>{{ $cmsValues['f030'] ?? 'NEET-UG, IIT JEE (Main + Advanced)' }}</strong>{{ $cmsValues['f031'] ?? ', School' }}<strong>{{ $cmsValues['f032'] ?? 'Boards (CBSE & ICSE)' }}</strong>{{ $cmsValues['f033'] ?? ', and national' }}<strong>{{ $cmsValues['f034'] ?? 'Olympiads (NSEJS & IOQM)' }}</strong>{{ $cmsValues['f035'] ?? '. Rather than overcrowded classrooms where students get lost, we focus on personal academic tracking, conceptfirst teaching, and disciplined daily practice. From early Foundation learners in Classes 6–10 to serious Class 11, 12, and Repeater aspirants, our faculty walks beside every student at every step of their preparation.' }}</p>
                    <a href="/about.php" class="btn btn-enquire">{{ $cmsValues['f036'] ?? 'About Us' }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="why-Mentum-section">
		<div class="container">

			<h2 class="section-heading wow fadeIn" data-wow-duration="1.2s">{{ $cmsValues['f037'] ?? 'Why Mentum Stands Out?' }}</h2>

			<div class="whyMentum-slider owl-carousel owl-theme">

				<!-- 1. Focused Classroom Mentorship -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="{{ $cmsValues['f038'] ?? '/images/unique-1.png' }}" 
							 alt="{{ $cmsValues['f039'] ?? 'Focused Classroom Mentorship' }}">

						<h4>{{ $cmsValues['f040'] ?? 'Focused Classroom Mentorship' }}</h4>

						<p>{{ $cmsValues['f041'] ?? 'Limited batch sizes ensure every student receives 
							individual attention and direct doubt-clearing 
							support from senior faculty.' }}</p>
					</div>
				</div>

				<!-- 2. Weekly Parent Progress Updates -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="{{ $cmsValues['f042'] ?? '/images/unique-2.png' }}" 
							 alt="{{ $cmsValues['f043'] ?? 'Weekly Parent Progress Updates' }}">

						<h4>{{ $cmsValues['f044'] ?? 'Weekly Parent Progress Updates' }}</h4>

						<p>{{ $cmsValues['f045'] ?? 'Transparent communication with parents through 
							regular attendance alerts, test scorecards, 
							and one-on-one PTM reviews.' }}</p>
					</div>
				</div>

				<!-- 3. Exam-Pattern Test Series & DPPs -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="{{ $cmsValues['f046'] ?? '/images/unique-3.png' }}" 
							 alt="{{ $cmsValues['f047'] ?? 'Exam-Pattern Test Series and DPPs' }}">

						<h4>{{ $cmsValues['f048'] ?? 'Exam-Pattern Test Series & DPPs' }}</h4>

						<p>{{ $cmsValues['f049'] ?? 'Daily Practice Problems (DPPs) and full-length 
							CBT/OMR mock tests designed strictly on the 
							latest NTA and Board patterns.' }}</p>
					</div>
				</div>

				<!-- 4. Hybrid Learning Support -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="{{ $cmsValues['f050'] ?? '/images/unique-4.png' }}" 
							 alt="{{ $cmsValues['f051'] ?? 'Hybrid Learning Support' }}">

						<h4>{{ $cmsValues['f052'] ?? 'Hybrid Learning Support' }}</h4>

						<p>{{ $cmsValues['f053'] ?? 'Complete offline classroom discipline backed 
							by recorded lecture access and digital revision 
							notes so no topic is ever missed.' }}</p>
					</div>
				</div>

				<!-- 5. Performance-Driven Analytics -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="{{ $cmsValues['f054'] ?? '/images/unique-5.png' }}" 
							 alt="{{ $cmsValues['f055'] ?? 'Performance-Driven Analytics' }}">

						<h4>{{ $cmsValues['f056'] ?? 'Performance-Driven Analytics' }}</h4>

						<p>{{ $cmsValues['f057'] ?? 'Detailed post-test error analysis that pinpoints 
							weak chapters early and helps students improve 
							accuracy and speed.' }}</p>
					</div>
				</div>

				<!-- 6. Rationalised NCERT Material -->
				<div class="item">
					<div class="why-Mentum-inner">
						<img src="{{ $cmsValues['f058'] ?? '/images/unique-6.png' }}" 
							 alt="{{ $cmsValues['f059'] ?? 'Rationalised NCERT Material' }}">

						<h4>{{ $cmsValues['f060'] ?? 'Rationalised NCERT Material' }}</h4>

						<p>{{ $cmsValues['f061'] ?? 'Crisp, well-researched study modules and question 
							banks tailored strictly to current NCERT and 
							competitive exam syllabi.' }}</p>
					</div>
				</div>

			</div>
		</div>
	</section>

    <link rel="stylesheet" href="{{ asset('css/howrah-centre.css') }}">
<div class="hc mentum-home-classroom" style="padding-bottom:0"><div class="container">
@include('site.common.classroom-courses')
</div></div>

    @php($verifiedReviews=array_filter(\App\Support\WebsiteGlobal::settings()['testimonials'],fn($r)=>!empty($r['published'])))
@if(count($verifiedReviews))
<section class="student-review-section">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-6 col-lg-4 order-md-last wow fadeIn" data-wow-duration="1.0s">
                    <div class="inner-content">
                        <h3>{{ $cmsValues['f062'] ?? 'Reviews from Our Beloved Students!' }}</h3>
                        <p>{{ $cmsValues['f063'] ?? 'We have a never ending relationship with our students, they keep coming back to us even during their college and beyond.' }}</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-5 wow fadeInUp" data-wow-duration="1.0s">
                    <div class="review-slider owl-carousel">
@foreach($verifiedReviews as $review)
<div class="item"><div class="review-details"><div class="review-student"><img src="{{ $review['photo'] ?: '/images/student-icon.png' }}" alt="{{ $review['name'] }}"><div><h4>{{ $review['name'] }}</h4><h5>{{ $review['course']??'' }}</h5><h6>{{ $review['location']??'' }}</h6></div></div><div class="d-flex" aria-label="{{ $review['rating'] }} out of 5 stars">@for($i=0;$i<$review['rating'];$i++)<i class="fas fa-star"></i>@endfor</div><p>{{ $review['review'] }}</p></div></div>
@endforeach
</div>
                </div>

            </div>
        </div>
    </section>
@endif
	

    


@include('site.blog.home')

<?php echo view('site.common.footer', get_defined_vars())->render();?>