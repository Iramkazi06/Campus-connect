<?php
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../../includes/auth.php';

if (lf_user()) lf_redirect('index.php');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  lf_csrf_validate();
  try {
    $user = lf_auth_login($_POST['email'] ?? '', $_POST['password'] ?? '');
    session_regenerate_id(true);
    lf_login_user($user);
    lf_set_flash('success', 'Welcome back!');
    lf_redirect('index.php');
  } catch (Throwable $e) {
    $error = $e->getMessage();
  }
}

lf_render_header('Login');
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Login</h1>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= lf_h($error) ?></div>
        <?php endif; ?>
        <form method="post" class="vstack gap-3" novalidate>
          <input type="hidden" name="csrf_token" value="<?= lf_h(lf_csrf_token()) ?>">
          <div>
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required value="<?= lf_h((string)($_POST['email'] ?? '')) ?>">
          </div>
          <div>
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <button class="btn btn-dark w-100" type="submit">Login</button>
          <div class="text-center text-muted">
            New here?
            <a href="<?= lf_h(lf_base_url()) ?>/auth/register.php">Create an account</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>

