<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/db.php';

// Simple one-time seeder for demo accounts + sample items.
// Delete this file after seeding in a real deployment.

lf_render_header('Seed Database');

$pdo = lf_db();
$done = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  try {
    $pdo->beginTransaction();

    // Create admin + students if not present
    $users = [
      ['Admin', 'admin@campus.local', 'Admin@123', 'admin'],
      ['Asha Student', 'asha@student.local', 'Student@123', 'student'],
      ['Ravi Student', 'ravi@student.local', 'Student@123', 'student'],
    ];

    $select = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $insert = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, status, created_at) VALUES (?, ?, ?, ?, 'active', NOW())");

    $ids = [];
    foreach ($users as [$name, $email, $pass, $role]) {
      $select->execute([$email]);
      $row = $select->fetch();
      if ($row) {
        $ids[$email] = (int)$row['id'];
        continue;
      }
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $insert->execute([$name, $email, $hash, $role]);
      $ids[$email] = (int)$pdo->lastInsertId();
    }

    // Sample items
    $catElectronics = (int)$pdo->query("SELECT id FROM categories WHERE name='Electronics' LIMIT 1")->fetch()['id'];
    $catDocuments = (int)$pdo->query("SELECT id FROM categories WHERE name='Documents' LIMIT 1")->fetch()['id'];
    $catBags = (int)$pdo->query("SELECT id FROM categories WHERE name='Bags' LIMIT 1")->fetch()['id'];

    $pdo->prepare("
      INSERT INTO lost_items (user_id, category_id, item_name, item_date, location, description, image_path, status, created_at)
      VALUES (?, ?, ?, CURDATE(), ?, ?, NULL, 'Open', NOW())
    ")->execute([$ids['asha@student.local'], $catElectronics, 'Black Samsung Phone', 'Library', 'Black phone with cracked corner.']);

    $pdo->prepare("
      INSERT INTO lost_items (user_id, category_id, item_name, item_date, location, description, image_path, status, created_at)
      VALUES (?, ?, ?, CURDATE(), ?, ?, NULL, 'Open', NOW())
    ")->execute([$ids['ravi@student.local'], $catDocuments, 'Student ID Card', 'Cafeteria', 'ID card with name Ravi.']);

    $pdo->prepare("
      INSERT INTO found_items (user_id, category_id, item_name, item_date, location, description, image_path, status, created_at)
      VALUES (?, ?, ?, CURDATE(), ?, ?, NULL, 'Open', NOW())
    ")->execute([$ids['ravi@student.local'], $catBags, 'Blue Backpack', 'Auditorium', 'Backpack with a keychain.']);

    $pdo->commit();
    $done = true;
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $error = $e->getMessage();
  }
}
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-2">Seed Demo Data</h1>
        <p class="text-muted mb-3">
          Creates demo accounts and sample items.
        </p>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= lf_h($error) ?></div>
        <?php endif; ?>

        <?php if ($done): ?>
          <div class="alert alert-success">
            Seed complete.
            Admin login: <span class="fw-semibold">admin@campus.local</span> / <span class="fw-semibold">Admin@123</span>
          </div>
          <a class="btn btn-primary" href="<?= lf_h(lf_base_url()) ?>/auth/login.php">Go to Login</a>
        <?php else: ?>
          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
            <button class="btn btn-dark" type="submit" onclick="return confirm('Seed demo data?')">Run Seeder</button>
          </form>
          <div class="mt-3 small text-muted">
            After running once, remove `public/setup/seed.php` for safety.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

