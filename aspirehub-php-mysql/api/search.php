<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json; charset=utf-8');

$q = trim((string)($_GET['q'] ?? ''));
if (mb_strlen($q) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$like = '%' . $q . '%';
$pdo = get_db();
$results = [];

$stmt = $pdo->prepare(
    'SELECT slug, title, country, degree_level FROM scholarships
     WHERE title LIKE ? OR country LIKE ? OR organization LIKE ? OR eligibility_summary LIKE ?
     LIMIT 5'
);
$stmt->execute([$like, $like, $like, $like]);
foreach ($stmt->fetchAll() as $row) {
    $results[] = [
        'section' => 'Scholarship',
        'title' => $row['title'],
        'subtitle' => $row['country'] . ' · ' . $row['degree_level'],
        'url' => url_for('scholarship-detail.php?slug=' . urlencode($row['slug'])),
    ];
}

$stmt = $pdo->prepare(
    'SELECT fg.slug, fg.title, c.name AS category_name, fg.reading_time
     FROM freelancing_guides fg
     JOIN categories c ON c.id = fg.category_id
     WHERE fg.title LIKE ? OR fg.short_description LIKE ?
     LIMIT 4'
);
$stmt->execute([$like, $like]);
foreach ($stmt->fetchAll() as $row) {
    $results[] = [
        'section' => 'Freelancing',
        'title' => $row['title'],
        'subtitle' => $row['category_name'] . ' · ' . $row['reading_time'],
        'url' => url_for('freelancing-detail.php?slug=' . urlencode($row['slug'])),
    ];
}

$stmt = $pdo->prepare(
    'SELECT t.slug, t.name, c.name AS category_name, t.pricing_type
     FROM ai_tools t
     JOIN categories c ON c.id = t.category_id
     WHERE t.name LIKE ? OR t.short_description LIKE ?
     LIMIT 5'
);
$stmt->execute([$like, $like]);
foreach ($stmt->fetchAll() as $row) {
    $results[] = [
        'section' => 'AI Tool',
        'title' => $row['name'],
        'subtitle' => $row['category_name'] . ' · ' . $row['pricing_type'],
        'url' => url_for('ai-tool-detail.php?slug=' . urlencode($row['slug'])),
    ];
}

$stmt = $pdo->prepare(
    'SELECT r.slug, r.title, c.name AS category_name, r.provider
     FROM free_resources r
     JOIN categories c ON c.id = r.category_id
     WHERE r.title LIKE ? OR r.description LIKE ?
     LIMIT 4'
);
$stmt->execute([$like, $like]);
foreach ($stmt->fetchAll() as $row) {
    $results[] = [
        'section' => 'Resource',
        'title' => $row['title'],
        'subtitle' => $row['provider'] . ' · ' . $row['category_name'],
        'url' => url_for('resource-detail.php?slug=' . urlencode($row['slug'])),
    ];
}

$stmt = $pdo->prepare(
    'SELECT b.slug, b.title, c.name AS category_name, b.reading_time
     FROM blog_posts b
     JOIN categories c ON c.id = b.category_id
     WHERE b.title LIKE ? OR b.excerpt LIKE ?
     LIMIT 4'
);
$stmt->execute([$like, $like]);
foreach ($stmt->fetchAll() as $row) {
    $results[] = [
        'section' => 'Blog',
        'title' => $row['title'],
        'subtitle' => $row['category_name'] . ' · ' . $row['reading_time'],
        'url' => url_for('blog-detail.php?slug=' . urlencode($row['slug'])),
    ];
}

echo json_encode(['results' => $results], JSON_UNESCAPED_SLASHES);
