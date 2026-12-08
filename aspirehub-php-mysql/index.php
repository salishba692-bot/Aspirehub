<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/cards.php';

$pdo = get_db();

$scholarshipCount = (int)$pdo->query('SELECT COUNT(*) FROM scholarships')->fetchColumn();
$guideCount = (int)$pdo->query('SELECT COUNT(*) FROM freelancing_guides')->fetchColumn();
$resourceCount = (int)$pdo->query('SELECT COUNT(*) FROM free_resources')->fetchColumn();
$blogCount = (int)$pdo->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn();
$toolCount = (int)$pdo->query('SELECT COUNT(*) FROM ai_tools')->fetchColumn();

$featuredScholarships = $pdo->query('SELECT * FROM scholarships WHERE is_featured = 1 ORDER BY id ASC LIMIT 3')->fetchAll();
$popularGuides = $pdo->query(
    'SELECT fg.*, c.name AS category_name
     FROM freelancing_guides fg
     JOIN categories c ON c.id = fg.category_id
     WHERE fg.is_featured = 1
     ORDER BY fg.id ASC LIMIT 4'
)->fetchAll();
$trendingTools = $pdo->query(
    'SELECT t.*, c.name AS category_name
     FROM ai_tools t
     JOIN categories c ON c.id = t.category_id
     WHERE t.is_popular = 1
     ORDER BY t.id ASC LIMIT 6'
)->fetchAll();
$featuredResources = $pdo->query(
    'SELECT r.*, c.name AS category_name
     FROM free_resources r
     JOIN categories c ON c.id = r.category_id
     ORDER BY r.id ASC LIMIT 3'
)->fetchAll();
$latestPosts = $pdo->query(
    'SELECT b.*, c.name AS category_name
     FROM blog_posts b
     JOIN categories c ON c.id = b.category_id
     ORDER BY b.published_at DESC LIMIT 3'
)->fetchAll();

