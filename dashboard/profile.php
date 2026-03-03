<?php
/**
 * ModernDynamic - User Profile
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireUser();

$user = currentUser();
$pdo  = getDB();
$pageTitle = 'My Profile';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $name  = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $bio   = sanitize($_POST['bio'] ?? '');
    $errors = [];

    if (strlen($name) < 2) $errors[] = 'Name must be at least 2 characters.';
    if (strlen($bio) > 500) $errors[] = 'Bio must be under 500 characters.';

    // Avatar upload
    $avatar = $user['avatar'];
    if (!empty($_FILES['avatar']['name'])) {
        $result = uploadImage($_FILES['avatar'], 'avatars');
        if ($result['success']) {
            $avatar = $result['filename'];
        } else {
            $errors[] = $result['error'];
        }
    }

    if (empty($errors)) {
        $pdo->prepare("UPDATE users SET name = ?, phone = ?, bio = ?, avatar = ? WHERE id = ?")->execute([$name, $phone, $bio, $avatar, $user['id']]);
        $_SESSION['user_name'] = $name;
        setFlash('success', 'Profile updated successfully.');
        header("Location: " . SITE_URL . '/dashboard/profile.php');
        exit;
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="dash-wrapper">
    <aside class="dash-sidebar">
        <div class="dash-sidebar-header">
            <div class="dash-user-info">
                <div style="width:48px;height:48px;border-radius:14px;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.1rem;overflow:hidden;">
                    <?= $user['avatar'] ? '<img src="' . UPLOAD_URL . htmlspecialchars($user['avatar']) . '" style="width:100%;height:100%;object-fit:cover;">' : strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <div><strong><?= htmlspecialchars($user['name']) ?></strong><span><?= ucfirst($user['role']) ?></span></div>
            </div>
        </div>
        <nav>
            <a href="<?= SITE_URL ?>/dashboard/index.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/dashboard/profile.php" class="nav-link active"><i class="fas fa-user"></i> My Profile</a>
            <a href="<?= SITE_URL ?>/dashboard/change-password.php" class="nav-link"><i class="fas fa-lock"></i> Change Password</a>
            <a href="<?= SITE_URL ?>/dashboard/messages.php" class="nav-link"><i class="fas fa-envelope"></i> My Messages</a>
            <hr style="border-color:var(--border-color);margin:12px 24px;">
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dash-content">
        <h4 class="gradient-text mb-1" style="font-family:var(--font-display);font-weight:800;">My Profile</h4>
        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:28px;">Update your personal information</p>

        <div class="glass-card" style="max-width:700px;">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>

                <!-- Avatar -->
                <div class="text-center mb-4">
                    <div style="width:100px;height:100px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:2.5rem;color:#fff;font-weight:700;overflow:hidden;border:3px solid var(--primary);" id="avatarPreviewWrapper">
                        <?php if ($user['avatar']): ?>
                            <img id="avatarPreview" src="<?= UPLOAD_URL . htmlspecialchars($user['avatar']) ?>" style="width:100%;height:100%;object-fit:cover;" alt="">
                        <?php else: ?>
                            <span id="avatarInitial"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                        <?php endif; ?>
                    </div>
                    <label for="avatarInput" style="cursor:pointer;" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-camera me-1"></i> Change Photo
                    </label>
                    <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none" onchange="previewImage(this,'avatarPreview')">
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:0.6;">
                        <small style="color:var(--text-muted);">Email cannot be changed</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+1 (555) 000-0000">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bio <small style="color:var(--text-muted);">(optional)</small></label>
                        <textarea name="bio" class="form-control" rows="4" maxlength="500" placeholder="Tell us about yourself..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
