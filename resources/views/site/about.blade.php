@php($cmsValues = \App\Support\PageCms::values('about'))
<?php echo view('site.common.header', get_defined_vars())->render();?>

    <section class="innerpage-banner" style="background: url('{{ $cmsValues['f001'] ?? '/images/banner.jpg' }}');background-repeat: no-repeat;background-size: cover;background-position: center;">
        <div class="container">
            <h1>{{ $cmsValues['f002'] ?? 'About Us' }}</h1>
            <ul>
                <li><a href="#">{{ $cmsValues['f003'] ?? 'Home' }}</a>
</li>
                <li>{{ $cmsValues['f004'] ?? 'About' }}</li>
            </ul>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-4 col-lg-7 wow fadeIn" data-wow-duration="1.2s">
                    <img src="{{ $cmsValues['f005'] ?? '/images/about.png' }}" alt="{{ $cmsValues['f044'] ?? '' }}" class="img-fluid">
                </div>
                <div class="col-md-8 col-lg-5 wow fadeIn" data-wow-duration="1.2s">
                    <h2>{{ $cmsValues['f006'] ?? 'At Mentum We Help to Create Possibility & Success!' }}</h2>
                    <p>{{ $cmsValues['f007'] ?? 'Mentum Education has been nurturing students growth for over 18 years. As one of the leading coaching institutes for NEET, IIT JEE (Main + Advanced), KVPY & Olympiads, we have a proven legacy of guiding students towards selection & success through structured learning programs and with experienced mentors walking by our side at every step of the journey.' }}</p>
                </div>
            </div>
        </div>
    </section>
    <section class="courses-section">
        <div class="container">
            <h2 class="section-heading wow fadeIn" data-wow-duration="1.0s">{{ $cmsValues['f008'] ?? 'Courses We Provide' }}</h2>
            <div class="row">
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.5s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-layer-group"></i>
</div>
                        <div class="inner-content">
                            <h4>{{ $cmsValues['f009'] ?? 'IIT JEE' }}</h4>
                            <p>{{ $cmsValues['f010'] ?? 'Engineering aspirants preparing for IITJEE, WBJEE, BITSAT, COMEDK etc.' }}</p>
                            <a href="{{ $cmsValues['f011'] ?? '#' }}" class="knowmore-btn"> {{ $cmsValues['f041'] ?? 'Know More' }} <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.6s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-signal"></i>
</div>
                        <div class="inner-content">
                            <h4>{{ $cmsValues['f012'] ?? 'NEET' }}</h4>
                            <p>{{ $cmsValues['f013'] ?? 'Medical aspirants aiming to get into AIIMS and Govt Medical college.' }}</p>
                            <a href="{{ $cmsValues['f014'] ?? '#' }}" class="knowmore-btn"> {{ $cmsValues['f042'] ?? 'Know More' }} <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-duration="1.8s">
                    <div class="course-details">
                        <div class="icon"><i class="fas fa-users"></i>
</div>
                        <div class="inner-content">
                            <h4>{{ $cmsValues['f015'] ?? 'Foundation' }}</h4>
                            <p>{{ $cmsValues['f016'] ?? 'This course is apt for students aspiring for Engineering & Medical Entrance Exams.' }}</p>
                            <a href="{{ $cmsValues['f017'] ?? '#' }}" class="knowmore-btn"> {{ $cmsValues['f043'] ?? 'Know More' }} <i class="bx bx-right-arrow-alt"></i></a>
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
                                <span id="count1">{{ $cmsValues['f018'] ?? '10' }}</span>+
                            </div>
                            <div>{{ $cmsValues['f019'] ?? 'Years of Legacy' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="py-2 count">
                                <span id="count2">{{ $cmsValues['f020'] ?? '3000' }}</span>+
                            </div>
                            <div>{{ $cmsValues['f021'] ?? 'Successful Students' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div class="py-2 count">
                                <span id="count3">{{ $cmsValues['f022'] ?? '500' }}</span>+
                            </div>
                            <div>{{ $cmsValues['f023'] ?? 'IITians' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="py-5 text-center text-white">
                            <div class="count-icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="py-2 count">
                                <span id="count4">{{ $cmsValues['f024'] ?? '500' }}</span>+
                            </div>
                            <div>{{ $cmsValues['f025'] ?? 'MBBS' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="benefits-section">
        <div class="container">
            <h2 class="text-center wow fadeIn" data-wow-duration="1.0s">{{ $cmsValues['f026'] ?? 'Benefits of being Mentum' }}</h2>
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6">
                    <div class="benefits">
                        <div class="benefits_img">
                            <img src="{{ $cmsValues['f027'] ?? '/images/about/benefit-1.png' }}" alt="{{ $cmsValues['f045'] ?? '' }}">
                            <h4>{{ $cmsValues['f028'] ?? 'Mentum\'s Personalized Approach' }}</h4>
                        </div>

                        <ul>
                            <li><i class="fas fa-star"></i> {{ $cmsValues['f035'] ?? 'We believe in the selection and nurturing of the limitless potential within each student - seeing their inner talents,not just their grades.' }} </li>
                            <li><i class="fas fa-star"></i> {{ $cmsValues['f036'] ?? 'Our ethical values, motivating environment, strong mentorship programs, and innovative technology help each student reach their full potential.' }} </li>
                            <li><i class="fas fa-star"></i> {{ $cmsValues['f037'] ?? 'Our mentors build personal relationships, walking with them through failures and successes.' }} </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6">
                    <div class="benefits">
                        <div class="benefits_img">
                            <img src="{{ $cmsValues['f029'] ?? '/images/about/benefit-2.png' }}" alt="{{ $cmsValues['f046'] ?? '' }}">
                            <h4>{{ $cmsValues['f030'] ?? '360-Degree Mentorship & Real-time Monitoring' }}</h4>
                        </div>
                        <ul>
                            <li><i class="fas fa-star"></i> {{ $cmsValues['f038'] ?? 'We build bonds of trust through open communication between students, parents, and faculties. You can easily approach our Joint Directors, senior faculties, and even our CEO and Directors for any
                                guidance or concerns.' }} </li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6">
                    <div class="benefits">
                        <div class="benefits_img">
                            <img src="{{ $cmsValues['f031'] ?? '/images/about/benefit-3.png' }}" alt="{{ $cmsValues['f047'] ?? '' }}">
                            <h4>{{ $cmsValues['f032'] ?? 'Easy Accessibility to Mentors' }}</h4>
                        </div>
                        <ul>
                            <li><i class="fas fa-star"></i> {{ $cmsValues['f039'] ?? 'We build bonds of trust through open communication between students, parents, and faculties. You can easily approach our Joint Directors, senior faculties, and even our CEO and Directors for any
                                guidance or concerns.' }} </li>

                        </ul>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6">
                    <div class="benefits">
                        <div class="benefits_img">
                            <img src="{{ $cmsValues['f033'] ?? '/images/about/benefit-4.png' }}" alt="{{ $cmsValues['f048'] ?? '' }}">
                            <h4>{{ $cmsValues['f034'] ?? 'Customized Learning Experience' }}</h4>
                        </div>
                        <ul>
                            <li><i class="fas fa-star"></i> {{ $cmsValues['f040'] ?? 'Our AI-powered homework system analyzes each student\'s strengths and areas of improvement to generate personalized practice sheets. This customized approach helps address students diverse needs.' }} </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    



   <?php echo view('site.common.footer', get_defined_vars())->render();?>