<?php
require __DIR__.'/includes/data.php';
$cfg = file_get_contents(__DIR__.'/config.php');
preg_match("/define\('SITE_URL',\s*'([^']+)'/",$cfg,$m); $base=$m[1] ?? '';
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>',"\n",'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',"\n";
foreach(array_merge(array_keys($static),array_keys($services)) as $s){
  if($s==='home') $loc=$base.'/'; else $loc=$base.'/'.$s;
  echo "<url><loc>$loc</loc><changefreq>monthly</changefreq><priority>".($s==='home'?'1.0':'0.7')."</priority></url>\n";
}
echo '</urlset>';
