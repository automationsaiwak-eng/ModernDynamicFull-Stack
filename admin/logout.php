<?php
/**
 * ModernDynamic Admin - Logout
 */
require_once __DIR__ . '/../includes/config.php';
unset($_SESSION['admin_id'], $_SESSION['admin_name']);
session_regenerate_id(true);
header('Location: ' . SITE_URL . '/admin/login.php');
exit;
