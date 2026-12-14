</main>
<footer><div class="w"><div class="f4">
 <div><a class="logo" href="<?= url() ?>"><?= logo_mark() ?>Growthly<b>.</b>Digital</a><p>A performance marketing agency. We plan, launch and measure campaigns that turn attention into measurable revenue.</p></div>
 <div><h3>Quick links</h3>
  <?php foreach(['about'=>'About','case-studies'=>'Case studies','blog'=>'Blog','faq'=>'FAQ','contact'=>'Contact'] as $s=>$t): ?><a href="<?= url($s) ?>"><?= $t ?></a><?php endforeach; ?></div>
 <div><h3>Services</h3>
  <?php foreach(array_slice($services,0,6,true) as $slug=>$s): ?><a href="<?= url($slug) ?>"><?= e($s[0]) ?></a><?php endforeach; ?></div>
 <div><h3>Contact</h3>
  <a href="tel:<?= e(preg_replace('/\s/','',CONTACT_PHONE)) ?>"><?= e(CONTACT_PHONE) ?></a>
  <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>
  <p style="margin-top:6px"><?= e(ADDRESS) ?></p></div>
</div>
<div class="fb"><span>© <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</span><span><a href="<?= url('privacy-policy') ?>" style="display:inline;margin-right:16px">Privacy policy</a><a href="<?= url('terms-and-conditions') ?>" style="display:inline">Terms &amp; conditions</a></span></div>
</div></footer>
<a class="wa" target="_blank" rel="noopener" href="https://wa.me/<?= e(WHATSAPP) ?>?text=<?= rawurlencode('Hi, I would like to know more about your services') ?>">WhatsApp us</a>
<script src="<?= url('assets/js/main.js') ?>?v=2"></script>
</body>
</html>