$pageTitle = 'AspireHub – Global Scholarships, Freelancing, Remote Careers & AI Tools';
$pageDescription = 'Explore international scholarships, remote jobs, freelancing playbooks, verified AI tools, and free learning guides on AspireHub.';
require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="ah-hero-gradient py-5">
  <div class="container-xl py-3 py-lg-4 position-relative">
    <div class="row g-5 align-items-center">
      <div class="col-lg-7">
        <p class="small fw-semibold mb-2" style="color:#4DA8FF;">VERIFIED SCHOLARSHIPS · FREELANCING · AI TOOLS</p>
        <h1 class="display-5 ah-hero-title mb-3">
          Build Your Global Study &amp; Digital Career Roadmap
        </h1>
        <p class="fs-6 mb-4" style="color:rgba(226,232,240,0.9); max-width:36rem;">
          Explore verified international scholarships, beginner-friendly freelancing playbooks, honest AI tool comparisons, and free study resources in one organized platform.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-4">
          <a href="<?= e(url_for('scholarships.php')) ?>" class="btn btn-ah-primary px-4 py-2.5">
            Explore Scholarships <i class="bi bi-arrow-right ms-1"></i>
          </a>
          <a href="<?= e(url_for('ai-tools.php')) ?>" class="btn btn-outline-light px-4 py-2.5 rounded-3">
            Explore AI Tools
          </a>
        </div>
        <div class="row g-3 pt-3 border-top border-light border-opacity-15" style="max-width:460px;">
          <div class="col-4">
            <div class="fs-4 fw-bold text-white"><?= $scholarshipCount ?></div>
            <div class="small" style="color:#cbd5e1;">Scholarships</div>
          </div>
          <div class="col-4">
            <div class="fs-4 fw-bold text-white"><?= $guideCount + $resourceCount + $blogCount ?></div>
            <div class="small" style="color:#cbd5e1;">Guides &amp; Blogs</div>
          </div>
          <div class="col-4">
            <div class="fs-4 fw-bold text-white"><?= $toolCount ?></div>
            <div class="small" style="color:#cbd5e1;">AI Tools</div>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="bg-white p-2 rounded-4 shadow-lg">
          <img src="<?= e(url_for('assets/images/hero_education_campus_1795001582302.jpg')) ?>" alt="Students collaborating at campus library" class="img-fluid rounded-3 w-100" style="min-height:260px; object-fit:cover;" />
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Main Categories -->
<section class="container-xl py-5">
  <div class="mb-4">
    <div class="ah-kicker mb-1">THREE CORE PILLARS</div>
    <h2 class="h2 fw-bold">Everything Needed to Study Abroad &amp; Earn Remotely</h2>
  </div>
  <div class="row g-4">
    <div class="col-md-4">
      <a href="<?= e(url_for('scholarships.php')) ?>" class="ah-card ah-card-hover p-4 text-decoration-none d-flex flex-column justify-content-between h-100" style="color:inherit;">
        <div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge-ah-pill p-2"><i class="bi bi-mortarboard fs-5"></i></span>
            <span class="font-mono-code small ah-text-muted">01</span>
          </div>
          <h3 class="h5 fw-bold mb-2">Global Scholarships</h3>
          <p class="small ah-text-muted">Filter fully funded and regional scholarships with clear eligibility, checklists, and official portals.</p>
        </div>
        <div class="pt-3 border-top small fw-semibold ah-text-accent">Browse Scholarships <i class="bi bi-arrow-right"></i></div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="<?= e(url_for('freelancing.php')) ?>" class="ah-card ah-card-hover p-4 text-decoration-none d-flex flex-column justify-content-between h-100" style="color:inherit;">
        <div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge-ah-pill p-2"><i class="bi bi-briefcase fs-5"></i></span>
            <span class="font-mono-code small ah-text-muted">02</span>
          </div>
          <h3 class="h5 fw-bold mb-2">Freelancing &amp; Remote Work</h3>
          <p class="small ah-text-muted">Step-by-step playbooks covering Fiverr, Upwork, portfolio building, client proposals, and pricing.</p>
        </div>
        <div class="pt-3 border-top small fw-semibold ah-text-accent">Read Playbooks <i class="bi bi-arrow-right"></i></div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="<?= e(url_for('ai-tools.php')) ?>" class="ah-card ah-card-hover p-4 text-decoration-none d-flex flex-column justify-content-between h-100" style="color:inherit;">
        <div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge-ah-pill p-2"><i class="bi bi-cpu fs-5"></i></span>
            <span class="font-mono-code small ah-text-muted">03</span>
          </div>
          <h3 class="h5 fw-bold mb-2">AI Tools Directory</h3>
          <p class="small ah-text-muted">Compare 20 coding, research, writing, and presentation AI tools side by side with transparent limits.</p>
        </div>
        <div class="pt-3 border-top small fw-semibold ah-text-accent">Explore AI Directory <i class="bi bi-arrow-right"></i></div>
      </a>
    </div>
  </div>
</section>

<!-- Featured Scholarships -->
<section class="ah-surface-band py-5">
  <div class="container-xl">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
      <div>
        <div class="ah-kicker mb-1">SCHOLARSHIP HUB</div>
        <h2 class="h2 fw-bold mb-1">Featured International Opportunities</h2>
        <p class="small ah-text-muted mb-0">Verified portals with checklists, benefits, and transparent status labels.</p>
      </div>
      <a href="<?= e(url_for('scholarships.php')) ?>" class="small fw-semibold ah-text-accent text-decoration-none">View All (<?= $scholarshipCount ?>) <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($featuredScholarships as $sch): ?>
        <div class="col-md-6 col-lg-4"><?php render_scholarship_card($sch); ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Toolkit Quick Launch -->
