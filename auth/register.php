<?php
/**
 * ModernDynamic - Register Page
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
if (isUserLoggedIn()) redirect(SITE_URL . '/dashboard/index.php');
$pageTitle = 'Create Account';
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
            <div class="col-lg-6 col-md-8">
                <div class="auth-card" data-aos="fade-up">
                    <div class="auth-header">
                        <a href="<?= SITE_URL ?>" style="display:flex;justify-content:center;align-items:center;gap:10px;text-decoration:none;margin-bottom:16px;">
                            <div class="brand-icon" style="width:56px;height:56px;border-radius:16px;font-size:1.4rem;margin:0 auto;display:flex;align-items:center;justify-content:center;"><i class="fas fa-bolt"></i></div>
                            <span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff;"><?= SITE_NAME ?></span>
                        </a>
                        <h2>Create Account</h2>
                        <p>Join thousands of satisfied clients</p>
                    </div>

                    <?php displayFlash(); ?>

                    <form action="<?= SITE_URL ?>/auth/process.php" method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="register">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Your full name" required minlength="2" maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div style="position:relative;">
                                <input type="password" name="password" id="regPass" class="form-control" placeholder="Min. 8 characters" required minlength="8" style="padding-right:44px;">
                                <span class="password-toggle" onclick="togglePassword('regPass')"><i class="fas fa-eye"></i></span>
                            </div>
                            <small style="color:rgba(255,255,255,0.5);font-size:0.78rem;">Must be at least 8 characters with uppercase, lowercase, and number.</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <div style="position:relative;">
                                <input type="password" name="confirm_password" id="regPassConfirm" class="form-control" placeholder="Repeat password" required style="padding-right:44px;">
                                <span class="password-toggle" onclick="togglePassword('regPassConfirm')"><i class="fas fa-eye"></i></span>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="termsCheck" required style="border-color:rgba(255,255,255,0.4);background:transparent;">
                                <label class="form-check-label" for="termsCheck" style="color:rgba(255,255,255,0.75);">
                                    I agree to the <a href="#" class="auth-link">Terms of Service</a> and <a href="#" class="auth-link">Privacy Policy</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </form>

                    <div class="auth-divider"><span>Already have an account?</span></div>
                    <div class="text-center">
                        <a href="<?= SITE_URL ?>/auth/login.php" class="auth-link" style="font-size:0.95rem;">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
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
