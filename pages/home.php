<section class="hero"><div class="w g">
 <div>
  <h1>Marketing that turns clicks into customers.</h1>
  <p>We plan, launch and measure SEO, paid media, social and content programmes built around one goal: a better return on every rupee you spend.</p>
  <div class="bt"><a class="btn" href="<?= url('contact') ?>">Get a free audit</a><a class="btn o" href="#services" data-sc="services">Explore services</a></div>
  <div class="tr"><div><b>10+</b><span>Years in market</span></div><div><b>250+</b><span>Campaigns run</span></div><div><b>92%</b><span>Client retention</span></div></div>
 </div>
 <div class="dash">
  <div class="hd">Campaign performance<span>Last 90 days, sample data</span></div>
  <svg viewBox="0 0 360 150" role="img" aria-label="Illustrative chart of campaign growth"><path d="M0 30H360M0 70H360M0 110H360" stroke="rgba(255,255,255,.1)"/><path class="ar" d="M0 118C40 112 60 100 90 92S150 84 180 66S250 52 280 32S335 14 360 8V150H0Z" fill="rgba(255,181,71,.15)"/><path d="M0 128C60 126 120 122 180 116S300 108 360 100" fill="none" stroke="#6f86b5" stroke-width="2" stroke-dasharray="4 5"/><path class="ln" pathLength="1" d="M0 118C40 112 60 100 90 92S150 84 180 66S250 52 280 32S335 14 360 8" fill="none" stroke="#ffb547" stroke-width="3.5" stroke-linecap="round"/></svg>
  <div class="lg"><span><i></i>With Growthly</span><span><i class="d"></i>Before</span></div>
  <div class="kp"><div><b>+212%</b>Leads</div><div><b>−38%</b>Cost per lead</div><div><b>+61%</b>Revenue</div></div>
  <div class="chip">Avg. ROAS<b>4.6x</b></div>
 </div>
</div></section>
<div class="mq" aria-hidden="true"><div class="mqt"><?php for($i=0;$i<2;$i++) foreach(['Google Ads','Meta Ads','Technical SEO','GA4 and Tag Manager','Remarketing','Landing pages','Conversion tracking','Content marketing','Reputation'] as $t) echo "<span>$t</span>"; ?></div></div>

<section><div class="w two">
 <div class="col"><div class="big"><div class="bars"><?php foreach([30,42,38,58,66,74,92] as $h) echo '<i style="height:'.$h.'%"></i>'; ?></div><h3>Strategy before spend.</h3><p>Audience, tracking and budget logic are mapped before a single ad goes live.</p></div><div class="sm"><b>Day 1</b>Tracking tested before any budget goes live</div></div>
 <div><h2>A growth partner built around performance</h2><p>Good marketing is a system, not a set of ads. We connect strategy, creative, technology and analytics so every campaign points at a business outcome you can measure.</p>
  <div class="vals"><?php foreach([['Analytics-first','Tracking is set up and checked before spend begins.'],['Responsive support','Questions are answered within the same working day.'],['Senior-led delivery','Experienced specialists run your account.'],['Clear ROI','Reports tie every rupee to leads and revenue.']] as $v): ?><div><h3><?= $v[0] ?></h3><p><?= $v[1] ?></p></div><?php endforeach; ?></div>
  <p style="margin-top:26px"><a class="more" href="<?= url('about') ?>">More about us</a></p></div>
</div></section>

<section class="alt" id="services"><div class="w">
 <div class="sh"><h2>Growth channels, managed with one performance mindset</h2><p>Each service has its own job. All of them connect back to profitable, measurable acquisition.</p></div>
 <?php service_cards($services); ?>
</div></section>

<section><div class="w">
 <div class="sh"><h2>A clear path from research to results</h2><p>Every programme follows the same structure, so budget, goals and performance stay aligned.</p></div>
 <div class="steps"><?php foreach([['Discover','We audit your site, audience, competitors and current performance.'],['Plan','We set channels, budgets and benchmarks tied to revenue.'],['Execute','Tracking, creative and campaigns go live after careful checks.'],['Improve','Live data guides ongoing optimisation and reporting.']] as $s): ?><div class="stp"><h3><?= $s[0] ?></h3><p><?= $s[1] ?></p></div><?php endforeach; ?></div>
</div></section>

<section class="alt"><div class="w">
 <div class="sh"><h2>Made for businesses where every lead counts</h2><p>We work best where every enquiry, signup or sale can be tracked, improved and scaled.</p></div>
 <div class="grid"><?php foreach([['Cost per lead','Finance and fintech','Lead generation for high-intent users with tight cost control.'],['Return on ad spend','E-commerce','Shopping, remarketing and conversion campaigns built around revenue.'],['Booked appointments','Healthcare','Local search, reviews and appointment-focused campaigns.'],['Qualified enquiries','B2B and services','Enquiry systems for agencies, consultants and service brands.']] as $x): ?><div class="ind"><em><?= $x[0] ?></em><h3><?= $x[1] ?></h3><p><?= $x[2] ?></p></div><?php endforeach; ?></div>
</div></section>

<section class="dk"><div class="w">
 <div class="sh"><h2 style="color:#fff">Results that show up in the numbers</h2><a class="btn o" href="<?= url('case-studies') ?>">All case studies</a></div>
 <?php case_cards($cases); ?>
</div></section>

<section><div class="w">
 <div class="sh"><h2>From the blog</h2><a class="more" href="<?= url('blog') ?>">View all articles</a></div>
 <?php post_cards(array_slice($posts,0,3)); ?>
</div></section>
<?php cta(); ?>
