<?php
require __DIR__.'/config.php';
require __DIR__.'/includes/data.php';
require __DIR__.'/includes/partials.php';

$page = strtolower(trim($_GET['page'] ?? 'home', '/'));
$isService = isset($services[$page]);

if ($isService) {
    [$title,$icon,$tagline,$intro,$bullets] = $services[$page];
    $meta = [$title, $tagline.' '.$intro];
    $view = __DIR__.'/pages/service.php';
} elseif (isset($static[$page])) {
    $meta = $static[$page];
    $view = __DIR__.'/pages/'.$page.'.php';
} else {
    http_response_code(404);
    $page = '404'; $meta = ['Page not found','The page you requested does not exist.'];
    $view = __DIR__.'/pages/404.php';
}
include __DIR__.'/includes/header.php';
include $view;
include __DIR__.'/includes/footer.php';
