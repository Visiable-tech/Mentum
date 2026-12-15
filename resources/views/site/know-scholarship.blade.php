@php
$cmsValues = \App\Support\PageCms::values('know-scholarship');
$cmsDefaults = \App\Support\PageCms::fields('know-scholarship');
@endphp
<?php
$pageTitle = 'Know Your Scholarship | MSAT 2027–28 | Mentum Howrah';
$pageDescription = 'Explore scholarship eligibility for JEE, NEET and Foundation at Mentum Howrah. Request an academic scholarship review.';
echo view('site.common.msat_header', get_defined_vars())->render();
?>
<link rel="stylesheet" href="/css/know-scholarship.css">
<main class="kys">
<section class="kys-hero">
<div class="container kys-split kys-hero-layout">
<div class="kys-copy"><span class="kys-tag">{{ ($cmsValues['f001'] ?? $cmsDefaults['f001']['default']) }}</span>
<h1>{{ ($cmsValues['f002'] ?? $cmsDefaults['f002']['default']) }}<br>{{ ($cmsValues['f003'] ?? $cmsDefaults['f003']['default']) }} <em>{{ ($cmsValues['f004'] ?? $cmsDefaults['f004']['default']) }}</em>
</h1>
<p class="kys-lead">{{ ($cmsValues['f005'] ?? $cmsDefaults['f005']['default']) }}</p>
<p>{{ ($cmsValues['f006'] ?? $cmsDefaults['f006']['default']) }}</p>
<div class="kys-award"><strong>{{ ($cmsValues['f007'] ?? $cmsDefaults['f007']['default']) }}<sup>%</sup></strong>
<div><span>{{ ($cmsValues['f008'] ?? $cmsDefaults['f008']['default']) }}</span>
<h2>{{ ($cmsValues['f009'] ?? $cmsDefaults['f009']['default']) }}</h2><small>{{ ($cmsValues['f010'] ?? $cmsDefaults['f010']['default']) }}</small>
</div>
</div>
<div class="kys-pills"><span><i class="fas fa-check-circle"></i> {{ ($cmsValues['f011'] ?? $cmsDefaults['f011']['default']) }}</span><span><i class="fas fa-check-circle"></i> {{ ($cmsValues['f012'] ?? $cmsDefaults['f012']['default']) }}</span><span><i class="fas fa-check-circle"></i> {{ ($cmsValues['f013'] ?? $cmsDefaults['f013']['default']) }}</span>
</div>
</div>
<div class="kys-portrait">
<div class="kys-orbit">
</div>
<div class="kys-portrait-label"><i class="fas fa-star"></i> {{ ($cmsValues['f014'] ?? $cmsDefaults['f014']['default']) }}</div><img src="{{ ($cmsValues['f015'] ?? $cmsDefaults['f015']['default']) }}" alt="{{ ($cmsValues['f016'] ?? $cmsDefaults['f016']['default']) }}" width="900" height="900">
<div class="kys-portrait-caption"><i class="fas fa-graduation-cap"></i>
<div><strong>{{ ($cmsValues['f017'] ?? $cmsDefaults['f017']['default']) }}</strong><small>{{ ($cmsValues['f018'] ?? $cmsDefaults['f018']['default']) }}</small>
</div>
</div>
</div>
<div class="kys-form" id="scholarship-form"><span class="kys-eyebrow">{{ ($cmsValues['f019'] ?? $cmsDefaults['f019']['default']) }}</span>
<h2>{{ ($cmsValues['f020'] ?? $cmsDefaults['f020']['default']) }}</h2>
<p>{{ ($cmsValues['f021'] ?? $cmsDefaults['f021']['default']) }}</p>
<form method="post" action="{{ route('enquiry') }}" id="kysForm"> @csrf<input type="hidden" name="mail_from" value="MSAT Know Your Scholarship 2027-28">
<input type="hidden" name="page_url" value="<?= htmlspecialchars((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://').($_SERVER['HTTP_HOST'] ?? 'localhost').($_SERVER['REQUEST_URI'] ?? '/know-scholarship.php'), ENT_QUOTES, 'UTF-8') ?>">
<input type="hidden" name="std_course" id="kysCourse">
<label for="kysName">{{ ($cmsValues['f024'] ?? $cmsDefaults['f024']['default']) }}</label>
<input class="form-control" name="std_name" id="kysName" required maxlength="100" autocomplete="name" placeholder="{{ ($cmsValues['f025'] ?? $cmsDefaults['f025']['default']) }}">
<div class="kys-fields">
<div>
<label for="kysPhone">{{ ($cmsValues['f026'] ?? $cmsDefaults['f026']['default']) }}</label>
<input class="form-control" name="std_ph" id="kysPhone" required type="tel" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" placeholder="{{ ($cmsValues['f027'] ?? $cmsDefaults['f027']['default']) }}">
</div>
<div>
<label for="kysEmail">{{ ($cmsValues['f028'] ?? $cmsDefaults['f028']['default']) }}</label>
<input class="form-control" name="std_email" id="kysEmail" type="email" placeholder="{{ ($cmsValues['f029'] ?? $cmsDefaults['f029']['default']) }}">
</div>
<div>
<label for="kysClass">{{ ($cmsValues['f030'] ?? $cmsDefaults['f030']['default']) }}</label>
<select class="form-select" name="std_class" id="kysClass" required>
<option value="">{{ ($cmsValues['f031'] ?? $cmsDefaults['f031']['default']) }}</option><?php foreach (['6','7','8','9','10','11','12','12 Pass'] as $c): ?><option><?= $c ?></option><?php endforeach; ?></select>
</div>
<div>
<label for="kysStream">{{ ($cmsValues['f032'] ?? $cmsDefaults['f032']['default']) }}</label>
<select class="form-select" name="target_course" id="kysStream" required>
<option value="">{{ ($cmsValues['f033'] ?? $cmsDefaults['f033']['default']) }}</option>
</select>
</div>
<div>
<label for="kysCriteria">{{ ($cmsValues['f034'] ?? $cmsDefaults['f034']['default']) }}</label>
<select class="form-select" name="scholarship_basis" id="kysCriteria" required>
<option value="">{{ ($cmsValues['f035'] ?? $cmsDefaults['f035']['default']) }}</option>
<option value="Previous school examination">{{ ($cmsValues['f036'] ?? $cmsDefaults['f036']['default']) }}</option>
<option value="Board examination">{{ ($cmsValues['f037'] ?? $cmsDefaults['f037']['default']) }}</option>
<option value="MSAT performance">{{ ($cmsValues['f038'] ?? $cmsDefaults['f038']['default']) }}</option>
<option value="Other / need guidance">{{ ($cmsValues['f039'] ?? $cmsDefaults['f039']['default']) }}</option>
</select>
</div>
<div>
<label for="kysMarks">{{ ($cmsValues['f040'] ?? $cmsDefaults['f040']['default']) }}</label>
<input class="form-control" name="scholarship_marks" id="kysMarks" type="number" min="0" max="100" step="0.01" placeholder="{{ ($cmsValues['f041'] ?? $cmsDefaults['f041']['default']) }}">
</div>
</div>
<label class="kys-consent">
<input type="checkbox" required name="consent" value="1"> <span>{{ ($cmsValues['f042'] ?? $cmsDefaults['f042']['default']) }}</span>
</label>
<button class="kys-btn" type="submit">{{ ($cmsValues['f043'] ?? $cmsDefaults['f043']['default']) }} <i class="fas fa-arrow-right"></i>
</button><small>{{ ($cmsValues['f044'] ?? $cmsDefaults['f044']['default']) }}</small>
</form>
</div>
</div>
</section>
<div class="kys-benefit-strip">
<div class="container"><span><i class="fas fa-award"></i> {{ ($cmsValues['f045'] ?? $cmsDefaults['f045']['default']) }}</span><span><i class="fas fa-book-open"></i> {{ ($cmsValues['f046'] ?? $cmsDefaults['f046']['default']) }}</span><span><i class="fas fa-comments"></i> {{ ($cmsValues['f047'] ?? $cmsDefaults['f047']['default']) }}</span>
</div>
</div>
<section class="kys-section">
<div class="container">
<div class="kys-heading"><span>{{ ($cmsValues['f048'] ?? $cmsDefaults['f048']['default']) }}</span>
<h2>{{ ($cmsValues['f049'] ?? $cmsDefaults['f049']['default']) }}</h2>
<p>{{ ($cmsValues['f050'] ?? $cmsDefaults['f050']['default']) }}</p>
</div>
<div class="kys-grid four"><?php foreach ([['fa-user-edit',($cmsValues['f051'] ?? $cmsDefaults['f051']['default']),($cmsValues['f052'] ?? $cmsDefaults['f052']['default'])],['fa-file-alt',($cmsValues['f053'] ?? $cmsDefaults['f053']['default']),($cmsValues['f054'] ?? $cmsDefaults['f054']['default'])],['fa-comments',($cmsValues['f055'] ?? $cmsDefaults['f055']['default']),($cmsValues['f056'] ?? $cmsDefaults['f056']['default'])],['fa-graduation-cap',($cmsValues['f057'] ?? $cmsDefaults['f057']['default']),($cmsValues['f058'] ?? $cmsDefaults['f058']['default'])]] as $i=>$r): ?><article class="kys-card"><span class="kys-index">{{ ($cmsValues['f059'] ?? $cmsDefaults['f059']['default']) }}<?= $i+1 ?></span><i class="fas <?= $r[0] ?>"></i>
<h3><?= htmlspecialchars($r[1], ENT_QUOTES, "UTF-8") ?></h3>
<p><?= htmlspecialchars($r[2], ENT_QUOTES, "UTF-8") ?></p>
</article><?php endforeach; ?></div>
</div>
</section>
<section class="kys-section kys-tint">
<div class="container kys-split">
<div><span class="kys-eyebrow">{{ ($cmsValues['f061'] ?? $cmsDefaults['f061']['default']) }}</span>
<h2>{{ ($cmsValues['f062'] ?? $cmsDefaults['f062']['default']) }}</h2>
<p>{{ ($cmsValues['f063'] ?? $cmsDefaults['f063']['default']) }}</p><a class="kys-btn inline" href="{{ ($cmsValues['f064'] ?? $cmsDefaults['f064']['default']) }}">{{ ($cmsValues['f065'] ?? $cmsDefaults['f065']['default']) }} <i class="fas fa-arrow-right"></i></a>
</div>
<div class="kys-grid two"><?php foreach ([[($cmsValues['f066'] ?? $cmsDefaults['f066']['default']),($cmsValues['f067'] ?? $cmsDefaults['f067']['default'])],[($cmsValues['f068'] ?? $cmsDefaults['f068']['default']),($cmsValues['f069'] ?? $cmsDefaults['f069']['default'])],[($cmsValues['f070'] ?? $cmsDefaults['f070']['default']),($cmsValues['f071'] ?? $cmsDefaults['f071']['default'])],[($cmsValues['f072'] ?? $cmsDefaults['f072']['default']),($cmsValues['f073'] ?? $cmsDefaults['f073']['default'])]] as $r): ?><article class="kys-card"><i class="fas fa-check-circle"></i>
<h3><?= htmlspecialchars($r[0], ENT_QUOTES, "UTF-8") ?></h3>
<p><?= htmlspecialchars($r[1], ENT_QUOTES, "UTF-8") ?></p>
</article><?php endforeach; ?></div>
</div>
</section>
<section class="kys-section">
<div class="container">
<div class="kys-heading"><span>{{ ($cmsValues['f074'] ?? $cmsDefaults['f074']['default']) }}</span>
<h2>{{ ($cmsValues['f075'] ?? $cmsDefaults['f075']['default']) }}</h2>
</div>
<div class="kys-grid three"><?php foreach ([['fa-atom',($cmsValues['f076'] ?? $cmsDefaults['f076']['default']),($cmsValues['f077'] ?? $cmsDefaults['f077']['default']),($cmsValues['f078'] ?? $cmsDefaults['f078']['default'])],['fa-stethoscope',($cmsValues['f079'] ?? $cmsDefaults['f079']['default']),($cmsValues['f080'] ?? $cmsDefaults['f080']['default']),($cmsValues['f081'] ?? $cmsDefaults['f081']['default'])],['fa-book-open',($cmsValues['f082'] ?? $cmsDefaults['f082']['default']),($cmsValues['f083'] ?? $cmsDefaults['f083']['default']),($cmsValues['f084'] ?? $cmsDefaults['f084']['default'])]] as $r): ?><article class="kys-card"><i class="fas <?= $r[0] ?>"></i>
<h3><?= htmlspecialchars($r[1], ENT_QUOTES, "UTF-8") ?></h3><strong><?= htmlspecialchars($r[2], ENT_QUOTES, "UTF-8") ?></strong>
<p><?= htmlspecialchars($r[3], ENT_QUOTES, "UTF-8") ?></p><a href="#scholarship-form">{{ ($cmsValues['f086'] ?? $cmsDefaults['f086']['default']) }}</a>
</article><?php endforeach; ?></div>
</div>
</section>
<section class="kys-section kys-tint">
<div class="container kys-split">
<div><span class="kys-eyebrow">{{ ($cmsValues['f087'] ?? $cmsDefaults['f087']['default']) }}</span>
<h2>{{ ($cmsValues['f088'] ?? $cmsDefaults['f088']['default']) }}</h2>
<p>{{ ($cmsValues['f089'] ?? $cmsDefaults['f089']['default']) }}</p><a href="{{ ($cmsValues['f104'] ?? $cmsDefaults['f104']['default']) }}" class="kys-btn inline">{{ ($cmsValues['f090'] ?? $cmsDefaults['f090']['default']) }}</a>
</div>
<div><?php foreach ([[($cmsValues['f091'] ?? $cmsDefaults['f091']['default']),($cmsValues['f092'] ?? $cmsDefaults['f092']['default'])],[($cmsValues['f093'] ?? $cmsDefaults['f093']['default']),($cmsValues['f094'] ?? $cmsDefaults['f094']['default'])],[($cmsValues['f095'] ?? $cmsDefaults['f095']['default']),($cmsValues['f096'] ?? $cmsDefaults['f096']['default'])],[($cmsValues['f097'] ?? $cmsDefaults['f097']['default']),($cmsValues['f098'] ?? $cmsDefaults['f098']['default'])]] as $r): ?><details class="kys-faq">
<summary><?= htmlspecialchars($r[0], ENT_QUOTES, "UTF-8") ?></summary>
<p><?= htmlspecialchars($r[1], ENT_QUOTES, "UTF-8") ?></p>
</details><?php endforeach; ?></div>
</div>
</section>
<section class="kys-cta">
<div class="container">
<h2>{{ ($cmsValues['f099'] ?? $cmsDefaults['f099']['default']) }}</h2>
<p>{{ ($cmsValues['f100'] ?? $cmsDefaults['f100']['default']) }}</p><a class="kys-btn inline" href="#scholarship-form">{{ ($cmsValues['f101'] ?? $cmsDefaults['f101']['default']) }}</a> <a class="kys-outline" href="{{ ($cmsValues['f102'] ?? $cmsDefaults['f102']['default']) }}">{{ ($cmsValues['f103'] ?? $cmsDefaults['f103']['default']) }}</a>
</div>
</section>
</main>
<script>
(()=>{const c=document.getElementById('kysClass'),s=document.getElementById('kysStream'),f=document.getElementById('kysForm');function refresh(){s.replaceChildren(new Option(@json($cmsValues['f033'] ?? $cmsDefaults['f033']['default']),''));if(c.value){(Number(c.value)<=10?['Foundation']:['IIT JEE','NEET-UG']).forEach(x=>s.add(new Option(x,x)));}}c.addEventListener('change',refresh);refresh();f.addEventListener('submit',()=>{document.getElementById('kysCourse').value=s.value+' | '+document.getElementById('kysCriteria').value+' | Score: '+(document.getElementById('kysMarks').value||'Not provided');});})();
</script>
<?php echo view('site.common.msat_footer', get_defined_vars())->render(); ?>
