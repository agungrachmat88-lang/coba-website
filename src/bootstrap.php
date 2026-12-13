<?php
declare(strict_types=1);

session_set_cookie_params([
  'httponly' => true,
  'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (getenv('APP_ENV') === 'production'),
  'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function envv(string $key, ?string $default = null): ?string {
  $v = getenv($key);
  return $v === false || $v === '' ? $default : $v;
}
function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;
  $host = envv('DB_HOST'); $name = envv('DB_NAME', 'postgres');
  $user = envv('DB_USER'); $pass = envv('DB_PASSWORD');
  if (!$host || !$user || !$pass) throw new RuntimeException('Database environment is not configured.');
  $port = envv('DB_PORT', '5432');
  $dsn = "pgsql:host={$host};port={$port};dbname={$name};sslmode=" . envv('DB_SSLMODE','require');
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
  return $pdo;
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
}
function verify_csrf(): void {
  $sent = $_POST['_csrf'] ?? '';
  if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
    http_response_code(419); exit('Sesi formulir kedaluwarsa. Muat ulang halaman.');
  }
}
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void {
  if (!is_admin()) { header('Location: /admin/login.php'); exit; }
}
function site_content(): array {
  $rows = db()->query('SELECT content_key, content_value FROM site_content')->fetchAll();
  $out = [];
  foreach ($rows as $row) $out[$row['content_key']] = $row['content_value'];
  return $out;
}
function flash(?string $message = null): ?string {
  if ($message !== null) { $_SESSION['flash'] = $message; return null; }
  $value = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $value;
}
