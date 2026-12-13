<?php
// Run once from a secure deployment shell after applying database/schema.sql.
require_once __DIR__ . '/../src/bootstrap.php';
$email = strtolower(trim((string)envv('ADMIN_EMAIL')));
$password = (string)envv('ADMIN_PASSWORD');
if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<14) {
  fwrite(STDERR,"Set ADMIN_EMAIL and ADMIN_PASSWORD (minimum 14 characters).\n"); exit(1);
}
$hash=password_hash($password,PASSWORD_DEFAULT);
$stmt=db()->prepare('INSERT INTO admins(email,password_hash) VALUES(:email,:hash) ON CONFLICT(email) DO UPDATE SET password_hash=EXCLUDED.password_hash,updated_at=NOW()');
$stmt->execute(['email'=>$email,'hash'=>$hash]);
echo "Administrator account initialized for {$email}\n";
