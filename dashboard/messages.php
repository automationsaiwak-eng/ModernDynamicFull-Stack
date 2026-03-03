<?php
/**
 * ModernDynamic - User Messages
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireUser();
$user = currentUser();
$pageTitle = 'My Messages';
$pdo = getDB();

$page  = max(1, (int)($_GET['page'] ?? 1));
$total = $pdo->prepare("SELECT COUNT(*) FROM contact_messages WHERE user_id = ?");
$total->execute([$user['id']]);
$total = (int)$total->fetchColumn();
$p = paginate($total, 10, $page, SITE_URL . '/dashboard/messages.php');

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE user_id = ? ORDER BY created_at DESC LIMIT {$p['per_page']} OFFSET {$p['offset']}");
$stmt->execute([$user['id']]);
$messages = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="dash-wrapper">
    <aside class="dash-sidebar">
        <div class="dash-sidebar-header">
            <div class="dash-user-info">
                <div style="width:48px;height:48px;border-radius:14px;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;"><?= strtoupper(substr($user['name'],0,1)) ?></div>
                <div><strong><?= htmlspecialchars($user['name']) ?></strong><span><?= ucfirst($user['role']) ?></span></div>
            </div>
        </div>
        <nav>
            <a href="<?= SITE_URL ?>/dashboard/index.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/dashboard/profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
            <a href="<?= SITE_URL ?>/dashboard/change-password.php" class="nav-link"><i class="fas fa-lock"></i> Change Password</a>
            <a href="<?= SITE_URL ?>/dashboard/messages.php" class="nav-link active"><i class="fas fa-envelope"></i> My Messages</a>
            <hr style="border-color:var(--border-color);margin:12px 24px;">
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>
    <div class="dash-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:800;">My Messages</h4>
                <p style="color:var(--text-muted);font-size:0.9rem;margin:0;"><?= number_format($total) ?> total messages</p>
            </div>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-2"></i>New Message</a>
        </div>

        <?php if (!empty($messages)): ?>
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Subject</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($messages as $m): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($m['subject']) ?></strong>
                                <p style="color:var(--text-muted);font-size:0.82rem;margin:2px 0 0;"><?= htmlspecialchars(substr($m['message'], 0, 80)) ?>...</p>
                            </td>
                            <td style="white-space:nowrap;"><?= formatDate($m['created_at'], 'M d, Y h:i A') ?></td>
                            <td>
                                <span class="badge badge-<?= $m['is_replied'] ? 'active' : 'inactive' ?>">
                                    <?= $m['is_replied'] ? '<i class="fas fa-check me-1"></i>Replied' : '<i class="fas fa-clock me-1"></i>Pending' ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?= renderPagination($p) ?>
        </div>
        <?php else: ?>
        <div class="glass-card text-center py-5">
            <i class="fas fa-inbox fa-3x mb-3" style="color:var(--text-muted);"></i>
            <h5>No messages yet</h5>
            <p style="color:var(--text-muted);">You haven't sent any messages. Get in touch with us!</p>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary mt-2">Send a Message</a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
