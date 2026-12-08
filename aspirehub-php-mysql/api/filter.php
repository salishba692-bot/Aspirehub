<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

$type = trim((string)($_GET['type'] ?? 'scholarships'));
$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

$pdo = get_db();

if ($type === 'scholarships') {
    $sql = 'SELECT DISTINCT s.slug, s.title, s.country, s.organization, s.degree_level, s.funding_type, s.deadline, s.status
            FROM scholarships s
            LEFT JOIN scholarship_categories sc ON sc.scholarship_id = s.id
            LEFT JOIN categories c ON c.id = sc.category_id
            WHERE 1=1';
    $params = [];
    if ($q !== '') {
        $sql .= ' AND (s.title LIKE ? OR s.country LIKE ? OR s.organization LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($category !== '') {
        $sql .= ' AND c.name = ?';
        $params[] = $category;
    }
    $sql .= ' ORDER BY s.is_featured DESC, s.id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['type' => 'scholarships', 'data' => $stmt->fetchAll()]);
    exit;
}

if ($type === 'ai-tools') {
    $sql = 'SELECT t.slug, t.name, c.name AS category, t.pricing_type, t.short_description, t.official_url
            FROM ai_tools t
            JOIN categories c ON c.id = t.category_id
            WHERE 1=1';
    $params = [];
    if ($q !== '') {
        $sql .= ' AND (t.name LIKE ? OR t.short_description LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
    }
    if ($category !== '') {
        $sql .= ' AND c.name = ?';
        $params[] = $category;
    }
    $sql .= ' ORDER BY t.is_popular DESC, t.id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['type' => 'ai-tools', 'data' => $stmt->fetchAll()]);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Unsupported filter type. Use scholarships or ai-tools.']);
