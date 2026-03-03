<?php
/**
 * ModernDynamic - Change Password
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireUser();
$user = currentUser();
$pageTitle = 'Change Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!password_verify($current, $user['password'])) {
        setFlash('error', 'Current password is incorrect.');
    } elseif (strlen($new) < 8 || !preg_match('/[A-Z]/', $new) || !preg_match('/[0-9]/', $new)) {
        setFlash('error', 'New password must be at least 8 chars with uppercase and number.');
    } elseif ($new !== $confirm) {
        setFlash('error', 'New passwords do not match.');
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        getDB()->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $user['id']]);
        setFlash('success', 'Password changed successfully.');
        header('Location: ' . SITE_URL . '/dashboard/change-password.php'); exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="dash-wrapper">
    <aside class="dash-sidebar">
        <div class="dash-sidebar-header">
            <div class="dash-user-info">
                <div style="width:48px;height:48px;border-radius:14px;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.1rem;"><?= strtoupper(substr($user['name'],0,1)) ?></div>
                <div><strong><?= htmlspecialchars($user['name']) ?></strong><span><?= ucfirst($user['role']) ?></span></div>
            </div>
        </div>
        <nav>
            <a href="<?= SITE_URL ?>/dashboard/index.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/dashboard/profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
            <a href="<?= SITE_URL ?>/dashboard/change-password.php" class="nav-link active"><i class="fas fa-lock"></i> Change Password</a>
            <a href="<?= SITE_URL ?>/dashboard/messages.php" class="nav-link"><i class="fas fa-envelope"></i> My Messages</a>
            <hr style="border-color:var(--border-color);margin:12px 24px;">
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>
    <div class="dash-content">
        <h4 class="gradient-text mb-1" style="font-family:var(--font-display);font-weight:800;">Change Password</h4>
        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:28px;">Update your account password</p>
        <?php displayFlash(); ?>
        <div class="glass-card" style="max-width:500px;">
            <form method="POST">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <div style="position:relative;">
                        <input type="password" name="current_password" id="currPass" class="form-control" required style="padding-right:44px;">
                        <span class="password-toggle" onclick="togglePassword('currPass')" style="color:var(--text-muted);"><i class="fas fa-eye"></i></span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <div style="position:relative;">
                        <input type="password" name="new_password" id="newPass" class="form-control" required minlength="8" style="padding-right:44px;">
                        <span class="password-toggle" onclick="togglePassword('newPass')" style="color:var(--text-muted);"><i class="fas fa-eye"></i></span>
                    </div>
                    <small style="color:var(--text-muted);">Min 8 characters, include uppercase & number</small>
                </div>
                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <div style="position:relative;">
                        <input type="password" name="confirm_password" id="confirmPass" class="form-control" required style="padding-right:44px;">
                        <span class="password-toggle" onclick="togglePassword('confirmPass')" style="color:var(--text-muted);"><i class="fas fa-eye"></i></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-lock me-2"></i>Update Password</button>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
