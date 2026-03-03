<?php
/**
 * ModernDynamic - Custom 404 Page
 */
http_response_code(404);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = '404 - Page Not Found';
include __DIR__ . '/includes/header.php';
?>
<section class="section-py text-center" style="min-height:60vh;display:flex;align-items:center;">
    <div class="container" data-aos="fade-up">
        <div style="font-size:8rem;font-family:var(--font-display);font-weight:800;line-height:1;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">404</div>
        <h2 class="mt-3 mb-3">Page Not Found</h2>
        <p style="color:var(--text-secondary);max-width:480px;margin:0 auto 32px;">The page you're looking for doesn't exist or has been moved.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= SITE_URL ?>" class="btn btn-primary btn-hero"><i class="fas fa-home"></i> Go Home</a>
            <a href="javascript:history.back()" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>Go Back</a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
