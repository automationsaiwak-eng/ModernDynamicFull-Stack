<?php
/**
 * ModernDynamic - Helper Functions
 * Reusable utility functions for sanitization, flash messages, pagination, etc.
 */

require_once __DIR__ . '/config.php';

// ============================================
// INPUT SANITIZATION
// ============================================
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function sanitizeEmail(string $email): string {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

function validateEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// ============================================
// FLASH MESSAGES
// ============================================
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function displayFlash(): void {
    $flash = getFlash();
    if ($flash) {
        $icon = match($flash['type']) {
            'success' => 'fa-check-circle',
            'error'   => 'fa-times-circle',
            'warning' => 'fa-exclamation-triangle',
            default   => 'fa-info-circle',
        };
        echo '<div class="alert alert-' . htmlspecialchars($flash['type']) . ' alert-dismissible fade show flash-alert" role="alert">
            <i class="fas ' . $icon . ' me-2"></i>' . htmlspecialchars($flash['message']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// ============================================
// SLUG GENERATOR
// ============================================
function createSlug(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function uniqueSlug(string $table, string $title, int $excludeId = 0): string {
    $pdo = getDB();
    $slug = createSlug($title);
    $original = $slug;
    $i = 1;
    do {
        $sql = "SELECT id FROM `$table` WHERE slug = ?";
        $params = [$slug];
        if ($excludeId > 0) { $sql .= " AND id != ?"; $params[] = $excludeId; }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetch()) { $slug = $original . '-' . $i++; } else { break; }
    } while (true);
    return $slug;
}

// ============================================
// PAGINATION
// ============================================
function paginate(int $total, int $perPage, int $currentPage, string $url): array {
    $totalPages = max(1, (int)ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => $offset,
        'url'         => $url,
    ];
}

function renderPagination(array $p): string {
    if ($p['total_pages'] <= 1) return '';
    $html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center">';
    $html .= '<li class="page-item' . ($p['current'] <= 1 ? ' disabled' : '') . '">'
           . '<a class="page-link" href="' . $p['url'] . '?page=' . ($p['current'] - 1) . '"><i class="fas fa-chevron-left"></i></a></li>';
    for ($i = max(1, $p['current'] - 2); $i <= min($p['total_pages'], $p['current'] + 2); $i++) {
        $html .= '<li class="page-item' . ($i === $p['current'] ? ' active' : '') . '">'
               . '<a class="page-link" href="' . $p['url'] . '?page=' . $i . '">' . $i . '</a></li>';
    }
    $html .= '<li class="page-item' . ($p['current'] >= $p['total_pages'] ? ' disabled' : '') . '">'
           . '<a class="page-link" href="' . $p['url'] . '?page=' . ($p['current'] + 1) . '"><i class="fas fa-chevron-right"></i></a></li>';
    $html .= '</ul></nav>';
    return $html;
}

// ============================================
// IMAGE UPLOAD
// ============================================
function uploadImage(array $file, string $folder, int $maxSize = 5 * 1024 * 1024): array {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed)) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed.'];
    }
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File too large. Maximum 5MB allowed.'];
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . strtolower($ext);
    $uploadPath = UPLOAD_DIR . $folder . '/' . $filename;
    if (!is_dir(UPLOAD_DIR . $folder)) {
        mkdir(UPLOAD_DIR . $folder, 0755, true);
    }
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => true, 'filename' => $folder . '/' . $filename, 'url' => UPLOAD_URL . $folder . '/' . $filename];
    }
    return ['success' => false, 'error' => 'Failed to save file.'];
}

// ============================================
// TEXT HELPERS
// ============================================
function excerpt(string $text, int $length = 150): string {
    $text = strip_tags($text);
    if (strlen($text) <= $length) return $text;
    return rtrim(substr($text, 0, $length)) . '...';
}

function timeAgo(string $datetime): string {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time / 60) . ' min ago';
    if ($time < 86400) return floor($time / 3600) . ' hours ago';
    if ($time < 2592000) return floor($time / 86400) . ' days ago';
    return date('M d, Y', strtotime($datetime));
}

function formatDate(string $datetime, string $format = 'M d, Y'): string {
    return date($format, strtotime($datetime));
}

// ============================================
// SEARCH
// ============================================
function handleSearch(): ?string {
    if (isset($_GET['q']) && strlen(trim($_GET['q'])) >= 2) {
        return sanitize($_GET['q']);
    }
    return null;
}

// ============================================
// REDIRECT
// ============================================
function redirect(string $url, bool $permanent = false): void {
    header('Location: ' . $url, true, $permanent ? 301 : 302);
    exit;
}

// ============================================
// JSON RESPONSE (for AJAX)
// ============================================
function jsonResponse(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// ============================================
// IP ADDRESS
// ============================================
function getClientIP(): string {
    $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = explode(',', $_SERVER[$key])[0];
            return filter_var(trim($ip), FILTER_VALIDATE_IP) ?: '0.0.0.0';
        }
    }
    return '0.0.0.0';
}

// ============================================
// CSRF FIELD (HTML)
// ============================================
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRF() . '">';
}

// ============================================
// STAR RATING
// ============================================
function starRating(int $rating, int $max = 5): string {
    $html = '';
    for ($i = 1; $i <= $max; $i++) {
        $html .= '<i class="fas fa-star' . ($i > $rating ? ' text-muted' : '') . '"></i>';
    }
    return $html;
}
