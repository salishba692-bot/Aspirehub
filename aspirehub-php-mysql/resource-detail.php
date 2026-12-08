<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$pdo = get_db();

$stmt = $pdo->prepare(
    'SELECT r.*, c.name AS category_name
     FROM free_resources r
     JOIN categories c ON c.id = r.category_id
     WHERE r.slug = ? LIMIT 1'
);
$stmt->execute([$slug]);
$resource = $stmt->fetch();

if (!$resource) {
    http_response_code(404);
    $pageTitle = 'Resource Not Found – AspireHub';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container-xl py-5 text-center">
      <div class="ah-card p-5 mx-auto" style="max-width:540px;">
        <h1 class="h4 fw-bold mb-2">Resource not found</h1>
        <a href="<?= e(url_for('resources.php')) ?>" class="btn btn-ah-primary btn-sm mt-2">Browse All Resources</a>
      </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$sections = decode_json_array($resource['sections_json']);
$steps = decode_json_array($resource['action_steps_json']);
$crossLinks = merge_cross_links(
    decode_json_array($resource['related_links_json']),
    [
        ['title' => 'Explore Global & Funded Scholarships', 'description' => 'Browse verified international opportunities.', 'to' => '/scholarships', 'badge' => 'Scholarship'],
        ['title' => 'Interactive Student & Career Toolkit', 'description' => 'Run Eligibility Checker, ATS CV Generator, and Quizzes.', 'to' => '/toolkit', 'badge' => 'Toolkit'],
        ['title' => 'Remote Jobs & Global Internships Guide', 'description' => 'Learn how to build proof of work and apply globally.', 'to' => '/freelancing/remote-jobs-and-global-internships-guide', 'badge' => 'Freelancing'],
        ['title' => 'AI Tools Directory', 'description' => 'Compare free-tier research and coding assistants.', 'to' => '/ai-tools', 'badge' => 'AI Tool'],
    ],
    '/resources/' . $resource['slug']
);

$relStmt = $pdo->prepare(
    'SELECT r.*, c.name AS category_name
     FROM free_resources r
     JOIN categories c ON c.id = r.category_id
     WHERE r.id != ? ORDER BY r.id ASC LIMIT 3'
);
$relStmt->execute([$resource['id']]);
$related = $relStmt->fetchAll();

$pageTitle = $resource['title'] . ' – AspireHub';
$pageDescription = $resource['description'];
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;"><?= e($resource['category_name']) ?> · <?= e($resource['reading_time']) ?> · <?= e($resource['format_label']) ?></div>
    <h1 class="h1 fw-bold mb-2"><?= e($resource['title']) ?></h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:44rem;"><?= e($resource['description']) ?></p>
  </div>
</section>

<div class="container-xl py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <a href="<?= e(url_for('resources.php')) ?>" class="small fw-semibold text-decoration-none ah-text-accent">
      <i class="bi bi-arrow-left me-1"></i>Browse All Resources
    </a>
    <button
      type="button"
      class="btn btn-sm btn-outline-secondary"
      data-bookmark-btn
      data-id="<?= e($resource['external_id']) ?>"
      data-type="Resource"
      data-title="<?= e($resource['title']) ?>"
      data-subtitle="<?= e($resource['provider'] . ' · ' . $resource['category_name']) ?>"
      data-url="<?= e(url_for('resource-detail.php?slug=' . urlencode($resource['slug']))) ?>"
    >
      <i class="bi bi-bookmark me-1"></i><span data-bookmark-label>Save</span>
    </button>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-8">
      <article class="ah-card p-4 p-sm-5 d-flex flex-column gap-4">
        <p class="fw-medium pb-3 border-bottom mb-0" style="line-height:1.7;"><?= e($resource['article_intro']) ?></p>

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
            <?php if (!empty($sec['copyableBlock']) && is_array($sec['copyableBlock'])): ?>
              <?php $copyTxt = (string)($sec['copyableBlock']['content'] ?? ''); ?>
              <div class="ah-subcard p-3 p-sm-4 mt-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="small fw-bold ah-text-accent"><?= e((string)($sec['copyableBlock']['title'] ?? 'Template')) ?></span>
                  <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-text="<?= e($copyTxt) ?>">
                    <i class="bi bi-clipboard me-1"></i>Copy
                  </button>
                </div>
                <pre class="mb-0 small" style="white-space:pre-wrap; font-family:inherit;"><?= e($copyTxt) ?></pre>
              </div>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>

        <?php render_cross_links($crossLinks); ?>
      </article>
    </div>

    <aside class="col-lg-4 d-flex flex-column gap-4">
      <div class="ah-card p-4">
        <h2 class="h6 fw-bold mb-3">Action Checklist</h2>
        <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
          <?php foreach ($steps as $step): ?>
            <li class="d-flex align-items-start gap-2"><i class="bi bi-check2-square ah-text-accent mt-1"></i><span><?= e((string)$step) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <?php if (!empty($resource['external_url'])): ?>
        <div class="ah-card p-4">
          <h3 class="h6 fw-bold mb-2">Official Companion Portal</h3>
          <p class="small ah-text-muted mb-3">Visit the official source portal after reviewing this guide.</p>
          <a href="<?= e(safe_url($resource['external_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-ah-primary w-100">
            Open Source Portal <i class="bi bi-box-arrow-up-right ms-1"></i>
          </a>
        </div>
      <?php endif; ?>
    </aside>
  </div>

  <section class="mt-5 pt-4 border-top">
    <h2 class="h4 fw-bold mb-4">More Free On-Site Guides</h2>
    <div class="row g-4">
      <?php foreach ($related as $item): ?>
        <div class="col-md-4"><?php render_resource_card($item); ?></div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
