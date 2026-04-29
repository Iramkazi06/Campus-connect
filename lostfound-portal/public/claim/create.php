<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/claims.php';
require_once __DIR__ . '/../../includes/items.php';

lf_require_login();

$type = (string)($_GET['type'] ?? '');
$id = (int)($_GET['id'] ?? 0);
if (!in_array($type, ['lost', 'found'], true) || $id <= 0) {
  http_response_code(400);
  exit('Invalid claim request.');
}

$pdo = lf_db();
$item = null;

try {
  if ($type === 'lost') {
    $stmt = $pdo->prepare("
      SELECT li.id, li.item_name, li.item_date, li.location, li.status, li.image_path, c.name AS category_name
      FROM lost_items li
      LEFT JOIN categories c ON c.id = li.category_id
      WHERE li.id = ?
      LIMIT 1
    ");
  } else {
    $stmt = $pdo->prepare("
      SELECT fi.id, fi.item_name, fi.item_date, fi.location, fi.status, fi.image_path, c.name AS category_name
      FROM found_items fi
      LEFT JOIN categories c ON c.id = fi.category_id
      WHERE fi.id = ?
      LIMIT 1
    ");
  }
  $stmt->execute([$id]);
  $item = $stmt->fetch();
} catch (Throwable $e) {
  $item = null;
}

if (!$item) {
  http_response_code(404);
  exit('Item not found.');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  try {
    lf_claim_create((int)lf_user()['id'], $type, $id, (string)($_POST['proof_details'] ?? ''));

    // Basic notification for admin (demo)
    try {
      $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (NULL, ?, 0, NOW())");
      $stmt->execute(['New claim submitted for ' . $type . ' item #' . $id]);
    } catch (Throwable $e) {
      // ignore
    }

    lf_set_flash('success', 'Claim submitted. Admin will review it.');
    lf_redirect('claim/my.php');
  } catch (Throwable $e) {
    $error = $e->getMessage();
  }
}

lf_render_header('Claim Item');
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <h1 class="h5 m-0">Claim <?= $type === 'lost' ? 'Lost' : 'Found' ?> Item</h1>
          <a class="btn btn-sm btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/<?= $type ?>/view.php?id=<?= (int)$item['id'] ?>">Back</a>
        </div>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= lf_h($error) ?></div>
        <?php endif; ?>

        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <?php if (!empty($item['image_path'])): ?>
              <img class="w-100 rounded" src="<?= lf_h(lf_base_url()) ?>/uploads/<?= lf_h((string)$item['image_path']) ?>" alt="">
            <?php else: ?>
              <div class="border rounded bg-white text-muted p-5 text-center">No image</div>
            <?php endif; ?>
          </div>
          <div class="col-md-8">
            <div class="fw-semibold"><?= lf_h((string)$item['item_name']) ?></div>
            <div class="text-muted"><?= lf_h((string)($item['category_name'] ?? '')) ?></div>
            <div class="small text-muted mt-2">Date: <?= lf_h((string)$item['item_date']) ?></div>
            <div class="small text-muted">Location: <?= lf_h((string)$item['location']) ?></div>
            <div class="small text-muted">Status: <?= lf_h((string)$item['status']) ?></div>
          </div>
        </div>

        <form method="post" class="vstack gap-3">
          <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
          <div>
            <label class="form-label">Proof Details</label>
            <textarea class="form-control" name="proof_details" rows="5" required
              placeholder="Example: exact model/serial number, unique scratches, where you bought it, what is inside the bag, etc."><?= lf_h((string)($_POST['proof_details'] ?? '')) ?></textarea>
          </div>
          <button class="btn btn-dark" type="submit">Submit Claim</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

