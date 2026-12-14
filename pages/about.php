<?php page_head('About Us','A performance-driven digital growth partner.'); ?>
<section><div class="w two" style="align-items:start">
 <div><h2>Creativity, technology and performance in one system</h2>
  <p>We help businesses build a strong online presence through SEO, paid media, social, content and analytics. Every brand has different goals, audiences and challenges, so we build customised plans instead of one-size-fits-all packages.</p>
  <p>Our strategists, designers, developers and analysts work as an extension of your team, with transparent reporting and no surprises.</p></div>
 <div class="grid" style="grid-template-columns:1fr"><?php foreach([['Our mission','Make digital marketing accountable, transparent and profitable.'],['Our approach','Research first, test fast, scale what works.'],['Our promise','Clear reporting and honest recommendations.']] as $a): ?><div class="card"><h3><?= $a[0] ?></h3><p style="margin:0"><?= $a[1] ?></p></div><?php endforeach; ?></div>
</div></section>
<section class="alt"><div class="w"><div class="sh"><h2>The team behind your account</h2></div>
 <div class="grid"><?php foreach([['HS','Head of Strategy','Leads channel planning and growth roadmaps.'],['SL','SEO Lead','Technical audits, content and authority building.'],['PM','Performance Manager','Paid media across search and social.'],['AL','Analytics Lead','Tracking, dashboards and attribution.']] as $t): ?><div class="card"><div class="av"><?= $t[0] ?></div><h3><?= $t[1] ?></h3><p style="margin:0"><?= $t[2] ?></p></div><?php endforeach; ?></div>
</div></section>
<?php cta(); ?>
