<?php
/**
 * ModernDynamic Admin - Manage Services (Full CRUD)
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pdo = getDB();
$pageTitle = 'Manage Services';

// Handle CRUD operations
$action = sanitize($_GET['action'] ?? '');
$id     = (int)($_GET['id'] ?? 0);

if ($action === 'delete' && $id) {
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
    setFlash('success', 'Service deleted.'); redirect(SITE_URL . '/admin/services.php');
}
if ($action === 'toggle' && $id) {
    $pdo->prepare("UPDATE services SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    setFlash('success', 'Status updated.'); redirect(SITE_URL . '/admin/services.php');
}

// Handle save (add/edit)
$editService = null;
if ($action === 'edit' && $id) {
    $editService = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $editService->execute([$id]); $editService = $editService->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRF($_POST['csrf_token'] ?? '')) {
    $sid   = (int)($_POST['id'] ?? 0);
    $title = sanitize($_POST['title'] ?? '');
    $short = sanitize($_POST['short_description'] ?? '');
    $desc  = $_POST['description'] ?? ''; // Allow HTML for rich content
    $icon  = sanitize($_POST['icon'] ?? 'fas fa-cog');
    $price = floatval($_POST['price'] ?? 0);
    $catId = (int)($_POST['category_id'] ?? 0);
    $feat  = isset($_POST['is_featured']) ? 1 : 0;
    $act   = isset($_POST['is_active']) ? 1 : 0;
    $slug  = uniqueSlug('services', $title, $sid);

    // Image upload
    $image = sanitize($_POST['existing_image'] ?? '');
    if (!empty($_FILES['image']['name'])) {
        $result = uploadImage($_FILES['image'], 'services');
        if ($result['success']) $image = $result['filename'];
        else { setFlash('error', $result['error']); redirect(SITE_URL . '/admin/services.php?action=' . ($sid ? "edit&id=$sid" : 'add')); }
    }

    if ($sid) {
        $pdo->prepare("UPDATE services SET category_id=?, title=?, slug=?, short_description=?, description=?, image=?, icon=?, price=?, is_featured=?, is_active=? WHERE id=?")->execute([$catId ?: null, $title, $slug, $short, $desc, $image, $icon, $price, $feat, $act, $sid]);
        setFlash('success', 'Service updated.');
    } else {
        $pdo->prepare("INSERT INTO services (category_id, title, slug, short_description, description, image, icon, price, is_featured, is_active) VALUES (?,?,?,?,?,?,?,?,?,?)")->execute([$catId ?: null, $title, $slug, $short, $desc, $image, $icon, $price, $feat, $act]);
        setFlash('success', 'Service created.');
    }
    redirect(SITE_URL . '/admin/services.php');
}

$categories = $pdo->query("SELECT * FROM categories WHERE type = 'service'")->fetchAll();
$search     = sanitize($_GET['q'] ?? '');
$page       = max(1, (int)($_GET['page'] ?? 1));
$params     = []; $where = '1=1';
if ($search) { $where = "(title LIKE ? OR short_description LIKE ?)"; $params = ["%$search%", "%$search%"]; }
$total = $pdo->prepare("SELECT COUNT(*) FROM services WHERE $where");
$total->execute($params); $total = (int)$total->fetchColumn();
$p = paginate($total, 12, $page, SITE_URL . '/admin/services.php');
$stmt = $pdo->prepare("SELECT s.*, c.name as cat_name FROM services s LEFT JOIN categories c ON s.category_id = c.id WHERE $where ORDER BY s.sort_order, s.created_at DESC LIMIT {$p['per_page']} OFFSET {$p['offset']}");
$stmt->execute($params); $services = $stmt->fetchAll();

$showForm = ($action === 'add' || $action === 'edit');
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Manage Services | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
<style>.admin-layout{display:flex;min-height:100vh;background:var(--bg-secondary)}.admin-sidebar{width:260px;background:var(--card-bg);border-right:1px solid var(--border-color);min-height:100vh;flex-shrink:0;}.admin-sidebar .nav-link{color:var(--text-secondary)!important;padding:10px 20px!important;border-left:3px solid transparent;font-size:.9rem;display:flex;align-items:center;gap:10px}.admin-sidebar .nav-link:hover,.admin-sidebar .nav-link.active{color:var(--primary)!important;background:rgba(108,99,255,.08);border-left-color:var(--primary)}.admin-content{flex:1;padding:28px}</style>
</head>
<body>
<div class="admin-layout">
<aside class="admin-sidebar">
    <div style="padding:20px;border-bottom:1px solid var(--border-color);">
        <div style="display:flex;align-items:center;gap:10px;"><div class="brand-icon" style="width:40px;height:40px;border-radius:12px;font-size:1rem;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bolt"></i></div><div><strong style="font-family:var(--font-display);font-size:1rem;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= SITE_NAME ?></strong><span style="display:block;color:var(--text-muted);font-size:.7rem;">Admin Panel</span></div></div>
    </div>
    <a href="<?= SITE_URL ?>/admin/index.php" class="nav-link" style="margin-top:8px;"><i class="fas fa-tachometer-alt"></i>Dashboard</a>
    <a href="<?= SITE_URL ?>/admin/users.php" class="nav-link"><i class="fas fa-users"></i>Users</a>
    <a href="<?= SITE_URL ?>/admin/services.php" class="nav-link active"><i class="fas fa-cog"></i>Services</a>
    <a href="<?= SITE_URL ?>/admin/blogs.php" class="nav-link"><i class="fas fa-newspaper"></i>Blogs</a>
    <a href="<?= SITE_URL ?>/admin/messages.php" class="nav-link"><i class="fas fa-envelope"></i>Messages</a>
    <a href="<?= SITE_URL ?>" class="nav-link" target="_blank"><i class="fas fa-external-link-alt"></i>View Site</a>
    <a href="<?= SITE_URL ?>/admin/logout.php" class="nav-link" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt"></i>Logout</a>
</aside>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="gradient-text mb-0" style="font-family:var(--font-display);font-weight:800;"><?= $showForm ? ($editService ? 'Edit Service' : 'Add Service') : 'Manage Services' ?></h4>
        <?php if (!$showForm): ?><a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus me-2"></i>Add Service</a><?php else: ?><a href="<?= SITE_URL ?>/admin/services.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a><?php endif; ?>
    </div>
    <?php displayFlash(); ?>

    <?php if ($showForm): ?>
    <!-- SERVICE FORM -->
    <div class="glass-card">
        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= $editService['id'] ?? 0 ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editService['image'] ?? '') ?>">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($editService['title'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">— None —</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($editService['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Icon Class (Font Awesome)</label>
                    <input type="text" name="icon" class="form-control" placeholder="e.g. fas fa-code" value="<?= htmlspecialchars($editService['icon'] ?? 'fas fa-cog') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price ($)</label>
                    <input type="number" name="price" class="form-control" step="0.01" value="<?= $editService['price'] ?? '' ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" class="form-control" rows="2"><?= htmlspecialchars($editService['short_description'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Full Description (HTML supported)</label>
                    <textarea name="description" class="form-control" rows="6"><?= htmlspecialchars($editService['description'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Service Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this,'imgPreview')">
                    <?php if (!empty($editService['image'])): ?>
                    <img id="imgPreview" src="<?= UPLOAD_URL . htmlspecialchars($editService['image']) ?>" style="max-height:100px;margin-top:8px;border-radius:8px;">
                    <?php else: ?>
                    <img id="imgPreview" style="display:none;max-height:100px;margin-top:8px;border-radius:8px;">
                    <?php endif; ?>
                </div>
                <div class="col-md-6 d-flex flex-column gap-3 justify-content-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="featChk" <?= ($editService['is_featured'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="featChk">Featured Service</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="actChk" <?= ($editService['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="actChk">Active (visible)</label>
                    </div>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Service</button>
                    <a href="<?= SITE_URL ?>/admin/services.php" class="btn btn-outline-primary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    <?php else: ?>
    <!-- SERVICES LIST -->
    <div class="glass-card mb-4">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" class="form-control" placeholder="Search services..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary px-4"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="glass-card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Title</th><th>Category</th><th>Price</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($services as $s): ?>
                    <tr>
                        <td><i class="<?= htmlspecialchars($s['icon']) ?> me-2" style="color:var(--primary);"></i><strong><?= htmlspecialchars($s['title']) ?></strong></td>
                        <td><?= htmlspecialchars($s['cat_name'] ?: '—') ?></td>
                        <td><?= $s['price'] ? '$'.number_format($s['price'],0) : '—' ?></td>
                        <td><?= $s['is_featured'] ? '<i class="fas fa-star" style="color:#f59e0b;"></i>' : '—' ?></td>
                        <td><span class="badge badge-<?= $s['is_active'] ? 'active' : 'inactive' ?>"><?= $s['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                        <td>
                            <a href="?action=edit&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            <a href="?action=toggle&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye<?= $s['is_active'] ? '-slash' : '' ?>"></i></a>
                            <button onclick="confirmDelete('<?= SITE_URL ?>/admin/services.php?action=delete&id=<?= $s['id'] ?>','<?= htmlspecialchars(addslashes($s['title'])) ?>')" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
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
