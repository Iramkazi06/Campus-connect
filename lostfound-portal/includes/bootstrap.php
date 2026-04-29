<?php
declare(strict_types=1);

session_start();

function lf_config(): array {
  static $cfg = null;
  if ($cfg !== null) return $cfg;

  $base = require __DIR__ . '/../config/config.php';
  $localPath = __DIR__ . '/../config/local.php';
  if (is_file($localPath)) {
    $local = require $localPath;
    // shallow merge is enough for this project
    $cfg = array_replace_recursive($base, $local);
  } else {
    $cfg = $base;
  }
  return $cfg;
}

function lf_base_url(): string {
  return rtrim(lf_config()['app']['base_url'], '/');
}

function lf_redirect(string $path): void {
  $to = $path;
  if (!str_starts_with($to, 'http://') && !str_starts_with($to, 'https://')) {
    $to = lf_base_url() . '/' . ltrim($path, '/');
  }
  header('Location: ' . $to);
  exit;
}

function lf_set_flash(string $type, string $message): void {
  $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function lf_get_flash(): ?array {
  if (!isset($_SESSION['flash'])) return null;
  $f = $_SESSION['flash'];
  unset($_SESSION['flash']);
  return $f;
}

function lf_csrf_token(): string {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function lf_csrf_validate(): void {
  $sent = $_POST['csrf_token'] ?? '';
  $ok = is_string($sent) && hash_equals($_SESSION['csrf_token'] ?? '', $sent);
  if (!$ok) {
    http_response_code(400);
    exit('Invalid CSRF token');
  }
}

function lf_user(): ?array {
  return $_SESSION['user'] ?? null;
}

function lf_require_login(): void {
  if (!lf_user()) {
    lf_set_flash('warning', 'Please log in to continue.');
    lf_redirect('auth/login.php');
  }
}

function lf_require_admin(): void {
  $u = lf_user();
  if (!$u || ($u['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Forbidden');
  }
}

