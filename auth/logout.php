<?php
/**
 * ModernDynamic - Logout
 */
require_once __DIR__ . '/../includes/config.php';

$_SESSION = [];
session_destroy();
session_start();

// Clear remember me cookie
setcookie('remember_token', '', time() - 3600, '/', '', false, true);

setFlash('success', 'You have been logged out successfully.');
header('Location: ' . SITE_URL . '/auth/login.php');
exit;
