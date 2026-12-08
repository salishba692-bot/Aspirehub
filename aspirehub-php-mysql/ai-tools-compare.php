<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = get_db();
$allTools = $pdo->query(
    'SELECT t.*, c.name AS category_name
     FROM ai_tools t
     JOIN categories c ON c.id = t.category_id
     ORDER BY t.name ASC'
)->fetchAll();

$bySlug = [];
foreach ($allTools as $t) {
    $bySlug[$t['slug']] = $t;
}

$requestedParam = trim((string)($_GET['tools'] ?? ''));
$selectedSlugs = [];
if ($requestedParam !== '') {
    $selectedSlugs = array_values(array_filter(array_map('trim', explode(',', $requestedParam)), fn($s) => isset($bySlug[$s])));
} elseif (isset($_GET['t1']) || isset($_GET['t2']) || isset($_GET['t3'])) {
    foreach (['t1', 't2', 't3'] as $k) {
        $s = trim((string)($_GET[$k] ?? ''));
        if ($s !== '' && isset($bySlug[$s]) && !in_array($s, $selectedSlugs, true)) {
            $selectedSlugs[] = $s;
        }
    }
}

if (empty($selectedSlugs)) {
    $selectedSlugs = array_slice(array_keys($bySlug), 0, 3);
}
$selectedSlugs = array_slice($selectedSlugs, 0, 3);
$selectedTools = array_map(fn($s) => $bySlug[$s], $selectedSlugs);

$pageTitle = 'Compare AI Tools Side by Side – AspireHub';
$pageDescription = 'Compare pricing tiers, free limits, platforms, and learning curves across AspireHub AI tools.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">AI COMPARISON TOOL</div>
    <h1 class="h1 fw-bold mb-2">Compare AI Tools Side by Side</h1>
    <p class="mb-0 small" style="color:#cbd5e1;">Select up to 3 AI tools from the MySQL directory to compare specs and free-tier availability.</p>
  </div>
</section>

<div class="container-xl py-4">
  <form method="get" action="<?= e(url_for('ai-tools-compare.php')) ?>" class="ah-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
      <?php for ($slot = 0; $slot < 3; $slot++): ?>
        <?php $currentSlug = $selectedSlugs[$slot] ?? ''; ?>
        <div class="col-md-3">
          <label for="slot-<?= $slot ?>" class="form-label small fw-semibold">Tool <?= $slot + 1 ?></label>
          <select id="slot-<?= $slot ?>" name="t<?= $slot + 1 ?>" class="form-select">
            <option value="">-- Select Tool --</option>
            <?php foreach ($allTools as $opt): ?>
              <option value="<?= e($opt['slug']) ?>" <?= $currentSlug === $opt['slug'] ? 'selected' : '' ?>><?= e($opt['name']) ?> (<?= e($opt['pricing_type']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endfor; ?>
      <div class="col-md-3">
        <button type="submit" class="btn btn-ah-primary w-100">Update Comparison</button>
      </div>
    </div>
  </form>

  <div class="ah-card overflow-hidden">
    <div class="table-responsive">
      <table class="table table-striped mb-0 align-middle">
        <thead>
          <tr>
            <th style="min-width:160px;">Attribute</th>
            <?php foreach ($selectedTools as $tool): ?>
              <th style="min-width:220px;">
                <a href="<?= e(url_for('ai-tool-detail.php?slug=' . urlencode($tool['slug']))) ?>" class="text-decoration-none ah-text-accent fw-bold">
                  <?= e($tool['name']) ?>
                </a>
              </th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody class="small">
          <tr>
            <td class="fw-semibold">Category</td>
            <?php foreach ($selectedTools as $tool): ?><td><?= e($tool['category_name']) ?></td><?php endforeach; ?>
          </tr>
          <tr>
            <td class="fw-semibold">Pricing Tier</td>
            <?php foreach ($selectedTools as $tool): ?><td><span class="badge-ah-pill"><?= e($tool['pricing_type']) ?></span></td><?php endforeach; ?>
          </tr>
          <tr>
            <td class="fw-semibold">Free Tier Available</td>
            <?php foreach ($selectedTools as $tool): $c = decode_json_array($tool['comparison_json']); ?>
              <td><?= e((string)($c['freeTierAvailable'] ?? 'Check portal')) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="fw-semibold">Best For</td>
            <?php foreach ($selectedTools as $tool): $c = decode_json_array($tool['comparison_json']); ?>
              <td><?= e((string)($c['bestFor'] ?? '')) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="fw-semibold">Platforms</td>
            <?php foreach ($selectedTools as $tool): $c = decode_json_array($tool['comparison_json']); ?>
              <td><?= e((string)($c['platforms'] ?? '')) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="fw-semibold">Learning Curve</td>
            <?php foreach ($selectedTools as $tool): $c = decode_json_array($tool['comparison_json']); ?>
              <td><?= e((string)($c['learningCurve'] ?? '')) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="fw-semibold">Key Strength</td>
            <?php foreach ($selectedTools as $tool): $c = decode_json_array($tool['comparison_json']); ?>
              <td><?= e((string)($c['keyStrength'] ?? '')) ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="fw-semibold">Official Portal</td>
            <?php foreach ($selectedTools as $tool): ?>
              <td>
                <a href="<?= e(safe_url($tool['official_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                  Visit <i class="bi bi-box-arrow-up-right"></i>
                </a>
              </td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
