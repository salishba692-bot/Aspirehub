<?php
function render_scholarship_card(array $s): void
{
    $detailUrl = url_for('scholarship-detail.php?slug=' . urlencode($s['slug']));
    $statusClass = status_badge_class($s['status']);
    ?>
    <article class="ah-card ah-card-hover p-4 h-100 d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
          <span class="badge-ah-pill"><?= e($s['funding_type']) ?></span>
          <span class="badge rounded-pill <?= e($statusClass) ?>"><?= e($s['status']) ?></span>
        </div>
        <h3 class="h5 fw-bold mb-1">
          <a href="<?= e($detailUrl) ?>" class="text-decoration-none stretched-link" style="color:inherit;"><?= e($s['title']) ?></a>
        </h3>
        <p class="small ah-text-muted mb-3"><?= e($s['organization']) ?></p>
        <p class="small line-clamp-3 mb-3"><?= e($s['eligibility_summary']) ?></p>
      </div>
      <div class="pt-3 border-top d-flex justify-content-between align-items-center small">
        <span class="ah-text-muted"><i class="bi bi-geo-alt me-1"></i><?= e($s['country']) ?> · <?= e($s['degree_level']) ?></span>
        <span class="fw-semibold ah-text-accent">Details <i class="bi bi-arrow-right"></i></span>
      </div>
    </article>
    <?php
}

function render_guide_card(array $g): void
{
    $detailUrl = url_for('freelancing-detail.php?slug=' . urlencode($g['slug']));
    $thumb = url_for($g['thumbnail']);
    ?>
    <article class="ah-card ah-card-hover overflow-hidden h-100 d-flex flex-column">
      <div class="ah-thumb-16x9">
        <img src="<?= e($thumb) ?>" alt="<?= e($g['title']) ?>" loading="lazy" />
      </div>
      <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
        <div>
          <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
            <span class="badge-ah-pill"><?= e($g['category_name']) ?></span>
            <span class="small ah-text-muted"><?= e($g['reading_time']) ?></span>
          </div>
          <h3 class="h6 fw-bold mb-2">
            <a href="<?= e($detailUrl) ?>" class="text-decoration-none stretched-link" style="color:inherit;"><?= e($g['title']) ?></a>
          </h3>
          <p class="small ah-text-muted line-clamp-2 mb-3"><?= e($g['short_description']) ?></p>
        </div>
        <div class="small fw-semibold ah-text-accent">Read Playbook <i class="bi bi-arrow-right"></i></div>
      </div>
    </article>
    <?php
}

function render_tool_card(array $t): void
{
    $detailUrl = url_for('ai-tool-detail.php?slug=' . urlencode($t['slug']));
    ?>
    <article class="ah-card ah-card-hover p-4 h-100 d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
          <span class="badge-ah-pill"><?= e($t['category_name']) ?></span>
          <span class="badge text-bg-light border"><?= e($t['pricing_type']) ?></span>
        </div>
        <h3 class="h5 fw-bold mb-2">
          <a href="<?= e($detailUrl) ?>" class="text-decoration-none stretched-link" style="color:inherit;"><?= e($t['name']) ?></a>
        </h3>
        <p class="small ah-text-muted line-clamp-3 mb-3"><?= e($t['short_description']) ?></p>
      </div>
      <div class="pt-3 border-top d-flex justify-content-between align-items-center small">
        <span class="ah-text-muted"><?= (int)$t['is_verified'] === 1 ? 'Verified Tool' : 'Sample' ?></span>
        <span class="fw-semibold ah-text-accent">Review &amp; Specs <i class="bi bi-arrow-right"></i></span>
      </div>
    </article>
    <?php
}

