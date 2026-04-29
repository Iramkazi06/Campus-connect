<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function lf_h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function lf_render_header(string $title): void {
  $appName = lf_config()['app']['name'];
  $u = lf_user();
  $flash = lf_get_flash();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= lf_h($title) ?> | <?= lf_h($appName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= lf_h(lf_base_url()) ?>/assets/app.css">
  </head>
  <body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= lf_h(lf_base_url()) ?>/index.php"><?= lf_h($appName) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarsExample">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/lost/index.php">Lost Items</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/found/index.php">Found Items</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/search.php">Search</a></li>
            <?php if ($u): ?>
              <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/claim/my.php">My Claims</a></li>
              <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/notifications.php">Notifications</a></li>
            <?php endif; ?>
            <?php if ($u && ($u['role'] ?? '') === 'admin'): ?>
              <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/admin/index.php">Admin</a></li>
            <?php endif; ?>
          </ul>
          <ul class="navbar-nav ms-auto">
            <?php if ($u): ?>
              <li class="nav-item"><span class="navbar-text me-3">Hi, <?= lf_h($u['name'] ?? 'User') ?></span></li>
              <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/auth/logout.php">Logout</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/auth/login.php">Login</a></li>
              <li class="nav-item"><a class="nav-link" href="<?= lf_h(lf_base_url()) ?>/auth/register.php">Register</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container py-4">
      <?php if ($flash): ?>
        <div class="alert alert-<?= lf_h($flash['type']) ?>"><?= lf_h($flash['message']) ?></div>
      <?php endif; ?>
<?php
}

function lf_render_footer(): void {
?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= lf_h(lf_base_url()) ?>/assets/app.js"></script>
  </body>
</html>
<?php
}
