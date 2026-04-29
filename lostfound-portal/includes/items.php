<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function lf_categories(): array {
  $pdo = lf_db();
  $rows = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
  return $rows ?: [];
}

function lf_upload_image(array $file): ?string {
  if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
  if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Image upload failed.');

  $maxBytes = 2 * 1024 * 1024;
  if (($file['size'] ?? 0) > $maxBytes) throw new RuntimeException('Image too large (max 2MB).');

  $tmp = (string)$file['tmp_name'];
  $info = @getimagesize($tmp);
  if (!$info) throw new RuntimeException('Invalid image file.');

  $mime = (string)($info['mime'] ?? '');
  $ext = match ($mime) {
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    default => '',
  };
  if ($ext === '') throw new RuntimeException('Only JPG/PNG/WEBP images are allowed.');

  $name = bin2hex(random_bytes(12)) . '.' . $ext;
  $destDir = __DIR__ . '/../uploads';
  $destPath = $destDir . '/' . $name;
  if (!is_dir($destDir)) @mkdir($destDir, 0777, true);
  if (!move_uploaded_file($tmp, $destPath)) throw new RuntimeException('Could not save uploaded image.');

  return $name;
}

function lf_item_status_badge(string $status): string {
  return match ($status) {
    'Open' => 'primary',
    'Matched' => 'warning',
    'Returned' => 'success',
    default => 'secondary',
  };
}

