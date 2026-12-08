<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$topics = [
    'Scholarship Update or Expired Cycle Report',
    'Broken Official Link or Correction',
    'AI Tool Directory Listing Update',
    'Course / Learning Resource Suggestion',
    'General Platform Feedback',
];

$errors = [];
$savedMessage = false;
$fullName = '';
$email = '';
$topic = $topics[0];
$referenceUrl = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid session security token. Please refresh and submit again.';
    } else {
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $topic = trim((string)($_POST['topic'] ?? $topics[0]));
        $referenceUrl = trim((string)($_POST['reference_url'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));

        if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
            $errors[] = 'Please enter your name (2–120 characters).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (!in_array($topic, $topics, true)) {
            $topic = $topics[0];
        }
        if ($referenceUrl !== '' && safe_url($referenceUrl) === '#') {
            $errors[] = 'Reference URL must start with https:// or http:// (or leave blank).';
        }
        if (mb_strlen($message) < 15) {
            $errors[] = 'Please provide at least 15 characters of details.';
        }

        if (empty($errors)) {
            $pdo = get_db();
            $stmt = $pdo->prepare(
                'INSERT INTO contact_messages (full_name, email, topic, reference_url, message)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $fullName,
                strtolower($email),
                $topic,
                $referenceUrl !== '' ? $referenceUrl : null,
                $message,
            ]);
            $savedMessage = true;
            $fullName = $email = $referenceUrl = $message = '';
        }
    }
}

$pageTitle = 'Contact & Editorial Corrections – AspireHub';
$pageDescription = 'Report expired scholarship cycles, suggest learning resources, or contact the AspireHub editorial desk.';
require __DIR__ . '/includes/header.php';
?>

<section class="ah-page-header py-5">
  <div class="container-xl">
    <div class="small fw-semibold mb-1" style="color:#4DA8FF;">CONTACT DESK</div>
    <h1 class="h1 fw-bold mb-2">Contact &amp; Editorial Corrections</h1>
    <p class="mb-0 small" style="color:#cbd5e1; max-width:42rem;">Spotted an outdated scholarship deadline or broken portal URL? Messages submitted below are stored securely in MySQL.</p>
  </div>
</section>

<div class="container-xl py-5">
  <div class="row g-4 align-items-start">
    <div class="col-lg-7">
      <div class="ah-card p-4 p-sm-5">
        <h2 class="h4 fw-bold mb-2">Send an Editorial Note</h2>
        <p class="small ah-text-muted mb-4">Validated on server via PHP and saved with PDO prepared statements.</p>

        <?php if ($savedMessage): ?>
          <div class="alert alert-success rounded-3" role="alert">
            <strong>Thank you!</strong> Your message has been recorded in the MySQL database for review.
          </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger rounded-3 small" role="alert">
            <ul class="mb-0 ps-3">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= e(url_for('contact.php')) ?>" class="d-flex flex-column gap-3">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />

          <div class="row g-3">
            <div class="col-sm-6">
              <label for="c-name" class="form-label small fw-semibold">Full Name</label>
              <input id="c-name" type="text" name="full_name" value="<?= e($fullName) ?>" required class="form-control" placeholder="Your name" />
            </div>
            <div class="col-sm-6">
              <label for="c-email" class="form-label small fw-semibold">Email Address</label>
              <input id="c-email" type="email" name="email" value="<?= e($email) ?>" required class="form-control" placeholder="you@example.com" />
            </div>
          </div>

          <div>
            <label for="c-topic" class="form-label small fw-semibold">Inquiry Topic</label>
            <select id="c-topic" name="topic" class="form-select">
              <?php foreach ($topics as $tp): ?>
                <option value="<?= e($tp) ?>" <?= $topic === $tp ? 'selected' : '' ?>><?= e($tp) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label for="c-url" class="form-label small fw-semibold">Official Portal or Page URL (Optional)</label>
            <input id="c-url" type="url" name="reference_url" value="<?= e($referenceUrl) ?>" class="form-control" placeholder="https://..." />
          </div>

          <div>
            <label for="c-msg" class="form-label small fw-semibold">Details</label>
            <textarea id="c-msg" name="message" rows="5" required class="form-control" placeholder="Share scholarship details, link updates, or resource suggestions..."><?= e($message) ?></textarea>
          </div>

          <div>
            <button type="submit" class="btn btn-ah-navy px-4 py-2">
              <i class="bi bi-send me-1"></i>Submit Feedback
            </button>
          </div>
        </form>
      </div>
    </div>

    <aside class="col-lg-5 d-flex flex-column gap-4">
      <div class="ah-card p-4">
        <h3 class="h6 fw-bold mb-2"><i class="bi bi-envelope ah-text-accent me-2"></i>Direct Editorial Channel</h3>
        <p class="small ah-text-muted mb-2">For official corrections or listing requests, email our editorial desk:</p>
        <a href="mailto:salishba692@gmail.com" class="fw-semibold ah-text-accent text-decoration-none">salishba692@gmail.com</a>
      </div>

      <div class="ah-card p-4">
        <h3 class="h6 fw-bold mb-3"><i class="bi bi-shield-check ah-text-accent me-2"></i>Verification Policy</h3>
        <ul class="list-unstyled small ah-text-muted d-flex flex-column gap-2 mb-3">
          <li>We verify host portals and mark closed cycles as Expired.</li>
          <li>AspireHub is an informational guide—always apply directly through official host portals.</li>
        </ul>
        <div class="d-flex gap-3 small fw-semibold">
          <a href="<?= e(url_for('privacy-policy.php')) ?>" class="ah-text-accent text-decoration-none">Privacy Policy</a>
          <a href="<?= e(url_for('disclaimer.php')) ?>" class="ah-text-accent text-decoration-none">Disclaimer</a>
          <a href="<?= e(url_for('about.php')) ?>" class="ah-text-accent text-decoration-none">About</a>
        </div>
      </div>
    </aside>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
