<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/db.php';

lf_render_header('Home');

$pdo = lf_db();
$stats = [
  'lost_open' => 0,
  'found_open' => 0,
  'claims_pending' => 0,
];

try {
  $stats['lost_open'] = (int)$pdo->query("SELECT COUNT(*) AS c FROM lost_items WHERE status='Open'")->fetch()['c'];
  $stats['found_open'] = (int)$pdo->query("SELECT COUNT(*) AS c FROM found_items WHERE status='Open'")->fetch()['c'];
  $stats['claims_pending'] = (int)$pdo->query("SELECT COUNT(*) AS c FROM claims WHERE status='Pending'")->fetch()['c'];
} catch (Throwable $e) {
  // Database not set up yet; show the UI anyway.
}
?>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h3 mb-2">Lost & Found Campus Portal</h1>
        <p class="text-muted mb-3">
          Report lost or found items, search matches, and claim ownership.
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-primary" href="<?= lf_h(lf_base_url()) ?>/lost/create.php">Report Lost Item</a>
          <a class="btn btn-success" href="<?= lf_h(lf_base_url()) ?>/found/create.php">Report Found Item</a>
          <a class="btn btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/search.php">Search Items</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h6 text-muted mb-3">Quick Stats</h2>
        <div class="d-flex justify-content-between"><span>Lost (Open)</span><span class="fw-semibold"><?= (int)$stats['lost_open'] ?></span></div>
        <div class="d-flex justify-content-between"><span>Found (Open)</span><span class="fw-semibold"><?= (int)$stats['found_open'] ?></span></div>
        <div class="d-flex justify-content-between"><span>Claims (Pending)</span><span class="fw-semibold"><?= (int)$stats['claims_pending'] ?></span></div>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

