<?php
// Run from the Mentum project after extracting this package: php tools/install-mentum-blog.php
// Deliberately modifies only known integration anchors; never replaces whole shared views.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$check = in_array('--check', $argv, true);
$files = [
    'home' => 'resources/views/site/index.blade.php',
    'header' => 'resources/views/site/common/header.blade.php',
    'detail' => 'resources/views/site/publications/detail.blade.php',
    'routes' => 'routes/publications.php',
];
$original = [];
$next = [];
$warnings = [];
function failPatch(string $message): never {
    fwrite(STDERR, "Installation stopped: ".$message.PHP_EOL."No integration changes have been written. Contact support with your current file.".PHP_EOL);
    exit(1);
}
foreach ($files as $key => $file) {
    $path = $root.DIRECTORY_SEPARATOR.$file;
    if (!is_file($path) || !is_readable($path)) failPatch("Missing or unreadable ".$file);
    $original[$key] = $next[$key] = file_get_contents($path);
}
foreach (['app/Support/MentumBlog.php','app/Support/BlogHtml.php','app/Http/Controllers/MentumBlogController.php','resources/views/site/blog/home.blade.php','resources/views/site/blog/detail.blade.php','public/css/mentum-blog.css'] as $required) {
    if (!is_file($root.DIRECTORY_SEPARATOR.$required)) failPatch("Missing required ".$required);
}

// Put latest articles immediately before the existing footer invocation.
if (!str_contains($next['home'], "site.blog.home")) {
    $pattern = '~^[\t ]*(?:<\?php\s+echo\s+view\(\s*["\']site\.common\.footer["\']\s*,\s*get_defined_vars\(\)\s*\)\s*->\s*render\(\)\s*;\s*\?>|@include\(\s*["\']site\.common\.footer["\']\s*\))[\t ]*\r?$~m';
    $next['home'] = preg_replace_callback($pattern, fn($m) => "@include('site.blog.home')".PHP_EOL.PHP_EOL.$m[0], $next['home'], -1, $count);
    if ($count !== 1) failPatch("Could not uniquely locate the Home footer in ".$files['home']);
}

// Blog page routes change only their controller, leaving all gallery and admin routes intact.
foreach (['blog' => 'index', 'article' => 'article'] as $method => $newMethod) {
    $uri = $method === 'blog' ? '/blog' : '/blog/{slug}';
    $newHandler = '[\\App\\Http\\Controllers\\MentumBlogController::class,\''.$newMethod.'\']';
    $pattern = '~(Route::get\(\s*[\'"]'.preg_quote($uri, '~').'[\'"]\s*,\s*)\[[\s]*P::class\s*,\s*[\'"]'.$method.'[\'"]\s*\](\s*\)\s*->name\(\s*[\'"]publication\.'.($method === 'blog' ? 'blog' : 'article').'[\'"]\s*\))~';
    $replacement = preg_replace_callback($pattern, fn($m) => $m[1].$newHandler.$m[2], $next['routes'], -1, $routeCount);
    if ($routeCount === 1) {
        $next['routes'] = $replacement;
    } else {
        $installed = '~Route::get\(\s*[\'"]'.preg_quote($uri, '~').'[\'"]\s*,\s*'.preg_quote($newHandler, '~').'\s*\)\s*->name\(\s*[\'"]publication\.'.($method === 'blog' ? 'blog' : 'article').'[\'"]\s*\)~';
        if ($routeCount !== 0 || preg_match_all($installed, $next['routes']) !== 1) {
            failPatch("Could not uniquely locate the public ".$uri." route in ".$files['routes']);
        }
    }
}

// The existing protected admin preview will render the new blog template. Gallery markup stays unchanged.
// Repair the doubled namespace separators shipped in some early Phase 7 detail views.
$next['detail'] = str_replace('\\\\App\\\\Support\\\\BlogHtml::clean', '\\App\\Support\\BlogHtml::clean', $next['detail']);

if (!str_contains($next['detail'], "site.blog.detail")) {
    $next['detail'] = "@if(\$kind === 'blog')".PHP_EOL."    @include('site.blog.detail')".PHP_EOL."@else".PHP_EOL.$next['detail'].PHP_EOL."@endif".PHP_EOL;
}

