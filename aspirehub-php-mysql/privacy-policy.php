<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Privacy Policy – AspireHub';
$pageDescription = 'AspireHub privacy practices covering browser bookmarks, form submissions, and external portal links.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">PLATFORM POLICY</div>
    <h1 class="h1 fw-bold mb-2">Privacy Policy</h1>
    <p class="mb-0 small" style="color:#cbd5e1;">Transparent data handling for bookmarks, contact forms, and external portal links.</p>
  </div>
</section>

<div class="container-xl py-5">
  <div class="ah-card p-4 p-sm-5 mx-auto d-flex flex-column gap-4" style="max-width:860px;">
    <div>
      <h2 class="h5 fw-bold mb-2">1. Local Browser Storage</h2>
      <p class="small ah-text-muted mb-0" style="line-height:1.7;">Saved bookmarks, eligibility checklist progress, and dark/light theme preferences are stored privately in your browser's <code>localStorage</code> and can be cleared anytime.</p>
    </div>
    <div>
      <h2 class="h5 fw-bold mb-2">2. Contact &amp; Newsletter Submissions</h2>
      <p class="small ah-text-muted mb-0" style="line-height:1.7;">When you submit the Contact or Newsletter form, only the details you enter are stored in the AspireHub MySQL database via prepared statements solely to respond to editorial corrections or updates.</p>
    </div>
    <div>
      <h2 class="h5 fw-bold mb-2">3. Official External Links</h2>
      <p class="small ah-text-muted mb-0" style="line-height:1.7;">Scholarship portals, open courseware sites, and AI tool links open third-party websites governed by their own privacy policies.</p>
    </div>
    <div class="pt-2 border-top small">
      Questions? Visit <a href="<?= e(url_for('contact.php')) ?>" class="ah-text-accent fw-semibold">Contact Us</a> or read our <a href="<?= e(url_for('disclaimer.php')) ?>" class="ah-text-accent fw-semibold">Disclaimer</a>.
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
