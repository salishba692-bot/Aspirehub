<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$pdo = get_db();

$stmt = $pdo->prepare(
    'SELECT b.*, c.name AS category_name
     FROM blog_posts b
     JOIN categories c ON c.id = b.category_id
     WHERE b.slug = ? LIMIT 1'
);
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Article Not Found – AspireHub';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container-xl py-5 text-center">
      <div class="ah-card p-5 mx-auto" style="max-width:540px;">
        <h1 class="h4 fw-bold mb-2">Article not found</h1>
        <a href="<?= e(url_for('blog.php')) ?>" class="btn btn-ah-primary btn-sm mt-2">Read All Articles</a>
      </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$sections = decode_json_array($post['sections_json']);
$takeaways = decode_json_array($post['key_takeaways_json']);
$crossLinks = merge_cross_links(
    decode_json_array($post['related_links_json']),
    [
        ['title' => 'Scholarships Directory', 'description' => 'Search international and fully funded scholarships.', 'to' => '/scholarships', 'badge' => 'Scholarship'],
        ['title' => 'Career & Freelancing Playbooks', 'description' => 'Read Fiverr, Upwork, and remote career playbooks.', 'to' => '/freelancing', 'badge' => 'Freelancing'],
        ['title' => 'Free Student & Career Resources', 'description' => 'Copyable CV templates and interview handbooks.', 'to' => '/resources', 'badge' => 'Resource'],
        ['title' => 'Student & Career Toolkit', 'description' => 'Interactive eligibility checklists and quizzes.', 'to' => '/toolkit', 'badge' => 'Toolkit'],
    ],
    '/blog/' . $post['slug']
);

$relStmt = $pdo->prepare(
    'SELECT b.*, c.name AS category_name
     FROM blog_posts b
     JOIN categories c ON c.id = b.category_id
     WHERE b.id != ? ORDER BY b.published_at DESC LIMIT 3'
);
$relStmt->execute([$post['id']]);
$related = $relStmt->fetchAll();

$pageTitle = $post['title'] . ' – AspireHub';
$pageDescription = $post['excerpt'];
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;"><?= e($post['category_name']) ?> · <?= e(format_readable_date($post['published_at'])) ?> · <?= e($post['reading_time']) ?></div>
    <h1 class="h1 fw-bold mb-2"><?= e($post['title']) ?></h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:44rem;"><?= e($post['excerpt']) ?></p>
  </div>
</section>

<div class="container-xl py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="<?= e(url_for('blog.php')) ?>" class="small fw-semibold text-decoration-none ah-text-accent">
      <i class="bi bi-arrow-left me-1"></i>All Blog Articles
    </a>
    <div class="d-flex align-items-center gap-3">
      <span class="small ah-text-muted"><?= e($post['author']) ?> · <?= e($post['author_role']) ?></span>
      <button
        type="button"
        class="btn btn-sm btn-outline-secondary"
        data-bookmark-btn
        data-id="<?= e($post['external_id']) ?>"
        data-type="Blog"
        data-title="<?= e($post['title']) ?>"
        data-subtitle="<?= e($post['category_name'] . ' · ' . $post['reading_time']) ?>"
        data-url="<?= e(url_for('blog-detail.php?slug=' . urlencode($post['slug']))) ?>"
      >
        <i class="bi bi-bookmark me-1"></i><span data-bookmark-label>Save</span>
      </button>
    </div>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-8">
      <article class="ah-card overflow-hidden">
        <div class="ah-thumb-16x9">
          <img src="<?= e(url_for($post['thumbnail'])) ?>" alt="<?= e($post['title']) ?>" />
        </div>
        <div class="p-4 p-sm-5 d-flex flex-column gap-4">
          <?php foreach ($sections as $sec): ?>
            <section>
              <h2 class="h4 fw-bold mb-2"><?= e((string)($sec['heading'] ?? '')) ?></h2>
              <?php if (!empty($sec['paragraphs']) && is_array($sec['paragraphs'])): ?>
                <?php foreach ($sec['paragraphs'] as $p): ?>
                  <p style="line-height:1.7;"><?= e((string)$p) ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
              <?php if (!empty($sec['bullets']) && is_array($sec['bullets'])): ?>
                <ul class="small d-flex flex-column gap-2">
                  <?php foreach ($sec['bullets'] as $b): ?>
                    <li><?= e((string)$b) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <?php if (!empty($sec['callout']) && is_array($sec['callout'])): ?>
                <div class="ah-subcard p-3 p-sm-4 mt-3">
                  <div class="small fw-bold ah-text-accent mb-1"><?= e((string)($sec['callout']['title'] ?? '')) ?></div>
                  <p class="small mb-0"><?= e((string)($sec['callout']['body'] ?? '')) ?></p>
                </div>
              <?php endif; ?>
            </section>
          <?php endforeach; ?>
        </div>
      </article>

      <?php render_cross_links($crossLinks); ?>
    </div>

    <aside class="col-lg-4 d-flex flex-column gap-4">
      <div class="ah-card p-4">
        <h2 class="h6 fw-bold mb-3">Key Takeaways</h2>
        <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
          <?php foreach ($takeaways as $pt): ?>
            <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill ah-text-accent mt-1"></i><span><?= e((string)$pt) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="ah-card p-4">
        <h3 class="h6 fw-bold mb-3">Explore Connected Hubs</h3>
        <div class="d-grid gap-2">
          <a href="<?= e(url_for('scholarships.php')) ?>" class="btn btn-sm btn-outline-secondary text-start">Scholarships Directory</a>
          <a href="<?= e(url_for('freelancing.php')) ?>" class="btn btn-sm btn-outline-secondary text-start">Career &amp; Freelancing</a>
          <a href="<?= e(url_for('toolkit.php')) ?>" class="btn btn-sm btn-outline-secondary text-start">Student &amp; Career Toolkit</a>
          <a href="<?= e(url_for('ai-tools.php')) ?>" class="btn btn-sm btn-outline-secondary text-start">AI Tools Directory</a>
        </div>
      </div>
    </aside>
  </div>

  <section class="mt-5 pt-4 border-top mb-5">
    <h2 class="h4 fw-bold mb-4">More From AspireHub Journal</h2>
    <div class="row g-4">
      <?php foreach ($related as $item): ?>
        <div class="col-md-4"><?php render_blog_card($item); ?></div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php render_newsletter_band(); ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
