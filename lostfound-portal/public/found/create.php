<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/items.php';

lf_require_login();

$pdo = lf_db();
$categories = [];
$error = null;

try {
  $categories = lf_categories();
} catch (Throwable $e) {
  $categories = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  try {
    $itemName = trim((string)($_POST['item_name'] ?? ''));
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $itemDate = (string)($_POST['item_date'] ?? '');
    $location = trim((string)($_POST['location'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));

    if ($itemName === '' || $categoryId <= 0 || $itemDate === '' || $location === '' || $description === '') {
      throw new RuntimeException('Please fill all required fields.');
    }

    $imagePath = lf_upload_image($_FILES['image'] ?? []);

    $stmt = $pdo->prepare("
      INSERT INTO found_items
        (user_id, category_id, item_name, item_date, location, description, image_path, status, created_at)
      VALUES
        (?, ?, ?, ?, ?, ?, ?, 'Open', NOW())
    ");
    $stmt->execute([lf_user()['id'], $categoryId, $itemName, $itemDate, $location, $description, $imagePath]);

    lf_set_flash('success', 'Found item added.');
    lf_redirect('found/index.php');
  } catch (Throwable $e) {
    $error = $e->getMessage();
  }
}

lf_render_header('Add Found Item');
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <h1 class="h4 m-0">Report Found Item</h1>
          <a class="btn btn-sm btn-outline-secondary" href="<?= lf_h(lf_base_url()) ?>/found/index.php">Back</a>
        </div>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= lf_h($error) ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="row g-3">
          <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">

          <div class="col-md-8">
            <label class="form-label">Item Name</label>
            <input class="form-control" name="item_name" required value="<?= lf_h((string)($_POST['item_name'] ?? '')) ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id" required>
              <option value="">Select</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= ((int)($_POST['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                  <?= lf_h((string)$c['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Date</label>
            <input type="date" class="form-control" name="item_date" required value="<?= lf_h((string)($_POST['item_date'] ?? '')) ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label">Location</label>
            <input class="form-control" name="location" required value="<?= lf_h((string)($_POST['location'] ?? '')) ?>">
          </div>

          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4" required><?= lf_h((string)($_POST['description'] ?? '')) ?></textarea>
          </div>

          <div class="col-12">
            <label class="form-label">Upload Image (optional)</label>
            <input type="file" class="form-control" name="image" accept="image/*">
            <div class="form-text">Max 2MB. JPG/PNG/WEBP.</div>
          </div>

          <div class="col-12 d-flex justify-content-end">
            <button class="btn btn-success" type="submit">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

