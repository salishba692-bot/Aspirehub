<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$tab = trim((string)($_GET['tab'] ?? 'eligibility'));
if (!in_array($tab, ['eligibility', 'career-quiz', 'cv-tips', 'skill-quiz'], true)) {
    $tab = 'eligibility';
}

$pageTitle = 'Interactive Student & Career Toolkit – AspireHub';
$pageDescription = 'Scholarship eligibility checklist, career interest quiz, ATS CV bullet generator, and practical skill quiz.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">INTERACTIVE WORKSPACE</div>
    <h1 class="h1 fw-bold mb-2">Student &amp; Career Toolkit</h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;">Run quick self-assessments, build measurable ATS CV bullets, and check scholarship readiness.</p>
  </div>
</section>

<div class="container-xl py-4">
  <ul class="nav nav-pills gap-2 mb-4" id="toolkitTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $tab === 'eligibility' ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#pane-eligibility" type="button" role="tab">
        <i class="bi bi-clipboard-check me-1"></i>Eligibility Checklist
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $tab === 'career-quiz' ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#pane-career-quiz" type="button" role="tab">
        <i class="bi bi-compass me-1"></i>Career Interest Quiz
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $tab === 'cv-tips' ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#pane-cv-tips" type="button" role="tab">
        <i class="bi bi-file-earmark-text me-1"></i>ATS CV Bullet Generator
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $tab === 'skill-quiz' ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#pane-skill-quiz" type="button" role="tab">
        <i class="bi bi-award me-1"></i>Skill Assessment Quiz
      </button>
    </li>
  </ul>

  <div class="tab-content">
    <!-- Tab 1: Eligibility Checklist -->
    <div class="tab-pane fade <?= $tab === 'eligibility' ? 'show active' : '' ?>" id="pane-eligibility" role="tabpanel">
      <div class="ah-card p-4 p-sm-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h2 class="h4 fw-bold mb-1">Scholarship Application Readiness Checklist</h2>
            <p class="small ah-text-muted mb-0">Check each item as you prepare your documents (saved automatically in your browser).</p>
          </div>
          <span class="badge-ah-pill fs-6" id="eligScoreBadge">0 / 6 Ready</span>
        </div>
        <div class="progress mb-4" style="height:10px;">
          <div class="progress-bar" id="eligProgressBar" role="progressbar" style="width:0%; background-color:#6956D8;"></div>
        </div>
        <div id="eligChecklistContainer" class="d-flex flex-column gap-2"></div>
      </div>
    </div>

    <!-- Tab 2: Career Interest Quiz -->
    <div class="tab-pane fade <?= $tab === 'career-quiz' ? 'show active' : '' ?>" id="pane-career-quiz" role="tabpanel">
      <div class="ah-card p-4 p-sm-5">
        <h2 class="h4 fw-bold mb-1">Digital Career Track Matcher</h2>
        <p class="small ah-text-muted mb-4">Answer 3 quick questions to find the best remote/freelancing starting track.</p>
        <form id="careerQuizForm" class="d-flex flex-column gap-3">
          <div>
            <label class="form-label small fw-bold">1. Which kind of work energizes you most?</label>
            <select name="interest" class="form-select">
              <option value="dev">Building websites, scripts, or interactive apps</option>
              <option value="design">Visual branding, UI layouts, and presentations</option>
              <option value="writing">Researching, writing articles, or SEO content</option>
              <option value="data">Spreadsheets, dashboards, and organizing data</option>
            </select>
          </div>
          <div>
            <label class="form-label small fw-bold">2. Weekly time available to practice?</label>
            <select name="hours" class="form-select">
              <option value="5">5–8 hours / week (alongside university)</option>
              <option value="12">12–20 hours / week</option>
              <option value="25">25+ hours / week (full sprint)</option>
            </select>
          </div>
          <div>
            <label class="form-label small fw-bold">3. Preferred first income path?</label>
            <select name="goal" class="form-select">
              <option value="freelance">Quick freelance gigs (Fiverr / Upwork)</option>
              <option value="remote">Long-term remote internship or junior role</option>
            </select>
          </div>
          <div>
            <button type="submit" class="btn btn-ah-primary">Get Recommended Track</button>
          </div>
        </form>
        <div id="careerQuizResult" class="ah-subcard p-4 mt-4 d-none"></div>
      </div>
    </div>

    <!-- Tab 3: ATS CV Bullet Generator -->
    <div class="tab-pane fade <?= $tab === 'cv-tips' ? 'show active' : '' ?>" id="pane-cv-tips" role="tabpanel">
      <div class="ah-card p-4 p-sm-5">
        <h2 class="h4 fw-bold mb-1">ATS CV Bullet-Point Generator</h2>
        <p class="small ah-text-muted mb-4">Turn a student project or freelance deliverable into a crisp, measurable resume line.</p>
        <form id="cvGenForm" class="row g-3">
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Action Verb</label>
            <select id="cvVerb" class="form-select">
              <option>Built</option>
              <option>Designed</option>
              <option>Automated</option>
              <option>Analyzed</option>
              <option>Led</option>
            </select>
          </div>
          <div class="col-md-8">
            <label class="form-label small fw-semibold">What did you build or deliver?</label>
            <input type="text" id="cvTask" class="form-control" placeholder="e.g. a responsive scholarship portal in PHP & MySQL" required />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Tools / Skills Used</label>
            <input type="text" id="cvTools" class="form-control" placeholder="e.g. Bootstrap 5, PDO, MySQL, JavaScript" required />
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Measurable Outcome</label>
            <input type="text" id="cvImpact" class="form-control" placeholder="e.g. reducing manual search time by 60% across 68 guides" required />
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-ah-primary">Generate ATS Bullet</button>
          </div>
        </form>
        <div id="cvGenOutputBox" class="ah-subcard p-4 mt-4 d-none">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-bold ah-text-accent">Generated Resume Bullet</span>
            <button type="button" id="copyCvBulletBtn" class="btn btn-sm btn-outline-secondary">Copy</button>
          </div>
          <p id="cvGenOutputText" class="mb-0 fw-medium"></p>
        </div>
      </div>
    </div>

    <!-- Tab 4: Skill Assessment Quiz -->
    <div class="tab-pane fade <?= $tab === 'skill-quiz' ? 'show active' : '' ?>" id="pane-skill-quiz" role="tabpanel">
      <div class="ah-card p-4 p-sm-5">
        <h2 class="h4 fw-bold mb-1">Practical Web, AI &amp; Freelancing Quiz</h2>
        <p class="small ah-text-muted mb-4">5 quick diagnostic questions to check your practical readiness.</p>
        <div id="skillQuizQuestions" class="d-flex flex-column gap-3"></div>
        <button type="button" id="gradeSkillQuizBtn" class="btn btn-ah-primary mt-4">Check Score</button>
        <div id="skillQuizScoreBox" class="ah-subcard p-4 mt-4 d-none"></div>
      </div>
    </div>
  </div>
</div>

<script src="<?= e(url_for('assets/js/toolkit.js')) ?>"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
