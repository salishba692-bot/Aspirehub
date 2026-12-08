<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$pdo = get_db();

$stmt = $pdo->prepare(
    'SELECT fg.*, c.name AS category_name
     FROM freelancing_guides fg
     JOIN categories c ON c.id = fg.category_id
     WHERE fg.slug = ? LIMIT 1'
);
$stmt->execute([$slug]);
$guide = $stmt->fetch();

if (!$guide) {
    http_response_code(404);
    $pageTitle = 'Guide Not Found – AspireHub';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container-xl py-5 text-center">
      <div class="ah-card p-5 mx-auto" style="max-width:540px;">
        <h1 class="h4 fw-bold mb-2">Playbook not found</h1>
        <a href="<?= e(url_for('freelancing.php')) ?>" class="btn btn-ah-primary btn-sm mt-2">Browse All Playbooks</a>
      </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$sections = decode_json_array($guide['sections_json']);
$checklist = decode_json_array($guide['action_checklist_json']);
$crossLinks = merge_cross_links(
    decode_json_array($guide['related_links_json']),
    [
        ['title' => 'Career Interest Quiz & Skill Matcher', 'description' => 'Match your weekly schedule to a digital career track.', 'to' => '/toolkit?tab=career-quiz', 'badge' => 'Toolkit'],
        ['title' => 'One-Page ATS Resume Blueprint', 'description' => 'Format projects and freelance work for recruiters.', 'to' => '/resources/one-page-ats-resume-blueprint', 'badge' => 'Resource'],
        ['title' => 'Compare AI Tools for Daily Freelancing', 'description' => 'Evaluate free-tier writing and coding assistants.', 'to' => '/ai-tools/compare', 'badge' => 'AI Tool'],
        ['title' => '5 Portfolio Upgrades That Win Clients', 'description' => 'Structure case studies and proof of work clearly.', 'to' => '/blog/5-portfolio-upgrades-that-make-recruiters-and-clients-stay', 'badge' => 'Blog'],
    ],
    '/freelancing/' . $guide['slug']
);

$relStmt = $pdo->prepare(
    'SELECT fg.*, c.name AS category_name
     FROM freelancing_guides fg
     JOIN categories c ON c.id = fg.category_id
     WHERE fg.id != ? ORDER BY fg.is_featured DESC, fg.id ASC LIMIT 3'
);
$relStmt->execute([$guide['id']]);
$related = $relStmt->fetchAll();

$pageTitle = $guide['title'] . ' – AspireHub';
$pageDescription = $guide['short_description'];
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;"><?= e($guide['category_name']) ?> · <?= e($guide['reading_time']) ?> · <?= e($guide['difficulty']) ?></div>
    <h1 class="h1 fw-bold mb-2"><?= e($guide['title']) ?></h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:44rem;"><?= e($guide['short_description']) ?></p>
  </div>
</section>

<div class="container-xl py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="<?= e(url_for('freelancing.php')) ?>" class="small fw-semibold text-decoration-none ah-text-accent">
      <i class="bi bi-arrow-left me-1"></i>All Freelancing Playbooks
    </a>
    <button
      type="button"
      class="btn btn-sm btn-outline-secondary"
      data-bookmark-btn
      data-id="<?= e($guide['external_id']) ?>"
      data-type="Freelancing"
      data-title="<?= e($guide['title']) ?>"
      data-subtitle="<?= e($guide['category_name'] . ' · ' . $guide['reading_time']) ?>"
      data-url="<?= e(url_for('freelancing-detail.php?slug=' . urlencode($guide['slug']))) ?>"
    >
      <i class="bi bi-bookmark me-1"></i><span data-bookmark-label>Save</span>
    </button>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-8">
      <article class="ah-card overflow-hidden">
        <div class="ah-thumb-16x9">
          <img src="<?= e(url_for($guide['thumbnail'])) ?>" alt="<?= e($guide['title']) ?>" />
        </div>
        <div class="p-4 p-sm-5 d-flex flex-column gap-4">
          <nav aria-label="Playbook Contents" class="ah-subcard p-3 p-sm-4">
            <div class="small fw-bold mb-2">In This Playbook</div>
            <ul class="list-unstyled small mb-0 d-flex flex-column gap-1">
              <?php foreach ($sections as $sec): ?>
                <?php $anchor = slugify_text((string)($sec['heading'] ?? '')); ?>
                <li><a href="#<?= e($anchor) ?>" class="ah-text-accent text-decoration-none fw-medium"><?= e((string)($sec['heading'] ?? '')) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </nav>

          <?php foreach ($sections as $sec): ?>
            <?php $anchor = slugify_text((string)($sec['heading'] ?? '')); ?>
            <section id="<?= e($anchor) ?>">
              <h2 class="h4 fw-bold mb-2"><?= e((string)($sec['heading'] ?? '')) ?></h2>
              <?php if (!empty($sec['body'])): ?>
                <p style="line-height:1.7;"><?= e((string)$sec['body']) ?></p>
              <?php endif; ?>
              <?php if (!empty($sec['bullets']) && is_array($sec['bullets'])): ?>
                <ul class="small d-flex flex-column gap-2">
                  <?php foreach ($sec['bullets'] as $b): ?>
                    <li><?= e((string)$b) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <?php if (!empty($sec['exampleBox']) && is_array($sec['exampleBox'])): ?>
                <div class="ah-subcard p-3 p-sm-4 mt-3">
                  <div class="small fw-bold ah-text-accent mb-2"><?= e((string)($sec['exampleBox']['title'] ?? 'Example')) ?></div>
                  <pre class="mb-0 small" style="white-space:pre-wrap; font-family:inherit;"><?= e((string)($sec['exampleBox']['content'] ?? '')) ?></pre>
                </div>
              <?php endif; ?>
              <?php if (!empty($sec['internalLink']) && is_array($sec['internalLink'])): ?>
                <div class="mt-2">
                  <a href="<?= e(resolve_internal_route((string)($sec['internalLink']['to'] ?? '/'))) ?>" class="small fw-semibold ah-text-accent text-decoration-none">
                    <?= e((string)($sec['internalLink']['label'] ?? 'Explore')) ?> <i class="bi bi-arrow-right"></i>
                  </a>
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
        <h2 class="h6 fw-bold mb-3">Action Checklist</h2>
        <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
          <?php foreach ($checklist as $step): ?>
            <li class="d-flex align-items-start gap-2"><i class="bi bi-check2-square ah-text-accent mt-1"></i><span><?= e((string)$step) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="ah-hero-gradient rounded-4 p-4 text-white">
        <h3 class="h6 fw-bold text-white mb-2">Interactive Toolkit &amp; Templates</h3>
        <p class="small mb-3" style="color:#cbd5e1;">Pair this playbook with our Career Quiz and ATS CV Bullet Generator.</p>
        <div class="d-grid gap-2">
          <a href="<?= e(url_for('toolkit.php?tab=career-quiz')) ?>" class="btn btn-ah-primary btn-sm">Take Career Quiz</a>
          <a href="<?= e(url_for('resources.php')) ?>" class="btn btn-outline-light btn-sm">Browse Free Resources</a>
        </div>
      </div>
    </aside>
  </div>

  <section class="mt-5 pt-4 border-top">
    <h2 class="h4 fw-bold mb-4">Continue Learning</h2>
    <div class="row g-4">
      <?php foreach ($related as $item): ?>
        <div class="col-md-4"><?php render_guide_card($item); ?></div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
