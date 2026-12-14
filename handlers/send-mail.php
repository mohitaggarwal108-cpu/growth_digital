<?php
// Receives the contact form, validates it, sends 2 emails via PHPMailer + SMTP (no database).
require dirname(__DIR__).'/config.php';
require dirname(__DIR__).'/PHPMailer/Exception.php';
require dirname(__DIR__).'/PHPMailer/PHPMailer.php';
require dirname(__DIR__).'/PHPMailer/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function back($ok,$msg,$old=[]){ $_SESSION['flash']=['ok'=>$ok,'msg'=>$msg]; $_SESSION['old']=$ok?[]:$old; header('Location: '.url('contact').'#cf',true,303); exit; }
function clean($v,$max){ return mb_substr(trim(preg_replace('/[\r\n\t]+/',' ',(string)$v)),0,$max); }

if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: '.url('contact')); exit; }

// 1) Spam protection: CSRF token, honeypot, simple rate limit
if(!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) back(false,'Session expired. Please try again.');
if(!empty($_POST['website'])) back(true,'Thank you! Your enquiry was received.');           // bot: pretend success
if(time()-($_SESSION['last_submit'] ?? 0) < 30) back(false,'Please wait a few seconds before sending another enquiry.');

// 2) Server-side validation
$d=['name'=>clean($_POST['name']??'',80),'email'=>clean($_POST['email']??'',120),'phone'=>clean($_POST['phone']??'',20),
    'service'=>clean($_POST['service']??'',80),'message'=>mb_substr(trim((string)($_POST['message']??'')),0,2000)];
$err=[];
if(mb_strlen($d['name'])<2) $err[]='name';
if(!filter_var($d['email'],FILTER_VALIDATE_EMAIL)) $err[]='a valid email';
if(!preg_match('/^[+0-9][0-9 \-]{7,15}$/',$d['phone'])) $err[]='a valid phone number';
if(mb_strlen($d['message'])<10) $err[]='a message (10+ characters)';
if($err) back(false,'Please check: '.implode(', ',$err).'.',$d);

// 3) Send emails
function mailer(){
  $m=new PHPMailer(true);
  $m->isSMTP(); $m->Host=SMTP_HOST; $m->SMTPAuth=true; $m->Username=SMTP_USER; $m->Password=SMTP_PASS;
  $m->SMTPSecure=SMTP_SECURE; $m->Port=SMTP_PORT; $m->CharSet='UTF-8';
  $m->setFrom(MAIL_FROM,SITE_NAME); $m->isHTML(true);
  return $m;
}
try{
  // a) lead notification to the company
  $m=mailer(); $m->addAddress(MAIL_TO); $m->addReplyTo($d['email'],$d['name']);
  $m->Subject='New website enquiry: '.$d['service'].' — '.$d['name'];
  $m->Body='<h3>New enquiry</h3><table cellpadding="6">'
    .'<tr><td><b>Name</b></td><td>'.e($d['name']).'</td></tr><tr><td><b>Email</b></td><td>'.e($d['email']).'</td></tr>'
    .'<tr><td><b>Phone</b></td><td>'.e($d['phone']).'</td></tr><tr><td><b>Service</b></td><td>'.e($d['service']).'</td></tr>'
    .'<tr><td valign="top"><b>Message</b></td><td>'.nl2br(e($d['message'])).'</td></tr></table>'
    .'<p style="color:#888">IP: '.e($_SERVER['REMOTE_ADDR']??'').' · '.date('d M Y H:i').'</p>';
  $m->AltBody="Name: {$d['name']}\nEmail: {$d['email']}\nPhone: {$d['phone']}\nService: {$d['service']}\n\n{$d['message']}";
  $m->send();

  // b) acknowledgement to the visitor
  $a=mailer(); $a->addAddress($d['email'],$d['name']); $a->addReplyTo(MAIL_TO,SITE_NAME);
  $a->Subject='We received your enquiry — '.SITE_NAME;
  $a->Body='<p>Hi '.e($d['name']).',</p><p>Thank you for contacting '.e(SITE_NAME).'. We have received your enquiry about <b>'.e($d['service']).'</b> and will get back to you within one business day.</p><p>Regards,<br>'.e(SITE_NAME).'<br>'.e(CONTACT_PHONE).'</p>';
  $a->AltBody='Hi '.$d['name'].", thank you for contacting ".SITE_NAME.". We will reply within one business day.";
  $a->send();

  $_SESSION['last_submit']=time(); unset($_SESSION['csrf']);
  back(true,'Thank you! Your enquiry was received — we’ll be in touch within one business day.');
}catch(Exception $ex){
  error_log('Mail error: '.$ex->getMessage());
  back(false,'Sorry, we could not send your message right now. Please email '.CONTACT_EMAIL.' or use WhatsApp.',$d);
}
