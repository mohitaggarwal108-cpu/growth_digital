<?php
function logo_mark(){ return '<svg viewBox="0 0 26 26" aria-hidden="true"><rect x="2" y="14" width="6" height="10" rx="2"/><rect x="10" y="8" width="6" height="16" rx="2"/><rect x="18" y="2" width="6" height="22" rx="2"/></svg>'; }
function ico($slug){
  $p=['seo-services'=>'<circle cx="11" cy="11" r="6"/><path d="M16 16l5 5"/>','digital-marketing'=>'<path d="M3 17l6-6 4 4 8-8M15 7h6v6"/>','brand-management'=>'<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1 6.2-5.5-3-5.5 3 1-6.2L3 9.6l6.2-.9z"/>','analytics-services'=>'<path d="M4 20V10M10 20V4M16 20v-7M2 20h20"/>','social-media-marketing'=>'<circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8.2 10.8l7.6-3.6M8.2 13.2l7.6 3.6"/>','ppc'=>'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r=".8"/>','content-marketing'=>'<path d="M4 20l1-4L16 5l3 3L8 19zM14 7l3 3"/>','online-reputation-management'=>'<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5 5-5"/>'];
  return '<svg viewBox="0 0 24 24" aria-hidden="true">'.($p[$slug] ?? '').'</svg>';
}
function page_head($title,$sub){ ?>
<section class="hero ph"><div class="w">
 <div class="crumb"><a href="<?= url() ?>">Home</a> / <?= e($title) ?></div>
 <h1><?= e($title) ?></h1><p><?= e($sub) ?></p>
 <a class="btn" href="<?= url('contact') ?>">Get a free audit</a>
</div></section>
<?php }
function cta(){ ?>
<section><div class="w"><div class="cta">
 <div><h2>Ready to grow with data-backed marketing?</h2><p>Book a free audit and see what to fix first.</p></div>
 <a class="btn" href="<?= url('contact') ?>">Get a free audit</a>
</div></div></section>
<?php }
function service_cards($list){ ?>
<div class="grid"><?php foreach($list as $slug=>$s): ?>
 <a class="card" href="<?= url($slug) ?>"><div class="ic"><?= ico($slug) ?></div><h3><?= e($s[0]) ?></h3><p><?= e($s[2]) ?></p><span class="more">Learn more</span></a>
<?php endforeach; ?></div>
<?php }
function case_cards($cases,$dark=false){ ?>
<div class="grid"><?php foreach($cases as $c): ?>
 <article class="card"><span class="pill"><?= e($c[0]) ?></span><div class="m" style="margin-top:14px"><?= e($c[1]) ?></div><h3 style="margin-top:6px"><?= e($c[2]) ?></h3><p style="margin:0"><?= e($c[3]) ?></p></article>
<?php endforeach; ?></div>
<?php }
function post_cards($posts){ ?>
<div class="grid"><?php foreach($posts as $p): ?>
 <article class="card"><span class="pill"><?= e($p[0]) ?></span><h3 style="margin-top:12px"><?= e($p[1]) ?></h3><p style="margin:0"><?= e($p[2]) ?></p></article>
<?php endforeach; ?></div>
<?php }
