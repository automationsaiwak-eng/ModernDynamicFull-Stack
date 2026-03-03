<?php
/**
 * ModernDynamic - Forgot Password Page
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
if (isUserLoggedIn()) redirect(SITE_URL . '/dashboard/index.php');
$pageTitle = 'Forgot Password';
$token = sanitize($_GET['token'] ?? '');
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card" data-aos="fade-up">
                    <div class="auth-header">
                        <a href="<?= SITE_URL ?>" style="display:flex;justify-content:center;align-items:center;gap:10px;text-decoration:none;margin-bottom:16px;">
                            <div class="brand-icon" style="width:56px;height:56px;border-radius:16px;font-size:1.4rem;margin:0 auto;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bolt"></i></div>
                            <span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff;"><?= SITE_NAME ?></span>
                        </a>
                        <h2><?= $token ? 'Reset Password' : 'Forgot Password' ?></h2>
                        <p><?= $token ? 'Enter your new password below' : 'Enter your email to reset your password' ?></p>
                    </div>

                    <?php displayFlash(); ?>

                    <?php if ($token): ?>
                    <!-- Reset Password Form -->
                    <form action="<?= SITE_URL ?>/auth/process.php" method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="reset_password">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <div style="position:relative;">
                                <input type="password" name="password" id="newPass" class="form-control" placeholder="New password (min 8 chars)" required minlength="8" style="padding-right:44px;">
                                <span class="password-toggle" onclick="togglePassword('newPass')"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm New Password</label>
                            <div style="position:relative;">
                                <input type="password" name="confirm_password" id="newPassConf" class="form-control" placeholder="Confirm new password" required style="padding-right:44px;">
                                <span class="password-toggle" onclick="togglePassword('newPassConf')"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">
                            <i class="fas fa-lock me-2"></i>Reset Password
                        </button>
                    </form>
                    <?php else: ?>
                    <!-- Forgot Form -->
                    <div class="text-center mb-4">
                        <div style="width:72px;height:72px;background:rgba(108,99,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                            <i class="fas fa-key fa-2x" style="color:var(--primary-light);"></i>
                        </div>
                    </div>
                    <form action="<?= SITE_URL ?>/auth/process.php" method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="forgot_password">
                        <div class="mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">
                            <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                        </button>
                    </form>
                    <?php endif; ?>

                    <div class="auth-divider"><span>Remember your password?</span></div>
                    <div class="text-center">
                        <a href="<?= SITE_URL ?>/auth/login.php" class="auth-link">
                            <i class="fas fa-arrow-left me-1"></i> Back to Login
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
