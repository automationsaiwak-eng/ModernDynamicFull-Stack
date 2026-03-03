<?php
/**
 * ModernDynamic - Global Header
 * Included on all public-facing pages
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$siteName    = getSetting('site_name', SITE_NAME);
$siteTagline = getSetting('site_tagline', '');
$metaDesc    = $metaDesc ?? getSetting('meta_description', '');
$pageTitle   = isset($pageTitle) ? "$pageTitle | $siteName" : "$siteName - $siteTagline";
$darkMode    = $_COOKIE['dark_mode'] ?? 'false';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $darkMode === 'true' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>">
    <meta property="og:type" content="website">
    <link rel="canonical" href="<?= SITE_URL . $_SERVER['REQUEST_URI'] ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- AOS Animate on Scroll -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="<?= SITE_URL ?>">
            <div class="brand-logo">
                <span class="brand-icon"><i class="fas fa-bolt"></i></span>
                <span class="brand-text"><?= htmlspecialchars($siteName) ?></span>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/blog.php">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/contact.php">Contact</a></li>
            </ul>

            <!-- Right Side -->
            <div class="navbar-actions d-flex align-items-center gap-2">
                <!-- Search -->
                <button class="btn btn-icon" id="searchToggle" title="Search">
                    <i class="fas fa-search"></i>
                </button>

                <!-- Dark Mode Toggle -->
                <button class="btn btn-icon" id="darkModeToggle" title="Toggle Dark Mode">
                    <i class="fas fa-<?= $darkMode === 'true' ? 'sun' : 'moon' ?>"></i>
                </button>

                <?php if (isUserLoggedIn()): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> My Account
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/dashboard/index.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/dashboard/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= SITE_URL ?>/auth/login.php" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-sign-in-alt me-1"></i> Login
                    </a>
                    <a href="<?= SITE_URL ?>/auth/register.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-plus me-1"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- SEARCH OVERLAY -->
<div class="search-overlay" id="searchOverlay">
    <div class="search-container">
        <form action="<?= SITE_URL ?>/search.php" method="GET">
            <div class="search-input-group">
                <i class="fas fa-search"></i>
                <input type="text" name="q" id="searchInput" placeholder="Search services, blogs..." autocomplete="off">
                <button type="button" id="searchClose"><i class="fas fa-times"></i></button>
            </div>
        </form>
        <div id="searchResults" class="search-results-dropdown"></div>
    </div>
</div>

<!-- FLASH MESSAGE -->
<div class="flash-container">
    <?php displayFlash(); ?>
</div>

<!-- PAGE CONTENT START -->
<main>
