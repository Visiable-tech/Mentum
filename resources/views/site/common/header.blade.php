<!doctype html>
<html lang="en">

<head>
@php
    $globalSite = \App\Support\WebsiteGlobal::settings();
@endphp
@php
$cmsSeo = \App\Support\PageCms::seo();
$pageTitle = ($cmsSeo['title'] ?? '') ?: ($pageTitle ?? null);
$pageDescription = ($cmsSeo['description'] ?? '') ?: ($pageDescription ?? null);
$pageCanonical = ($cmsSeo['canonical'] ?? '') ?: ($pageCanonical ?? url()->current());
if(isset($cmsSeo['index'])) $pageRobots = $cmsSeo['index'].', '.($cmsSeo['follow']??'follow');
@endphp
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? "Best IIT JEE , NEET& JEE Coaching Institute| Mentum Howrah", ENT_QUOTES, "UTF-8") ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Looking for the best IIT JEE /NEET /JEE coaching centre in Howrah? Join Mentum Institute in Howrah for Classroom, Crash Courses & IIT JEE Advanced. Learn from Kota’s Best & Most Experienced Faculties. Apply Now & Get up to100% Scholarship', ENT_QUOTES, "UTF-8") ?>">
    
    
	<meta name="robots" content="{{ $pageRobots ?? 'index, follow' }}">
	<meta name="googlebot" content="{{ $pageRobots ?? 'index, follow' }}">
    <!-- Bootstrap CSS -->
    <link rel="icon" href="{{ $globalSite['favicon'] }}" type="image/png">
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
    <link href="{{ asset('css') }}/style.css?v=0.1.2" rel="stylesheet">

    <?php if (!empty($pageStylesheet)): ?><link rel="stylesheet" href="<?= htmlspecialchars($pageStylesheet, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
<meta property="og:title" content="{{ ($cmsSeo['og_title'] ?? '') ?: ($pageTitle ?? 'Mentum Howrah') }}">
<meta property="og:description" content="{{ ($cmsSeo['og_description'] ?? '') ?: ($pageDescription ?? 'Mentum Education') }}">
<link rel="canonical" href="{{ $pageCanonical ?? url()->current() }}">@if(!empty($cmsSeo['keywords']))<meta name="keywords" content="{{ $cmsSeo['keywords'] }}">@else<meta name="keywords" content="best iit jee coaching institute in Howrah, best neet coaching in howrah, best iit jee coaching in howrah, best iit jee institute in Howrah, top iit jee coaching ranking in Howrah, best iit jee engineering coaching in Howrah, coaching institute in Howrah for jee main, coaching institute in Howrah for jee advanced, coaching institute in Howrah for aiims, iit jee coaching in Howrah, neet coaching centre in Howrah, aipmt coaching centre in howrah, aiims coaching centre in howrah, iit coaching centres near me, best neet coaching near me, best study material for iit jee, best coaching for jee near me">@endif
@if(!empty($cmsSeo['schema']))<script type="application/ld+json">{!! json_encode(json_decode($cmsSeo['schema']), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>@endif
<meta property="og:type" content="{{ $pageOgType ?? 'website' }}">
<meta property="og:url" content="{{ $pageCanonical }}">
<meta property="og:site_name" content="Mentum">
<meta property="og:image" content="{{ ($cmsSeo['og_image'] ?? '') ?: (!empty($pageOgImage) ? $pageOgImage : asset('images/mentum-logo.png')) }}">
<meta name="twitter:card" content="{{ $cmsSeo['twitter_card'] ?? 'summary_large_image' }}">
<meta name="twitter:title" content="{{ ($cmsSeo['twitter_title'] ?? '') ?: (($cmsSeo['og_title'] ?? '') ?: ($pageTitle ?? 'Mentum Howrah')) }}">
<meta name="twitter:description" content="{{ ($cmsSeo['twitter_description'] ?? '') ?: (($cmsSeo['og_description'] ?? '') ?: ($pageDescription ?? 'Mentum Education')) }}">
<meta name="twitter:image" content="{{ ($cmsSeo['og_image'] ?? '') ?: (!empty($pageOgImage) ? $pageOgImage : asset('images/mentum-logo.png')) }}">
{{-- mentum-blog-head --}}
@if(request()->path() === '/')
    <link rel="stylesheet" href="{{ asset('css/mentum-blog.css') }}">
@endif
@if(!empty($pageStructuredData))
    <script type="application/ld+json">{!! json_encode($pageStructuredData, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endif



<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-K8F9FCS4"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
</script>

<meta name="google-site-verification" content="ykTz41YThzNFXbtB_WVv2fmz7yrKcLBnCzTMZKhzLck" />
{{-- mentum-classroom-head --}}
<link rel="stylesheet" href="{{ asset('css/mentum-classroom.css') }}?v=14d">
<script src="{{ asset('js/mentum-classroom.js') }}?v=14d" defer></script>
</head>

<body>@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <header>
        <nav>
            <div class="navbar">
                <i class='bx bx-menu'></i>
                <div class="logo">
                    <a href="/"><img src="{{ $globalSite['logo'] }}" alt="{{ $globalSite['logo_alt'] }}" width="200px"></a>
                </div>
                <div class="nav-links">
                    <div class="sidebar-logo">
                        <span class="logo-name"><a href="#"><img src="{{ $globalSite['logo'] }}" alt="{{ $globalSite['logo_alt'] }}" width="200px"></a></span>
                        <i class='bx bx-x'></i>
                    </div>
                    <ul class="links">
@php($seenGroups=[])
@foreach($globalSite['header_links'] as $link)
@if(empty($link['group']) && in_array(rtrim(parse_url($link['url'],PHP_URL_PATH)??'','/'),['/classroom','/classroom.php'],true))
    @include('site.classroom-programs.nav')
@elseif(empty($link['group']))<li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
@elseif(!in_array($link['group'],$seenGroups,true))
@php($seenGroups[]=$link['group'])
<li><a href="#" class="js-arrow">{{ $link['group'] }} <i class="bx bxs-chevron-down arrow"></i></a><ul class="js-sub-menu sub-menu">
@foreach($globalSite['header_links'] as $child) @if(($child['group']??'')===$link['group'])<li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>@endif @endforeach
</ul></li>
@endif
@endforeach
</ul>
                </div>
                <div class="contact-btn">
                    <a href="{{ $globalSite['cta_url'] }}" class="btn contact-btns" style="background:#ff6c00;color:#fff">{{ $globalSite['cta'] }}</a>
					<a href="{{ $globalSite['cta_url'] }}" class="btn contact-btns-mobi"><i class="fas fa-phone"></i></a>
                </div>
            </div>
        </nav>
    </header>@foreach(\Illuminate\Support\Facades\DB::table('cms_entries')->where('kind','menus')->where('active',true)->get() as $menu) @php($mc=json_decode($menu->content,true)) @if(($mc['target']??'')==='header' && !empty($mc['url']))<a class="btn btn-sm btn-outline-secondary m-1" href="{{ $mc['url'] }}">{{ $menu->title }}</a>@endif @endforeach
	
	