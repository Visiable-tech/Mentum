<?php
$catalog=$catalogData;
$key=$batchSlug; if(!is_string($key)||!isset($catalog[$key])){abort(404);}
$b=$catalog[$key];$bd=fn($s)=>htmlspecialchars($s,ENT_QUOTES,'UTF-8');
$pageTitle=$b['title'].' | Mentum Howrah';$pageDescription=$b['hours'].' hours of integrated classroom preparation in Liluah, Howrah.';$pageCanonical=route('classroom.batch',['batch'=>$key]);$pageStylesheet='css/batch-details.css';$isMsat=true;echo view('site.common.msat_header', get_defined_vars())->render();
$focus=in_array($b['exam'],['Board','Foundation'])?$b['subjects']:($b['exam']==='NEET'?'NEET-UG and Class 11–12 Board examinations':'JEE Main, JEE Advanced and '.($b['class']==='12'?'Class 12 Board examinations with targeted Class 11 revision':'Class 11–12 Board examinations'));
?>
<link rel="stylesheet" href="/css/batch-details.css">
<main class="bd">
<div class="container">
<div class="bd-layout">
<div>
<div class="bd-art"><small>OFFLINE CENTRE • LILUAH, HOWRAH</small>
<div><?= $bd($b['exam']) ?></div><strong>CLASS <?= $bd($b['class']==='11'?'11 + 12':$b['class']) ?> · <?= $bd($b['duration']) ?></strong><span><?= $bd($b['hours']) ?> HOURS OF CLASSROOM LEARNING</span>
</div>
<h1><?= $bd($b['title']) ?></h1>
<div class="bd-tags"><span>Offline classroom</span><span><?= $bd($b['duration']) ?></span><span><?= $bd($b['subjects']) ?></span>
</div>
<section>
<h2>Classroom Learning &amp; Structured Scientific Testing</h2>
<h3><?= $bd($b['duration']) ?> Integrated Offline Classroom Program</h3>
<p><?= $bd($b['hours']) ?> hours of classroom teaching for <?= $bd($focus) ?>.</p><?php foreach($b['sections'][0] as $r): ?><div class="bd-feature"><span>✓</span>
<div>
<h3><?= $bd($r[0]) ?></h3>
<p><?= $bd($r[1]) ?></p>
</div>
</div><?php endforeach; ?></section>
<section>
<h2>Mentum Study Ecosystem</h2><?php foreach($b['sections'][1] as $r): ?><div class="bd-feature"><span>✓</span>
<div>
<h3><?= $bd($r[0]) ?></h3>
<p><?= $bd($r[1]) ?></p>
</div>
</div><?php endforeach; ?></section>
<section>
<h2>About this batch</h2><?php foreach($b['sections'][2] as $r): ?><div class="bd-feature"><span>✓</span>
<div>
<h3><?= $bd($r[0]) ?></h3>
<p><?= $bd($r[1]) ?></p>
</div>
</div><?php endforeach; ?></section>
<section>
<h2>Frequently Asked Questions (FAQs)</h2><?php foreach([['What exams does this programme cover?',$focus],['How many classroom hours are included?',$b['hours'].' hours.'],['Which subjects are covered?',$b['subjects']],['How are doubts resolved?','Dedicated offline doubt counters and personalised mentorship.'],['How can parents track progress?','Attendance alerts, test reports and structured parent-teacher meetings.'],['What is the registration fee?','Contact the centre for approved fee and registration details.']] as $r): ?><details>
<summary><?= $bd($r[0]) ?></summary>
<p><?= $bd($r[1]) ?></p>
</details><?php endforeach; ?></section>
<section class="bd-counsel">
<h2>Request academic counselling</h2>
<p>Discuss your preparation, programme details and admission requirements with Mentum.</p><a href="#bd-enquiry">Request counselling →</a>
</section>
</div>
<aside>
<div class="bd-sticky">
<div class="bd-mini"><?= $bd($b['exam']) ?> · CLASS <?= $bd($b['class']) ?></div>
<h2><?= $bd($b['title']) ?></h2><strong><?= $bd($b['fee']??'Enquire for fee') ?></strong>
<p>Registration details</p><a class="bd-button" href="#bd-enquiry">Enquire Now</a><hr>
<form id="bd-enquiry" method="post" action="{{ route('enquiry') }}"> @csrf<h3>Admission enquiry</h3>
<input type="hidden" name="mail_from" value="Mentum Batch Enquiry">
<input type="hidden" name="page_url" value="<?= $bd($pageCanonical) ?>">
<input type="hidden" name="std_class" value="<?= $bd($b['class']) ?>">
<input type="hidden" name="std_course" value="<?= $bd($b['exam']) ?>">
<label>Student name<input name="std_name" required maxlength="100">
</label>
<label>Mobile number<input name="std_ph" type="tel" pattern="[0-9]{10}" maxlength="10" required>
</label>
<label class="bd-consent">
<input type="checkbox" required> I agree to be contacted about admissions.</label>
<button class="bd-button">Request a Call Back</button>
</form><a class="bd-call" href="tel:+919163315008">Call 9163315008</a>
</div>
</aside>
</div>
</div>
</main>
<?php echo view('site.common.msat_footer', get_defined_vars())->render(); ?>
