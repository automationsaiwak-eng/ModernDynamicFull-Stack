<?php
/**
 * ModernDynamic Admin - Manage Blogs (Full CRUD)
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pdo = getDB();

$action = sanitize($_GET['action'] ?? '');
$id     = (int)($_GET['id'] ?? 0);

if ($action === 'delete' && $id) {
    $pdo->prepare("DELETE FROM blogs WHERE id = ?")->execute([$id]);
    setFlash('success', 'Blog post deleted.'); redirect(SITE_URL . '/admin/blogs.php');
}
if ($action === 'toggle' && $id) {
    $pdo->prepare("UPDATE blogs SET is_published = NOT is_published WHERE id = ?")->execute([$id]);
    setFlash('success', 'Status updated.'); redirect(SITE_URL . '/admin/blogs.php');
}

$editBlog = null;
if ($action === 'edit' && $id) {
    $s = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $s->execute([$id]); $editBlog = $s->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $bid      = (int)($_POST['id'] ?? 0);
    $catId    = (int)($_POST['category_id'] ?? 0);
    $title    = sanitize($_POST['title'] ?? '');
    $excerpt  = sanitize($_POST['excerpt'] ?? '');
    $content  = $_POST['content'] ?? '';
    $tags     = sanitize($_POST['tags'] ?? '');
    $feat     = isset($_POST['is_featured']) ? 1 : 0;
    $pub      = isset($_POST['is_published']) ? 1 : 0;
    $slug     = uniqueSlug('blogs', $title, $bid);

    $image = sanitize($_POST['existing_image'] ?? '');
    if (!empty($_FILES['image']['name'])) {
        $r = uploadImage($_FILES['image'], 'blogs');
        if ($r['success']) $image = $r['filename'];
    }

    $adminId = $_SESSION['admin_id'];
    $pubAt   = $pub ? date('Y-m-d H:i:s') : null;

    if ($bid) {
        $pdo->prepare("UPDATE blogs SET category_id=?,title=?,slug=?,excerpt=?,content=?,image=?,tags=?,is_featured=?,is_published=?,published_at=COALESCE(published_at,?) WHERE id=?")->execute([$catId ?: null, $title, $slug, $excerpt, $content, $image, $tags, $feat, $pub, $pubAt, $bid]);
        setFlash('success', 'Blog post updated.');
    } else {
        $pdo->prepare("INSERT INTO blogs (category_id, admin_id, title, slug, excerpt, content, image, tags, is_featured, is_published, published_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)")->execute([$catId ?: null, $adminId, $title, $slug, $excerpt, $content, $image, $tags, $feat, $pub, $pubAt]);
        setFlash('success', 'Blog post created.');
    }
    redirect(SITE_URL . '/admin/blogs.php');
}

$categories = $pdo->query("SELECT * FROM categories WHERE type = 'blog'")->fetchAll();
$search     = sanitize($_GET['q'] ?? '');
$page       = max(1, (int)($_GET['page'] ?? 1));
$params     = []; $where = '1=1';
if ($search) { $where = "(title LIKE ? OR excerpt LIKE ?)"; $params = ["%$search%", "%$search%"]; }
$total = $pdo->prepare("SELECT COUNT(*) FROM blogs WHERE $where");
$total->execute($params); $total = (int)$total->fetchColumn();
$p = paginate($total, 12, $page, SITE_URL . '/admin/blogs.php');
$stmt = $pdo->prepare("SELECT b.*, c.name as cat_name FROM blogs b LEFT JOIN categories c ON b.category_id = c.id WHERE $where ORDER BY b.created_at DESC LIMIT {$p['per_page']} OFFSET {$p['offset']}");
$stmt->execute($params); $blogs = $stmt->fetchAll();
$showForm = ($action === 'add' || $action === 'edit');
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Manage Blogs | Admin</title>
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
    <a href="<?= SITE_URL ?>/admin/blogs.php" class="nav-link active"><i class="fas fa-newspaper"></i>Blogs</a>
    <a href="<?= SITE_URL ?>/admin/messages.php" class="nav-link"><i class="fas fa-envelope"></i>Messages</a>
    <a href="<?= SITE_URL ?>" class="nav-link" target="_blank"><i class="fas fa-external-link-alt"></i>View Site</a>
    <a href="<?= SITE_URL ?>/admin/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i>Logout</a>
</aside>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:800;"><?= $showForm ? ($editBlog ? 'Edit Post' : 'New Post') : 'Manage Blog Posts' ?></h4>
        <?php if (!$showForm): ?><a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus me-2"></i>New Post</a><?php else: ?><a href="<?= SITE_URL ?>/admin/blogs.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a><?php endif; ?>
    </div>
    <?php displayFlash(); ?>

    <?php if ($showForm): ?>
    <div class="glass-card">
        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= $editBlog['id'] ?? 0 ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editBlog['image'] ?? '') ?>">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($editBlog['title'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">— None —</option>
                        <?php foreach ($categories as $cat): ?><option value="<?= $cat['id'] ?>" <?= ($editBlog['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Excerpt</label>
                    <textarea name="excerpt" class="form-control" rows="2"><?= htmlspecialchars($editBlog['excerpt'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Content (HTML supported) <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control" rows="10" required><?= htmlspecialchars($editBlog['content'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tags (comma-separated)</label>
                    <input type="text" name="tags" class="form-control" placeholder="web, design, php" value="<?= htmlspecialchars($editBlog['tags'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Featured Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this,'blogImgPrev')">
                    <?php if (!empty($editBlog['image'])): ?><img id="blogImgPrev" src="<?= UPLOAD_URL . htmlspecialchars($editBlog['image']) ?>" style="max-height:80px;margin-top:8px;border-radius:8px;"><?php else: ?><img id="blogImgPrev" style="display:none;max-height:80px;margin-top:8px;border-radius:8px;"><?php endif; ?>
                </div>
                <div class="col-md-6 d-flex gap-4 align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="bFeat" <?= ($editBlog['is_featured'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="bFeat">Featured</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" id="bPub" <?= ($editBlog['is_published'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="bPub">Published</label>
                    </div>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Post</button>
                    <a href="<?= SITE_URL ?>/admin/blogs.php" class="btn btn-outline-primary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    <?php else: ?>
    <div class="glass-card mb-4"><form method="GET" class="d-flex gap-2"><input type="text" name="q" class="form-control" placeholder="Search blogs..." value="<?= htmlspecialchars($search) ?>"><button class="btn btn-primary px-4"><i class="fas fa-search"></i></button></form></div>
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Title</th><th>Category</th><th>Views</th><th>Featured</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($blogs as $b): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars(substr($b['title'], 0, 45)) ?><?= strlen($b['title']) > 45 ? '...' : '' ?></strong></td>
                        <td><?= htmlspecialchars($b['cat_name'] ?: '—') ?></td>
                        <td><?= number_format($b['views']) ?></td>
                        <td><?= $b['is_featured'] ? '<i class="fas fa-star" style="color:#f59e0b;"></i>' : '—' ?></td>
                        <td><span class="badge badge-<?= $b['is_published'] ? 'active' : 'inactive' ?>"><?= $b['is_published'] ? 'Published' : 'Draft' ?></span></td>
                        <td style="font-size:.82rem;"><?= formatDate($b['created_at']) ?></td>
                        <td>
                            <a href="<?= SITE_URL ?>/blog-detail.php?slug=<?= urlencode($b['slug']) ?>" class="btn btn-sm btn-outline-secondary" target="_blank" title="View"><i class="fas fa-eye"></i></a>
                            <a href="?action=edit&id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            <a href="?action=toggle&id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-<?= $b['is_published'] ? 'eye-slash' : 'globe' ?>"></i></a>
                            <button onclick="confirmDelete('<?= SITE_URL ?>/admin/blogs.php?action=delete&id=<?= $b['id'] ?>','<?= htmlspecialchars(addslashes($b['title'])) ?>')" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= renderPagination($p) ?>
    </div>
    <?php endif; ?>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body></html>
