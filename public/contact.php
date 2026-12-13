<?php
require_once __DIR__ . '/../src/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /#kontak'); exit; }
verify_csrf();
$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
if ($name === '' || mb_strlen($name)>120 || !filter_var($email,FILTER_VALIDATE_EMAIL) || mb_strlen($email)>190 || $subject === '' || mb_strlen($subject)>180 || $message === '' || mb_strlen($message)>5000) {
  flash('Mohon periksa kembali data formulir Anda.'); header('Location: /#kontak'); exit;
}
$stmt = db()->prepare('INSERT INTO contact_messages(name,email,subject,message) VALUES(:name,:email,:subject,:message)');
$stmt->execute(['name'=>$name,'email'=>$email,'subject'=>$subject,'message'=>$message]);
flash('Terima kasih. Pesan Anda berhasil dikirim.'); header('Location: /#kontak'); exit;
