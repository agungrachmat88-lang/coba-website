<?php
require_once __DIR__ . '/../../src/bootstrap.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit; }
verify_csrf();
$allowed=['hero_title'=>500,'hero_description'=>2000,'about_title'=>500,'about_description'=>3000,'contact_email'=>190];
$stmt=db()->prepare('INSERT INTO site_content(content_key,content_value,updated_at) VALUES(:k,:v,NOW()) ON CONFLICT(content_key) DO UPDATE SET content_value=EXCLUDED.content_value,updated_at=NOW()');
foreach($allowed as $key=>$max) {
  $value=trim((string)($_POST[$key]??''));
  if ($value==='' || mb_strlen($value)>$max) { flash('Ada konten kosong atau melebihi batas.'); header('Location: /admin/index.php'); exit; }
  if ($key==='contact_email' && !filter_var($value,FILTER_VALIDATE_EMAIL)) { flash('Format email kontak tidak valid.'); header('Location: /admin/index.php'); exit; }
  $stmt->execute(['k'=>$key,'v'=>$value]);
}
flash('Konten berhasil diperbarui.'); header('Location: /admin/index.php'); exit;