function render_resource_card(array $r): void
{
    $detailUrl = url_for('resource-detail.php?slug=' . urlencode($r['slug']));
    ?>
    <article class="ah-card ah-card-hover p-4 h-100 d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
          <span class="badge-ah-pill"><?= e($r['category_name']) ?></span>
          <span class="small ah-text-muted"><?= e($r['reading_time']) ?></span>
        </div>
        <h3 class="h5 fw-bold mb-2">
          <a href="<?= e($detailUrl) ?>" class="text-decoration-none stretched-link" style="color:inherit;"><?= e($r['title']) ?></a>
        </h3>
        <p class="small ah-text-muted line-clamp-3 mb-3"><?= e($r['description']) ?></p>
      </div>
      <div class="pt-3 border-top d-flex justify-content-between align-items-center small">
        <span class="ah-text-muted"><?= e($r['provider']) ?></span>
        <span class="fw-semibold ah-text-accent">Open Guide <i class="bi bi-arrow-right"></i></span>
      </div>
    </article>
    <?php
}

function render_blog_card(array $b): void
{
    $detailUrl = url_for('blog-detail.php?slug=' . urlencode($b['slug']));
    $thumb = url_for($b['thumbnail']);
    ?>
    <article class="ah-card ah-card-hover overflow-hidden h-100 d-flex flex-column">
      <div class="ah-thumb-16x9">
        <img src="<?= e($thumb) ?>" alt="<?= e($b['title']) ?>" loading="lazy" />
      </div>
      <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
        <div>
          <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
            <span class="badge-ah-pill"><?= e($b['category_name']) ?></span>
            <span class="small ah-text-muted"><?= e($b['reading_time']) ?></span>
          </div>
          <h3 class="h6 fw-bold mb-2">
            <a href="<?= e($detailUrl) ?>" class="text-decoration-none stretched-link" style="color:inherit;"><?= e($b['title']) ?></a>
          </h3>
          <p class="small ah-text-muted line-clamp-2 mb-3"><?= e($b['excerpt']) ?></p>
        </div>
        <div class="small ah-text-muted"><?= e(format_readable_date($b['published_at'])) ?> · <?= e($b['author']) ?></div>
      </div>
    </article>
    <?php
}

function render_cross_links(array $links, string $heading = 'Related Guides & Toolkit'): void
{
    if (empty($links)) {
        return;
    }
    ?>
    <section class="ah-card p-4 p-sm-5 mt-4">
      <h2 class="h5 fw-bold mb-1"><?= e($heading) ?></h2>
      <p class="small ah-text-muted mb-4">Continue with connected tools, templates, and preparation guides.</p>
      <div class="row g-3">
        <?php foreach ($links as $item): ?>
          <div class="col-md-6">
            <a href="<?= e(resolve_internal_route((string)($item['to'] ?? '/'))) ?>" class="ah-subcard p-3 text-decoration-none d-flex justify-content-between align-items-start gap-2 h-100" style="color:inherit;">
              <div>
                <span class="d-block small fw-semibold ah-text-accent mb-1"><?= e($item['badge'] ?? 'Guide') ?></span>
                <div class="fw-bold small mb-1"><?= e($item['title'] ?? '') ?></div>
                <div class="small ah-text-muted"><?= e($item['description'] ?? '') ?></div>
              </div>
              <i class="bi bi-arrow-right ah-text-muted flex-shrink-0 mt-1"></i>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}

function render_newsletter_band(): void
{
    ?>
    <section class="ah-hero-gradient rounded-4 p-4 p-md-5 text-white">
      <div class="row align-items-center g-4 position-relative">
        <div class="col-lg-7">
          <div class="small fw-semibold mb-2" style="color:#4DA8FF;">Weekly Verified Updates</div>
          <h2 class="h3 fw-bold text-white mb-2">Get New Scholarship Windows &amp; Career Playbooks</h2>
          <p class="mb-0 small" style="color:rgba(226,232,240,0.9);">
            Subscribe for verified international scholarship alerts, remote career playbooks, and free learning guides saved straight to MySQL.
          </p>
        </div>
        <div class="col-lg-5">
          <form class="ah-newsletter-form d-flex flex-column flex-sm-row gap-2">
            <input type="email" required class="form-control" placeholder="Enter your email address" aria-label="Email address" />
            <button type="submit" class="btn btn-ah-primary px-4 text-nowrap">Subscribe</button>
            <div class="ah-newsletter-feedback"></div>
          </form>
        </div>
      </div>
    </section>
    <?php
}
