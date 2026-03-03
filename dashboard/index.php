<?php
/**
 * ModernDynamic - User Dashboard
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireUser();

$pageTitle = 'Dashboard';
$user = currentUser();
$pdo  = getDB();

// Stats for this user
$msgCount = $pdo->prepare("SELECT COUNT(*) FROM contact_messages WHERE user_id = ?");
$msgCount->execute([$user['id']]);
$msgCount = $msgCount->fetchColumn();

$recentMsgs = $pdo->prepare("SELECT * FROM contact_messages WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$recentMsgs->execute([$user['id']]);
$recentMsgs = $recentMsgs->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="dash-wrapper">
    <!-- Sidebar -->
    <aside class="dash-sidebar" id="dashSidebar">
        <div class="dash-sidebar-header">
            <div class="dash-user-info">
                <div style="width:48px;height:48px;border-radius:14px;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.1rem;flex-shrink:0;overflow:hidden;">
                    <?php if ($user['avatar']): ?>
                        <img src="<?= UPLOAD_URL . $user['avatar'] ?>" style="width:100%;height:100%;object-fit:cover;" alt="">
                    <?php else: ?>
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div>
                    <strong><?= htmlspecialchars($user['name']) ?></strong>
                    <span><?= ucfirst($user['role']) ?></span>
                </div>
            </div>
        </div>
        <nav>
            <a href="<?= SITE_URL ?>/dashboard/index.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/dashboard/profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
            <a href="<?= SITE_URL ?>/dashboard/change-password.php" class="nav-link"><i class="fas fa-lock"></i> Change Password</a>
            <a href="<?= SITE_URL ?>/dashboard/messages.php" class="nav-link"><i class="fas fa-envelope"></i> My Messages</a>
            <hr style="border-color:var(--border-color);margin:12px 24px;">
            <a href="<?= SITE_URL ?>" class="nav-link"><i class="fas fa-home"></i> Visit Site</a>
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="dash-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 style="font-family:var(--font-display);font-weight:800;margin:0;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Dashboard</h4>
                <p style="color:var(--text-muted);margin:0;font-size:0.9rem;">Welcome back, <?= htmlspecialchars($user['name']) ?>!</p>
            </div>
            <button class="btn btn-icon d-lg-none" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        </div>

        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-widget">
                    <div class="stat-widget-icon" style="background:var(--gradient-primary);">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-widget-info">
                        <div class="big-number"><?= number_format($msgCount) ?></div>
                        <div class="stat-label">Messages Sent</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-widget">
                    <div class="stat-widget-icon" style="background:linear-gradient(135deg,#43e97b,#38f9d7);">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-widget-info">
                        <div class="big-number">Active</div>
                        <div class="stat-label">Account Status</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-widget">
                    <div class="stat-widget-icon" style="background:linear-gradient(135deg,#a855f7,#ec4899);">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-widget-info">
                        <div class="big-number"><?= formatDate($user['created_at'], 'M Y') ?></div>
                        <div class="stat-label">Member Since</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="glass-card">
                    <h5 class="gradient-text mb-4" style="font-family:var(--font-display);font-weight:700;">Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline-primary"><i class="fas fa-paper-plane me-2"></i>Send New Message</a>
                        <a href="<?= SITE_URL ?>/dashboard/profile.php" class="btn btn-outline-primary"><i class="fas fa-user-edit me-2"></i>Update Profile</a>
                        <a href="<?= SITE_URL ?>/services.php" class="btn btn-outline-primary"><i class="fas fa-th-large me-2"></i>Browse Services</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card">
                    <h5 class="gradient-text mb-4" style="font-family:var(--font-display);font-weight:700;">Profile Info</h5>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Name:</span>
                            <strong><?= htmlspecialchars($user['name']) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Email:</span>
                            <strong><?= htmlspecialchars($user['email']) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Phone:</span>
                            <strong><?= $user['phone'] ? htmlspecialchars($user['phone']) : 'Not set' ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color:var(--text-muted);">Last Login:</span>
                            <strong><?= $user['last_login'] ? timeAgo($user['last_login']) : 'First time!' ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <?php if (!empty($recentMsgs)): ?>
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:700;">Recent Messages</h5>
                <a href="<?= SITE_URL ?>/dashboard/messages.php" class="btn btn-outline-primary btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Subject</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentMsgs as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['subject']) ?></td>
                            <td><?= formatDate($m['created_at']) ?></td>
                            <td><span class="badge badge-<?= $m['is_replied'] ? 'active' : 'inactive' ?>"><?= $m['is_replied'] ? 'Replied' : 'Pending' ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