<section class="container-xl py-5">
  <div class="ah-hero-gradient rounded-4 p-4 p-md-5">
    <div class="position-relative">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
          <div class="small fw-semibold mb-1" style="color:#4DA8FF;">INTERACTIVE WORKSPACE</div>
          <h2 class="h2 fw-bold text-white mb-1">Student &amp; Career Toolkit</h2>
          <p class="small mb-0" style="color:rgba(226,232,240,0.9);">Check scholarship readiness, take the career matcher quiz, and generate ATS CV bullets.</p>
        </div>
        <a href="<?= e(url_for('toolkit.php')) ?>" class="btn btn-ah-primary px-4">Open Toolkit <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
      <div class="row g-3">
        <?php
        $kitLinks = [
            ['title' => 'Eligibility Checklist', 'desc' => 'Audit transcripts, SOP, referees, and language tests.', 'tab' => 'eligibility', 'icon' => 'bi-clipboard-check'],
            ['title' => 'Career Interest Quiz', 'desc' => 'Match your weekly schedule to a digital career track.', 'tab' => 'career-quiz', 'icon' => 'bi-compass'],
            ['title' => 'ATS CV Bullet Generator', 'desc' => 'Turn projects into clean action-verb resume bullets.', 'tab' => 'cv-tips', 'icon' => 'bi-file-earmark-text'],
            ['title' => 'Skill Assessment Quiz', 'desc' => 'Test web, AI, and remote workflow fundamentals.', 'tab' => 'skill-quiz', 'icon' => 'bi-award'],
        ];
        foreach ($kitLinks as $kl): ?>
          <div class="col-sm-6 col-lg-3">
            <a href="<?= e(url_for('toolkit.php?tab=' . $kl['tab'])) ?>" class="d-block p-3 rounded-3 text-decoration-none h-100" style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.16); color:#fff;">
              <i class="bi <?= e($kl['icon']) ?> fs-5 d-block mb-2" style="color:#4DA8FF;"></i>
              <div class="fw-bold small mb-1"><?= e($kl['title']) ?></div>
              <div class="small" style="color:#cbd5e1;"><?= e($kl['desc']) ?></div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Popular Freelancing Guides -->
<section class="container-xl pb-5">
  <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
    <div>
      <div class="ah-kicker mb-1">CAREER PLAYBOOKS</div>
      <h2 class="h2 fw-bold mb-0">Popular Freelancing &amp; Remote Guides</h2>
    </div>
    <a href="<?= e(url_for('freelancing.php')) ?>" class="small fw-semibold ah-text-accent text-decoration-none">All Playbooks (<?= $guideCount ?>) <i class="bi bi-arrow-right"></i></a>
  </div>
  <div class="row g-4">
    <?php foreach ($popularGuides as $g): ?>
      <div class="col-md-6 col-lg-3"><?php render_guide_card($g); ?></div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Trending AI Tools -->
<section class="ah-surface-band py-5">
  <div class="container-xl">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
      <div>
        <div class="ah-kicker mb-1">AI TOOLS DIRECTORY</div>
        <h2 class="h2 fw-bold mb-0">Trending AI Assistants &amp; Builders</h2>
      </div>
      <div class="d-flex gap-3">
        <a href="<?= e(url_for('ai-tools-compare.php')) ?>" class="small fw-semibold ah-text-accent text-decoration-none">Compare Tools</a>
        <a href="<?= e(url_for('ai-tools.php')) ?>" class="small fw-semibold ah-text-accent text-decoration-none">All (<?= $toolCount ?>) <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
    <div class="row g-4">
      <?php foreach ($trendingTools as $tool): ?>
        <div class="col-md-6 col-lg-4"><?php render_tool_card($tool); ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Free Resources -->
<section class="container-xl py-5">
  <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
    <div>
      <div class="ah-kicker mb-1">FREE STUDY &amp; CV TEMPLATES</div>
      <h2 class="h2 fw-bold mb-0">Open Learning Resources</h2>
    </div>
    <a href="<?= e(url_for('resources.php')) ?>" class="small fw-semibold ah-text-accent text-decoration-none">Browse Resources (<?= $resourceCount ?>) <i class="bi bi-arrow-right"></i></a>
  </div>
  <div class="row g-4">
    <?php foreach ($featuredResources as $res): ?>
      <div class="col-md-4"><?php render_resource_card($res); ?></div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Blog Articles -->
<section class="container-xl pb-5">
  <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
    <div>
      <div class="ah-kicker mb-1">ASPIREHUB JOURNAL</div>
      <h2 class="h2 fw-bold mb-0">Latest Guidance Articles</h2>
    </div>
    <a href="<?= e(url_for('blog.php')) ?>" class="small fw-semibold ah-text-accent text-decoration-none">All Articles (<?= $blogCount ?>) <i class="bi bi-arrow-right"></i></a>
  </div>
  <div class="row g-4">
    <?php foreach ($latestPosts as $post): ?>
      <div class="col-md-4"><?php render_blog_card($post); ?></div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Newsletter -->
<section class="container-xl pb-4">
  <?php render_newsletter_band(); ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
