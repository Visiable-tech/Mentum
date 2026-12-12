@php
$hc = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
@endphp
<section id="hc-batches" class="hc-batches">
<div class="hc-exam-filters" role="group" aria-label="Filter by exam"><?php foreach(['all'=>'All Exams'] + collect($catalogData)->pluck('exam')->unique()->mapWithKeys(fn($exam)=>[$exam=>$exam])->all() as $k=>$v): ?><button type="button" data-exam="<?= $k ?>" aria-pressed="<?= $k==='all'?'true':'false' ?>"><?= $v ?></button><?php endforeach; ?></div>
<div class="hc-class-filters" role="group" aria-label="Filter by class">
</div>
<h2>Classroom Programme</h2>
<p class="hc-subtitle">Offline classroom learning with structured syllabus coverage, practice, tests &amp; doubt support.</p>
<div class="hc-batch-grid">
<?php $catalog=$catalogData; foreach($catalog as $slug=>$batch): $exam=$batch['exam']; $cl=$batch['class']; $label=$cl==='11'?'Class 11 + 12':($cl==='Dropper'?'Dropper':'Class '.$cl); $link=route('classroom.batch',['batch'=>$slug]); $features=$batch['card_features']??[(!empty($batch['hours']) ? $batch['hours'].' hours of classroom teaching' : ($batch['duration'] ?? 'Classroom programme')),match($exam){'NEET'=>'NEET-UG + Board preparation','IIT-JEE'=>'JEE Main + Advanced + Board preparation',default=>$batch['subjects']}]; ?>
<article class="hc-batch" data-category="<?= $hc($exam) ?>" data-class="<?= $hc($cl) ?>">
<div class="hc-batch-art"><span class="hc-offline"><i class="fas fa-map-marker-alt"></i> OFFLINE CENTRE</span><i class="fas <?= ['IIT-JEE'=>'fa-atom','NEET'=>'fa-dna','Foundation'=>'fa-book-open','Board'=>'fa-graduation-cap'][$exam] ?? 'fa-book-open' ?> hc-art-icon" aria-hidden="true"></i><span class="hc-art-word"><?= $hc($exam) ?></span>
</div>
<div class="hc-batch-body">
<div class="hc-batch-label"><?= $hc($label.' '.$exam) ?></div>
<h3><?= $hc($batch['card_title'] ?? ('Mentum '.($cl==='Dropper'?'Dropper':$cl.'th').' '.$exam)) ?></h3>
<ul><?php foreach($features as $f): ?><li><i class="far fa-check-circle"></i> <?= $hc($f) ?></li><?php endforeach; ?></ul>
<div class="hc-batch-actions">
<div><strong><?= $hc($batch['fee']??'Enquire for fee') ?></strong><small>Registration details</small>
</div>
<button type="button" class="hc-book" data-book="<?= $hc($exam) ?>" data-level="<?= $hc($cl) ?>"><?= $hc($batch['button_text'] ?? 'Enquire Now') ?></button><a href="<?= $hc($link) ?>" aria-label="Explore <?= $hc($exam) ?> courses">Explore More</a>
</div>
</div>
</article><?php endforeach; ?></div>
<p id="hc-empty" hidden>No detailed batch brochure is available for this selection. Please contact the centre.</p>
<p class="hc-note">Contact the centre for current batch details and admission information.</p>
</section>
<script>
(()=>{let exam='all',level='all';const root=document.getElementById('hc-batches');if(!root)return;const tabs=root.querySelector('.hc-class-filters'),cards=[...root.querySelectorAll('.hc-batch')];function render(){const levels=[...new Set(cards.filter(c=>exam==='all'||c.dataset.category===exam).map(c=>c.dataset.class))].sort();if(level!=='all'&&!levels.includes(level))level='all';tabs.replaceChildren();['all',...levels].forEach(v=>{const b=document.createElement('button');b.type='button';b.textContent=v==='all'?'All Classes':v==='Dropper'?v:'Class '+v;b.setAttribute('aria-pressed',String(v===level));b.onclick=()=>{level=v;render()};tabs.append(b)});let count=0;cards.forEach(c=>{c.hidden=!( (exam==='all'||c.dataset.category===exam)&&(level==='all'||c.dataset.class===level));if(!c.hidden)count++});document.getElementById('hc-empty').hidden=count>0;}root.querySelectorAll('[data-exam]').forEach(b=>b.onclick=()=>{exam=b.dataset.exam;root.querySelectorAll('[data-exam]').forEach(x=>x.setAttribute('aria-pressed',String(x===b)));render()});root.querySelectorAll('[data-book]').forEach(b=>b.onclick=()=>{if(!document.getElementById('hc-enquiry')){window.location.href=b.closest('.hc-batch').querySelector('.hc-batch-actions a').href;return;}document.getElementById('hc-course').value=b.dataset.book;document.getElementById('hc-class').value=b.dataset.level;document.getElementById('hc-enquiry').scrollIntoView({behavior:'smooth',block:'center'});document.getElementById('hc-name').focus({preventScroll:true})});render()})();
</script>
<style>#hc-batches .hc-batch-actions a{font-size:14px;line-height:1.3}#hc-batches .hc-batch-actions a:hover{color:#ffb67b}</style>
