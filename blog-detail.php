<?php
/**
 * ModernDynamic - Blog Detail Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) redirect(SITE_URL . '/blog.php');

$pdo = getDB();
$stmt = $pdo->prepare("SELECT b.*, c.name as cat_name FROM blogs b LEFT JOIN categories c ON b.category_id = c.id WHERE b.slug = ? AND b.is_published = 1");
$stmt->execute([$slug]);
$blog = $stmt->fetch();
if (!$blog) redirect(SITE_URL . '/blog.php');

// Increment views
$pdo->prepare("UPDATE blogs SET views = views + 1 WHERE id = ?")->execute([$blog['id']]);

$pageTitle = $blog['meta_title'] ?: $blog['title'];
$metaDesc  = $blog['meta_description'] ?: excerpt($blog['excerpt'] ?: $blog['content'], 160);

// Related
$related = $pdo->prepare("SELECT b.*, c.name as cat_name FROM blogs b LEFT JOIN categories c ON b.category_id = c.id WHERE b.is_published = 1 AND b.id != ? AND b.category_id = ? ORDER BY b.published_at DESC LIMIT 3");
$related->execute([$blog['id'], $blog['category_id']]);
$related = $related->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <h1 style="font-size:clamp(1.5rem,3vw,2.5rem);"><?= htmlspecialchars($blog['title']) ?></h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/blog.php">Blog</a></li>
                <li class="breadcrumb-item active" style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($blog['title']) ?></li>
            </ol></nav>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8" data-aos="fade-right">
                <!-- Meta -->
                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <?php if ($blog['cat_name']): ?><span class="blog-category-badge"><?= htmlspecialchars($blog['cat_name']) ?></span><?php endif; ?>
                    <?php if ($blog['is_featured']): ?><span class="blog-category-badge"><i class="fas fa-star me-1"></i>Featured</span><?php endif; ?>
                    <span style="color:var(--text-muted);font-size:0.85rem;"><i class="far fa-calendar me-1"></i><?= formatDate($blog['published_at'] ?? $blog['created_at']) ?></span>
                    <span style="color:var(--text-muted);font-size:0.85rem;"><i class="far fa-eye me-1"></i><?= number_format($blog['views']) ?> views</span>
                </div>

                <?php if ($blog['image']): ?>
                <div class="mb-4" style="border-radius:var(--border-radius-lg);overflow:hidden;max-height:420px;">
                    <img src="<?= UPLOAD_URL . $blog['image'] ?>" alt="<?= htmlspecialchars($blog['title']) ?>" class="w-100 img-cover">
                </div>
                <?php endif; ?>

                <!-- Content -->
                <article class="blog-content" style="color:var(--text-secondary);line-height:2;font-size:1.05rem;">
                    <?= $blog['content'] ?>
                </article>

                <!-- Tags -->
                <?php if ($blog['tags']): ?>
                <div class="mt-5 pt-4 border-top" style="border-color:var(--border-color)!important;">
                    <strong>Tags:</strong>
                    <?php foreach (explode(',', $blog['tags']) as $tag): ?>
                    <a href="<?= SITE_URL ?>/blog.php?q=<?= urlencode(trim($tag)) ?>" class="blog-category-badge ms-1 text-decoration-none"><?= htmlspecialchars(trim($tag)) ?></a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Share -->
                <div class="mt-4 p-4" style="background:var(--bg-secondary);border-radius:var(--border-radius);border:1px solid var(--border-color);">
                    <strong>Share this article:</strong>
                    <div class="social-links mt-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL . '/blog-detail.php?slug=' . $blog['slug']) ?>" target="_blank" class="social-link" title="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?text=<?= urlencode($blog['title']) ?>&url=<?= urlencode(SITE_URL . '/blog-detail.php?slug=' . $blog['slug']) ?>" target="_blank" class="social-link" title="Share on Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode(SITE_URL . '/blog-detail.php?slug=' . $blog['slug']) ?>&title=<?= urlencode($blog['title']) ?>" target="_blank" class="social-link" title="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4" data-aos="fade-left">
                <!-- Recent Posts -->
                <div class="glass-card mb-4">
                    <h5 class="gradient-text mb-4" style="font-family:var(--font-display);font-weight:700;">Recent Posts</h5>
                    <?php
                    $recent = $pdo->query("SELECT id, title, slug, published_at, views FROM blogs WHERE is_published = 1 ORDER BY published_at DESC LIMIT 5")->fetchAll();
                    foreach ($recent as $r): ?>
                    <a href="<?= SITE_URL ?>/blog-detail.php?slug=<?= urlencode($r['slug']) ?>" class="d-flex align-items-center gap-3 mb-3 text-decoration-none" style="padding-bottom:12px;border-bottom:1px solid var(--border-color);">
                        <div style="width:44px;height:44px;background:linear-gradient(135deg,rgba(108,99,255,0.2),rgba(168,85,247,0.2));border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-newspaper" style="color:var(--primary);font-size:0.9rem;"></i>
                        </div>
                        <div>
                            <p style="margin:0;font-size:0.85rem;font-weight:600;color:var(--text-primary);line-height:1.4;"><?= htmlspecialchars(substr($r['title'], 0, 55)) ?>...</p>
                            <small style="color:var(--text-muted);"><?= formatDate($r['published_at'] ?? date('Y-m-d')) ?></small>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- CTA -->
                <div style="background:var(--gradient-primary);border-radius:var(--border-radius);padding:28px;text-align:center;">
                    <i class="fas fa-rocket" style="font-size:2.5rem;color:rgba(255,255,255,0.8);margin-bottom:16px;display:block;"></i>
                    <h5 style="color:#fff;font-family:var(--font-display);font-weight:700;">Start Your Project</h5>
                    <p style="color:rgba(255,255,255,0.8);font-size:0.9rem;margin-bottom:20px;">Ready to transform your digital presence? Let's talk.</p>
                    <a href="<?= SITE_URL ?>/contact.php" class="btn btn-light" style="background:#fff;color:var(--primary);font-weight:700;border-radius:100px;padding:10px 24px;">Get Started</a>
                </div>
            </div>
        </div>

        <!-- Related Posts -->
        <?php if (!empty($related)): ?>
        <div class="mt-6 pt-5 border-top" style="border-color:var(--border-color)!important;">
            <h3 class="gradient-text mb-4" style="font-family:var(--font-display);font-weight:800;">Related Articles</h3>
            <div class="row g-4">
                <?php foreach ($related as $i => $r): ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                    <div class="blog-card h-100">
                        <div class="blog-card-image">
                            <?php if ($r['image']): ?>
                                <img src="<?= UPLOAD_URL . $r['image'] ?>" alt="<?= htmlspecialchars($r['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background:var(--gradient-primary);">
                                    <i class="fas fa-newspaper" style="font-size:2rem;color:rgba(255,255,255,0.4);"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="blog-card-body">
                            <?php if ($r['cat_name']): ?><span class="blog-category-badge"><?= htmlspecialchars($r['cat_name']) ?></span><?php endif; ?>
                            <h5 class="mt-2"><?= htmlspecialchars($r['title']) ?></h5>
                            <a href="<?= SITE_URL ?>/blog-detail.php?slug=<?= urlencode($r['slug']) ?>" class="btn btn-outline-primary btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
