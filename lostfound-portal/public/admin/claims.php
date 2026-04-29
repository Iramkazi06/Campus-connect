<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/claims.php';
require_once __DIR__ . '/../../includes/items.php';

lf_require_admin();

$pdo = lf_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  $claimId = (int)($_POST['claim_id'] ?? 0);
  $decision = (string)($_POST['decision'] ?? '');
  if ($claimId > 0 && in_array($decision, ['approve', 'reject'], true)) {
    try {
      $stmt = $pdo->prepare("SELECT * FROM claims WHERE id=? LIMIT 1");
      $stmt->execute([$claimId]);
      $claim = $stmt->fetch();
      if ($claim) {
        if ($decision === 'approve') {
          $stmt = $pdo->prepare("UPDATE claims SET status='Approved', decided_at=NOW(), decided_by=? WHERE id=?");
          $stmt->execute([lf_user()['id'], $claimId]);
          lf_admin_log((int)lf_user()['id'], 'CLAIM_APPROVED', 'Claim #' . $claimId . ' approved');

          // Trigger in DB will set item status to Returned. We also set it to Matched here for immediate UI if trigger is not present.
          if ((string)$claim['item_type'] === 'lost') {
            $stmt = $pdo->prepare("UPDATE lost_items SET status='Returned' WHERE id=?");
            $stmt->execute([(int)$claim['item_id']]);
          } else {
            $stmt = $pdo->prepare("UPDATE found_items SET status='Returned' WHERE id=?");
            $stmt->execute([(int)$claim['item_id']]);
          }

          $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
          $stmt->execute([(int)$claim['user_id'], 'Your claim #' . $claimId . ' was approved.']);

          lf_set_flash('success', 'Claim approved.');
        } else {
          $stmt = $pdo->prepare("UPDATE claims SET status='Rejected', decided_at=NOW(), decided_by=? WHERE id=?");
          $stmt->execute([lf_user()['id'], $claimId]);
          lf_admin_log((int)lf_user()['id'], 'CLAIM_REJECTED', 'Claim #' . $claimId . ' rejected');

          $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
          $stmt->execute([(int)$claim['user_id'], 'Your claim #' . $claimId . ' was rejected.']);

          lf_set_flash('warning', 'Claim rejected.');
        }
      }
    } catch (Throwable $e) {
      lf_set_flash('danger', 'Action failed: ' . $e->getMessage());
    }
  }
  lf_redirect('admin/claims.php');
}

lf_render_header('Approve Claims');

$rows = [];
try {
  $rows = $pdo->query("
    SELECT c.id, c.item_type, c.item_id, c.proof_details, c.status, c.created_at,
           u.name AS student_name, u.email AS student_email
    FROM claims c
    INNER JOIN users u ON u.id = c.user_id
    WHERE c.status='Pending'
    ORDER BY c.id DESC
    LIMIT 100
  ")->fetchAll();
} catch (Throwable $e) {
  $rows = [];
}
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Pending Claims</h1>
  <a class="btn btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/admin/index.php">Back</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Claim</th>
            <th>Student</th>
            <th>Proof</th>
            <th class="text-end">Decision</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No pending claims.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td>
                <div class="fw-semibold">#<?= (int)$r['id'] ?> (<?= lf_h((string)$r['item_type']) ?> #<?= (int)$r['item_id'] ?>)</div>
                <div class="small text-muted"><?= lf_h((string)$r['created_at']) ?></div>
              </td>
              <td>
                <div class="fw-semibold"><?= lf_h((string)$r['student_name']) ?></div>
                <div class="small text-muted"><?= lf_h((string)$r['student_email']) ?></div>
              </td>
              <td style="max-width: 420px">
                <div class="small"><?= nl2br(lf_h((string)$r['proof_details'])) ?></div>
              </td>
              <td class="text-end">
                <form method="post" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
                  <input type="hidden" name="claim_id" value="<?= (int)$r['id'] ?>">
                  <input type="hidden" name="decision" value="approve">
                  <button class="btn btn-sm btn-success" type="submit">Approve</button>
                </form>
                <form method="post" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
                  <input type="hidden" name="claim_id" value="<?= (int)$r['id'] ?>">
                  <input type="hidden" name="decision" value="reject">
                  <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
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

