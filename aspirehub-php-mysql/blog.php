<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$pdo = get_db();
$category = trim((string)($_GET['category'] ?? ''));

$categories = $pdo->query("SELECT name FROM categories WHERE section_type = 'blog' ORDER BY name ASC")->fetchAll(PDO::FETCH_COLUMN);

$sql = 'SELECT b.*, c.name AS category_name
        FROM blog_posts b
        JOIN categories c ON c.id = b.category_id
        WHERE 1=1';
$params = [];
if ($category !== '') {
    $sql .= ' AND c.name = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY b.published_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$pageTitle = 'AspireHub Journal & Blog – AspireHub';
$pageDescription = 'In-depth articles on SOP writing, scholarship calendars, freelancing habits, and AI study workflows.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">ASPIREHUB JOURNAL</div>
    <h1 class="h1 fw-bold mb-2">Study Abroad, Career &amp; AI Articles</h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;">Practical guides written for students, scholarship applicants, and independent freelancers.</p>
  </div>
</section>

<div class="container-xl py-4">
  <div class="d-flex flex-wrap gap-2 mb-4">
    <a href="<?= e(url_for('blog.php')) ?>" class="btn btn-sm <?= $category === '' ? 'btn-ah-navy' : 'btn-outline-secondary' ?>">All Topics</a>
    <?php foreach ($categories as $cat): ?>
      <a href="<?= e(url_for('blog.php?category=' . urlencode($cat))) ?>" class="btn btn-sm <?= $category === $cat ? 'btn-ah-navy' : 'btn-outline-secondary' ?>"><?= e($cat) ?></a>
    <?php endforeach; ?>
  </div>

  <div class="row g-4 mb-5">
    <?php foreach ($posts as $post): ?>
      <div class="col-md-6 col-lg-4"><?php render_blog_card($post); ?></div>
    <?php endforeach; ?>
  </div>

  <?php render_newsletter_band(); ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
