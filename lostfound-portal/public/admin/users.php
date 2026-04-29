<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/claims.php';
require_once __DIR__ . '/../../includes/db.php';

lf_require_admin();
$pdo = lf_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  $userId = (int)($_POST['user_id'] ?? 0);
  $action = (string)($_POST['action'] ?? '');
  if ($userId > 0 && in_array($action, ['disable', 'enable'], true)) {
    try {
      $status = $action === 'disable' ? 'disabled' : 'active';
      $stmt = $pdo->prepare("UPDATE users SET status=? WHERE id=? AND role<>'admin'");
      $stmt->execute([$status, $userId]);
      lf_admin_log((int)lf_user()['id'], 'USER_STATUS', 'User #' . $userId . ' -> ' . $status);
      lf_set_flash('success', 'User updated.');
    } catch (Throwable $e) {
      lf_set_flash('danger', 'Action failed: ' . $e->getMessage());
    }
  }
  lf_redirect('admin/users.php');
}

lf_render_header('Manage Users');

$rows = [];
try {
  $rows = $pdo->query("SELECT id, name, email, role, status, created_at FROM users ORDER BY id DESC LIMIT 200")->fetchAll();
} catch (Throwable $e) {
  $rows = [];
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Users</h1>
  <a class="btn btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/admin/index.php">Back</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>User</th>
            <th>Role</th>
            <th>Status</th>
            <th>Created</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No users.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= lf_h((string)$r['name']) ?></div>
                <div class="small text-muted"><?= lf_h((string)$r['email']) ?></div>
              </td>
              <td><span class="badge text-bg-<?= ((string)$r['role'] === 'admin') ? 'dark' : 'secondary' ?>"><?= lf_h((string)$r['role']) ?></span></td>
              <td><?= lf_h((string)$r['status']) ?></td>
              <td><?= lf_h((string)$r['created_at']) ?></td>
              <td class="text-end">
                <?php if ((string)$r['role'] !== 'admin'): ?>
                  <?php if ((string)$r['status'] === 'active'): ?>
                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
                      <input type="hidden" name="user_id" value="<?= (int)$r['id'] ?>">
                      <input type="hidden" name="action" value="disable">
                      <button class="btn btn-sm btn-outline-danger" type="submit">Disable</button>
                    </form>
                  <?php else: ?>
                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
                      <input type="hidden" name="user_id" value="<?= (int)$r['id'] ?>">
                      <input type="hidden" name="action" value="enable">
                      <button class="btn btn-sm btn-outline-success" type="submit">Enable</button>
                    </form>
                  <?php endif; ?>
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

