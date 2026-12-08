<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$pdo = get_db();
$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));
$pricing = trim((string)($_GET['pricing'] ?? ''));

$categories = $pdo->query("SELECT name FROM categories WHERE section_type = 'ai_tool' ORDER BY name ASC")->fetchAll(PDO::FETCH_COLUMN);

$sql = 'SELECT t.*, c.name AS category_name
        FROM ai_tools t
        JOIN categories c ON c.id = t.category_id
        WHERE 1=1';
$params = [];

if ($q !== '') {
    $sql .= ' AND (t.name LIKE ? OR t.short_description LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($category !== '') {
    $sql .= ' AND c.name = ?';
    $params[] = $category;
}
if ($pricing !== '') {
    $sql .= ' AND t.pricing_type = ?';
    $params[] = $pricing;
}
$sql .= ' ORDER BY t.is_popular DESC, t.id ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tools = $stmt->fetchAll();

$pageTitle = 'AI Tools Directory – AspireHub';
$pageDescription = 'Explore and compare 20 verified AI tools for students, coding, writing, research, and presentations.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
    <div>
      <div class="small fw-semibold mb-1" style="color:#4DA8FF;">AI TOOLS DIRECTORY</div>
      <h1 class="h1 fw-bold mb-2">Verified AI Tools for Study &amp; Work</h1>
      <p class="mb-0 small" style="color:#cbd5e1; max-width:40rem;">
        Honest free-tier details, practical student/freelancer use cases, and transparent limitations.
      </p>
    </div>
    <a href="<?= e(url_for('ai-tools-compare.php')) ?>" class="btn btn-ah-primary btn-sm px-3 py-2 text-nowrap">
      <i class="bi bi-columns-gap me-1"></i>Compare Tools Side by Side
    </a>
  </div>
</section>

<div class="container-xl py-4">
  <form method="get" action="<?= e(url_for('ai-tools.php')) ?>" class="ah-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label for="ai-q" class="form-label small fw-semibold">Search Tool</label>
        <input id="ai-q" type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="e.g. ChatGPT, Cursor, NotebookLM..." />
      </div>
      <div class="col-sm-6 col-md-3">
        <label for="ai-cat" class="form-label small fw-semibold">Category</label>
        <select id="ai-cat" name="category" class="form-select">
          <option value="">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-6 col-md-2">
        <label for="ai-price" class="form-label small fw-semibold">Pricing</label>
        <select id="ai-price" name="pricing" class="form-select">
          <option value="">All Tiers</option>
          <?php foreach (['Free', 'Freemium', 'Paid'] as $pt): ?>
            <option value="<?= e($pt) ?>" <?= $pricing === $pt ? 'selected' : '' ?>><?= e($pt) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-ah-navy w-100">Filter</button>
        <?php if ($q !== '' || $category !== '' || $pricing !== ''): ?>
          <a href="<?= e(url_for('ai-tools.php')) ?>" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <div class="row g-4">
    <?php foreach ($tools as $tool): ?>
      <div class="col-md-6 col-lg-4"><?php render_tool_card($tool); ?></div>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
