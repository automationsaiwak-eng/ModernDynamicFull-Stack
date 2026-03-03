<?php
/**
 * ModernDynamic Admin - Profile
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$admin = currentAdmin();
$pdo   = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $name = sanitize($_POST['name'] ?? '');
    // Change password
    $currPass = $_POST['current_password'] ?? '';
    $newPass  = $_POST['new_password'] ?? '';

    if (!empty($currPass) && !empty($newPass)) {
        if (!password_verify($currPass, $admin['password'])) {
            setFlash('error', 'Current password is incorrect.');
        } elseif (strlen($newPass) < 8) {
            setFlash('error', 'New password must be at least 8 characters.');
        } else {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE admins SET name = ?, password = ? WHERE id = ?")->execute([$name, $hash, $admin['id']]);
            $_SESSION['admin_name'] = $name;
            setFlash('success', 'Profile and password updated.');
        }
    } else {
        $pdo->prepare("UPDATE admins SET name = ? WHERE id = ?")->execute([$name, $admin['id']]);
        $_SESSION['admin_name'] = $name;
        setFlash('success', 'Profile updated.');
    }
    redirect(SITE_URL . '/admin/profile.php');
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
<style>.admin-layout{display:flex;min-height:100vh;background:var(--bg-secondary)}.admin-sidebar{width:260px;background:var(--card-bg);border-right:1px solid var(--border-color);min-height:100vh;flex-shrink:0;}.admin-sidebar .nav-link{color:var(--text-secondary)!important;padding:10px 20px!important;border-left:3px solid transparent;font-size:.9rem;display:flex;align-items:center;gap:10px}.admin-sidebar .nav-link:hover,.admin-sidebar .nav-link.active{color:var(--primary)!important;background:rgba(108,99,255,.08);border-left-color:var(--primary)}.admin-content{flex:1;padding:28px}</style>
</head>
<body>
<div class="admin-layout">
<aside class="admin-sidebar">
    <div style="padding:20px;border-bottom:1px solid var(--border-color);"><div style="display:flex;align-items:center;gap:10px;"><div class="brand-icon" style="width:40px;height:40px;border-radius:12px;font-size:1rem;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bolt"></i></div><div><strong style="font-family:var(--font-display);font-size:1rem;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= SITE_NAME ?></strong><span style="display:block;color:var(--text-muted);font-size:.7rem;">Admin Panel</span></div></div></div>
    <a href="<?= SITE_URL ?>/admin/index.php" class="nav-link" style="margin-top:8px;"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
    <a href="<?= SITE_URL ?>/admin/users.php" class="nav-link"><i class="fas fa-users"></i>Users</a>
    <a href="<?= SITE_URL ?>/admin/services.php" class="nav-link"><i class="fas fa-cog"></i>Services</a>
    <a href="<?= SITE_URL ?>/admin/blogs.php" class="nav-link"><i class="fas fa-newspaper"></i>Blogs</a>
    <a href="<?= SITE_URL ?>/admin/messages.php" class="nav-link"><i class="fas fa-envelope"></i>Messages</a>
    <a href="<?= SITE_URL ?>/admin/profile.php" class="nav-link active"><i class="fas fa-user-shield"></i>My Profile</a>
    <a href="<?= SITE_URL ?>/admin/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i>Logout</a>
</aside>
<div class="admin-content">
    <h4 class="gradient-text mb-4" style="font-family:var(--font-display);font-weight:800;">Admin Profile</h4>
    <?php displayFlash(); ?>
    <div class="glass-card" style="max-width:600px;">
        <form method="POST">
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($admin['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>" disabled>
            </div>
            <hr style="border-color:var(--border-color);">
            <p style="font-weight:600;margin-bottom:16px;">Change Password <small style="color:var(--text-muted);font-weight:400;">(leave blank to keep current)</small></p>
            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control" placeholder="Enter current password">
            </div>
            <div class="mb-4">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password (min 8 chars)">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Changes</button>
        </form>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body></html>
