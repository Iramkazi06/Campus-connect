<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/items.php';

lf_require_login();
lf_render_header('My Claims');

$pdo = lf_db();
$rows = [];

try {
  $stmt = $pdo->prepare("
    SELECT c.id, c.item_type, c.item_id, c.status, c.created_at,
      COALESCE(li.item_name, fi.item_name) AS item_name,
      COALESCE(li.item_date, fi.item_date) AS item_date,
      COALESCE(li.location, fi.location) AS location
    FROM claims c
    LEFT JOIN lost_items li ON c.item_type='lost' AND li.id=c.item_id
    LEFT JOIN found_items fi ON c.item_type='found' AND fi.id=c.item_id
    WHERE c.user_id = ?
    ORDER BY c.id DESC
    LIMIT 100
  ");
  $stmt->execute([lf_user()['id']]);
  $rows = $stmt->fetchAll();
} catch (Throwable $e) {
  $rows = [];
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">My Claims</h1>
  <a class="btn btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/search.php">Search Items</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Item</th>
            <th>Type</th>
            <th>Submitted</th>
            <th>Status</th>
            <th class="text-end">Open</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No claims yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <?php
              $isLost = ((string)$r['item_type'] === 'lost');
              $href = $isLost
                ? (lf_base_url() . '/lost/view.php?id=' . (int)$r['item_id'])
                : (lf_base_url() . '/found/view.php?id=' . (int)$r['item_id']);
              $badge = match ((string)$r['status']) {
                'Pending' => 'warning',
                'Approved' => 'success',
                'Rejected' => 'danger',
                default => 'secondary',
              };
            ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= lf_h((string)($r['item_name'] ?? ('Item #' . (int)$r['item_id']))) ?></div>
                <div class="small text-muted"><?= lf_h((string)($r['location'] ?? '')) ?> • <?= lf_h((string)($r['item_date'] ?? '')) ?></div>
              </td>
              <td><span class="badge text-bg-<?= $isLost ? 'primary' : 'success' ?>"><?= $isLost ? 'Lost' : 'Found' ?></span></td>
              <td><?= lf_h((string)$r['created_at']) ?></td>
              <td><span class="badge text-bg-<?= lf_h($badge) ?>"><?= lf_h((string)$r['status']) ?></span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="<?= lf_h($href) ?>">View</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

