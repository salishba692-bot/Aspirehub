</main>

<footer class="ah-footer py-5 mt-5">
  <div class="container-xl">
    <div class="row g-4">
      <div class="col-lg-4">
        <a href="<?= e(url_for('index.php')) ?>" class="d-inline-block mb-3">
          <?= brand_logo_html('dark', 'md') ?>
        </a>
        <p class="small text-slate-300 mb-3" style="color:#cbd5e1; max-width:340px;">
          Transparent guidance on global scholarships, remote careers, freelancing playbooks, verified AI tools, and free student resources.
        </p>
        <div class="d-flex gap-2">
          <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="btn btn-sm btn-outline-light rounded-3 opacity-75">
            <i class="bi bi-linkedin"></i>
          </a>
          <a href="https://github.com" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="btn btn-sm btn-outline-light rounded-3 opacity-75">
            <i class="bi bi-github"></i>
          </a>
          <a href="<?= e(url_for('contact.php')) ?>" aria-label="Contact" class="btn btn-sm btn-outline-light rounded-3 opacity-75">
            <i class="bi bi-envelope"></i>
          </a>
        </div>
      </div>

      <div class="col-6 col-lg-2">
        <h3 class="h6 text-white fw-semibold mb-3">Scholarships</h3>
        <ul class="list-unstyled small d-flex flex-column gap-2">
          <li><a href="<?= e(url_for('scholarships.php')) ?>">All Scholarships</a></li>
          <li><a href="<?= e(url_for('scholarships.php?category=International+Scholarships')) ?>">International Awards</a></li>
          <li><a href="<?= e(url_for('scholarships.php?category=Fully+Funded+Scholarships')) ?>">Fully Funded Awards</a></li>
          <li><a href="<?= e(url_for('toolkit.php?tab=eligibility')) ?>">Eligibility Checklist</a></li>
          <li><a href="<?= e(url_for('blog-detail.php?slug=how-to-write-a-standout-statement-of-purpose')) ?>">SOP Writing Guide</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-3">
        <h3 class="h6 text-white fw-semibold mb-3">Careers &amp; AI Directory</h3>
        <ul class="list-unstyled small d-flex flex-column gap-2">
          <li><a href="<?= e(url_for('freelancing.php')) ?>">Career &amp; Freelancing</a></li>
          <li><a href="<?= e(url_for('freelancing-detail.php?slug=remote-jobs-and-global-internships-guide')) ?>">Remote Jobs &amp; Internships</a></li>
          <li><a href="<?= e(url_for('toolkit.php')) ?>">Student &amp; Career Toolkit</a></li>
          <li><a href="<?= e(url_for('ai-tools.php')) ?>">AI Tools Directory</a></li>
          <li><a href="<?= e(url_for('ai-tools-compare.php')) ?>">Compare AI Tools</a></li>
          <li><a href="<?= e(url_for('resources.php')) ?>">Free Resources</a></li>
        </ul>
      </div>

      <div class="col-lg-3">
        <h3 class="h6 text-white fw-semibold mb-3">Trust &amp; Editorial</h3>
        <ul class="list-unstyled small d-flex flex-column gap-2">
          <li><a href="<?= e(url_for('about.php')) ?>">About AspireHub</a></li>
          <li><a href="<?= e(url_for('contact.php')) ?>">Contact &amp; Corrections</a></li>
          <li><a href="<?= e(url_for('privacy-policy.php')) ?>">Privacy Policy</a></li>
          <li><a href="<?= e(url_for('disclaimer.php')) ?>">Editorial Disclaimer</a></li>
          <li><a href="<?= e(url_for('blog.php')) ?>">AspireHub Blog</a></li>
          <li><a href="https://health-care-and-fitness.vercel.app/" target="_blank" rel="noopener noreferrer">CareHub</a></li>
        </ul>
      </div>
    </div>

    <div class="border-top border-light border-opacity-10 mt-4 pt-4 d-flex flex-column flex-sm-row justify-content-between gap-2 small" style="color:#94a3b8;">
      <span>© <?= date('Y') ?> AspireHub. All rights reserved.</span>
      <span>Verify deadlines directly on official host portals before applying.</span>
    </div>
  </div>
</footer>

<!-- Global Search Modal -->
<div class="modal fade" id="globalSearchModal" tabindex="-1" aria-labelledby="globalSearchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content rounded-4">
      <div class="modal-header border-bottom">
        <h2 class="modal-title fs-6 fw-bold" id="globalSearchModalLabel">Search AspireHub (Scholarships, Guides, AI Tools, Resources)</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="input-group mb-3">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search" id="globalSearchInput" class="form-control" placeholder="Type e.g. Chevening, Fiverr, ChatGPT, Academic CV..." autocomplete="off" />
        </div>
        <div id="globalSearchResults" class="d-flex flex-column gap-2 small ah-text-muted">
          Start typing at least 2 characters to search across the MySQL database.
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bookmarks Offcanvas Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="bookmarksDrawer" aria-labelledby="bookmarksDrawerLabel">
  <div class="offcanvas-header border-bottom">
    <h2 class="offcanvas-title fs-5 fw-bold" id="bookmarksDrawerLabel">Saved Bookmarks</h2>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column">
    <p class="small ah-text-muted">Saved privately in your browser for quick revision across scholarships, tools, and guides.</p>
    <div id="bookmarksListContainer" class="d-flex flex-column gap-2 flex-grow-1"></div>
    <button type="button" id="clearBookmarksBtn" class="btn btn-outline-danger btn-sm mt-3 d-none">Clear All Bookmarks</button>
  </div>
</div>

<!-- Get Started Modal -->
<div class="modal fade" id="getStartedModal" tabindex="-1" aria-labelledby="getStartedModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header border-bottom">
        <h2 class="modal-title fs-5 fw-bold" id="getStartedModalLabel">Choose Your Starting Track</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex flex-column gap-3">
        <a href="<?= e(url_for('scholarships.php')) ?>" class="ah-subcard p-3 text-decoration-none d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-bold" style="color:inherit;">Explore International Scholarships</div>
            <div class="small ah-text-muted">Filter by country, degree level, and funding coverage.</div>
          </div>
          <i class="bi bi-arrow-right ah-text-accent"></i>
        </a>
        <a href="<?= e(url_for('freelancing.php')) ?>" class="ah-subcard p-3 text-decoration-none d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-bold" style="color:inherit;">Start Freelancing &amp; Remote Work</div>
            <div class="small ah-text-muted">Step-by-step Fiverr, Upwork, portfolio, and client scripts.</div>
          </div>
          <i class="bi bi-arrow-right ah-text-accent"></i>
        </a>
        <a href="<?= e(url_for('toolkit.php')) ?>" class="ah-subcard p-3 text-decoration-none d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-bold" style="color:inherit;">Run Interactive Student Toolkit</div>
            <div class="small ah-text-muted">Eligibility checker, career quiz, and ATS CV generator.</div>
          </div>
          <i class="bi bi-arrow-right ah-text-accent"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="ahToastContainer"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url_for('assets/js/app.js')) ?>"></script>
</body>
</html>
