<?php
/**
 * ModernDynamic Admin - Contact Messages
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pdo = getDB();

$id = (int)($_GET['id'] ?? 0);
if (isset($_GET['delete']) && $id) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([$id]);
    setFlash('success', 'Message deleted.'); redirect(SITE_URL . '/admin/messages.php');
}
if (isset($_GET['read']) && $id) {
    $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?")->execute([$id]);
}
if (isset($_GET['reply']) && $id) {
    $pdo->prepare("UPDATE contact_messages SET is_replied = 1 WHERE id = ?")->execute([$id]);
    setFlash('success', 'Message marked as replied.'); redirect(SITE_URL . '/admin/messages.php');
}

$filter = sanitize($_GET['filter'] ?? 'all');
$page   = max(1, (int)($_GET['page'] ?? 1));
$where  = '1=1';
if ($filter === 'unread') $where = 'is_read = 0';
if ($filter === 'unreplied') $where = 'is_replied = 0';

$total = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE $where")->fetchColumn();
$p = paginate($total, 15, $page, SITE_URL . '/admin/messages.php');
$messages = $pdo->query("SELECT * FROM contact_messages WHERE $where ORDER BY created_at DESC LIMIT {$p['per_page']} OFFSET {$p['offset']}")->fetchAll();

$viewing = null;
if ($id && !isset($_GET['delete'])) {
    $s = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
    $s->execute([$id]); $viewing = $s->fetch();
    if ($viewing && !$viewing['is_read']) { $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?")->execute([$id]); }
}

$unread = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Messages | Admin</title>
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
    <a href="<?= SITE_URL ?>/admin/messages.php" class="nav-link active"><i class="fas fa-envelope"></i>Messages <?php if ($unread): ?><span class="badge" style="background:var(--secondary);color:#fff;font-size:.65rem;padding:2px 6px;border-radius:8px;"><?= $unread ?></span><?php endif; ?></a>
    <a href="<?= SITE_URL ?>" class="nav-link" target="_blank"><i class="fas fa-external-link-alt"></i>View Site</a>
    <a href="<?= SITE_URL ?>/admin/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i>Logout</a>
</aside>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:800;">Contact Messages</h4><p style="color:var(--text-muted);margin:0;font-size:.85rem;"><?= $unread ?> unread messages</p></div>
    </div>
    <?php displayFlash(); ?>

    <?php if ($viewing): ?>
    <!-- VIEW MESSAGE -->
    <div class="glass-card mb-4">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h5 style="font-family:var(--font-display);font-weight:700;"><?= htmlspecialchars($viewing['subject']) ?></h5>
                <p style="color:var(--text-muted);margin:0;">From: <strong><?= htmlspecialchars($viewing['name']) ?></strong> &lt;<a href="mailto:<?= htmlspecialchars($viewing['email']) ?>"><?= htmlspecialchars($viewing['email']) ?></a>&gt;</p>
                <?php if ($viewing['phone']): ?><p style="color:var(--text-muted);margin:0;">Phone: <?= htmlspecialchars($viewing['phone']) ?></p><?php endif; ?>
                <p style="color:var(--text-muted);margin:0;font-size:.85rem;"><?= formatDate($viewing['created_at'], 'M d, Y H:i') ?> — IP: <?= htmlspecialchars($viewing['ip_address']) ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="mailto:<?= htmlspecialchars($viewing['email']) ?>?subject=Re: <?= urlencode($viewing['subject']) ?>" class="btn btn-primary btn-sm"><i class="fas fa-reply me-1"></i>Reply</a>
                <a href="?reply=1&id=<?= $viewing['id'] ?>" class="btn btn-outline-primary btn-sm">Mark Replied</a>
                <button onclick="confirmDelete('<?= SITE_URL ?>/admin/messages.php?delete=1&id=<?= $viewing['id'] ?>','this message')" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
            </div>
        </div>
        <div style="background:var(--bg-secondary);border-radius:var(--border-radius);padding:24px;border:1px solid var(--border-color);line-height:1.9;">
            <?= nl2br(htmlspecialchars($viewing['message'])) ?>
        </div>
        <div class="mt-3"><a href="<?= SITE_URL ?>/admin/messages.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to Messages</a></div>
    </div>
    <?php endif; ?>

    <!-- FILTERS -->
    <div class="d-flex gap-2 mb-4">
        <a href="?" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">All (<?= $total ?>)</a>
        <a href="?filter=unread" class="btn btn-sm <?= $filter === 'unread' ? 'btn-primary' : 'btn-outline-primary' ?>">Unread (<?= $unread ?>)</a>
        <a href="?filter=unreplied" class="btn btn-sm <?= $filter === 'unreplied' ? 'btn-primary' : 'btn-outline-primary' ?>">Unreplied</a>
    </div>

    <div class="glass-card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>From</th><th>Subject</th><th>Date</th><th>Read</th><th>Replied</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($messages as $m): ?>
                    <tr style="<?= !$m['is_read'] ? 'font-weight:600;' : '' ?>">
                        <td><strong><?= htmlspecialchars($m['name']) ?></strong><br><small style="color:var(--text-muted);"><?= htmlspecialchars($m['email']) ?></small></td>
                        <td><?= htmlspecialchars($m['subject']) ?></td>
                        <td style="font-size:.82rem;"><?= formatDate($m['created_at'], 'M d, Y') ?></td>
                        <td><?= $m['is_read'] ? '<i class="fas fa-check-circle" style="color:#43e97b;"></i>' : '<i class="fas fa-circle" style="color:#f59e0b;"></i>' ?></td>
                        <td><?= $m['is_replied'] ? '<i class="fas fa-check-circle" style="color:#43e97b;"></i>' : '<i class="fas fa-times-circle" style="color:var(--text-muted);"></i>' ?></td>
                        <td>
                            <a href="?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                            <a href="mailto:<?= htmlspecialchars($m['email']) ?>?subject=Re: <?= urlencode($m['subject']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-reply"></i></a>
                            <button onclick="confirmDelete('<?= SITE_URL ?>/admin/messages.php?delete=1&id=<?= $m['id'] ?>','this message')" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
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
