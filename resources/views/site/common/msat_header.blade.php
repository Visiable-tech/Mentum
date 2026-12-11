<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? "Mentum Education | Howrah") ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? "Mentum Education in Howrah") ?>">
    
    
	<meta name='robots' content='index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' />
	<meta name="googlebot" content="index, follow">
    <!-- Bootstrap CSS -->
    <link rel="icon" href="{{ asset('images/favicon.png') }}?v=9" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cal+Sans&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css') }}/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('css') }}/animate.min.css">
    <link href="{{ asset('css') }}/slick.css" rel="stylesheet">
    <link href="{{ asset('css') }}/slick.theme.css" rel="stylesheet">
    <link href="{{ asset('css') }}/howrah-centre.css?v=0.0.1" rel="stylesheet">
    <link href="{{ asset('css') }}/style.css" rel="stylesheet">

<?php if (!empty($isMsat)): ?><link rel="stylesheet" href="{{ asset('css') }}/msat.css"><?php endif; ?>
<meta property="og:title" content="{{ $pageTitle ?? 'Mentum Howrah' }}">
<meta property="og:description" content="{{ $pageDescription ?? 'Mentum Education' }}">
<link rel="canonical" href="{{ url()->current() }}"></head>

<body>@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <header>
        <nav>
            <div class="navbar">
                <i class='bx bx-menu'></i>
                <div class="logo">
                    <a href="/"><img src="/images/mentum-logo.png" width="200px"></a>
                </div>
                <div class="nav-links">
                    <div class="sidebar-logo">
                        <span class="logo-name"><a href="#"><img src="/images/mentum-logo.png" width="200px"></a></span>
                        <i class='bx bx-x'></i>
                    </div>
                    <ul class="links">
                        <li><a href="/">Home</a>
</li>
                        <li><a href="/about">About</a>
</li>
                        <li>
                            <a href="#" class="htmlcss-arrow">Classroom <i class='bx bxs-chevron-down arrow'></i></a>

                            <ul class="htmlCss-sub-menu sub-menu">
								<li><a href="/classroom">Board Exam (XI &amp; XII)</a>
</li>
                                <li><a href="/classroom">JEE Exam (XI &amp; XII)</a>
</li>
                                <li><a href="/classroom">NEET Exam (XI &amp; XII)</a>
</li>
								<li class="more">
                                    <span class="more-arrow3"><a href="#" >Foundation <i class='bx bxs-chevron-right arrow'></i></a> </span>
                                    <ul class="more-sub-menu3 sub-menu">
                                        <li><a href="/classroom">CBSE</a>
</li>
                                        <li><a href="/classroom">ICSE</a>
</li>
                                    </ul>
                                </li>
                                <!--<li class="more">
                                    <span class="more-arrow"><a href="#" > JEE <i class='bx bxs-chevron-right arrow   '></i></a> </span>
                                    <ul class="more-sub-menu sub-menu">
                                        <li><a href="/classroom/jee-11">Class 11th</a>
</li>
                                        <li><a href="/classroom/jee-12">Class 12th</a>
</li>
                                        <li><a href="/classroom">Class 12th Pass</a>
</li>
                                    </ul>
                                </li>
                                <li class="more">
                                    <span class="more-arrow2"><a href="#" >NEET <i class='bx bxs-chevron-right arrow '></i></a> </span>
                                    <ul class="more-sub-menu2 sub-menu">
                                        <li><a href="/classroom/neet-11">Class 11th</a>
</li>
                                        <li><a href="/classroom">Class 12th</a>
</li>
                                        <li><a href="/classroom">Class 12th Pass</a>
</li>
                                    </ul>
                                </li>
                                <li class="more">
                                    <span class="more-arrow3"><a href="#" >Foundation <i class='bx bxs-chevron-right arrow'></i></a> </span>
                                    <ul class="more-sub-menu3 sub-menu">
                                        <li><a href="/classroom">CBSE</a>
</li>
                                        <li><a href="/classroom">ICSE</a>
</li>
                                    </ul>
                                </li>-->
                            </ul>
                        </li>
                        
                        <li>
                            <a href="#" class="js-arrow">Scholarship <i class='bx bxs-chevron-down arrow'></i></a>
                            <ul class="js-sub-menu sub-menu">
                                <li><a href="/msat">Mentum Scholarship cum Admission Test (MSAT)</a>
</li>
								<li><a href="/know-scholarship">Know Your Scholarship</a>
</li>
                                <li><a href="#">Subject Selector</a>
</li>
                            </ul>
                        </li>
                        <li><a href="#">Results</a>
</li>
                        <li><a href="/contact">Contact Us</a>
</li>
                    </ul>
                </div>
                <div class="contact-btn">
                    <a href="/contact" class="btn contact-btns" style="background:#ff6c00;color:#fff">Contact Now</a>
					<a href="/contact" class="btn contact-btns-mobi"><i class="fas fa-phone"></i></a>
                </div>
            </div>
        </nav>
    </header>@foreach(\Illuminate\Support\Facades\DB::table('cms_entries')->where('kind','menus')->where('active',true)->get() as $menu) @php($mc=json_decode($menu->content,true)) @if(($mc['target']??'')==='header' && !empty($mc['url']))<a class="btn btn-sm btn-outline-secondary m-1" href="{{ $mc['url'] }}">{{ $menu->title }}</a>@endif @endforeach
	
	