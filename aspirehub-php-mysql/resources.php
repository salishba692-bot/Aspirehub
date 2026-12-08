<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$pdo = get_db();
$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

$categories = $pdo->query("SELECT name FROM categories WHERE section_type = 'resource' ORDER BY name ASC")->fetchAll(PDO::FETCH_COLUMN);

$sql = 'SELECT r.*, c.name AS category_name
        FROM free_resources r
        JOIN categories c ON c.id = r.category_id
        WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (r.title LIKE ? OR r.description LIKE ? OR r.provider LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($category !== '') {
    $sql .= ' AND c.name = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY r.id ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resources = $stmt->fetchAll();

$pageTitle = 'Free Student & Career Resources – AspireHub';
$pageDescription = 'Free on-site CV blueprints, academic CV templates, interview handbooks, and study roadmaps.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">FREE RESOURCES HUB</div>
    <h1 class="h1 fw-bold mb-2">Open Courses, CV Templates &amp; Interview Guides</h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;">Read complete guides on-site with copyable CV/cover-letter blocks and step-by-step study checklists.</p>
  </div>
</section>

<div class="container-xl py-4">
  <form method="get" action="<?= e(url_for('resources.php')) ?>" class="ah-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-5">
        <label for="res-q" class="form-label small fw-semibold">Search Resources</label>
        <input id="res-q" type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="e.g. CV, Resume, CS50, Interview..." />
      </div>
      <div class="col-md-4">
        <label for="res-cat" class="form-label small fw-semibold">Category</label>
        <select id="res-cat" name="category" class="form-select">
          <option value="">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-ah-navy w-100">Filter</button>
        <?php if ($q !== '' || $category !== ''): ?>
          <a href="<?= e(url_for('resources.php')) ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <div class="row g-4">
    <?php foreach ($resources as $res): ?>
      <div class="col-md-6 col-lg-4"><?php render_resource_card($res); ?></div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