// Load the CSS in the homepage head; page-specific metadata remains managed by the common header.
if (!str_contains($next['header'], 'mentum-blog-head')) {
    $head = <<<'BLADE'
{{-- mentum-blog-head --}}
@if(request()->path() === '/')
    <link rel="stylesheet" href="{{ asset('css/mentum-blog.css') }}">
@endif
@if(!empty($pageStructuredData))
    <script type="application/ld+json">{!! json_encode($pageStructuredData, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endif
BLADE;
    $next['header'] = preg_replace_callback('~</head>~i', fn($m) => $head.PHP_EOL.$m[0], $next['header'], -1, $headCount);
    if ($headCount !== 1) failPatch("Could not uniquely locate </head> in ".$files['header']);

    $next['header'] = str_replace('<meta property="og:type" content="website">', '<meta property="og:type" content="{{ $pageOgType ?? \'website\' }}">', $next['header'], $count);
    if ($count !== 1) $warnings[] = "Custom OG type markup was not changed.";
    // Only touch the existing default logo fallback on image meta tags, not other CMS logic.
    $next['header'] = preg_replace_callback('~<meta\s+(?:property="og:image"|name="twitter:image")[^>]*>~i', function ($m) {
        return str_replace("asset('images/mentum-logo.png')", "(!empty(\$pageOgImage) ? \$pageOgImage : asset('images/mentum-logo.png'))", $m[0]);
    }, $next['header'], -1, $imageCount);
    if ($imageCount !== 2) $warnings[] = "Custom social image markup may need review.";
}
$changes = array_filter(array_keys($files), fn($key) => $original[$key] !== $next[$key]);
foreach($warnings as $warning) fwrite(STDOUT, "Note: ".$warning.PHP_EOL);
if (!$changes) {
    echo "Mentum blog integration is already installed.".PHP_EOL;
    exit(0);
}
echo "Integration files to update:".PHP_EOL;
foreach($changes as $key) echo " - ".$files[$key].PHP_EOL;
if ($check) {
    echo "Check passed. No files changed. Remove --check to apply.".PHP_EOL;
    exit(0);
}

$backup = $root.DIRECTORY_SEPARATOR.'storage/app/private/mentum-blog-backup-'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
foreach($changes as $key) {
    $path = $backup.DIRECTORY_SEPARATOR.$files[$key];
    if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0700, true)) failPatch("Could not create backup folder.");
    if (file_put_contents($path, $original[$key]) !== strlen($original[$key])) failPatch("Could not create backup for ".$files[$key]);
}
$written = [];
try {
    foreach($changes as $key) {
        $path = $root.DIRECTORY_SEPARATOR.$files[$key];
        if (file_get_contents($path) !== $original[$key]) throw new RuntimeException("File changed during installation: ".$files[$key]);
        // Stage full contents beside the target before replacing it.
        $tmp = tempnam(dirname($path), '.mb-patch-');
        if ($tmp === false || file_put_contents($tmp, $next[$key], LOCK_EX) !== strlen($next[$key])) {
            if ($tmp && is_file($tmp)) unlink($tmp);
            throw new RuntimeException('Unable to write '.$files[$key]);
        }
        @chmod($tmp, fileperms($path) & 0777);
        if (!rename($tmp, $path)) {
            @unlink($tmp);
            throw new RuntimeException('Unable to replace '.$files[$key]);
        }
        $written[] = $key;
    }
} catch (Throwable $error) {
    foreach(array_reverse($written) as $key) {
        $restored = file_put_contents($root.DIRECTORY_SEPARATOR.$files[$key], $original[$key], LOCK_EX);
        if ($restored !== strlen($original[$key])) fwrite(STDERR, "Restore manually from ".$backup.DIRECTORY_SEPARATOR.$files[$key].PHP_EOL);
    }
    fwrite(STDERR, "Installation failed: ".$error->getMessage().PHP_EOL."Backup: ".$backup.PHP_EOL);
    exit(1);
}
echo "Mentum blog installed successfully.".PHP_EOL."Backup: ".$backup.PHP_EOL;
echo "Run php artisan optimize:clear and refresh the site.".PHP_EOL;
