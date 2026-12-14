<?php
// ===== SITE CONFIGURATION — edit these values =====
session_start();
define('SITE_NAME',  'Growthly Digital');
define('SITE_URL',   'https://www.yourdomain.com'); // no trailing slash (used in sitemap & canonical)
define('BASE_PATH',  '');                           // '' if site is in domain root, '/subfolder' otherwise
define('CONTACT_EMAIL', 'hello@yourdomain.com');
define('CONTACT_PHONE', '+91 00000 00000');
define('ADDRESS', 'Your office address, City, India');
define('WHATSAPP', '910000000000');                 // country code + number, digits only
define('GA_ID', '');                                // e.g. G-XXXXXXXXXX
define('GSC_VERIFICATION', '');                     // Search Console meta content value

// SMTP (Gmail App Password or your company SMTP from cPanel)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');                       // 'tls' (587) or 'ssl' (465)
define('SMTP_USER', 'youraccount@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('MAIL_FROM', 'youraccount@gmail.com');       // should match SMTP_USER for most hosts
define('MAIL_TO',   CONTACT_EMAIL);                 // where new leads are delivered

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p=''){ return BASE_PATH . '/' . ltrim($p, '/'); }
function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
