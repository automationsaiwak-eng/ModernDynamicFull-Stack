<?php
/**
 * ModernDynamic - Service Detail Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { redirect(SITE_URL . '/services.php'); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT s.*, c.name as cat_name FROM services s LEFT JOIN categories c ON s.category_id = c.id WHERE s.slug = ? AND s.is_active = 1");
$stmt->execute([$slug]);
$service = $stmt->fetch();
if (!$service) { redirect(SITE_URL . '/services.php'); }

$pageTitle = $service['meta_title'] ?: $service['title'];
$metaDesc  = $service['meta_description'] ?: $service['short_description'];

// Related services
$related = $pdo->prepare("SELECT * FROM services WHERE is_active = 1 AND id != ? AND category_id = ? ORDER BY sort_order LIMIT 3");
$related->execute([$service['id'], $service['category_id']]);
$related = $related->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <h1><?= htmlspecialchars($service['title']) ?></h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/services.php">Services</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($service['title']) ?></li>
            </ol></nav>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8" data-aos="fade-right">
                <?php if ($service['image']): ?>
                <div class="mb-4" style="border-radius:var(--border-radius-lg);overflow:hidden;max-height:400px;">
                    <img src="<?= UPLOAD_URL . $service['image'] ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="w-100 img-cover">
                </div>
                <?php endif; ?>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="service-icon mb-0" style="margin:0!important;">
                        <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
                    </div>
                    <div>
                        <?php if ($service['cat_name']): ?>
                        <span class="blog-category-badge"><?= htmlspecialchars($service['cat_name']) ?></span>
                        <?php endif; ?>
                        <?php if ($service['is_featured']): ?>
                        <span class="blog-category-badge"><i class="fas fa-star me-1"></i>Featured</span>
                        <?php endif; ?>
                    </div>
                </div>

                <h2 class="gradient-text mb-3" style="font-family:var(--font-display);font-weight:800;font-size:2rem;"><?= htmlspecialchars($service['title']) ?></h2>
                <p style="color:var(--text-secondary);font-size:1.1rem;line-height:1.8;margin-bottom:28px;"><?= htmlspecialchars($service['short_description']) ?></p>

                <div class="service-description" style="color:var(--text-secondary);line-height:1.9;">
                    <?= $service['description'] ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4" data-aos="fade-left">
                <!-- Price Card -->
                <div class="glass-card mb-4 text-center" style="position:sticky;top:100px;">
                    <?php if ($service['price']): ?>
                    <div class="service-price mb-2" style="font-size:2.5rem;">
                        $<?= number_format($service['price'], 0) ?>
                    </div>
                    <p style="color:var(--text-muted);font-size:0.85rem;">Starting price</p>
                    <hr style="border-color:var(--border-color);">
                    <?php endif; ?>
                    <div class="d-grid gap-2">
                        <a href="<?= SITE_URL ?>/contact.php?service=<?= urlencode($service['title']) ?>" class="btn btn-primary">
                            <i class="fas fa-rocket me-2"></i>Get Started
                        </a>
                        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline-primary">
                            <i class="fas fa-comments me-2"></i>Book Consultation
                        </a>
                    </div>

                    <div class="mt-4 text-start">
                        <h6 class="fw-bold mb-3">What's Included:</h6>
                        <?php $includes = ['Free initial consultation','Dedicated project manager','Regular progress updates','Post-launch support','Source code delivery','Free revisions']; foreach ($includes as $item): ?>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-check-circle" style="color:var(--accent);flex-shrink:0;"></i>
                            <small><?= $item ?></small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Services -->
        <?php if (!empty($related)): ?>
        <div class="mt-6 pt-5 border-top" style="border-color:var(--border-color) !important;">
            <h3 class="gradient-text mb-4" style="font-family:var(--font-display);font-weight:800;">Related Services</h3>
            <div class="row g-4">
                <?php foreach ($related as $i => $rel): ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                    <div class="service-card h-100">
                        <div class="service-icon"><i class="<?= htmlspecialchars($rel['icon']) ?>"></i></div>
                        <h5><?= htmlspecialchars($rel['title']) ?></h5>
                        <p><?= htmlspecialchars(excerpt($rel['short_description'], 100)) ?></p>
                        <a href="<?= SITE_URL ?>/service-detail.php?slug=<?= urlencode($rel['slug']) ?>" class="btn btn-outline-primary btn-sm">Learn More</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
