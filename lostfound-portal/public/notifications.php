<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/db.php';

lf_require_login();
lf_render_header('Notifications');

$pdo = lf_db();
$rows = [];

try {
  $stmt = $pdo->prepare("
    SELECT id, message, is_read, created_at
    FROM notifications
    WHERE user_id = ? OR user_id IS NULL
    ORDER BY id DESC
    LIMIT 100
  ");
  $stmt->execute([lf_user()['id']]);
  $rows = $stmt->fetchAll();

  $pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=? AND is_read=0")->execute([lf_user()['id']]);
} catch (Throwable $e) {
  $rows = [];
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Notifications</h1>
  <a class="btn btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/index.php">Back</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Message</th>
            <th style="width: 180px">Date</th>
            <th style="width: 110px">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="3" class="text-center text-muted py-4">No notifications.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= lf_h((string)$r['message']) ?></td>
              <td><?= lf_h((string)$r['created_at']) ?></td>
              <td>
                <?php if ((int)$r['is_read'] === 1): ?>
                  <span class="badge text-bg-secondary">Read</span>
                <?php else: ?>
                  <span class="badge text-bg-primary">New</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

