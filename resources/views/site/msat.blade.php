@php
$cmsValues = \App\Support\PageCms::values('msat');
$cmsDefaults = \App\Support\PageCms::fields('msat');
@endphp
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
<div class="msat-kicker">{{ ($cmsValues['f001'] ?? $cmsDefaults['f001']['default']) }}</div>
<h1>{{ ($cmsValues['f002'] ?? $cmsDefaults['f002']['default']) }}<br>{{ ($cmsValues['f003'] ?? $cmsDefaults['f003']['default']) }}<br><span class="msat-award"><small>{{ ($cmsValues['f004'] ?? $cmsDefaults['f004']['default']) }}</small>{{ ($cmsValues['f005'] ?? $cmsDefaults['f005']['default']) }}<sup>%</sup></span>
</h1>
<h2>{{ ($cmsValues['f006'] ?? $cmsDefaults['f006']['default']) }}</h2>
<p>{{ ($cmsValues['f007'] ?? $cmsDefaults['f007']['default']) }}</p>
<div class="msat-facts">
<div><i class="fas fa-graduation-cap"></i><strong>{{ ($cmsValues['f008'] ?? $cmsDefaults['f008']['default']) }}</strong><small>{{ ($cmsValues['f009'] ?? $cmsDefaults['f009']['default']) }}</small>
</div>
<div><i class="fas fa-laptop"></i><strong>{{ ($cmsValues['f010'] ?? $cmsDefaults['f010']['default']) }}</strong><small>{{ ($cmsValues['f011'] ?? $cmsDefaults['f011']['default']) }}</small>
</div>
<div><i class="fas fa-clock"></i><strong>{{ ($cmsValues['f012'] ?? $cmsDefaults['f012']['default']) }}</strong><small>{{ ($cmsValues['f013'] ?? $cmsDefaults['f013']['default']) }}</small>
</div>
</div>
<p class="msat-fee">{{ ($cmsValues['f014'] ?? $cmsDefaults['f014']['default']) }}</p>
</div>
<div class="msat-form" id="msat-register">
<h2>{{ ($cmsValues['f015'] ?? $cmsDefaults['f015']['default']) }}</h2>
<p>{{ ($cmsValues['f016'] ?? $cmsDefaults['f016']['default']) }}</p>
<form method="post" action="{{ route('enquiry') }}" id="msatForm"> @csrf<input type="hidden" name="mail_from" value="MSAT 2027-28">
<input type="hidden" name="page_url" value="<?= htmlspecialchars(url()->current(), ENT_QUOTES) ?>">
<input type="hidden" name="std_class" id="msatClass">
<input type="hidden" name="std_course" id="msatCourse">
<label for="msatName">{{ ($cmsValues['f019'] ?? $cmsDefaults['f019']['default']) }}</label>
<input class="form-control" id="msatName" name="std_name" required maxlength="100" autocomplete="name" placeholder="{{ ($cmsValues['f020'] ?? $cmsDefaults['f020']['default']) }}">
<label for="msatPhone">{{ ($cmsValues['f021'] ?? $cmsDefaults['f021']['default']) }}</label>
<input class="form-control" type="tel" id="msatPhone" name="std_ph" required pattern="[0-9]{10}" maxlength="10" inputmode="numeric" autocomplete="tel-national" placeholder="{{ ($cmsValues['f022'] ?? $cmsDefaults['f022']['default']) }}">
<label for="msatTarget">{{ ($cmsValues['f023'] ?? $cmsDefaults['f023']['default']) }}</label>
<select class="form-select" id="msatTarget" required>
<option value="">{{ ($cmsValues['f024'] ?? $cmsDefaults['f024']['default']) }}</option><?php foreach ([['6–8','Foundation'],['9–10','Foundation'],['11','IIT JEE'],['11','NEET'],['12/Repeater','IIT JEE'],['12/Repeater','NEET']] as $opt): ?><option value="<?= htmlspecialchars(implode('|',$opt)) ?>">Class <?= htmlspecialchars(implode(' — ',$opt)) ?></option><?php endforeach; ?></select>
<button class="msat-btn" type="submit">{{ ($cmsValues['f026'] ?? $cmsDefaults['f026']['default']) }} <i class="fas fa-arrow-right"></i>
</button><small class="msat-note">{{ ($cmsValues['f027'] ?? $cmsDefaults['f027']['default']) }} <a href="{{ ($cmsValues['f113'] ?? $cmsDefaults['f113']['default']) }}">{{ ($cmsValues['f028'] ?? $cmsDefaults['f028']['default']) }}</a>.</small>
</form>
</div>
</div>
</div>
</section>
<section class="msat-section">
<div class="container">
<div class="msat-heading"><span>{{ ($cmsValues['f029'] ?? $cmsDefaults['f029']['default']) }}</span>
<h2>{{ ($cmsValues['f030'] ?? $cmsDefaults['f030']['default']) }}</h2>
<p>{{ ($cmsValues['f031'] ?? $cmsDefaults['f031']['default']) }}</p>
</div>
<div class="msat-slabs"><?php foreach ([[($cmsValues['f032'] ?? $cmsDefaults['f032']['default']),($cmsValues['f033'] ?? $cmsDefaults['f033']['default']),($cmsValues['f034'] ?? $cmsDefaults['f034']['default'])],[($cmsValues['f035'] ?? $cmsDefaults['f035']['default']),($cmsValues['f036'] ?? $cmsDefaults['f036']['default']),($cmsValues['f037'] ?? $cmsDefaults['f037']['default'])],[($cmsValues['f038'] ?? $cmsDefaults['f038']['default']),($cmsValues['f039'] ?? $cmsDefaults['f039']['default']),($cmsValues['f040'] ?? $cmsDefaults['f040']['default'])],[($cmsValues['f041'] ?? $cmsDefaults['f041']['default']),($cmsValues['f042'] ?? $cmsDefaults['f042']['default']),($cmsValues['f043'] ?? $cmsDefaults['f043']['default'])]] as $i=>$slab): ?><article class="msat-slab"><span class="slab-index">{{ ($cmsValues['f044'] ?? $cmsDefaults['f044']['default']) }}<?= $i+1 ?> {{ ($cmsValues['f045'] ?? $cmsDefaults['f045']['default']) }}</span><small>{{ ($cmsValues['f046'] ?? $cmsDefaults['f046']['default']) }}</small><strong><?= htmlspecialchars($slab[0], ENT_QUOTES, "UTF-8") ?></strong><span class="slab-waiver">{{ ($cmsValues['f047'] ?? $cmsDefaults['f047']['default']) }}</span>
<h3><?= htmlspecialchars($slab[1], ENT_QUOTES, "UTF-8") ?></h3>
<p><?= htmlspecialchars($slab[2], ENT_QUOTES, "UTF-8") ?></p>
</article><?php endforeach; ?></div>
<div class="table-responsive msat-table visually-hidden">
<table class="table align-middle mb-0">
<thead>
<tr><th>{{ ($cmsValues['f048'] ?? $cmsDefaults['f048']['default']) }}</th><th>{{ ($cmsValues['f049'] ?? $cmsDefaults['f049']['default']) }}</th><th>{{ ($cmsValues['f050'] ?? $cmsDefaults['f050']['default']) }}</th>
</tr>
</thead>
<tbody><?php foreach ([[($cmsValues['f033'] ?? $cmsDefaults['f033']['default']),($cmsValues['f032'] ?? $cmsDefaults['f032']['default']),($cmsValues['f034'] ?? $cmsDefaults['f034']['default'])],[($cmsValues['f036'] ?? $cmsDefaults['f036']['default']),($cmsValues['f035'] ?? $cmsDefaults['f035']['default']),($cmsValues['f037'] ?? $cmsDefaults['f037']['default'])],[($cmsValues['f039'] ?? $cmsDefaults['f039']['default']),($cmsValues['f038'] ?? $cmsDefaults['f038']['default']),($cmsValues['f040'] ?? $cmsDefaults['f040']['default'])],[($cmsValues['f042'] ?? $cmsDefaults['f042']['default']),($cmsValues['f041'] ?? $cmsDefaults['f041']['default']),($cmsValues['f043'] ?? $cmsDefaults['f043']['default'])]] as $r): ?><tr><th scope="row"><?= htmlspecialchars($r[0], ENT_QUOTES, "UTF-8") ?></th><td><strong class="msat-discount">{{ ($cmsValues['f063'] ?? $cmsDefaults['f063']['default']) }} <?= htmlspecialchars($r[1], ENT_QUOTES, "UTF-8") ?></strong></td><td><?= htmlspecialchars($r[2], ENT_QUOTES, "UTF-8") ?></td>
</tr><?php endforeach; ?></tbody>
</table>
</div>
</div>
</section>
<section class="msat-section msat-tint">
<div class="container">
<div class="msat-heading"><span>{{ ($cmsValues['f064'] ?? $cmsDefaults['f064']['default']) }}</span>
<h2>{{ ($cmsValues['f065'] ?? $cmsDefaults['f065']['default']) }}</h2>
</div>
<div class="row g-4 msat-track"><?php foreach ([[($cmsValues['f066'] ?? $cmsDefaults['f066']['default']),($cmsValues['f067'] ?? $cmsDefaults['f067']['default'])],[($cmsValues['f068'] ?? $cmsDefaults['f068']['default']),($cmsValues['f069'] ?? $cmsDefaults['f069']['default'])],[($cmsValues['f070'] ?? $cmsDefaults['f070']['default']),($cmsValues['f071'] ?? $cmsDefaults['f071']['default'])]] as $i=>$r): ?><div class="col-md-4">
<article class="msat-card">
<div class="msat-number">{{ ($cmsValues['f072'] ?? $cmsDefaults['f072']['default']) }}<?= $i+1 ?></div>
<h3><?= htmlspecialchars($r[0]) ?></h3>
<p><?= htmlspecialchars($r[1]) ?></p>
</article>
</div><?php endforeach; ?></div>
</div>
</section>
<section class="msat-section">
<div class="container">
<div class="msat-heading"><span>{{ ($cmsValues['f073'] ?? $cmsDefaults['f073']['default']) }}</span>
<h2>{{ ($cmsValues['f074'] ?? $cmsDefaults['f074']['default']) }}</h2>
</div>
<div class="row g-4"><?php foreach ([['fa-book-open',($cmsValues['f075'] ?? $cmsDefaults['f075']['default']),($cmsValues['f076'] ?? $cmsDefaults['f076']['default']),($cmsValues['f077'] ?? $cmsDefaults['f077']['default'])],['fa-atom',($cmsValues['f078'] ?? $cmsDefaults['f078']['default']),($cmsValues['f079'] ?? $cmsDefaults['f079']['default']),($cmsValues['f080'] ?? $cmsDefaults['f080']['default'])],['fa-stethoscope',($cmsValues['f081'] ?? $cmsDefaults['f081']['default']),($cmsValues['f082'] ?? $cmsDefaults['f082']['default']),($cmsValues['f083'] ?? $cmsDefaults['f083']['default'])]] as $r): ?><div class="col-md-4">
<article class="msat-card msat-course"><i class="fas <?= $r[0] ?>"></i>
<h3><?= htmlspecialchars($r[1], ENT_QUOTES, "UTF-8") ?></h3><strong><?= htmlspecialchars($r[2]) ?></strong>
<p><?= htmlspecialchars($r[3]) ?></p><a href="#msat-register">{{ ($cmsValues['f085'] ?? $cmsDefaults['f085']['default']) }}</a>
</article>
</div><?php endforeach; ?></div>
</div>
</section>
<section class="msat-section msat-tint">
<div class="container">
<div class="msat-heading"><span>{{ ($cmsValues['f086'] ?? $cmsDefaults['f086']['default']) }}</span>
<h2>{{ ($cmsValues['f087'] ?? $cmsDefaults['f087']['default']) }}</h2>
</div>
<div class="msat-faq-layout">
<aside><span>{{ ($cmsValues['f088'] ?? $cmsDefaults['f088']['default']) }}</span>
<h3>{{ ($cmsValues['f089'] ?? $cmsDefaults['f089']['default']) }}</h3>
<p>{{ ($cmsValues['f090'] ?? $cmsDefaults['f090']['default']) }}</p><a class="msat-btn" href="{{ ($cmsValues['f114'] ?? $cmsDefaults['f114']['default']) }}">{{ ($cmsValues['f091'] ?? $cmsDefaults['f091']['default']) }}</a>
</aside>
<div class="accordion msat-faq" id="msatFaq"><?php foreach ([[($cmsValues['f092'] ?? $cmsDefaults['f092']['default']),($cmsValues['f093'] ?? $cmsDefaults['f093']['default'])],[($cmsValues['f094'] ?? $cmsDefaults['f094']['default']),($cmsValues['f095'] ?? $cmsDefaults['f095']['default'])],[($cmsValues['f096'] ?? $cmsDefaults['f096']['default']),($cmsValues['f097'] ?? $cmsDefaults['f097']['default'])]] as $i=>$r): ?><div class="accordion-item">
<h3 class="accordion-header" id="msatQ<?= $i ?>">
<button class="accordion-button <?= $i ? 'collapsed':'' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#msatA<?= $i ?>" aria-expanded="<?= $i ? 'false':'true' ?>" aria-controls="msatA<?= $i ?>"><?= htmlspecialchars($r[0], ENT_QUOTES, "UTF-8") ?></button>
</h3>
<div id="msatA<?= $i ?>" class="accordion-collapse collapse <?= $i ? '':'show' ?>" aria-labelledby="msatQ<?= $i ?>" data-bs-parent="#msatFaq">
<div class="accordion-body"><?= htmlspecialchars($r[1], ENT_QUOTES, "UTF-8") ?></div>
</div>
</div><?php endforeach; ?></div>
</div>
</div>
</section>
<section class="msat-cta">
<div class="container">
<h2>{{ ($cmsValues['f106'] ?? $cmsDefaults['f106']['default']) }}</h2>
<p>{{ ($cmsValues['f107'] ?? $cmsDefaults['f107']['default']) }}</p><a class="msat-btn" href="#msat-register">{{ ($cmsValues['f108'] ?? $cmsDefaults['f108']['default']) }}</a> <a class="msat-outline" href="{{ ($cmsValues['f115'] ?? $cmsDefaults['f115']['default']) }}">{{ ($cmsValues['f109'] ?? $cmsDefaults['f109']['default']) }}</a>
</div>
</section>
<div class="msat-mobile"><a href="{{ ($cmsValues['f116'] ?? $cmsDefaults['f116']['default']) }}"><i class="fas fa-phone"></i> {{ ($cmsValues['f110'] ?? $cmsDefaults['f110']['default']) }}</a><a href="{{ ($cmsValues['f111'] ?? $cmsDefaults['f111']['default']) }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> {{ ($cmsValues['f112'] ?? $cmsDefaults['f112']['default']) }}</a>
</div>
</main><script>document.getElementById('msatForm').addEventListener('submit',function(){var v=document.getElementById('msatTarget').value.split('|');document.getElementById('msatClass').value=v[0];document.getElementById('msatCourse').value=v[1];});</script>
<?php echo view('site.common.msat_footer', get_defined_vars())->render(); ?>
