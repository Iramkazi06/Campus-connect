<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/items.php';

$pdo = lf_db();
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  http_response_code(400);
  exit('Invalid id');
}

$row = null;
try {
  $stmt = $pdo->prepare("
    SELECT fi.*, c.name AS category_name, u.name AS reported_by, u.email AS reporter_email
    FROM found_items fi
    INNER JOIN categories c ON c.id = fi.category_id
    INNER JOIN users u ON u.id = fi.user_id
    WHERE fi.id = ?
    LIMIT 1
  ");
  $stmt->execute([$id]);
  $row = $stmt->fetch();
} catch (Throwable $e) {
  $row = null;
}

if (!$row) {
  http_response_code(404);
  exit('Not found');
}

lf_render_header('Found Item');
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Found Item Details</h1>
  <a class="btn btn-sm btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/found/index.php">Back</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <?php if (!empty($row['image_path'])): ?>
          <img class="w-100 rounded" src="<?= lf_h(lf_base_url()) ?>/uploads/<?= lf_h((string)$row['image_path']) ?>" alt="">
        <?php else: ?>
          <div class="border rounded bg-white text-muted p-5 text-center">No image</div>
        <?php endif; ?>
      </div>
      <div class="col-md-8">
        <div class="d-flex align-items-start justify-content-between gap-3">
          <div>
            <div class="h5 mb-1"><?= lf_h((string)$row['item_name']) ?></div>
            <div class="text-muted"><?= lf_h((string)$row['category_name']) ?></div>
          </div>
          <span class="badge text-bg-<?= lf_h(lf_item_status_badge((string)$row['status'])) ?> align-self-start">
            <?= lf_h((string)$row['status']) ?>
          </span>
        </div>
        <hr>
        <div class="row g-2">
          <div class="col-sm-6"><div class="text-muted small">Date</div><div><?= lf_h((string)$row['item_date']) ?></div></div>
          <div class="col-sm-6"><div class="text-muted small">Location</div><div><?= lf_h((string)$row['location']) ?></div></div>
          <div class="col-12"><div class="text-muted small">Description</div><div><?= nl2br(lf_h((string)$row['description'])) ?></div></div>
        </div>
        <hr>
        <div class="text-muted small">Reported by</div>
        <div><?= lf_h((string)$row['reported_by']) ?> (<?= lf_h((string)$row['reporter_email']) ?>)</div>
        <div class="mt-3 d-flex gap-2 flex-wrap">
          <a class="btn btn-outline-dark" href="<?= lf_h(lf_base_url()) ?>/claim/create.php?type=found&id=<?= (int)$row['id'] ?>">Claim This Item</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

