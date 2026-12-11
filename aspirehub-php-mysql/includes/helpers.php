<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $scriptDir = preg_replace('#/api$#', '', $scriptDir) ?? $scriptDir;
    $scriptDir = rtrim($scriptDir, '/');
    $base = $scriptDir === '' ? '' : $scriptDir;
    return $base;
}

function url_for(string $path = ''): string
{
    $clean = ltrim($path, '/');
    $base = app_base_path();
    return ($base === '' ? '' : $base) . '/' . $clean;
}

function absolute_site_origin(): string
{
    $forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (strtolower($forwardedProto) === 'https') ||
        ((int)($_SERVER['SERVER_PORT'] ?? 80) === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $host) ?: 'localhost';
    return $scheme . '://' . $host;
}

function full_url_for(string $path = ''): string
{
    return absolute_site_origin() . url_for($path);
}

function current_canonical_url(): string
{
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $cleanUri = strtok($requestUri, '#') ?: '/';
    return absolute_site_origin() . $cleanUri;
}

function safe_url(?string $url): string
{
    if (!$url) {
        return '#';
    }
    $trimmed = trim($url);
    if (!filter_var($trimmed, FILTER_VALIDATE_URL)) {
        return '#';
    }
    $scheme = strtolower((string)parse_url($trimmed, PHP_URL_SCHEME));
    if (!in_array($scheme, ['http', 'https'], true)) {
        return '#';
    }
    return $trimmed;
}

function decode_json_array(?string $json): array
{
    if (!$json) {
        return [];
    }
    $decoded = json_decode($json, true);
    return is_array($decoded) ? $decoded : [];
}

function format_readable_date(?string $iso): string
{
    if (!$iso) {
        return 'Check portal';
    }
    $ts = strtotime($iso);
    if ($ts === false) {
        return $iso;
    }
    return date('M j, Y', $ts);
}

function slugify_text(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-');
}

/**
 * Maps internal SPA-style routes stored in database.sql JSON fields
 * to clean multi-page PHP URLs automatically.
 */
