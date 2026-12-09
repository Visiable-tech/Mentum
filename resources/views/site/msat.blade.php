<?php
$isMsat = true;
$pageTitle = 'MSAT 2027–28 | Mentum Scholarship Test | Howrah';
$pageDescription = 'Register for MSAT 2027–28 for IIT JEE, NEET and Foundation courses at Mentum Liluah, Howrah. Win up to 90% tuition fee scholarship.';
// Set $pageCanonical to your confirmed production MSAT URL.
echo view('site.common.msat_header', get_defined_vars())->render();
?>
<main class="msat">
<section class="msat-hero">
<div class="container">
<div class="msat-split">
<div>
<div class="msat-kicker">MENTUM SCHOLARSHIP CUM ADMISSION TEST • 2027–28</div>
<h1>Big dreams.<br>Brighter futures.<br><span class="msat-award"><small>WIN UP TO</small>90<sup>%</sup></span>
</h1>
<h2>Tuition fee scholarship for IIT JEE, NEET &amp; Foundation</h2>
<p>Take the MSAT at our Liluah, Howrah campus or online. Benchmark your academic readiness, receive a personalized counseling report, and secure early-bird admission benefits.</p>
<div class="msat-facts">
<div><i class="fas fa-graduation-cap"></i><strong>Eligibility</strong><small>Moving to Classes 6–12 &amp; 12 Pass</small>
</div>
<div><i class="fas fa-laptop"></i><strong>Test mode</strong><small>Offline &amp; Online</small>
</div>
<div><i class="fas fa-clock"></i><strong>Duration</strong><small>60 minutes</small>
</div>
</div>
<p class="msat-fee">Registration fee: Free / nominal, as applicable to the campaign. Confirm with our counselor.</p>
</div>
<div class="msat-form" id="msat-register">
<h2>Register for MSAT in 30 Seconds</h2>
<p>Start your journey towards a scholarship.</p>
<form method="post" action="{{ route('enquiry') }}" id="msatForm"> @csrf<input type="hidden" name="mail_from" value="MSAT 2027-28">
<input type="hidden" name="page_url" value="<?= htmlspecialchars(url()->current(), ENT_QUOTES) ?>">
<input type="hidden" name="std_class" id="msatClass">
<input type="hidden" name="std_course" id="msatCourse">
<label for="msatName">Student full name *</label>
<input class="form-control" id="msatName" name="std_name" required maxlength="100" autocomplete="name" placeholder="Enter student name">
<label for="msatPhone">Parent / student mobile number *</label>
<input class="form-control" type="tel" id="msatPhone" name="std_ph" required pattern="[0-9]{10}" maxlength="10" inputmode="numeric" autocomplete="tel-national" placeholder="10-digit mobile number">
<label for="msatTarget">Class &amp; target course *</label>
<select class="form-select" id="msatTarget" required>
<option value="">Select class &amp; target course</option><?php foreach ([['6–8','Foundation'],['9–10','Foundation'],['11','IIT JEE'],['11','NEET'],['12/Repeater','IIT JEE'],['12/Repeater','NEET']] as $opt): ?><option value="<?= htmlspecialchars(implode('|',$opt)) ?>">Class <?= htmlspecialchars(implode(' — ',$opt)) ?></option><?php endforeach; ?></select>
<button class="msat-btn" type="submit">Register Now &amp; Request Sample Paper <i class="fas fa-arrow-right"></i>
</button><small class="msat-note">Our academic counselor will call you with your exam slot. By registering, you agree to be contacted about MSAT. <a href="privacy-policy.php">Privacy policy</a>.</small>
</form>
</div>
</div>
</div>
</section>
<section class="msat-section">
<div class="container">
<div class="msat-heading"><span>REWARD YOUR POTENTIAL</span>
<h2>MSAT Merit Scholarship Structure</h2>
<p>Your performance can unlock tuition fee savings and academic benefits.</p>
</div>
<div class="msat-slabs"><?php foreach ([["90%","Top 5% Scorers","Priority Batch Allocation + Printed Study Kit"],["75%","Top 6% – 15% Scorers","1-on-1 Academic Roadmap Session with Senior Faculty"],["50%","Top 16% – 30% Scorers","Free All-India / Campus Test Series Access"],["25%","All Qualifying Students","Detailed Subject-Wise Diagnostic Scorecard"]] as $i=>$slab): ?><article class="msat-slab"><span class="slab-index">0<?= $i+1 ?> / MERIT</span><small>UP TO</small><strong><?= $slab[0] ?></strong><span class="slab-waiver">TUITION FEE WAIVER</span>
<h3><?= $slab[1] ?></h3>
<p><?= $slab[2] ?></p>
</article><?php endforeach; ?></div>
<div class="table-responsive msat-table visually-hidden">
<table class="table align-middle mb-0">
<thead>
<tr><th>MSAT Score / Rank Bracket</th><th>Tuition Fee Waiver</th><th>Additional Academic Benefits</th>
</tr>
</thead>
<tbody><?php foreach ([['Top 5% Scorers','90%','Priority Batch Allocation + Printed Study Kit'],['Top 6% – 15% Scorers','75%','1-on-1 Academic Roadmap Session with Senior Faculty'],['Top 16% – 30% Scorers','50%','Free All-India / Campus Test Series Access'],['All Qualifying Students','25%','Detailed Subject-Wise Diagnostic Scorecard']] as $r): ?><tr><th scope="row"><?= $r[0] ?></th><td><strong class="msat-discount">Up to <?= $r[1] ?></strong></td><td><?= $r[2] ?></td>
</tr><?php endforeach; ?></tbody>
</table>
</div>
</div>
</section>
<section class="msat-section msat-tint">
<div class="container">
<div class="msat-heading"><span>THREE SIMPLE STEPS</span>
<h2>How MSAT Works</h2>
</div>
<div class="row g-4 msat-track"><?php foreach ([['Quick Registration','Fill out the 3-field form above and choose your preferred exam date and mode (Offline or Online).'],['60-Minute Diagnostic Test','Attempt objective questions based strictly on your current class NCERT Science, Maths & Mental Ability.'],['Counseling & Enrollment','Receive your detailed scorecard, meet our senior faculty in Liluah, and claim your fee waiver.']] as $i=>$r): ?><div class="col-md-4">
<article class="msat-card">
<div class="msat-number">0<?= $i+1 ?></div>
<h3><?= htmlspecialchars($r[0]) ?></h3>
<p><?= htmlspecialchars($r[1]) ?></p>
</article>
</div><?php endforeach; ?></div>
</div>
</section>
<section class="msat-section">
<div class="container">
<div class="msat-heading"><span>CHOOSE YOUR PATH</span>
<h2>Courses Covered Under MSAT</h2>
</div>
<div class="row g-4"><?php foreach ([['fa-book-open','Foundation','Classes 6–10 | CBSE & ICSE','Strong fundamentals in Physics, Chemistry, Mathematics, Biology, English & SST alongside Olympiad (NSEJS & IOQM) readiness.'],['fa-atom','IIT JEE','Class 11, 12 & Repeater','2-Year Nurture, 1-Year Enthuse & Dropper batches engineered for JEE Main & Advanced success.'],['fa-stethoscope','NEET-UG','Class 11, 12 & Repeater','NCERT-focused Biology, Physics & Chemistry mastery with intensive OMR mock test drills.']] as $r): ?><div class="col-md-4">
<article class="msat-card msat-course"><i class="fas <?= $r[0] ?>"></i>
<h3><?= $r[1] ?></h3><strong><?= htmlspecialchars($r[2]) ?></strong>
<p><?= htmlspecialchars($r[3]) ?></p><a href="#msat-register">Apply for MSAT →</a>
</article>
</div><?php endforeach; ?></div>
</div>
</section>
<section class="msat-section msat-tint">
<div class="container">
<div class="msat-heading"><span>YOUR QUESTIONS ANSWERED</span>
<h2>Frequently Asked Questions</h2>
</div>
<div class="msat-faq-layout">
<aside><span>LET’S TALK</span>
<h3>Every question matters.</h3>
<p>Our academic counselors are here to help you plan your next step.</p><a class="msat-btn" href="tel:+919163315008">Talk to a counselor</a>
</aside>
<div class="accordion msat-faq" id="msatFaq"><?php foreach ([['What is the syllabus for MSAT?','The test covers fundamental concepts from your previous/current school class (NCERT Science, Mathematics, and Logical Reasoning). No advanced coaching preparation is required.'],['Can my child take the test offline at the Howrah center?','Yes. Offline slots are conducted every Sunday at our campus: 241, 31, Grand Trunk Rd, Liluah, Howrah 711204. Online slots are also available.'],['Is there any negative marking?','For Classes 6–10, there is no negative marking. For Class 11, 12, and Repeater batches, standard JEE/NEET marking schemes apply so students get real exam experience.']] as $i=>$r): ?><div class="accordion-item">
<h3 class="accordion-header" id="msatQ<?= $i ?>">
<button class="accordion-button <?= $i ? 'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#msatA<?= $i ?>" aria-expanded="<?= $i ? 'false':'true' ?>" aria-controls="msatA<?= $i ?>"><?= $r[0] ?></button>
</h3>
<div id="msatA<?= $i ?>" class="accordion-collapse collapse <?= $i ? '':'show' ?>" aria-labelledby="msatQ<?= $i ?>" data-bs-parent="#msatFaq">
<div class="accordion-body"><?= $r[1] ?></div>
</div>
</div><?php endforeach; ?></div>
</div>
</div>
</section>
<section class="msat-cta">
<div class="container">
<h2>Take the first step towards your future.</h2>
<p>Speak with our academic counselor or register for MSAT today.</p><a class="msat-btn" href="#msat-register">Register for MSAT</a> <a class="msat-outline" href="tel:+919163315008">Call 9163315008</a>
</div>
</section>
<div class="msat-mobile"><a href="tel:+919163315008"><i class="fas fa-phone"></i> Call Counselor</a><a href="https://wa.me/919163315008?text=Hi%20Mentum%2C%20I%20want%20details%20about%20MSAT%20%26%20Admissions%20for%20Session%202027-28." target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
</div>
</main><script>document.getElementById('msatForm').addEventListener('submit',function(){var v=document.getElementById('msatTarget').value.split('|');document.getElementById('msatClass').value=v[0];document.getElementById('msatCourse').value=v[1];});</script>
<?php echo view('site.common.msat_footer', get_defined_vars())->render(); ?>
