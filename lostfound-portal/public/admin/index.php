<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/db.php';

lf_require_admin();
lf_render_header('Admin Dashboard');

$pdo = lf_db();
$stats = [
  'users' => 0,
  'lost' => 0,
  'found' => 0,
  'claims_pending' => 0,
];

try {
  $stats['users'] = (int)$pdo->query("SELECT COUNT(*) AS c FROM users")->fetch()['c'];
  $stats['lost'] = (int)$pdo->query("SELECT COUNT(*) AS c FROM lost_items")->fetch()['c'];
  $stats['found'] = (int)$pdo->query("SELECT COUNT(*) AS c FROM found_items")->fetch()['c'];
  $stats['claims_pending'] = (int)$pdo->query("SELECT COUNT(*) AS c FROM claims WHERE status='Pending'")->fetch()['c'];
} catch (Throwable $e) {
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Admin Dashboard</h1>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-dark" href="<?= lf_h(lf_base_url()) ?>/admin/claims.php">Review Claims</a>
    <a class="btn btn-outline-dark" href="<?= lf_h(lf_base_url()) ?>/admin/listings.php">Manage Listings</a>
    <a class="btn btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/admin/users.php">Manage Users</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Users</div>
      <div class="h4 m-0"><?= (int)$stats['users'] ?></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Lost Listings</div>
      <div class="h4 m-0"><?= (int)$stats['lost'] ?></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Found Listings</div>
      <div class="h4 m-0"><?= (int)$stats['found'] ?></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body">
      <div class="text-muted small">Pending Claims</div>
      <div class="h4 m-0"><?= (int)$stats['claims_pending'] ?></div>
    </div></div>
  </div>
</div>

<?php lf_render_footer(); ?>
