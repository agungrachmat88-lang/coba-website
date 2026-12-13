<?php
require_once __DIR__ . '/../../src/bootstrap.php';
if (is_admin()) { header('Location: /admin/index.php'); exit; }
$error = null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf();
  $email = strtolower(trim((string)($_POST['email'] ?? '')));
  $stmt = db()->prepare('SELECT id,email,password_hash FROM admins WHERE email=:email');
  $stmt->execute(['email'=>$email]); $admin=$stmt->fetch();
  if ($admin && password_verify((string)($_POST['password'] ?? ''),$admin['password_hash'])) {
    session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_email']=$admin['email'];
    header('Location: /admin/index.php'); exit;
  }
  $error='Email atau kata sandi tidak sesuai.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Administrator — COBA</title><link rel="stylesheet" href="/styles.css"></head><body class="admin-body"><main class="auth-card"><a class="brand" href="/"><span class="brand-mark">C</span><span>COBA<span class="brand-dot">.</span></span></a><h1>Administrator</h1><p>Masuk untuk mengelola konten website.</p><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><label>Email<input type="email" name="email" required autocomplete="username"></label><label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label><button class="button button-dark" type="submit">Masuk <span>↗</span></button></form><a class="back-link" href="/">← Kembali ke website</a></main></body></html>
