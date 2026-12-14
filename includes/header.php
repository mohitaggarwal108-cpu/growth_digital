<?php $pageTitle = $meta[0].' | '.SITE_NAME; $canon = SITE_URL.($page==='home'?'/':'/'.$page); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($meta[1]) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>"><meta property="og:description" content="<?= e($meta[1]) ?>"><meta property="og:type" content="website"><meta property="og:url" content="<?= e($canon) ?>">
<?php if(GSC_VERIFICATION): ?><meta name="google-site-verification" content="<?= e(GSC_VERIFICATION) ?>"><?php endif; ?>
<?php if($page==='404'): ?><meta name="robots" content="noindex"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>?v=2" rel="stylesheet">
<?php if(GA_ID): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GA_ID) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= e(GA_ID) ?>');</script>
<?php endif; ?>
</head>
<body>
<header><div class="w nav">
 <a class="logo" href="<?= url() ?>"><?= logo_mark() ?>Growthly<b>.</b>Digital</a>
 <button class="burger" id="bg" aria-label="Menu" aria-expanded="false">☰</button>
 <nav id="nv">
  <?php
  $link = fn($s,$t)=>'<a href="'.url($s==='home'?'':$s).'"'.($page===$s?' class="on"':'').'>'.$t.'</a>';
  echo $link('home','Home'), $link('about','About');
  ?>
  <div class="dd"><button type="button"<?= $isService?' class="on"':'' ?>>Services ▾</button><div class="menu">
   <h4>Main services</h4>
   <?php $i=0; foreach($services as $slug=>$s): if($i===4) echo '<h4>Additional services</h4>'; $i++; ?><a href="<?= url($slug) ?>"><?= e($s[0]) ?></a><?php endforeach; ?>
  </div></div>
  <?= $link('case-studies','Case studies') ?>
  <div class="dd"><button type="button">Resources ▾</button><div class="menu"><a href="<?= url('blog') ?>">Blog</a><a href="<?= url('faq') ?>">FAQ</a><a href="<?= url('contact') ?>">Contact</a></div></div>
  <a href="<?= url('contact') ?>" class="btn">Start a campaign</a>
 </nav>
</div></header>
<main>
