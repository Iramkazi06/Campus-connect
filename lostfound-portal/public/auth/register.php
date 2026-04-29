<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/auth.php';

if (lf_user()) lf_redirect('index.php');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  try {
    lf_auth_register($_POST['name'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '');
    lf_set_flash('success', 'Registration successful. Please log in.');
    lf_redirect('auth/login.php');
  } catch (Throwable $e) {
    $error = $e->getMessage();
  }
}

lf_render_header('Register');
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Create account</h1>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= lf_h($error) ?></div>
        <?php endif; ?>
        <form method="post" class="vstack gap-3" novalidate>
          <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
          <div>
            <label class="form-label">Full Name</label>
            <input class="form-control" name="name" required value="<?= lf_h((string)($_POST['name'] ?? '')) ?>">
          </div>
          <div>
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required value="<?= lf_h((string)($_POST['email'] ?? '')) ?>">
          </div>
          <div>
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required minlength="6">
            <div class="form-text">At least 6 characters.</div>
          </div>
          <button class="btn btn-primary w-100" type="submit">Register</button>
          <div class="text-center text-muted">
            Already have an account?
            <a href="<?= lf_h(lf_base_url()) ?>/auth/login.php">Login</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

