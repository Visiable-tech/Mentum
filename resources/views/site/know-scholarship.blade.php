<?php
$pageTitle = 'Know Your Scholarship | MSAT 2027–28 | Mentum Howrah';
$pageDescription = 'Explore scholarship eligibility for JEE, NEET and Foundation at Mentum Howrah. Request an academic scholarship review.';
echo view('site.common.msat_header', get_defined_vars())->render();
?>
<link rel="stylesheet" href="/css/know-scholarship.css">
<main class="kys">
<section class="kys-hero">
<div class="container kys-split kys-hero-layout">
<div class="kys-copy"><span class="kys-tag">MSAT 2027–28 / MENTUM HOWRAH</span>
<h1>Your hard work<br>deserves a <em>reward.</em>
</h1>
<p class="kys-lead">Unlock your scholarship. Unlock your future.</p>
<p>Planning your next academic step? Share your previous academic performance or MSAT details and discover the scholarship opportunities that may be available to you.</p>
<div class="kys-award"><strong>90<sup>%</sup></strong>
<div><span>UP TO</span>
<h2>Tuition fee scholarship through MSAT</h2><small>Subject to applicable eligibility and terms.</small>
</div>
</div>
<div class="kys-pills"><span><i class="fas fa-check-circle"></i> Academic guidance</span><span><i class="fas fa-check-circle"></i> Merit review</span><span><i class="fas fa-check-circle"></i> Course counselling</span>
</div>
</div>
<div class="kys-portrait">
<div class="kys-orbit">
</div>
<div class="kys-portrait-label"><i class="fas fa-star"></i> DREAM BIG. AIM HIGH.</div><img src="/images/scholarship-students.webp" alt="Two students holding study books" width="900" height="900">
<div class="kys-portrait-caption"><i class="fas fa-graduation-cap"></i>
<div><strong>Your potential. Your future.</strong><small>JEE • NEET • Foundation</small>
</div>
</div>
</div>
<div class="kys-form" id="scholarship-form"><span class="kys-eyebrow">TAKE THE FIRST STEP</span>
<h2>Know your scholarship</h2>
<p>Request a personalised eligibility review.</p>
<form method="post" action="{{ route('enquiry') }}" id="kysForm"> @csrf<input type="hidden" name="mail_from" value="MSAT Know Your Scholarship 2027-28">
<input type="hidden" name="page_url" value="<?= htmlspecialchars((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://').($_SERVER['HTTP_HOST'] ?? 'localhost').($_SERVER['REQUEST_URI'] ?? '/know-scholarship.php'), ENT_QUOTES, 'UTF-8') ?>">
<input type="hidden" name="std_course" id="kysCourse">
<label for="kysName">Student full name *</label>
<input class="form-control" name="std_name" id="kysName" required maxlength="100" autocomplete="name" placeholder="Enter student name">
<div class="kys-fields">
<div>
<label for="kysPhone">Mobile number *</label>
<input class="form-control" name="std_ph" id="kysPhone" required type="tel" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" placeholder="10-digit number">
</div>
<div>
<label for="kysEmail">Email address</label>
<input class="form-control" name="std_email" id="kysEmail" type="email" placeholder="Email address">
</div>
<div>
<label for="kysClass">Class applying for *</label>
<select class="form-select" name="std_class" id="kysClass" required>
<option value="">Select class</option><?php foreach (['6','7','8','9','10','11','12','12 Pass'] as $c): ?><option><?= $c ?></option><?php endforeach; ?></select>
</div>
<div>
<label for="kysStream">Target course *</label>
<select class="form-select" name="target_course" id="kysStream" required>
<option value="">Select course</option>
</select>
</div>
<div>
<label for="kysCriteria">Eligibility basis *</label>
<select class="form-select" name="scholarship_basis" id="kysCriteria" required>
<option value="">Select basis</option>
<option>Previous school examination</option>
<option>Board examination</option>
<option>MSAT performance</option>
<option>Other / need guidance</option>
</select>
</div>
<div>
<label for="kysMarks">Marks / score (%)</label>
<input class="form-control" name="scholarship_marks" id="kysMarks" type="number" min="0" max="100" step="0.01" placeholder="e.g. 85">
</div>
</div>
<label class="kys-consent">
<input type="checkbox" required name="consent" value="1"> <span>I agree to be contacted by Mentum regarding my scholarship enquiry.</span>
</label>
<button class="kys-btn" type="submit">Request Scholarship Review <i class="fas fa-arrow-right"></i>
</button><small>No scholarship amount is confirmed by submitting this form.</small>
</form>
</div>
</div>
</section>
<div class="kys-benefit-strip">
<div class="container"><span><i class="fas fa-award"></i> Merit-based opportunities</span><span><i class="fas fa-book-open"></i> Academic preparation</span><span><i class="fas fa-comments"></i> Personalised guidance</span>
</div>
</div>
<section class="kys-section">
<div class="container">
<div class="kys-heading"><span>YOUR NEXT STEP</span>
<h2>Four steps towards your scholarship</h2>
<p>Understand your options before making an admission decision.</p>
</div>
<div class="kys-grid four"><?php foreach ([['fa-user-edit','Share your details','Tell us your class, preferred course and academic background.'],['fa-file-alt','Review eligibility','Our team reviews your marks or MSAT details against applicable criteria.'],['fa-comments','Explore your options','Discuss eligible programmes, applicable scholarship and course fees.'],['fa-graduation-cap','Plan your admission','Choose your programme after receiving confirmed terms.']] as $i=>$r): ?><article class="kys-card"><span class="kys-index">0<?= $i+1 ?></span><i class="fas <?= $r[0] ?>"></i>
<h3><?= $r[1] ?></h3>
<p><?= $r[2] ?></p>
</article><?php endforeach; ?></div>
</div>
</section>
<section class="kys-section kys-tint">
<div class="container kys-split">
<div><span class="kys-eyebrow">MERIT MATTERS</span>
<h2>Every achievement is a starting point.</h2>
<p>Whether you have a strong school record or want to demonstrate your potential through MSAT, our counsellors can explain the available routes and applicable requirements.</p><a class="kys-btn inline" href="/msat">Explore the MSAT exam <i class="fas fa-arrow-right"></i></a>
</div>
<div class="kys-grid two"><?php foreach ([['School performance','Keep your latest report card ready.'],['Board results','Share your marksheet if applicable.'],['MSAT performance','Provide your test details for review.'],['Course eligibility','Confirm class, stream and admission requirements.']] as $r): ?><article class="kys-card"><i class="fas fa-check-circle"></i>
<h3><?= $r[0] ?></h3>
<p><?= $r[1] ?></p>
</article><?php endforeach; ?></div>
</div>
</section>
<section class="kys-section">
<div class="container">
<div class="kys-heading"><span>CHOOSE YOUR FUTURE</span>
<h2>Find the right programme</h2>
</div>
<div class="kys-grid three"><?php foreach ([['fa-atom','IIT JEE','Classes 11, 12 & 12 Pass','Build your engineering entrance preparation.'],['fa-stethoscope','NEET-UG','Classes 11, 12 & 12 Pass','Develop a focused approach to medical entrance preparation.'],['fa-book-open','Foundation','Classes 6–10','Strengthen school-level concepts and learning habits.']] as $r): ?><article class="kys-card"><i class="fas <?= $r[0] ?>"></i>
<h3><?= $r[1] ?></h3><strong><?= $r[2] ?></strong>
<p><?= $r[3] ?></p><a href="#scholarship-form">Enquire now →</a>
</article><?php endforeach; ?></div>
</div>
</section>
<section class="kys-section kys-tint">
<div class="container kys-split">
<div><span class="kys-eyebrow">WE ARE HERE TO HELP</span>
<h2>Frequently asked questions</h2>
<p>Speak with our Howrah academic counselling team for confirmed scholarship details.</p><a href="tel:+919163315008" class="kys-btn inline">Call 9163315008</a>
</div>
<div><?php foreach ([['Can I receive a scholarship without taking MSAT?','Share your past academic performance for review. Our team will confirm whether a direct scholarship route is available.'],['Is the scholarship guaranteed?','No. Awards depend on the applicable criteria, verification and final approval.'],['What documents should I keep ready?','Your latest marksheet, class details and MSAT scorecard if available.'],['Will a scholarship cover all fees?','The advertised MSAT maximum relates to tuition fees. Ask our team for a complete fee breakdown.']] as $r): ?><details class="kys-faq">
<summary><?= $r[0] ?></summary>
<p><?= $r[1] ?></p>
</details><?php endforeach; ?></div>
</div>
</section>
<section class="kys-cta">
<div class="container">
<h2>Let your potential open new doors.</h2>
<p>Connect with Mentum Howrah and explore your academic opportunities.</p><a class="kys-btn inline" href="#scholarship-form">Know Your Scholarship</a> <a class="kys-outline" href="https://wa.me/919163315008">WhatsApp Us</a>
</div>
</section>
</main>
<script>
(()=>{const c=document.getElementById('kysClass'),s=document.getElementById('kysStream'),f=document.getElementById('kysForm');function refresh(){s.replaceChildren(new Option('Select course',''));if(c.value){(Number(c.value)<=10?['Foundation']:['IIT JEE','NEET-UG']).forEach(x=>s.add(new Option(x,x)));}}c.addEventListener('change',refresh);refresh();f.addEventListener('submit',()=>{document.getElementById('kysCourse').value=s.value+' | '+document.getElementById('kysCriteria').value+' | Score: '+(document.getElementById('kysMarks').value||'Not provided');});})();
</script>
<?php echo view('site.common.msat_footer', get_defined_vars())->render(); ?>
