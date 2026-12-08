<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$pdo = get_db();

$q = trim((string)($_GET['q'] ?? ''));
$degree = trim((string)($_GET['degree'] ?? ''));
$funding = trim((string)($_GET['funding'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

$categories = $pdo->query("SELECT name FROM categories WHERE section_type = 'scholarship' ORDER BY name ASC")->fetchAll(PDO::FETCH_COLUMN);

$sql = 'SELECT DISTINCT s.* FROM scholarships s
        LEFT JOIN scholarship_categories sc ON sc.scholarship_id = s.id
        LEFT JOIN categories c ON c.id = sc.category_id
        WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (s.title LIKE ? OR s.country LIKE ? OR s.organization LIKE ? OR s.eligibility_summary LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($degree !== '') {
    $sql .= ' AND s.degree_level = ?';
    $params[] = $degree;
}
if ($funding !== '') {
    $sql .= ' AND s.funding_type = ?';
    $params[] = $funding;
}
if ($category !== '') {
    $sql .= ' AND c.name = ?';
    $params[] = $category;
}

$sql .= ' ORDER BY s.is_featured DESC, s.id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$pageTitle = 'Global Scholarships Directory – AspireHub';
$pageDescription = 'Browse verified international, fully funded, undergraduate, Master’s, and PhD scholarships.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">SCHOLARSHIPS DIRECTORY</div>
    <h1 class="h1 fw-bold mb-2">Global &amp; Regional Scholarships</h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;">
      Filter opportunities by country, degree level, and funding coverage. Always verify final intake dates on the official host portal.
    </p>
  </div>
</section>

<section class="container-xl py-4">
  <form method="get" action="<?= e(url_for('scholarships.php')) ?>" class="ah-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label for="sch-q" class="form-label small fw-semibold">Search Keyword</label>
        <input id="sch-q" type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="e.g. Chevening, UK, India, STEM..." />
      </div>
      <div class="col-sm-4 col-md-2">
        <label for="sch-degree" class="form-label small fw-semibold">Degree Level</label>
        <select id="sch-degree" name="degree" class="form-select">
          <option value="">All Levels</option>
          <?php foreach (['Undergraduate', "Master's", 'PhD', 'Postdoctoral'] as $dl): ?>
            <option value="<?= e($dl) ?>" <?= $degree === $dl ? 'selected' : '' ?>><?= e($dl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-4 col-md-2">
        <label for="sch-funding" class="form-label small fw-semibold">Funding</label>
        <select id="sch-funding" name="funding" class="form-select">
          <option value="">All Types</option>
          <?php foreach (['Fully Funded', 'Partial Funding', 'Tuition Waiver'] as $ft): ?>
            <option value="<?= e($ft) ?>" <?= $funding === $ft ? 'selected' : '' ?>><?= e($ft) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-4 col-md-2">
        <label for="sch-cat" class="form-label small fw-semibold">Category</label>
        <select id="sch-cat" name="category" class="form-select">
          <option value="">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-ah-navy w-100">Filter</button>
        <?php if ($q !== '' || $degree !== '' || $funding !== '' || $category !== ''): ?>
          <a href="<?= e(url_for('scholarships.php')) ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <div class="d-flex justify-content-between align-items-center mb-3 small ah-text-muted">
    <span>Showing <strong><?= count($items) ?></strong> scholarship<?= count($items) === 1 ? '' : 's' ?></span>
    <a href="<?= e(url_for('toolkit.php?tab=eligibility')) ?>" class="ah-text-accent fw-semibold text-decoration-none">Open Eligibility Checklist <i class="bi bi-arrow-right"></i></a>
  </div>

  <?php if (empty($items)): ?>
    <div class="ah-card p-5 text-center">
      <h2 class="h5 fw-bold mb-2">No matching scholarships found</h2>
      <p class="small ah-text-muted mb-3">Try removing one of your active filters or searching a broader term.</p>
      <a href="<?= e(url_for('scholarships.php')) ?>" class="btn btn-ah-primary btn-sm">View All Scholarships</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($items as $sch): ?>
        <div class="col-md-6 col-lg-4"><?php render_scholarship_card($sch); ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
