<?php
require_once __DIR__ . '/../../src/bootstrap.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit; }
verify_csrf(); $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT); $status=$_POST['status']??'';
if (!$id || !in_array($status,['new','read','replied','archived'],true)) { http_response_code(400); exit('Permintaan tidak valid.'); }
$stmt=db()->prepare('UPDATE contact_messages SET status=:status WHERE id=:id'); $stmt->execute(['status'=>$status,'id'=>$id]);
flash('Status pesan diperbarui.'); header('Location: /admin/index.php'); exit;
