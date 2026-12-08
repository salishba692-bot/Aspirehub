<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$pdo = get_db();

$stmt = $pdo->prepare(
    'SELECT t.*, c.name AS category_name
     FROM ai_tools t
     JOIN categories c ON c.id = t.category_id
     WHERE t.slug = ? LIMIT 1'
);
$stmt->execute([$slug]);
$tool = $stmt->fetch();

if (!$tool) {
    http_response_code(404);
    $pageTitle = 'AI Tool Not Found – AspireHub';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container-xl py-5 text-center">
      <div class="ah-card p-5 mx-auto" style="max-width:540px;">
        <h1 class="h4 fw-bold mb-2">AI tool not found</h1>
        <a href="<?= e(url_for('ai-tools.php')) ?>" class="btn btn-ah-primary btn-sm mt-2">Browse AI Directory</a>
      </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$features = decode_json_array($tool['main_features_json']);
$useCases = decode_json_array($tool['use_cases_json']);
$limitations = decode_json_array($tool['limitations_json']);
$comparison = decode_json_array($tool['comparison_json']);

$relStmt = $pdo->prepare(
    'SELECT t.*, c.name AS category_name
     FROM ai_tools t
     JOIN categories c ON c.id = t.category_id
     WHERE t.id != ? ORDER BY (t.category_id = ?) DESC, t.is_popular DESC, t.id ASC LIMIT 3'
);
$relStmt->execute([$tool['id'], $tool['category_id']]);
$related = $relStmt->fetchAll();

$peerSlugs = array_slice(array_map(fn($r) => $r['slug'], $related), 0, 2);
$compareUrl = url_for('ai-tools-compare.php?tools=' . urlencode(implode(',', array_merge([$tool['slug']], $peerSlugs))));
$crossLinks = merge_cross_links(decode_json_array($tool['related_links_json']), get_tool_cross_links($tool['category_name']), '/ai-tools/' . $tool['slug']);

$pageTitle = $tool['name'] . ' – AI Tools Directory – AspireHub';
$pageDescription = $tool['short_description'];
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;"><?= e($tool['category_name']) ?> · <?= e($tool['pricing_type']) ?></div>
    <h1 class="h1 fw-bold mb-2"><?= e($tool['name']) ?></h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;"><?= e($tool['short_description']) ?></p>
  </div>
</section>

<div class="container-xl py-4">
  <a href="<?= e(url_for('ai-tools.php')) ?>" class="small fw-semibold text-decoration-none ah-text-accent d-inline-block mb-3">
    <i class="bi bi-arrow-left me-1"></i>Back to AI Tools Directory
  </a>

  <div class="ah-card p-3 mb-4 d-flex align-items-start gap-2 small ah-text-muted">
    <i class="bi bi-info-circle ah-text-accent mt-1"></i>
    <span><?= e($tool['data_notice']) ?></span>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-8 d-flex flex-column gap-4">
      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-2">Overview</h2>
        <p class="mb-0" style="line-height:1.7;"><?= e($tool['full_description']) ?></p>
      </section>

      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Main Features</h2>
        <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
          <?php foreach ($features as $f): ?>
            <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill ah-text-accent mt-1"></i><span><?= e((string)$f) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Practical Use Cases for Students &amp; Freelancers</h2>
        <ul class="small d-flex flex-column gap-2 mb-0">
          <?php foreach ($useCases as $u): ?>
            <li><?= e((string)$u) ?></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="ah-card p-4 p-sm-5">
        <h2 class="h5 fw-bold mb-3">Considerations &amp; Limitations</h2>
        <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
          <?php foreach ($limitations as $l): ?>
            <li class="d-flex align-items-start gap-2"><i class="bi bi-exclamation-circle text-warning mt-1"></i><span><?= e((string)$l) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <?php render_cross_links($crossLinks); ?>
    </div>

    <aside class="col-lg-4">
      <div class="ah-card p-4">
        <h2 class="h6 fw-bold mb-3">Quick Specs</h2>
        <dl class="small mb-4">
          <div class="py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Pricing Tier</dt>
            <dd class="mb-0 fw-bold ah-text-accent"><?= e($tool['pricing_type']) ?></dd>
            <dd class="mb-0 small ah-text-muted mt-1"><?= e($tool['pricing_note']) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Free Tier</dt>
            <dd class="mb-0 fw-semibold text-end"><?= e((string)($comparison['freeTierAvailable'] ?? 'Check vendor')) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Platforms</dt>
            <dd class="mb-0 fw-semibold text-end"><?= e((string)($comparison['platforms'] ?? 'Web')) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <dt class="ah-text-muted fw-normal">Learning Curve</dt>
            <dd class="mb-0 fw-semibold"><?= e((string)($comparison['learningCurve'] ?? 'Easy')) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2">
            <dt class="ah-text-muted fw-normal">Updated</dt>
            <dd class="mb-0 fw-semibold"><?= e(format_readable_date($tool['last_updated'])) ?></dd>
          </div>
        </dl>

        <div class="d-grid gap-2">
          <a href="<?= e($compareUrl) ?>" class="btn btn-ah-navy">Compare Side by Side</a>
          <a href="<?= e(safe_url($tool['official_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ah-primary">
            Visit Official Tool <i class="bi bi-box-arrow-up-right ms-1"></i>
          </a>
          <button
            type="button"
            class="btn btn-outline-secondary"
            data-bookmark-btn
            data-id="<?= e($tool['external_id']) ?>"
            data-type="AI Tool"
            data-title="<?= e($tool['name']) ?>"
            data-subtitle="<?= e($tool['category_name'] . ' · ' . $tool['pricing_type']) ?>"
            data-url="<?= e(url_for('ai-tool-detail.php?slug=' . urlencode($tool['slug']))) ?>"
          >
            <i class="bi bi-bookmark me-1"></i><span data-bookmark-label>Save</span>
          </button>
        </div>
      </div>
    </aside>
  </div>

  <section class="mt-5 pt-4 border-top">
    <h2 class="h4 fw-bold mb-4">Similar AI Tools</h2>
    <div class="row g-4">
      <?php foreach ($related as $item): ?>
        <div class="col-md-4"><?php render_tool_card($item); ?></div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
