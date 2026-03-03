<?php
/**
 * ModernDynamic - Blog Listing Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Blog & Insights';
$metaDesc  = 'Read the latest articles, tips, and insights from the ModernDynamic team on web development, design, and digital marketing.';

$pdo = getDB();
$search   = handleSearch();
$page     = max(1, (int)($_GET['page'] ?? 1));
$category = (int)($_GET['cat'] ?? 0);

$where  = ["b.is_published = 1"];
$params = [];
if ($search) { $where[] = "(b.title LIKE ? OR b.excerpt LIKE ? OR b.tags LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($category) { $where[] = "b.category_id = ?"; $params[] = $category; }
$sql = "WHERE " . implode(' AND ', $where);

$total = $pdo->prepare("SELECT COUNT(*) FROM blogs b $sql");
$total->execute($params);
$total = (int)$total->fetchColumn();

$p = paginate($total, POSTS_PER_PAGE, $page, SITE_URL . '/blog.php');

$stmt = $pdo->prepare("SELECT b.*, c.name as cat_name, c.slug as cat_slug FROM blogs b LEFT JOIN categories c ON b.category_id = c.id $sql ORDER BY b.is_featured DESC, b.published_at DESC LIMIT {$p['per_page']} OFFSET {$p['offset']}");
$stmt->execute($params);
$blogs = $stmt->fetchAll();

$featured = null;
if ($page === 1 && !$search && !$category) {
    $stmt2 = $pdo->query("SELECT b.*, c.name as cat_name FROM blogs b LEFT JOIN categories c ON b.category_id = c.id WHERE b.is_published = 1 AND b.is_featured = 1 ORDER BY b.published_at DESC LIMIT 1");
    $featured = $stmt2->fetch() ?: null;
}

$categories = $pdo->query("SELECT c.*, COUNT(b.id) cnt FROM categories c LEFT JOIN blogs b ON c.id = b.category_id AND b.is_published = 1 WHERE c.type = 'blog' GROUP BY c.id HAVING cnt > 0")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <h1>Blog & Insights</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                <li class="breadcrumb-item active">Blog</li>
            </ol></nav>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">

        <!-- Featured Post -->
        <?php if ($featured): ?>
        <div class="mb-5" data-aos="fade-up">
            <div class="row g-0" style="background:var(--card-bg);border-radius:var(--border-radius-lg);overflow:hidden;box-shadow:var(--card-shadow);border:1px solid var(--border-color);">
                <div class="col-lg-6" style="min-height:320px;overflow:hidden;">
                    <?php if ($featured['image']): ?>
                        <img src="<?= UPLOAD_URL . $featured['image'] ?>" alt="<?= htmlspecialchars($featured['title']) ?>" class="w-100 h-100 img-cover">
                    <?php else: ?>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background:var(--gradient-primary);">
                            <i class="fas fa-newspaper" style="font-size:4rem;color:rgba(255,255,255,0.3);"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6 d-flex align-items-center">
                    <div class="p-5">
                        <span class="blog-category-badge"><i class="fas fa-star me-1"></i>Featured</span>
                        <?php if ($featured['cat_name']): ?>
                        <span class="blog-category-badge ms-2"><?= htmlspecialchars($featured['cat_name']) ?></span>
                        <?php endif; ?>
                        <h3 class="mt-3 mb-3" style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;"><?= htmlspecialchars($featured['title']) ?></h3>
                        <p style="color:var(--text-secondary);margin-bottom:20px;"><?= htmlspecialchars(excerpt($featured['excerpt'] ?: $featured['content'], 150)) ?></p>
                        <div class="blog-meta mb-4">
                            <span><i class="far fa-calendar"></i> <?= formatDate($featured['published_at'] ?? $featured['created_at']) ?></span>
                            <span><i class="far fa-eye"></i> <?= number_format($featured['views']) ?> views</span>
                        </div>
                        <a href="<?= SITE_URL ?>/blog-detail.php?slug=<?= urlencode($featured['slug']) ?>" class="btn btn-primary">
                            Read Full Article <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Filters Row -->
        <div class="row justify-content-between align-items-center mb-5 g-3" data-aos="fade-up">
            <div class="col-md-auto">
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= SITE_URL ?>/blog.php" class="btn btn-sm <?= !$category ? 'btn-primary' : 'btn-outline-primary' ?>">All Posts</a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="?cat=<?= $cat['id'] ?>" class="btn btn-sm <?= $category == $cat['id'] ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <?= htmlspecialchars($cat['name']) ?> (<?= $cat['cnt'] ?>)
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-4">
                <form method="GET" class="d-flex gap-2">
                    <?php if ($category): ?><input type="hidden" name="cat" value="<?= $category ?>"><?php endif; ?>
                    <input type="text" name="q" class="form-control" placeholder="Search articles..." value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-primary px-3"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <?php if (!empty($blogs)): ?>
        <div class="row g-4">
            <?php foreach ($blogs as $i => $blog): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                <div class="blog-card h-100">
                    <div class="blog-card-image">
                        <?php if ($blog['image']): ?>
                            <img src="<?= UPLOAD_URL . $blog['image'] ?>" alt="<?= htmlspecialchars($blog['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background:var(--gradient-primary);">
                                <i class="fas fa-newspaper" style="font-size:2.5rem;color:rgba(255,255,255,0.4);"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="blog-card-body">
                        <?php if ($blog['cat_name']): ?><span class="blog-category-badge"><?= htmlspecialchars($blog['cat_name']) ?></span><?php endif; ?>
                        <?php if ($blog['is_featured']): ?><span class="blog-category-badge ms-1"><i class="fas fa-star me-1"></i>Featured</span><?php endif; ?>
                        <h4 class="mt-2"><?= htmlspecialchars($blog['title']) ?></h4>
                        <p><?= htmlspecialchars(excerpt($blog['excerpt'] ?: $blog['content'], 115)) ?></p>
                        <div class="blog-meta mb-3">
                            <span><i class="far fa-calendar"></i> <?= formatDate($blog['published_at'] ?? $blog['created_at']) ?></span>
                            <span><i class="far fa-eye"></i> <?= number_format($blog['views']) ?></span>
                        </div>
                        <a href="<?= SITE_URL ?>/blog-detail.php?slug=<?= urlencode($blog['slug']) ?>" class="btn btn-outline-primary btn-sm">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-5"><?= renderPagination($p) ?></div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-newspaper fa-3x mb-3" style="color:var(--text-muted);"></i>
            <h4>No articles found</h4>
            <p style="color:var(--text-muted);">Check back soon for new content.</p>
            <a href="<?= SITE_URL ?>/blog.php" class="btn btn-primary mt-3">View All Articles</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
