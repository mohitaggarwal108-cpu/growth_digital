<?php page_head('Frequently Asked Questions','Quick answers to common questions.'); ?>
<section><div class="w" style="max-width:800px"><?php foreach($faqs as $i=>$f): ?>
 <details<?= $i===0?' open':'' ?>><summary><?= e($f[0]) ?></summary><p><?= e($f[1]) ?></p></details><?php endforeach; ?></div></section>
<script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],$faqs)], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG) ?></script>
<?php cta(); ?>