function resolve_internal_route(string $route): string
{
    if ($route === '' || $route === '/') {
        return url_for('index.php');
    }

    $parts = parse_url($route);
    $path = rtrim($parts['path'] ?? '/', '/');
    $query = isset($parts['query']) && $parts['query'] !== '' ? $parts['query'] : '';

    $staticMap = [
        '' => 'index.php',
        '/scholarships' => 'scholarships.php',
        '/freelancing' => 'freelancing.php',
        '/ai-tools' => 'ai-tools.php',
        '/ai-tools/compare' => 'ai-tools-compare.php',
        '/resources' => 'resources.php',
        '/toolkit' => 'toolkit.php',
        '/blog' => 'blog.php',
        '/about' => 'about.php',
        '/contact' => 'contact.php',
        '/privacy-policy' => 'privacy-policy.php',
        '/disclaimer' => 'disclaimer.php',
    ];

    if (isset($staticMap[$path])) {
        $target = url_for($staticMap[$path]);
        return $query !== '' ? $target . '?' . $query : $target;
    }

    if (preg_match('#^/scholarships/([^/]+)$#', $path, $m)) {
        return url_for('scholarship-detail.php?slug=' . urlencode($m[1]));
    }
    if (preg_match('#^/freelancing/([^/]+)$#', $path, $m)) {
        return url_for('freelancing-detail.php?slug=' . urlencode($m[1]));
    }
    if (preg_match('#^/ai-tools/([^/]+)$#', $path, $m)) {
        return url_for('ai-tool-detail.php?slug=' . urlencode($m[1]));
    }
    if (preg_match('#^/resources/([^/]+)$#', $path, $m)) {
        return url_for('resource-detail.php?slug=' . urlencode($m[1]));
    }
    if (preg_match('#^/blog/([^/]+)$#', $path, $m)) {
        return url_for('blog-detail.php?slug=' . urlencode($m[1]));
    }

    return url_for('index.php');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (!$token || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function brand_logo_html(string $variant = 'light', string $size = 'md'): string
{
    $dim = $size === 'sm' ? 28 : ($size === 'lg' ? 40 : 32);
    $textClass = $size === 'sm' ? 'fs-5' : ($size === 'lg' ? 'fs-3' : 'fs-4');
    $primaryStroke = $variant === 'dark' ? '#FFFFFF' : '#101B3D';
    $purpleAccent = $variant === 'dark' ? '#8B7BFF' : '#6956D8';
    $wordClass = $variant === 'dark' ? 'text-white' : 'brand-wordmark-ink';
    $hubClass = $variant === 'dark' ? 'brand-hub-dark' : 'brand-hub-light';

    return '
    <span class="d-inline-flex align-items-center gap-2 text-decoration-none user-select-none">
      <svg width="' . $dim . '" height="' . $dim . '" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="flex-shrink-0">
        <path d="M7.5 34L18.4 7.2C19.0 5.8 21.0 5.8 21.6 7.2L32.5 34" stroke="' . $primaryStroke . '" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" class="brand-stroke-primary"/>
        <path d="M11.6 25.2C14.3 21.7 17.1 20.2 20 20.2C22.9 20.2 25.7 21.7 28.4 25.2" stroke="' . $purpleAccent . '" stroke-width="2.6" stroke-linecap="round" class="brand-stroke-purple"/>
        <path d="M10.4 27.6H29.6" stroke="' . $primaryStroke . '" stroke-width="1.5" stroke-opacity="0.22" stroke-linecap="round"/>
        <path d="M20 31.5V15.2" stroke="' . $purpleAccent . '" stroke-width="2.7" stroke-linecap="round" class="brand-stroke-purple"/>
        <path d="M15.8 18.8L20 14.3L24.2 18.8" stroke="#4DA8FF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="fw-bold font-display tracking-tight ' . $textClass . ' ' . $wordClass . '">Aspire<span class="' . $hubClass . '">Hub</span></span>
    </span>';
}

function status_badge_class(string $status): string
{
    if ($status === 'Expired') {
        return 'badge-status-expired';
    }
    if ($status === 'Check Official Portal') {
        return 'badge-status-portal';
    }
    return 'badge-status-active';
}

function get_tool_cross_links(string $categoryName): array
{
    $base = [
        [
            'title' => 'Using AI Tools to Study Faster Without Losing Core Skills',
            'description' => 'Learn active-recall workflows and verification rules for students.',
            'to' => '/blog/using-ai-tools-to-learn-faster-without-hollowing-out-your-skills',
            'badge' => 'Blog',
        ],
        [
            'title' => 'Practical Skill Assessment Quiz',
            'description' => 'Test your Web/AI and digital workflow knowledge in 5 quick questions.',
            'to' => '/toolkit?tab=skill-quiz',
            'badge' => 'Toolkit',
        ],
    ];

    if (stripos($categoryName, 'Coding') !== false) {
        $base[] = [
            'title' => 'Full-Stack Web Development Complete Curriculum',
            'description' => 'Follow our structured engineering roadmap alongside your AI editor.',
            'to' => '/resources/full-stack-web-development-curriculum-guide',
            'badge' => 'Resource',
        ];
    } elseif (stripos($categoryName, 'Writing') !== false || stripos($categoryName, 'Research') !== false) {
        $base[] = [
            'title' => 'How to Write a Standout Statement of Purpose',
            'description' => 'Keep your authentic voice while organizing scholarship essays clearly.',
            'to' => '/blog/how-to-write-a-standout-statement-of-purpose',
            'badge' => 'Blog',
        ];
    } else {
        $base[] = [
            'title' => 'Freelancing Skills to Learn & Career Roadmaps',
            'description' => 'Turn modern digital workflows into reliable client deliverables.',
            'to' => '/freelancing/freelancing-skills-to-learn-in-demand',
            'badge' => 'Freelancing',
        ];
    }
    return $base;
}

function get_scholarship_cross_links(array $existing): array
{
    $defaults = [
        [
            'title' => 'Scholarship Eligibility Checklist',
            'description' => 'Check transcripts, SOP drafts, referee confirmations, and language readiness.',
            'to' => '/toolkit?tab=eligibility',
            'badge' => 'Toolkit',
        ],
        [
            'title' => 'How to Write a Standout Statement of Purpose',
            'description' => 'Follow our 4-part SOP narrative structure built for selection committees.',
            'to' => '/blog/how-to-write-a-standout-statement-of-purpose',
            'badge' => 'Blog',
        ],
        [
            'title' => 'Academic CV Complete Guide & Template',
            'description' => 'Format education, research projects, and referees for international awards.',
            'to' => '/resources/academic-cv-template-for-scholarships-and-research',
            'badge' => 'Resource',
        ],
        [
            'title' => '12-Month International Scholarship Preparation Calendar',
            'description' => 'Plan IELTS/GRE tests, transcripts, and referee briefs without panic.',
            'to' => '/blog/12-month-international-scholarship-preparation-calendar',
            'badge' => 'Blog',
        ],
    ];
    return merge_cross_links($existing, $defaults);
}

function merge_cross_links(array $primary, array $fallbacks, string $excludePath = ''): array
{
    $out = [];
    $seen = [];
    foreach (array_merge($primary, $fallbacks) as $item) {
        $to = $item['to'] ?? '';
        if ($to === '' || $to === $excludePath || isset($seen[$to])) {
            continue;
        }
        $seen[$to] = true;
        $out[] = $item;
        if (count($out) >= 4) {
            break;
        }
    }
    return $out;
}
