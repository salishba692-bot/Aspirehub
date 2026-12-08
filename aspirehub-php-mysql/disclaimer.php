<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Editorial Disclaimer – AspireHub';
$pageDescription = 'Verification requirements and informational disclaimer for AspireHub scholarships, career guides, and AI tools.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">VERIFICATION STANDARDS</div>
    <h1 class="h1 fw-bold mb-2">Editorial Disclaimer</h1>
    <p class="mb-0 small" style="color:#cbd5e1;">Always confirm final deadlines, eligibility rules, and pricing directly on official portals.</p>
  </div>
</section>

<div class="container-xl py-5">
  <div class="ah-card p-4 p-sm-5 mx-auto d-flex flex-column gap-4" style="max-width:860px;">
    <div>
      <h2 class="h5 fw-bold mb-2">1. Informational Purpose Only</h2>
      <p class="small ah-text-muted mb-0" style="line-height:1.7;">All scholarship summaries, freelancing playbooks, AI comparisons, and quizzes on AspireHub are educational aids and do not guarantee admission, funding, or job placement.</p>
    </div>
    <div>
      <h2 class="h5 fw-bold mb-2">2. Official Host Portal Verification</h2>
      <p class="small ah-text-muted mb-0" style="line-height:1.7;">Government and university committees update intake dates and stipends each cycle. Always verify current requirements directly on the official host website linked on each listing.</p>
    </div>
    <div>
      <h2 class="h5 fw-bold mb-2">3. Report Outdated Information</h2>
      <p class="small ah-text-muted mb-0" style="line-height:1.7;">Notice a broken link or closed cycle? Submit a quick note via <a href="<?= e(url_for('contact.php')) ?>" class="ah-text-accent fw-semibold">Contact Us</a>.</p>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
