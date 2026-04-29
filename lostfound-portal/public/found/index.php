<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/db.php';

lf_render_header('Found Items');

$pdo = lf_db();
$rows = [];
try {
  $sql = "
    SELECT fi.id, fi.item_name, fi.item_date, fi.location, fi.status, fi.image_path,
           c.name AS category_name, u.name AS reported_by
    FROM found_items fi
    INNER JOIN categories c ON c.id = fi.category_id
    INNER JOIN users u ON u.id = fi.user_id
    ORDER BY fi.id DESC
    LIMIT 50
  ";
  $rows = $pdo->query($sql)->fetchAll();
} catch (Throwable $e) {
  $rows = [];
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Found Items</h1>
  <a class="btn btn-success" href="<?= lf_h(lf_base_url()) ?>/found/create.php">Add Found Item</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Item</th>
            <th>Category</th>
            <th>Date</th>
            <th>Location</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No found items yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td>
                <div class="d-flex gap-2 align-items-center">
                  <?php if (!empty($r['image_path'])): ?>
                    <img class="item-thumb" src="<?= lf_h(lf_base_url()) ?>/uploads/<?= lf_h((string)$r['image_path']) ?>" alt="">
                  <?php else: ?>
                    <div class="item-thumb d-flex align-items-center justify-content-center bg-white text-muted">No</div>
                  <?php endif; ?>
                  <div>
                    <div class="fw-semibold"><?= lf_h((string)$r['item_name']) ?></div>
                    <div class="small text-muted">Reported by <?= lf_h((string)$r['reported_by']) ?></div>
                  </div>
                </div>
              </td>
              <td><?= lf_h((string)$r['category_name']) ?></td>
              <td><?= lf_h((string)$r['item_date']) ?></td>
              <td><?= lf_h((string)$r['location']) ?></td>
              <td><span class="badge text-bg-<?= lf_h(lf_item_status_badge((string)$r['status'])) ?>"><?= lf_h((string)$r['status']) ?></span></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-dark" href="<?= lf_h(lf_base_url()) ?>/found/view.php?id=<?= (int)$r['id'] ?>">View</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

