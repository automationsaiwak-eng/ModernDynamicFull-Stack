<?php
/**
 * ModernDynamic Admin - Shared Layout
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$adminUser = currentAdmin();
$pdo = getDB();

// Admin sidebar helper: included by all admin pages
// Usage: set $activePage before including
