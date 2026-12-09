<?php
$pageTitle='Mentum Howrah Centre | JEE, NEET, Board & Foundation Coaching';
$pageDescription='Explore Mentum’s Liluah, Howrah learning centre, programmes, scholarship opportunities and admission counselling.';
$pageCanonical='https://howrah.mentum.in/classroom';
$pageStylesheet='css/howrah-centre.css';
$isMsat=true;
$address='241, 31, Grand Trunk Rd, Liluah, Howrah, West Bengal 711204';
$map='https://www.google.com/maps/search/?api=1&query='.rawurlencode($address);
$testimonials=[]; // Add verified testimonials only: [quote, name].
$photos=[]; foreach (glob(public_path('images/centre/*')) ?: [] as $file) {if (preg_match('/\.(webp|jpe?g|png)$/i',$file)) $photos[]='images/centre/'.basename($file);}
$hc=fn($s)=>htmlspecialchars($s,ENT_QUOTES,'UTF-8');
echo view('site.common.msat_header', get_defined_vars())->render();
$programmes=[['JEE','Engineering entrance preparation','Physics, Chemistry & Mathematics','/classroom','fa-atom'],['NEET','Medical entrance preparation','Physics, Chemistry & Biology','/classroom','fa-stethoscope'],['Board','School examination preparation','Individual subjects and combinations','/classroom','fa-book-open'],['Foundation','Build a strong academic base','Science and Mathematics','/classroom','fa-graduation-cap']];
$faqs=[['Which programmes can I explore?','Mentum offers programme information for JEE, NEET, Board and Foundation. Contact the centre to confirm current batch availability.'],['How can I know the fee?','Request a course-specific fee quotation from the admissions team.'],['Can I apply for a scholarship?','Explore MSAT and request an eligibility review. Awards are subject to applicable terms.'],['Can parents visit the centre?','Call the centre to arrange a visit and discuss course options, timings and admission requirements.'],['How do I choose the right subjects?','Use the subject selector as a starting point and discuss your interests with a counsellor.']];
?>
<main class="hc">
<section class="msat hc-hero">
<div class="msat-hero">
<div class="container">
<div class="msat-split">
<div>
<div class="msat-kicker">MENTUM HOWRAH • CLASSROOM PROGRAMMES</div>
<h1>Big dreams.<br><span>Stronger foundations.</span>
</h1>
<h2>JEE, NEET, Board &amp; Foundation</h2>
<p>Explore classroom programmes at our Liluah centre and find the right academic pathway.</p>
<div class="msat-facts">
<div><i class="fas fa-book-open"></i><strong>Classroom</strong><small>Offline learning</small>
</div>
<div><i class="fas fa-graduation-cap"></i><strong>Classes 7–12</strong><small>And repeaters</small>
</div>
<div><i class="fas fa-map-marker-alt"></i><strong>Howrah</strong><small>Liluah centre</small>
</div>
</div><a class="msat-btn" href="#hc-batches">Explore Batches →</a>
</div>
<div class="msat-form" id="hc-enquiry">
<h2>Request Admission Counselling</h2>
<p>Find the right programme for you.</p>
<form method="post" action="{{ route('enquiry') }}"> @csrf<input type="hidden" name="mail_from" value="Howrah Centre">
<input type="hidden" name="page_url" value="https://howrah.mentum.in/classroom">
<label for="hc-name">Student name *</label>
<input id="hc-name" class="form-control" name="std_name" required maxlength="100">
<label for="hc-phone">Mobile number *</label>
<input id="hc-phone" class="form-control" name="std_ph" type="tel" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" required>
<label for="hc-class">Class *</label>
<select id="hc-class" name="std_class" class="form-select" required>
<option value="">Select class</option><?php foreach(range(7,12) as $n): ?><option value="<?= $n ?>">Class <?= $n ?></option><?php endforeach; ?><option value="Dropper">Dropper / 12 Pass</option>
</select>
<label for="hc-course">Programme *</label>
<select id="hc-course" name="std_course" class="form-select" required>
<option value="">Select programme</option><?php foreach(collect($catalogData)->pluck('exam')->unique() as $n): ?><option><?= $n ?></option><?php endforeach; ?></select>
<label>
<input type="checkbox" required> I agree to be contacted about admissions.</label>
<button class="msat-btn">Request a Call Back →</button>
</form>
</div>
</div>
</div>
</div>
</section>
<div class="container">
<nav class="hc-crumb" aria-label="Breadcrumb"><a href="/">Home</a> › Howrah › Mentum Liluah</nav>
<section id="hc-batches" class="hc-batches">
<div class="hc-exam-filters" role="group" aria-label="Filter by exam"><?php foreach(['all'=>'All Exams'] + collect($catalogData)->pluck('exam')->unique()->mapWithKeys(fn($exam)=>[$exam=>$exam])->all() as $k=>$v): ?><button type="button" data-exam="<?= $k ?>" aria-pressed="<?= $k==='all'?'true':'false' ?>"><?= $v ?></button><?php endforeach; ?></div>
<div class="hc-class-filters" role="group" aria-label="Filter by class">
</div>
<h2>Classroom Programme</h2>
<p class="hc-subtitle">Offline classroom learning with structured syllabus coverage, practice, tests &amp; doubt support.</p>
<div class="hc-batch-grid">
<?php $catalog=$catalogData; foreach($catalog as $slug=>$batch): $exam=$batch['exam']; $cl=$batch['class']; $label=$cl==='11'?'Class 11 + 12':($cl==='Dropper'?'Dropper':'Class '.$cl); $link=route('classroom.batch',['batch'=>$slug]); $features=$batch['card_features']??[$batch['hours'].' hours of classroom teaching',match($exam){'NEET'=>'NEET-UG + Board preparation','IIT-JEE'=>'JEE Main + Advanced + Board preparation',default=>$batch['subjects']}]; ?>
<article class="hc-batch" data-category="<?= $hc($exam) ?>" data-class="<?= $hc($cl) ?>">
<div class="hc-batch-art"><span class="hc-offline"><i class="fas fa-map-marker-alt"></i> OFFLINE CENTRE</span><i class="fas <?= ['IIT-JEE'=>'fa-atom','NEET'=>'fa-dna','Foundation'=>'fa-book-open','Board'=>'fa-graduation-cap'][$exam] ?> hc-art-icon" aria-hidden="true"></i><span class="hc-art-word"><?= $hc($exam) ?></span>
</div>
<div class="hc-batch-body">
<div class="hc-batch-label"><?= $hc($label.' '.$exam) ?></div>
<h3><?= $hc($batch['card_title'] ?? ('Mentum '.($cl==='Dropper'?'Dropper':$cl.'th').' '.$exam)) ?></h3>
<ul><?php foreach($features as $f): ?><li><i class="far fa-check-circle"></i> <?= $hc($f) ?></li><?php endforeach; ?></ul>
<div class="hc-batch-actions">
<div><strong><?= $hc($batch['fee']??'Enquire for fee') ?></strong><small>Registration details</small>
</div>
<button type="button" class="hc-book" data-book="<?= $hc($exam) ?>" data-level="<?= $hc($cl) ?>"><?= $hc($batch['button_text'] ?? 'Enquire Now') ?></button><a href="<?= $hc($link) ?>" aria-label="Explore <?= $hc($exam) ?> courses">›</a>
</div>
</div>
</article><?php endforeach; ?></div>
<p id="hc-empty" hidden>No detailed batch brochure is available for this selection. Please contact the centre.</p>
<p class="hc-note">Detailed programmes are based on the supplied course brochures. Other categories: contact the centre for details.</p>
</section>
<section class="hc-intro">
<h2>Howrah - Mentum Liluah Centre</h2>
<p><?= $hc($address) ?></p><a href="<?= $hc($map) ?>" target="_blank" rel="noopener">View on Map ↗</a>
</section>
<section class="hc-block">
<h2>Facilities Available</h2>
<div class="hc-facilities"><?php foreach([['fa-chalkboard-teacher','Faculty guidance'],['fa-book-open','Structured classroom learning'],['fa-comments','Doubt clarification'],['fa-clipboard-check','Practice and assessments']] as $f): ?><div><i class="fas <?= $f[0] ?>"></i><strong><?= $f[1] ?></strong>
</div><?php endforeach; ?></div>
<p class="hc-note">Confirm facilities and learning support for your selected batch with the centre.</p>
</section>
<?php if($testimonials): ?><section class="hc-block">
<h2>Here is what students say</h2>
<div class="hc-testimonials"><?php foreach($testimonials as $t): ?><article>
<p><?= $hc($t[0]) ?></p><strong><?= $hc($t[1]) ?></strong>
</article><?php endforeach; ?></div>
</section><?php endif; ?>
<section class="hc-block" id="hc-faq">
<h2>Frequently Asked Questions (FAQs)</h2><?php foreach($faqs as $f): ?><details>
<summary><?= $hc($f[0]) ?></summary>
<p><?= $hc($f[1]) ?></p>
</details><?php endforeach; ?></section>
<section class="hc-seo">
<h2>JEE, NEET &amp; Foundation Coaching Centre in Liluah, Howrah</h2>
<p>Explore classroom learning at Mentum and discuss a preparation plan suited to your academic goals. Our course catalogue includes engineering entrance, medical entrance and school-level preparation options.</p>
<h3>Integrated classroom batches</h3>
<div class="hc-table">
<table>
<thead>
<tr><th>Programme</th><th>Duration</th><th>Subjects</th>
</tr>
</thead>
<tbody><?php foreach($catalog as $slug=>$b): ?><tr><td><a href="{{ route('classroom.batch', ['batch' => $slug]) }}"><?= $hc($b['title']) ?></a></td><td><?= $hc($b['duration']) ?></td><td><?= $hc($b['subjects']) ?></td>
</tr><?php endforeach; ?></tbody>
</table>
</div>
<h2>Why Choose Mentum in Howrah?</h2>
<p>Compare subject combinations, entrance preparation and Board support to find a suitable learning pathway.</p>
<h2>Learning Facilities at Mentum</h2>
<p>Contact the centre for current classroom, study material, assessment and doubt-support arrangements.</p>
<h2>Coaching Fees in Howrah</h2>
<p>Fees depend on the selected programme and batch. Request an approved fee quotation or explore <a href="/msat">MSAT</a> and <a href="/know-scholarship">scholarship eligibility</a>.</p>
<h2>Mentum Howrah Contact Number &amp; Address</h2>
<div class="hc-table">
<table>
<tbody><?php foreach([['Centre','Mentum Liluah'],['Address',$address],['Phone','9163315008'],['Centre hours','Please call to confirm'],['Programmes','JEE, NEET, Board and Foundation']] as $r): ?><tr><th><?= $hc($r[0]) ?></th><td><?= $hc($r[1]) ?></td>
</tr><?php endforeach; ?></tbody>
</table>
</div>
<p><a href="<?= $hc($map) ?>">Get directions</a> · <a href="tel:+919163315008">Call centre</a>
</p>
</section>
</div>
<div class="hc-bottom"><a href="tel:+919163315008">Call +91 9163315008</a>
</div>
</main>
<script>
(()=>{let exam='all',level='all';const tabs=document.querySelector('.hc-class-filters'),cards=[...document.querySelectorAll('.hc-batch')];function render(){const levels=[...new Set(cards.filter(c=>exam==='all'||c.dataset.category===exam).map(c=>c.dataset.class))].sort();if(level!=='all'&&!levels.includes(level))level='all';tabs.replaceChildren();['all',...levels].forEach(v=>{const b=document.createElement('button');b.type='button';b.textContent=v==='all'?'All Classes':v==='Dropper'?v:'Class '+v;b.setAttribute('aria-pressed',String(v===level));b.onclick=()=>{level=v;render()};tabs.append(b)});let count=0;cards.forEach(c=>{c.hidden=!( (exam==='all'||c.dataset.category===exam)&&(level==='all'||c.dataset.class===level));if(!c.hidden)count++});document.getElementById('hc-empty').hidden=count>0;}document.querySelectorAll('[data-exam]').forEach(b=>b.onclick=()=>{exam=b.dataset.exam;document.querySelectorAll('[data-exam]').forEach(x=>x.setAttribute('aria-pressed',String(x===b)));render()});document.querySelectorAll('[data-book]').forEach(b=>b.onclick=()=>{document.getElementById('hc-course').value=b.dataset.book;document.getElementById('hc-class').value=b.dataset.level;document.getElementById('hc-enquiry').scrollIntoView({behavior:'smooth',block:'center'});document.getElementById('hc-name').focus({preventScroll:true})});render()})();
</script>
<?php echo view('site.common.msat_footer', get_defined_vars())->render(); ?>