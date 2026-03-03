<?php
/**
 * ModernDynamic - Services Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Our Services';
$metaDesc  = 'Explore our complete range of premium digital services including web development, mobile apps, UI/UX design, and digital marketing.';

$pdo = getDB();

// Search
$search = handleSearch();
$page   = max(1, (int)($_GET['page'] ?? 1));
$category = (int)($_GET['cat'] ?? 0);

// Build query
$where = ["s.is_active = 1"];
$params = [];
if ($search) { $where[] = "(s.title LIKE ? OR s.short_description LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($category) { $where[] = "s.category_id = ?"; $params[] = $category; }
$sql = "WHERE " . implode(' AND ', $where);

// Count
$total = $pdo->prepare("SELECT COUNT(*) FROM services s $sql");
$total->execute($params);
$total = (int)$total->fetchColumn();

$p = paginate($total, POSTS_PER_PAGE, $page, SITE_URL . '/services.php');

// Fetch
$stmt = $pdo->prepare("SELECT s.*, c.name as cat_name FROM services s LEFT JOIN categories c ON s.category_id = c.id $sql ORDER BY s.is_featured DESC, s.sort_order LIMIT {$p['per_page']} OFFSET {$p['offset']}");
$stmt->execute($params);
$services = $stmt->fetchAll();

// Categories
$categories = $pdo->query("SELECT c.*, COUNT(s.id) as count FROM categories c LEFT JOIN services s ON c.id = s.category_id AND s.is_active = 1 WHERE c.type = 'service' GROUP BY c.id")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <h1>Our Services</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                <li class="breadcrumb-item active">Services</li>
            </ol></nav>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <!-- Filters -->
        <div class="row justify-content-between align-items-center mb-5 g-3" data-aos="fade-up">
            <div class="col-md-auto">
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= SITE_URL ?>/services.php" class="btn btn-sm <?= !$category ? 'btn-primary' : 'btn-outline-primary' ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="?cat=<?= $cat['id'] ?>" class="btn btn-sm <?= $category == $cat['id'] ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <?= htmlspecialchars($cat['name']) ?> <small>(<?= $cat['count'] ?>)</small>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-4">
                <form method="GET" class="d-flex gap-2">
                    <?php if ($category): ?><input type="hidden" name="cat" value="<?= $category ?>"><?php endif; ?>
                    <input type="text" name="q" class="form-control" placeholder="Search services..." value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-primary px-3"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <?php if (!empty($services)): ?>
        <div class="row g-4">
            <?php foreach ($services as $i => $service): ?>
            <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                <div class="service-card h-100">
                    <?php if ($service['image']): ?>
                    <div class="mb-4" style="border-radius:12px;overflow:hidden;height:180px;">
                        <img src="<?= UPLOAD_URL . $service['image'] ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="w-100 h-100 img-cover" loading="lazy">
                    </div>
                    <?php endif; ?>
                    <?php if ($service['is_featured']): ?>
                    <span class="blog-category-badge mb-2"><i class="fas fa-star me-1"></i>Featured</span>
                    <?php endif; ?>
                    <div class="service-icon">
                        <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
                    </div>
                    <h4><?= htmlspecialchars($service['title']) ?></h4>
                    <p><?= htmlspecialchars($service['short_description']) ?></p>
                    <?php if ($service['price']): ?>
                    <div class="service-price mb-3">
                        $<?= number_format($service['price'], 0) ?> <span>/ project</span>
                    </div>
                    <?php endif; ?>
                    <a href="<?= SITE_URL ?>/service-detail.php?slug=<?= urlencode($service['slug']) ?>" class="btn btn-outline-primary btn-sm">
                        View Details <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-5"><?= renderPagination($p) ?></div>

        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-3x mb-3" style="color:var(--text-muted);"></i>
            <h4>No services found</h4>
            <p style="color:var(--text-muted);">Try adjusting your search or filter criteria.</p>
            <a href="<?= SITE_URL ?>/services.php" class="btn btn-primary mt-3">View All Services</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="section-py bg-section">
    <div class="container text-center" data-aos="zoom-in">
        <h2 class="section-title">Need a Custom Solution?</h2>
        <p class="section-subtitle mx-auto mb-4">Every business is unique. Let's discuss how we can tailor our services to your specific needs.</p>
        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary btn-hero">
            <i class="fas fa-comments"></i> Get a Free Quote
        </a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
