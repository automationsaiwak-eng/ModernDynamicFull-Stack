<?php
/**
 * ModernDynamic - Search Handler (AJAX)
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$q = sanitize($_GET['q'] ?? '');
if (strlen($q) < 2) { jsonResponse(['results' => []]); }

try {
    $pdo = getDB();
    $results = [];

    // Search services
    $stmt = $pdo->prepare("SELECT title, slug, 'fas fa-cog' as icon, 'Service' as type FROM services WHERE is_active = 1 AND (title LIKE ? OR short_description LIKE ?) LIMIT 4");
    $stmt->execute(["%$q%", "%$q%"]);
    foreach ($stmt->fetchAll() as $r) {
        $results[] = [
            'title' => $r['title'],
            'url'   => SITE_URL . '/service-detail.php?slug=' . urlencode($r['slug']),
            'icon'  => $r['icon'],
            'type'  => $r['type'],
        ];
    }

    // Search blogs
    $stmt = $pdo->prepare("SELECT title, slug, 'fas fa-newspaper' as icon, 'Blog' as type FROM blogs WHERE is_published = 1 AND (title LIKE ? OR excerpt LIKE ?) LIMIT 4");
    $stmt->execute(["%$q%", "%$q%"]);
    foreach ($stmt->fetchAll() as $r) {
        $results[] = [
            'title' => $r['title'],
            'url'   => SITE_URL . '/blog-detail.php?slug=' . urlencode($r['slug']),
            'icon'  => $r['icon'],
            'type'  => $r['type'],
        ];
    }

    jsonResponse(['results' => $results]);
} catch (Exception $e) {
    jsonResponse(['results' => []]);
}
