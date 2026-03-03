<?php
/**
 * ModernDynamic Admin - Dashboard
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$admin = currentAdmin();
$pdo   = getDB();
$pageTitle = 'Admin Dashboard';
$activePage = 'dashboard';

// Stats
$stats = [
    'users'    => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'services' => $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    'blogs'    => $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn(),
    'messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
    'unread'   => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn(),
];

$recentUsers = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentMsgs  = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

include __DIR__ . '/../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
<style>
/* Admin-specific overrides */
.admin-navbar {
    background: var(--card-bg);
    border-bottom: 1px solid var(--border-color);
    padding: 12px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(20px);
}
.admin-layout { display: flex; min-height: 100vh; background: var(--bg-secondary); }
.admin-sidebar {
    width: 260px;
    background: var(--card-bg);
    border-right: 1px solid var(--border-color);
    padding: 0;
    min-height: 100vh;
    flex-shrink: 0;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
}
.admin-content { flex: 1; padding: 28px; overflow-x: auto; }
.admin-sidebar .nav-section { padding: 16px 20px 6px; font-size: 0.7rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); }
.admin-sidebar .nav-link { color: var(--text-secondary) !important; padding: 10px 20px !important; border-left: 3px solid transparent; font-size: 0.9rem; }
.admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { color: var(--primary) !important; background: rgba(108,99,255,0.08); border-left-color: var(--primary); }
.admin-sidebar .nav-link i { width: 20px; text-align: center; margin-right: 10px; }
</style>
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div style="padding:20px;border-bottom:1px solid var(--border-color);">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="brand-icon" style="width:40px;height:40px;border-radius:12px;font-size:1rem;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bolt"></i></div>
                <div>
                    <strong style="font-family:var(--font-display);font-size:1rem;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= SITE_NAME ?></strong>
                    <span style="display:block;color:var(--text-muted);font-size:0.7rem;">Admin Panel</span>
                </div>
            </div>
        </div>
        <div class="nav-section">Main</div>
        <a href="<?= SITE_URL ?>/admin/index.php" class="nav-link active d-flex align-items-center"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <div class="nav-section">Management</div>
        <a href="<?= SITE_URL ?>/admin/users.php" class="nav-link d-flex align-items-center"><i class="fas fa-users"></i> Users</a>
        <a href="<?= SITE_URL ?>/admin/services.php" class="nav-link d-flex align-items-center"><i class="fas fa-cog"></i> Services</a>
        <a href="<?= SITE_URL ?>/admin/blogs.php" class="nav-link d-flex align-items-center"><i class="fas fa-newspaper"></i> Blog Posts</a>
        <a href="<?= SITE_URL ?>/admin/messages.php" class="nav-link d-flex align-items-center">
            <i class="fas fa-envelope"></i> Messages
            <?php if ($stats['unread'] > 0): ?><span class="badge" style="background:var(--secondary);color:#fff;font-size:0.65rem;padding:2px 6px;border-radius:8px;margin-left:8px;"><?= $stats['unread'] ?></span><?php endif; ?>
        </a>
        <div class="nav-section">System</div>
        <a href="<?= SITE_URL ?>/admin/profile.php" class="nav-link d-flex align-items-center"><i class="fas fa-user-shield"></i> My Profile</a>
        <a href="<?= SITE_URL ?>" class="nav-link d-flex align-items-center" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
        <a href="<?= SITE_URL ?>/admin/logout.php" class="nav-link d-flex align-items-center" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>

    <!-- Main -->
    <div class="admin-content">
        <!-- Top Bar -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 style="font-family:var(--font-display);font-weight:800;margin:0;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Dashboard Overview</h4>
                <p style="color:var(--text-muted);margin:0;font-size:0.85rem;"><?= date('l, F d, Y') ?> &mdash; Welcome, <?= htmlspecialchars($admin['name']) ?></p>
            </div>
            <button class="btn btn-icon" id="darkModeToggle">
                <i class="fas fa-<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'sun' : 'moon' ?>"></i>
            </button>
        </div>

        <!-- Stat Cards -->
        <div class="row g-4 mb-4">
            <?php
            $statCards = [
                ['Users', $stats['users'], 'fas fa-users', 'var(--gradient-primary)', SITE_URL . '/admin/users.php'],
                ['Services', $stats['services'], 'fas fa-cog', 'linear-gradient(135deg,#43e97b,#38f9d7)', SITE_URL . '/admin/services.php'],
                ['Blog Posts', $stats['blogs'], 'fas fa-newspaper', 'linear-gradient(135deg,#a855f7,#ec4899)', SITE_URL . '/admin/blogs.php'],
                ['Messages', $stats['messages'], 'fas fa-envelope', 'linear-gradient(135deg,#f59e0b,#ef4444)', SITE_URL . '/admin/messages.php'],
            ];
            foreach ($statCards as $card): ?>
            <div class="col-lg-3 col-md-6">
                <a href="<?= $card[4] ?>" style="text-decoration:none;">
                    <div class="stat-widget">
                        <div class="stat-widget-icon" style="background:<?= $card[2 == 2 ? 3 : 3] ?>;/* */background:<?= $card[3] ?>;">
                            <i class="<?= $card[2] ?>"></i>
                        </div>
                        <div class="stat-widget-info">
                            <div class="big-number"><?= number_format((int)$card[1]) ?></div>
                            <div class="stat-label"><?= $card[0] ?></div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <!-- Recent Users -->
            <div class="col-lg-6">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:700;">Recent Users</h6>
                        <a href="<?= SITE_URL ?>/admin/users.php" class="btn btn-outline-primary btn-sm">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead><tr><th>Name</th><th>Email</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentUsers as $u): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                                    <td style="font-size:0.85rem;color:var(--text-muted);"><?= htmlspecialchars($u['email']) ?></td>
                                    <td><span class="badge badge-<?= $u['is_active'] ? 'active' : 'inactive' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Messages -->
            <div class="col-lg-6">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:700;">Recent Messages</h6>
                        <a href="<?= SITE_URL ?>/admin/messages.php" class="btn btn-outline-primary btn-sm">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead><tr><th>From</th><th>Subject</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentMsgs as $m): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($m['name']) ?></strong><br><small style="color:var(--text-muted);"><?= htmlspecialchars($m['email']) ?></small></td>
                                    <td style="font-size:0.85rem;"><?= htmlspecialchars(substr($m['subject'], 0, 30)) ?></td>
                                    <td><span class="badge badge-<?= $m['is_read'] ? 'active' : 'inactive' ?>"><?= $m['is_read'] ? 'Read' : 'Unread' ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
