<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$pdo = get_db();
$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

$categories = $pdo->query("SELECT name FROM categories WHERE section_type = 'freelancing' ORDER BY name ASC")->fetchAll(PDO::FETCH_COLUMN);

$sql = 'SELECT fg.*, c.name AS category_name
        FROM freelancing_guides fg
        JOIN categories c ON c.id = fg.category_id
        WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (fg.title LIKE ? OR fg.short_description LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($category !== '') {
    $sql .= ' AND c.name = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY fg.is_featured DESC, fg.id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$guides = $stmt->fetchAll();

$pageTitle = 'Career & Freelancing Playbooks – AspireHub';
$pageDescription = 'Practical playbooks for Fiverr, Upwork, remote jobs, portfolio building, client proposals, and pricing.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">CAREER &amp; FREELANCING HUB</div>
    <h1 class="h1 fw-bold mb-2">Freelancing &amp; Remote Career Playbooks</h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;">
      Actionable roadmaps covering Fiverr, Upwork, portfolio creation with zero prior clients, remote internships, and client communication.
    </p>
  </div>
</section>

<div class="container-xl py-4">
  <form method="get" action="<?= e(url_for('freelancing.php')) ?>" class="ah-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-5">
        <label for="fg-q" class="form-label small fw-semibold">Search Playbooks</label>
        <input id="fg-q" type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="e.g. Fiverr, Upwork, Portfolio, Remote..." />
      </div>
      <div class="col-md-4">
        <label for="fg-cat" class="form-label small fw-semibold">Topic Category</label>
        <select id="fg-cat" name="category" class="form-select">
          <option value="">All Topics</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-ah-navy w-100">Filter</button>
        <?php if ($q !== '' || $category !== ''): ?>
          <a href="<?= e(url_for('freelancing.php')) ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <div class="row g-4">
    <?php foreach ($guides as $guide): ?>
      <div class="col-md-6 col-lg-4"><?php render_guide_card($guide); ?></div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
