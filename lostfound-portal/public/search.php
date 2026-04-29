<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/items.php';

lf_render_header('Search');

$pdo = lf_db();
$categories = [];
try {
  $categories = lf_categories();
} catch (Throwable $e) {
  $categories = [];
}

$q = trim((string)($_GET['q'] ?? ''));
$categoryId = (int)($_GET['category_id'] ?? 0);
$location = trim((string)($_GET['location'] ?? ''));
$dateFrom = (string)($_GET['date_from'] ?? '');
$dateTo = (string)($_GET['date_to'] ?? '');
$type = (string)($_GET['type'] ?? 'all'); // all|lost|found

$results = [];
$params = [];

function lf_date_ok(string $d): bool {
  if ($d === '') return true;
  return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
}

if (!lf_date_ok($dateFrom) || !lf_date_ok($dateTo)) {
  lf_set_flash('danger', 'Invalid date format.');
  $dateFrom = '';
  $dateTo = '';
}

try {
  $where = [];
  if ($q !== '') {
    $where[] = '(item_name LIKE ? OR description LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
  }
  if ($categoryId > 0) {
    $where[] = 'category_id = ?';
    $params[] = $categoryId;
  }
  if ($location !== '') {
    $where[] = 'location LIKE ?';
    $params[] = '%' . $location . '%';
  }
  if ($dateFrom !== '') {
    $where[] = 'item_date >= ?';
    $params[] = $dateFrom;
  }
  if ($dateTo !== '') {
    $where[] = 'item_date <= ?';
    $params[] = $dateTo;
  }

  $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

  $queries = [];
  if ($type === 'lost' || $type === 'all') {
    $queries[] = "
      SELECT 'lost' AS item_type, id, item_name, item_date, location, status, image_path, category_id
      FROM lost_items
      $whereSql
    ";
  }
  if ($type === 'found' || $type === 'all') {
    $queries[] = "
      SELECT 'found' AS item_type, id, item_name, item_date, location, status, image_path, category_id
      FROM found_items
      $whereSql
    ";
  }

  if ($queries) {
    $sql = 'SELECT x.*, c.name AS category_name FROM (' . implode(' UNION ALL ', $queries) . ') x
            LEFT JOIN categories c ON c.id = x.category_id
            ORDER BY x.item_date DESC, x.id DESC
            LIMIT 100';
    $stmt = $pdo->prepare($sql);
    $paramsForSql = [];
    for ($i = 0; $i < count($queries); $i++) {
      foreach ($params as $p) $paramsForSql[] = $p;
    }
    $stmt->execute($paramsForSql);
    $results = $stmt->fetchAll();
  }
} catch (Throwable $e) {
  $results = [];
}
?>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h5 mb-3">Search Items</h1>
        <form method="get" class="vstack gap-3">
          <div>
            <label class="form-label">Keyword</label>
            <input class="form-control" name="q" value="<?= lf_h($q) ?>" placeholder="e.g. phone, wallet">
          </div>
          <div>
            <label class="form-label">Type</label>
            <select class="form-select" name="type">
              <option value="all" <?= $type === 'all' ? 'selected' : '' ?>>All</option>
              <option value="lost" <?= $type === 'lost' ? 'selected' : '' ?>>Lost</option>
              <option value="found" <?= $type === 'found' ? 'selected' : '' ?>>Found</option>
            </select>
          </div>
          <div>
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id">
              <option value="0">All</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= $categoryId === (int)$c['id'] ? 'selected' : '' ?>>
                  <?= lf_h((string)$c['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label">Location</label>
            <input class="form-control" name="location" value="<?= lf_h($location) ?>" placeholder="e.g. Library">
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label">From</label>
              <input type="date" class="form-control" name="date_from" value="<?= lf_h($dateFrom) ?>">
            </div>
            <div class="col-6">
              <label class="form-label">To</label>
              <input type="date" class="form-control" name="date_to" value="<?= lf_h($dateTo) ?>">
            </div>
          </div>
          <button class="btn btn-dark" type="submit">Search</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Item</th>
                <th>Type</th>
                <th>Category</th>
                <th>Date</th>
                <th>Location</th>
                <th>Status</th>
                <th class="text-end">Open</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$results): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No results.</td></tr>
              <?php endif; ?>
              <?php foreach ($results as $r): ?>
                <?php
                  $isLost = ((string)$r['item_type'] === 'lost');
                  $href = $isLost
                    ? (lf_base_url() . '/lost/view.php?id=' . (int)$r['id'])
                    : (lf_base_url() . '/found/view.php?id=' . (int)$r['id']);
                ?>
                <tr>
                  <td>
                    <div class="d-flex gap-2 align-items-center">
                      <?php if (!empty($r['image_path'])): ?>
                        <img class="item-thumb" src="<?= lf_h(lf_base_url()) ?>/uploads/<?= lf_h((string)$r['image_path']) ?>" alt="">
                      <?php else: ?>
                        <div class="item-thumb d-flex align-items-center justify-content-center bg-white text-muted">No</div>
                      <?php endif; ?>
                      <div class="fw-semibold"><?= lf_h((string)$r['item_name']) ?></div>
                    </div>
                  </td>
                  <td><span class="badge text-bg-<?= $isLost ? 'primary' : 'success' ?>"><?= $isLost ? 'Lost' : 'Found' ?></span></td>
                  <td><?= lf_h((string)($r['category_name'] ?? '')) ?></td>
                  <td><?= lf_h((string)$r['item_date']) ?></td>
                  <td><?= lf_h((string)$r['location']) ?></td>
                  <td><span class="badge text-bg-<?= lf_h(lf_item_status_badge((string)$r['status'])) ?>"><?= lf_h((string)$r['status']) ?></span></td>
                  <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="<?= lf_h($href) ?>">View</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php lf_render_footer(); ?>
