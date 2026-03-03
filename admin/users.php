<?php
/**
 * ModernDynamic Admin - Manage Users
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$admin = currentAdmin();
$pdo   = getDB();
$pageTitle = 'Manage Users';

// Toggle active status
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?")->execute([(int)$_GET['id']]);
    setFlash('success', 'User status updated.'); redirect(SITE_URL . '/admin/users.php');
}
// Delete user
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([(int)$_GET['id']]);
    setFlash('success', 'User deleted.'); redirect(SITE_URL . '/admin/users.php');
}

$search = sanitize($_GET['q'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$params = [];
$where  = '1=1';
if ($search) { $where = "(name LIKE ? OR email LIKE ?)"; $params = ["%$search%", "%$search%"]; }
$total = $pdo->prepare("SELECT COUNT(*) FROM users WHERE $where");
$total->execute($params); $total = (int)$total->fetchColumn();
$p = paginate($total, 15, $page, SITE_URL . '/admin/users.php');
$stmt = $pdo->prepare("SELECT * FROM users WHERE $where ORDER BY created_at DESC LIMIT {$p['per_page']} OFFSET {$p['offset']}");
$stmt->execute($params); $users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
<style>.admin-layout{display:flex;min-height:100vh;background:var(--bg-secondary)}.admin-sidebar{width:260px;background:var(--card-bg);border-right:1px solid var(--border-color);min-height:100vh;flex-shrink:0;}.admin-sidebar .nav-link{color:var(--text-secondary)!important;padding:10px 20px!important;border-left:3px solid transparent;font-size:.9rem;display:flex;align-items:center;gap:10px}.admin-sidebar .nav-link:hover,.admin-sidebar .nav-link.active{color:var(--primary)!important;background:rgba(108,99,255,.08);border-left-color:var(--primary)}.admin-content{flex:1;padding:28px;overflow-x:auto}.admin-nav-section{padding:16px 20px 6px;font-size:.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted)}</style>
</head>
<body>
<div class="admin-layout">
<aside class="admin-sidebar">
    <div style="padding:20px;border-bottom:1px solid var(--border-color);">
        <div style="display:flex;align-items:center;gap:10px;">
            <div class="brand-icon" style="width:40px;height:40px;border-radius:12px;font-size:1rem;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bolt"></i></div>
            <div><strong style="font-family:var(--font-display);font-size:1rem;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= SITE_NAME ?></strong><span style="display:block;color:var(--text-muted);font-size:.7rem;">Admin Panel</span></div>
        </div>
    </div>
    <div class="admin-nav-section">Main</div>
    <a href="<?= SITE_URL ?>/admin/index.php" class="nav-link"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
    <div class="admin-nav-section">Management</div>
    <a href="<?= SITE_URL ?>/admin/users.php" class="nav-link active"><i class="fas fa-users"></i>Users</a>
    <a href="<?= SITE_URL ?>/admin/services.php" class="nav-link"><i class="fas fa-cog"></i>Services</a>
    <a href="<?= SITE_URL ?>/admin/blogs.php" class="nav-link"><i class="fas fa-newspaper"></i>Blog Posts</a>
    <a href="<?= SITE_URL ?>/admin/messages.php" class="nav-link"><i class="fas fa-envelope"></i>Messages</a>
    <div class="admin-nav-section">System</div>
    <a href="<?= SITE_URL ?>" class="nav-link" target="_blank"><i class="fas fa-external-link-alt"></i>View Site</a>
    <a href="<?= SITE_URL ?>/admin/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i>Logout</a>
</aside>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:800;">Manage Users</h4><p style="color:var(--text-muted);margin:0;font-size:.85rem;"><?= number_format($total) ?> total users</p></div>
        <button class="btn btn-icon" id="darkModeToggle"><i class="fas fa-<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'sun' : 'moon' ?>"></i></button>
    </div>
    <?php displayFlash(); ?>
    <div class="glass-card mb-4">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" class="form-control" placeholder="Search by name or email..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary px-4"><i class="fas fa-search"></i></button>
            <?php if ($search): ?><a href="<?= SITE_URL ?>/admin/users.php" class="btn btn-outline-primary">Clear</a><?php endif; ?>
        </form>
    </div>
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                        <td style="font-size:.85rem;"><?= htmlspecialchars($u['email']) ?></td>
                        <td style="font-size:.85rem;"><?= htmlspecialchars($u['phone'] ?: '—') ?></td>
                        <td><span class="badge" style="background:rgba(108,99,255,.15);color:var(--primary);"><?= ucfirst($u['role']) ?></span></td>
                        <td><span class="badge badge-<?= $u['is_active'] ? 'active' : 'inactive' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                        <td style="font-size:.82rem;"><?= formatDate($u['created_at']) ?></td>
                        <td>
                            <a href="?toggle=1&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary" title="Toggle Status"><i class="fas fa-toggle-<?= $u['is_active'] ? 'on' : 'off' ?>"></i></a>
                            <button onclick="confirmDelete('<?= SITE_URL ?>/admin/users.php?delete=1&id=<?= $u['id'] ?>','<?= htmlspecialchars(addslashes($u['name'])) ?>')" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= renderPagination($p) ?>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body></html>
