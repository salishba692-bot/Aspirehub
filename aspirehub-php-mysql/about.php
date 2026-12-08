<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$pageTitle = 'About AspireHub – Mission, Vision & Verification Standards';
$pageDescription = 'Learn how AspireHub curates verified global scholarships, freelancing playbooks, AI tools, and free resources.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">ABOUT ASPIREHUB</div>
    <h1 class="h1 fw-bold mb-2">Removing Information Barriers Between Talent &amp; Opportunity</h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;">Transparent academic, remote career, and AI tool guidance built for students and independent learners worldwide.</p>
  </div>
</section>

<div class="container-xl py-5 d-flex flex-column gap-5">
  <div class="row g-4 align-items-stretch">
    <div class="col-lg-6">
      <div class="ah-card p-4 p-sm-5 h-100 d-flex flex-column justify-content-center">
        <div class="ah-kicker mb-2"><i class="bi bi-bullseye me-1"></i>OUR MISSION</div>
        <h2 class="h3 fw-bold mb-3">Making Verified Educational &amp; Digital Career Guidance Accessible</h2>
        <p class="mb-4" style="line-height:1.7;">
          Our mission is to make educational opportunities, digital skills, and modern technology resources accessible to everyone—without paywalls, clickbait deadlines, or exaggerated promises.
        </p>
        <div class="pt-3 border-top">
          <div class="ah-kicker mb-2"><i class="bi bi-eye me-1"></i>OUR VISION</div>
          <p class="small ah-text-muted mb-0" style="line-height:1.7;">
            A future where any motivated learner—regardless of geography or background—can verify international scholarships, master a freelance skill, and use AI workflows responsibly.
          </p>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="ah-card overflow-hidden h-100">
        <img src="<?= e(url_for('assets/images/about_mentorship_study_1795001583679.jpg')) ?>" alt="Academic mentorship and study planning" class="w-100 h-100" style="min-height:280px; object-fit:cover;" />
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="ah-card p-4 h-100">
        <span class="badge-ah-pill p-2 mb-3"><i class="bi bi-shield-check fs-5"></i></span>
        <h3 class="h5 fw-bold mb-2">Clear Scholarship Structure</h3>
        <p class="small ah-text-muted mb-0">Every listing organizes eligibility, required documents, benefits, official portal links, and expired-cycle warnings cleanly.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="ah-card p-4 h-100">
        <span class="badge-ah-pill p-2 mb-3"><i class="bi bi-compass fs-5"></i></span>
        <h3 class="h5 fw-bold mb-2">Practical Freelancing Roadmaps</h3>
        <p class="small ah-text-muted mb-0">Actionable beginner playbooks covering Fiverr, Upwork, portfolio building without prior clients, and client communication.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="ah-card p-4 h-100">
        <span class="badge-ah-pill p-2 mb-3"><i class="bi bi-check2-circle fs-5"></i></span>
        <h3 class="h5 fw-bold mb-2">Honest AI Tool Comparisons</h3>
        <p class="small ah-text-muted mb-0">Compare free tiers, supported platforms, and real limitations side by side without fabricated pricing claims.</p>
      </div>
    </div>
  </div>

  <?php render_newsletter_band(); ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
