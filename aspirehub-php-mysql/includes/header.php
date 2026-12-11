<?php
require_once __DIR__ . '/helpers.php';
$pageTitle = $pageTitle ?? 'AspireHub – Global Scholarships, Freelancing, Remote Careers & AI Tools';
$pageDescription = $pageDescription ?? 'Explore international scholarships, remote jobs, freelancing playbooks, verified AI tools, and free learning guides on AspireHub.';
$pageOgType = $pageOgType ?? 'website';
$pageOgUrl = $pageOgUrl ?? current_canonical_url();
$pageOgImage = $pageOgImage ?? full_url_for('assets/images/og-image.jpg');
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');

$navItems = [
    ['label' => 'Home', 'href' => 'index.php', 'match' => ['index.php']],
    ['label' => 'Scholarships', 'href' => 'scholarships.php', 'match' => ['scholarships.php', 'scholarship-detail.php']],
    ['label' => 'Freelancing', 'href' => 'freelancing.php', 'match' => ['freelancing.php', 'freelancing-detail.php']],
    ['label' => 'AI Tools', 'href' => 'ai-tools.php', 'match' => ['ai-tools.php', 'ai-tool-detail.php', 'ai-tools-compare.php']],
    ['label' => 'Resources', 'href' => 'resources.php', 'match' => ['resources.php', 'resource-detail.php']],
    ['label' => 'Toolkit', 'href' => 'toolkit.php', 'match' => ['toolkit.php']],
    ['label' => 'Blog', 'href' => 'blog.php', 'match' => ['blog.php', 'blog-detail.php']],
    ['label' => 'About', 'href' => 'about.php', 'match' => ['about.php']],
];
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>" />
  <meta name="theme-color" content="#101B3D" />
  <link rel="canonical" href="<?= e($pageOgUrl) ?>" />
  <meta property="og:type" content="<?= e($pageOgType) ?>" />
  <meta property="og:locale" content="en_US" />
  <meta property="og:site_name" content="AspireHub" />
  <meta property="og:url" content="<?= e($pageOgUrl) ?>" />
  <meta property="og:title" content="<?= e($pageTitle) ?>" />
  <meta property="og:description" content="<?= e($pageDescription) ?>" />
  <meta property="og:image" content="<?= e($pageOgImage) ?>" />
  <meta property="og:image:type" content="image/jpeg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="<?= e($pageTitle) ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($pageTitle) ?>" />
  <meta name="twitter:description" content="<?= e($pageDescription) ?>" />
  <meta name="twitter:image" content="<?= e($pageOgImage) ?>" />
  <link rel="icon" type="image/svg+xml" href="<?= e(url_for('assets/images/favicon.svg')) ?>" />
  <link rel="icon" type="image/png" sizes="48x48" href="<?= e(url_for('assets/images/favicon-48x48.png')) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link href="<?= e(url_for('assets/css/style.css')) ?>" rel="stylesheet" />
  <script>
    (function () {
      try {
        var savedTheme = localStorage.getItem('aspirehub_theme');
        if (savedTheme === 'dark' || savedTheme === 'light') {
          document.documentElement.setAttribute('data-theme', savedTheme);
        }
      } catch (e) {}
    })();
    window.ASPIREHUB_BASE = <?= json_encode(app_base_path()) ?>;
  </script>
</head>
<body>
<header class="sticky-top ah-navbar">
  <div class="container-xl d-flex align-items-center justify-content-between py-2" style="min-height:64px;">
    <a href="<?= e(url_for('index.php')) ?>" aria-label="AspireHub Home" class="text-decoration-none">
      <?= brand_logo_html('light', 'md') ?>
    </a>

    <nav aria-label="Primary Navigation" class="d-none d-xl-flex align-items-center gap-4">
      <?php foreach ($navItems as $item): ?>
        <?php $active = in_array($currentPage, $item['match'], true); ?>
        <a href="<?= e(url_for($item['href'])) ?>" class="ah-nav-link <?= $active ? 'active' : '' ?>">
          <?= e($item['label']) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="d-flex align-items-center gap-2">
      <button type="button" class="btn-ah-icon" data-bs-toggle="modal" data-bs-target="#globalSearchModal" aria-label="Search AspireHub" title="Search (Ctrl+K)">
        <i class="bi bi-search"></i>
      </button>

      <button type="button" id="themeToggleBtn" class="btn-ah-icon" aria-label="Toggle Dark or Light Mode" title="Toggle Theme">
        <i class="bi bi-moon" id="themeToggleIcon"></i>
      </button>

      <button type="button" class="btn-ah-icon position-relative" data-bs-toggle="offcanvas" data-bs-target="#bookmarksDrawer" aria-label="Saved Bookmarks">
        <i class="bi bi-bookmark"></i>
        <span id="bookmarkCountBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-primary d-none" style="font-size:0.65rem;">0</span>
      </button>

      <button type="button" class="btn btn-ah-navy btn-sm d-none d-sm-inline-flex align-items-center px-3 py-2" data-bs-toggle="modal" data-bs-target="#getStartedModal">
        Get Started
      </button>

      <button type="button" class="btn-ah-icon d-xl-none" data-bs-toggle="collapse" data-bs-target="#mobileNavCollapse" aria-expanded="false" aria-label="Toggle Menu">
        <i class="bi bi-list fs-4"></i>
      </button>
    </div>
  </div>

  <div class="collapse d-xl-none border-top" id="mobileNavCollapse">
    <div class="container-xl py-3">
      <div class="row g-2">
        <?php foreach ($navItems as $item): ?>
          <div class="col-6">
            <a href="<?= e(url_for($item['href'])) ?>" class="d-block px-3 py-2 rounded-3 text-decoration-none fw-medium <?= in_array($currentPage, $item['match'], true) ? 'badge-ah-pill w-100' : 'ah-subcard' ?>" style="color:inherit;">
              <?= e($item['label']) ?>
            </a>
          </div>
        <?php endforeach; ?>
        <div class="col-6">
          <a href="<?= e(url_for('contact.php')) ?>" class="d-block px-3 py-2 rounded-3 text-decoration-none fw-medium ah-subcard" style="color:inherit;">Contact</a>
        </div>
      </div>
    </div>
  </div>
</header>
<main>
