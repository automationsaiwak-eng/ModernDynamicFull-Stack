<?php
/**
 * ModernDynamic - Auth Process Handler
 * Handles login, register, forgot-password actions
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(SITE_URL); }

$action = sanitize($_POST['action'] ?? '');

// CSRF Check
if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Security validation failed. Please try again.');
    redirect(SITE_URL . '/auth/login.php');
}

$pdo = getDB();

// ============================================
// LOGIN
// ============================================
if ($action === 'login') {
    $email    = sanitizeEmail($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = sanitize($_POST['redirect'] ?? '');

    if (!$email || !$password) {
        setFlash('error', 'Please fill in all required fields.');
        redirect(SITE_URL . '/auth/login.php');
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        setFlash('error', 'Invalid email or password. Please try again.');
        redirect(SITE_URL . '/auth/login.php');
    }

    // Update last login
    $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);

    // Set session
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
    session_regenerate_id(true);

    // Remember me cookie (30 days)
    if (!empty($_POST['remember'])) {
        $token = bin2hex(random_bytes(32));
        setcookie('remember_token', $token, time() + 30 * 86400, '/', '', false, true);
    }

    setFlash('success', 'Welcome back, ' . $user['name'] . '!');
    redirect($redirect ?: SITE_URL . '/dashboard/index.php');
}

// ============================================
// REGISTER
// ============================================
if ($action === 'register') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitizeEmail($_POST['email'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Validation
    $errors = [];
    if (strlen($name) < 2) $errors[] = 'Name must be at least 2 characters.';
    if (!validateEmail($email)) $errors[] = 'Invalid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Password must have at least one uppercase letter.';
    if (!preg_match('/[0-9]/', $password)) $errors[] = 'Password must have at least one number.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!empty($errors)) {
        setFlash('error', implode(' ', $errors));
        redirect(SITE_URL . '/auth/register.php');
    }

    // Check email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        setFlash('error', 'An account with this email already exists.');
        redirect(SITE_URL . '/auth/register.php');
    }

    // Insert user
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, is_active) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$name, $email, $phone, $hash]);
    $userId = $pdo->lastInsertId();

    // Auto login
    $_SESSION['user_id']   = $userId;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_role'] = 'user';
    session_regenerate_id(true);

    setFlash('success', 'Welcome to ' . SITE_NAME . ', ' . $name . '! Your account has been created.');
    redirect(SITE_URL . '/dashboard/index.php');
}

// ============================================
// FORGOT PASSWORD
// ============================================
if ($action === 'forgot_password') {
    $email = sanitizeEmail($_POST['email'] ?? '');
    if (!validateEmail($email)) {
        setFlash('error', 'Please enter a valid email address.');
        redirect(SITE_URL . '/auth/forgot-password.php');
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Always show success to prevent user enumeration
    if ($user) {
        $token  = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?")->execute([$token, $expiry, $user['id']]);
        // In production: send email with reset link
    }

    setFlash('success', 'If an account exists with that email, you will receive a password reset link shortly.');
    redirect(SITE_URL . '/auth/forgot-password.php');
}

// ============================================
// RESET PASSWORD
// ============================================
if ($action === 'reset_password') {
    $token    = sanitize($_POST['token'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm || strlen($password) < 8) {
        setFlash('error', 'Password must be at least 8 characters and must match.');
        redirect(SITE_URL . '/auth/forgot-password.php?token=' . urlencode($token));
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        setFlash('error', 'Invalid or expired reset link. Please request a new one.');
        redirect(SITE_URL . '/auth/forgot-password.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?")->execute([$hash, $user['id']]);

    setFlash('success', 'Your password has been reset successfully. You can now log in.');
    redirect(SITE_URL . '/auth/login.php');
}

redirect(SITE_URL . '/auth/login.php');
