<?php
/**
 * ModernDynamic - Contact Form Handler (AJAX)
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false, 'message' => 'Invalid request.']); exit; }

// CSRF
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { echo json_encode(['success' => false, 'message' => 'Security validation failed.']); exit; }

$name    = sanitize($_POST['name'] ?? '');
$email   = sanitizeEmail($_POST['email'] ?? '');
$phone   = sanitize($_POST['phone'] ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Validation
if (strlen($name) < 2) { echo json_encode(['success' => false, 'message' => 'Name must be at least 2 characters.']); exit; }
if (!validateEmail($email)) { echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']); exit; }
if (empty($subject)) { echo json_encode(['success' => false, 'message' => 'Please select a subject.']); exit; }
if (strlen($message) < 10) { echo json_encode(['success' => false, 'message' => 'Message must be at least 10 characters.']); exit; }

try {
    $pdo     = getDB();
    $userId  = isUserLoggedIn() ? $_SESSION['user_id'] : null;
    $ipAddr  = getClientIP();

    // Rate limiting: max 3 messages per hour per IP
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM contact_messages WHERE ip_address = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)");
    $stmt->execute([$ipAddr]);
    if ($stmt->fetchColumn() >= 3) {
        echo json_encode(['success' => false, 'message' => 'Too many messages. Please wait before sending again.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO contact_messages (user_id, name, email, phone, subject, message, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $name, $email, $phone, $subject, $message, $ipAddr]);

    echo json_encode([
        'success' => true,
        'message' => "Thank you, $name! Your message has been received. We'll get back to you within 24 hours."
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error. Please try again later.']);
}
