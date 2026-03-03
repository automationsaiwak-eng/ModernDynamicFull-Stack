<?php
/**
 * ModernDynamic - Login Page
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (isUserLoggedIn()) redirect(SITE_URL . '/dashboard/index.php');

$redirect = sanitize($_GET['redirect'] ?? '');
$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= ($_COOKIE['dark_mode'] ?? 'false') === 'true' ? 'dark' : 'light' ?>">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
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
                        <div class="auth-logo">
                            <a href="<?= SITE_URL ?>" style="display:flex;justify-content:center;align-items:center;gap:10px;text-decoration:none;margin-bottom:16px;">
                                <div class="brand-icon" style="width:56px;height:56px;border-radius:16px;font-size:1.4rem;margin:0 auto;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bolt"></i></div>
                                <span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff;"><?= SITE_NAME ?></span>
                            </a>
                        </div>
                        <h2>Welcome Back</h2>
                        <p>Sign in to your account to continue</p>
                    </div>

                    <?php displayFlash(); ?>

                    <form action="<?= SITE_URL ?>/auth/process.php" method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="login">
                        <?php if ($redirect): ?><input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>"><?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-flex justify-content-between">
                                Password
                                <a href="<?= SITE_URL ?>/auth/forgot-password.php" class="auth-link" style="font-size:0.85rem;">Forgot?</a>
                            </label>
                            <div style="position:relative;">
                                <input type="password" name="password" id="loginPass" class="form-control" placeholder="Your password" required style="padding-right:44px;">
                                <span class="password-toggle" onclick="togglePassword('loginPass')"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" style="border-color:rgba(255,255,255,0.4);background:transparent;">
                                <label class="form-check-label" for="rememberMe" style="color:rgba(255,255,255,0.75);">Remember me</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="auth-divider"><span>Don't have an account?</span></div>
                    <div class="text-center">
                        <a href="<?= SITE_URL ?>/auth/register.php" class="auth-link" style="font-size:0.95rem;">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </a>
                    </div>

                    <div class="text-center mt-3">
                        <a href="<?= SITE_URL ?>/admin/login.php" class="auth-link" style="font-size:0.8rem;opacity:0.7;">
                            <i class="fas fa-shield-alt me-1"></i>Admin? Login Here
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
