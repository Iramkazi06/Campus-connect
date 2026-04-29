<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/claims.php';
require_once __DIR__ . '/../../includes/items.php';

lf_require_admin();
$pdo = lf_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  $itemType = (string)($_POST['item_type'] ?? '');
  $itemId = (int)($_POST['item_id'] ?? 0);
  $action = (string)($_POST['action'] ?? '');
  if ($itemId > 0 && in_array($itemType, ['lost', 'found'], true) && $action === 'delete') {
    try {
      if ($itemType === 'lost') {
        $stmt = $pdo->prepare("DELETE FROM lost_items WHERE id=?");
      } else {
        $stmt = $pdo->prepare("DELETE FROM found_items WHERE id=?");
      }
      $stmt->execute([$itemId]);
      lf_admin_log((int)lf_user()['id'], 'LISTING_DELETE', strtoupper($itemType) . ' #' . $itemId);
      lf_set_flash('success', 'Listing deleted.');
    } catch (Throwable $e) {
      lf_set_flash('danger', 'Delete failed: ' . $e->getMessage());
    }
  }
  lf_redirect('admin/listings.php');
}

lf_render_header('Manage Listings');

$rows = [];
try {
  $rows = $pdo->query("
    SELECT x.*, c.name AS category_name
    FROM (
      SELECT 'lost' AS item_type, id, item_name, item_date, location, status, image_path, category_id, created_at
      FROM lost_items
      UNION ALL
      SELECT 'found' AS item_type, id, item_name, item_date, location, status, image_path, category_id, created_at
      FROM found_items
    ) x
    LEFT JOIN categories c ON c.id = x.category_id
    ORDER BY x.id DESC
    LIMIT 200
  ")->fetchAll();
} catch (Throwable $e) {
  $rows = [];
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Listings</h1>
  <a class="btn btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/admin/index.php">Back</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Item</th>
            <th>Type</th>
            <th>Category</th>
            <th>Date</th>
            <th>Location</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">No listings.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <?php
              $isLost = ((string)$r['item_type'] === 'lost');
              $href = $isLost
                ? (lf_base_url() . '/lost/view.php?id=' . (int)$r['id'])
                : (lf_base_url() . '/found/view.php?id=' . (int)$r['id']);
            ?>
            <tr>
              <td>
                <div class="d-flex gap-2 align-items-center">
                  <?php if (!empty($r['image_path'])): ?>
                    <img class="item-thumb" src="<?= lf_h(lf_base_url()) ?>/uploads/<?= lf_h((string)$r['image_path']) ?>" alt="">
                  <?php else: ?>
                    <div class="item-thumb d-flex align-items-center justify-content-center bg-white text-muted">No</div>
                  <?php endif; ?>
                  <div class="fw-semibold"><?= lf_h((string)$r['item_name']) ?></div>
                </div>
              </td>
              <td><span class="badge text-bg-<?= $isLost ? 'primary' : 'success' ?>"><?= $isLost ? 'Lost' : 'Found' ?></span></td>
              <td><?= lf_h((string)($r['category_name'] ?? '')) ?></td>
              <td><?= lf_h((string)$r['item_date']) ?></td>
              <td><?= lf_h((string)$r['location']) ?></td>
              <td><span class="badge text-bg-<?= lf_h(lf_item_status_badge((string)$r['status'])) ?>"><?= lf_h((string)$r['status']) ?></span></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-dark" href="<?= lf_h($href) ?>">View</a>
                <form method="post" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
                  <input type="hidden" name="item_type" value="<?= lf_h((string)$r['item_type']) ?>">
                  <input type="hidden" name="item_id" value="<?= (int)$r['id'] ?>">
                  <input type="hidden" name="action" value="delete">
                  <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Delete this listing?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

