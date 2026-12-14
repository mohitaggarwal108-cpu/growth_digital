<?php page_head($title,$tagline); ?>
<section><div class="w sv">
 <div><h2><?= e($title) ?> built for results</h2><p><?= e($intro) ?></p>
  <h3 style="margin-top:28px">What is included</h3><ul class="ck"><?php foreach($bullets as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
  <a class="btn" href="<?= url('contact') ?>?service=<?= urlencode($title) ?>">Discuss <?= e($title) ?></a></div>
 <aside class="side">
  <div class="card"><div class="ic"><?= ico($page) ?></div><h3>All services</h3><?php foreach($services as $slug=>$s): ?><a href="<?= url($slug) ?>"<?= $slug===$page?' class="on"':'' ?>><?= e($s[0]) ?></a><?php endforeach; ?></div>
  <div class="cta" style="padding:26px;display:block"><h3 style="color:#fff">Not sure where to start?</h3><p style="margin-bottom:16px">Get a free audit and a clear list of priorities.</p><a class="btn" href="<?= url('contact') ?>">Get a free audit</a></div>
 </aside>
</div></section>
<section class="alt"><div class="w"><div class="sh"><h2>Explore other services</h2></div>
<?php service_cards(array_slice(array_diff_key($services,[$page=>1]),0,4,true)); ?></div></section>
<?php cta(); ?>
