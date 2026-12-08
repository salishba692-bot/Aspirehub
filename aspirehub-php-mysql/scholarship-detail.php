<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$pdo = get_db();

$stmt = $pdo->prepare('SELECT * FROM scholarships WHERE slug = ? LIMIT 1');
$stmt->execute([$slug]);
$scholarship = $stmt->fetch();

if (!$scholarship) {
    http_response_code(404);
    $pageTitle = 'Scholarship Not Found – AspireHub';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container-xl py-5 text-center">
      <div class="ah-card p-5 mx-auto" style="max-width:540px;">
        <h1 class="h4 fw-bold mb-2">Scholarship not found</h1>
        <p class="small ah-text-muted mb-3">The requested scholarship entry could not be found.</p>
        <a href="<?= e(url_for('scholarships.php')) ?>" class="btn btn-ah-primary btn-sm">Back to Scholarships</a>
      </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$criteria = decode_json_array($scholarship['eligibility_criteria_json']);
$documents = decode_json_array($scholarship['required_documents_json']);
$benefits = decode_json_array($scholarship['benefits_json']);
$process = decode_json_array($scholarship['application_process_json']);
$dates = decode_json_array($scholarship['important_dates_json']);
$crossLinks = get_scholarship_cross_links(decode_json_array($scholarship['related_links_json']));

$relStmt = $pdo->prepare('SELECT * FROM scholarships WHERE id != ? ORDER BY (degree_level = ?) DESC, id ASC LIMIT 3');
$relStmt->execute([$scholarship['id'], $scholarship['degree_level']]);
$related = $relStmt->fetchAll();

$pageTitle = $scholarship['title'] . ' – AspireHub';
$pageDescription = $scholarship['eligibility_summary'];
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;"><?= e($scholarship['country']) ?> · <?= e($scholarship['degree_level']) ?> · <?= e($scholarship['funding_type']) ?></div>
    <h1 class="h1 fw-bold mb-2"><?= e($scholarship['title']) ?></h1>
    <p class="mb-0 small" style="color:#cbd5e1;"><?= e($scholarship['organization']) ?></p>
  </div>
</section>

<div class="container-xl py-4">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
      <li class="breadcrumb-item"><a href="<?= e(url_for('index.php')) ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= e(url_for('scholarships.php')) ?>">Scholarships</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($scholarship['title']) ?></li>
    </ol>
  </nav>

  <?php if ($scholarship['status'] === 'Expired'): ?>
    <div class="alert alert-danger d-flex align-items-start gap-2 rounded-3 mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill mt-1"></i>
      <div class="small">
        <strong>Expired Cycle (<?= e($scholarship['deadline']) ?>):</strong> Retained for planning reference. Check the official host portal below for the next intake window.
      </div>
    </div>
  <?php endif; ?>

  <div class="ah-card p-3 mb-4 d-flex align-items-start gap-2 small ah-text-muted">
    <i class="bi bi-info-circle ah-text-accent mt-1"></i>
    <span><?= e($scholarship['data_notice']) ?></span>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-8 d-flex flex-column gap-4">
      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Programme Overview</h2>
        <p class="mb-0" style="line-height:1.7;"><?= e($scholarship['full_description']) ?></p>
      </section>

      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Eligibility Criteria</h2>
        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
          <?php foreach ($criteria as $item): ?>
            <li class="d-flex align-items-start gap-2 small"><i class="bi bi-check-circle-fill ah-text-accent mt-1"></i><span><?= e((string)$item) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Required Documents</h2>
        <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
          <?php foreach ($documents as $doc): ?>
            <li class="d-flex align-items-start gap-2 small"><i class="bi bi-file-earmark-check ah-text-accent mt-1"></i><span><?= e((string)$doc) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Funding &amp; Benefits</h2>
        <ul class="mb-0 d-flex flex-column gap-2 small">
          <?php foreach ($benefits as $ben): ?>
            <li><?= e((string)$ben) ?></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Step-by-Step Application Process</h2>
        <ol class="mb-0 d-flex flex-column gap-2 small">
          <?php foreach ($process as $step): ?>
            <li><?= e((string)$step) ?></li>
          <?php endforeach; ?>
        </ol>
      </section>

      <?php render_cross_links($crossLinks, 'Prepare Your Application'); ?>
    </div>

    <aside class="col-lg-4 d-flex flex-column gap-4">
      <div class="ah-card p-4">
        <h2 class="h6 fw-bold mb-3">Quick Facts</h2>
        <dl class="small mb-4">
          <div class="d-flex justify-content-between py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Country</dt>
            <dd class="mb-0 fw-semibold"><?= e($scholarship['country']) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Degree</dt>
            <dd class="mb-0 fw-semibold"><?= e($scholarship['degree_level']) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Funding</dt>
            <dd class="mb-0 fw-semibold"><?= e($scholarship['funding_type']) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Deadline</dt>
            <dd class="mb-0 fw-semibold text-end"><?= e($scholarship['deadline']) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2">
            <dt class="ah-text-muted fw-normal">Updated</dt>
            <dd class="mb-0 fw-semibold"><?= e(format_readable_date($scholarship['last_updated'])) ?></dd>
          </div>
        </dl>

        <div class="d-grid gap-2">
          <a href="<?= e(safe_url($scholarship['official_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ah-primary">
            Official Portal <i class="bi bi-box-arrow-up-right ms-1"></i>
          </a>
          <button
            type="button"
            class="btn btn-outline-secondary"
            data-bookmark-btn
            data-id="<?= e($scholarship['external_id']) ?>"
            data-type="Scholarship"
            data-title="<?= e($scholarship['title']) ?>"
            data-subtitle="<?= e($scholarship['country'] . ' · ' . $scholarship['degree_level']) ?>"
            data-url="<?= e(url_for('scholarship-detail.php?slug=' . urlencode($scholarship['slug']))) ?>"
          >
            <i class="bi bi-bookmark me-1"></i>
            <span data-bookmark-label>Save</span>
          </button>
        </div>
      </div>

      <?php if (!empty($dates)): ?>
        <div class="ah-card p-4">
          <h3 class="h6 fw-bold mb-3">Important Dates</h3>
          <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
            <?php foreach ($dates as $d): ?>
              <li class="d-flex justify-content-between gap-2">
                <span class="ah-text-muted"><?= e((string)($d['label'] ?? '')) ?></span>
                <span class="fw-semibold text-end"><?= e((string)($d['date'] ?? '')) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    </aside>
  </div>

  <?php if (!empty($related)): ?>
    <section class="mt-5 pt-4 border-top">
      <h2 class="h4 fw-bold mb-4">Related Opportunities</h2>
      <div class="row g-4">
        <?php foreach ($related as $item): ?>
          <div class="col-md-4"><?php render_scholarship_card($item); ?></div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
