<?php
/**
 * ModernDynamic Admin - Login
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
if (isAdminLoggedIn()) redirect(SITE_URL . '/admin/index.php');

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) { setFlash('error', 'Security error. Try again.'); redirect(SITE_URL . '/admin/login.php'); }
    $email    = sanitizeEmail($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $pdo      = getDB();
    $stmt     = $pdo->prepare("SELECT * FROM admins WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$admin['id']]);
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        session_regenerate_id(true);
        redirect(SITE_URL . '/admin/index.php');
    } else {
        setFlash('error', 'Invalid email or password.');
    }
}
$pageTitle = 'Admin Login';
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="auth-card" style="border:1px solid rgba(239,68,68,0.2);">
                    <div class="auth-header">
                        <div style="width:70px;height:70px;background:linear-gradient(135deg,#ef4444,#dc2626);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 24px rgba(239,68,68,0.4);">
                            <i class="fas fa-shield-alt" style="font-size:1.8rem;color:#fff;"></i>
                        </div>
                        <h2>Admin Panel</h2>
                        <p>Restricted area — admins only</p>
                    </div>

                    <?php displayFlash(); ?>

                    <form method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <div class="mb-3">
                            <label class="form-label">Admin Email</label>
                            <input type="email" name="email" class="form-control" placeholder="admin@moderndynamic.com" required autofocus value="admin@moderndynamic.com">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <div style="position:relative;">
                                <input type="password" name="password" id="adminPass" class="form-control" placeholder="Admin password" required style="padding-right:44px;" value="password">
                                <span class="password-toggle" onclick="togglePassword('adminPass')"><i class="fas fa-eye"></i></span>
                            </div>
                            <small style="color:rgba(255,255,255,0.4);font-size:0.75rem;">Demo: admin@moderndynamic.com / password</small>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;background:linear-gradient(135deg,#ef4444,#dc2626);box-shadow:0 4px 20px rgba(239,68,68,0.35);">
                            <i class="fas fa-sign-in-alt me-2"></i>Access Admin Panel
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="<?= SITE_URL ?>" class="auth-link" style="font-size:0.85rem;">
                            <i class="fas fa-arrow-left me-1"></i>Back to Website
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
