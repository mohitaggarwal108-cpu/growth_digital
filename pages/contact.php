<?php
page_head('Contact Us','Tell us about your goals — we’ll reply within one business day.');
$flash = $_SESSION['flash'] ?? null; $old = $_SESSION['old'] ?? []; unset($_SESSION['flash'],$_SESSION['old']);
$sel = $old['service'] ?? ($_GET['service'] ?? '');
?>
<section><div class="w two" style="align-items:start">
 <form id="cf" method="post" action="<?= url('handlers/send-mail.php') ?>" novalidate>
  <?php if($flash): ?><div class="alert alert-<?= $flash['ok']?'success':'danger' ?>" role="alert"><?= e($flash['msg']) ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
  <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
  <div><label for="name">Full name</label><input id="name" name="name" value="<?= e($old['name'] ?? '') ?>" required minlength="2" maxlength="80" autocomplete="name"></div>
  <div><label for="email">Email</label><input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required maxlength="120" autocomplete="email"></div>
  <div><label for="phone">Phone</label><input type="tel" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" required pattern="[+0-9][0-9 \-]{7,15}" autocomplete="tel"></div>
  <div><label for="service">Service interested in</label><select id="service" name="service"><?php foreach($services as $s): ?><option <?= $sel===$s[0]?'selected':'' ?>><?= e($s[0]) ?></option><?php endforeach; ?></select></div>
  <div><label for="message">Message</label><textarea id="message" name="message" rows="5" required minlength="10" maxlength="2000"><?= e($old['message'] ?? '') ?></textarea></div>
  <button class="btn" type="submit">Send enquiry</button>
 </form>
 <div><h2>Get in touch</h2><div class="grid" style="grid-template-columns:1fr">
  <div class="card"><h3>Phone and WhatsApp</h3><p style="margin:0"><?= e(CONTACT_PHONE) ?></p></div>
  <div class="card"><h3>Email</h3><p style="margin:0"><?= e(CONTACT_EMAIL) ?></p></div>
  <div class="card"><h3>Office</h3><p style="margin:0"><?= e(ADDRESS) ?></p></div></div></div>
</div></section>
