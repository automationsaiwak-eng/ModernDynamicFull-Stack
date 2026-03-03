<?php
/**
 * ModernDynamic - Homepage
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Premium Digital Solutions for Modern Businesses';
$metaDesc  = getSetting('meta_description', '');

// Fetch featured services
$pdo = getDB();
$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 AND is_featured = 1 ORDER BY sort_order LIMIT 6")->fetchAll();

// Fetch featured blogs
$blogs = $pdo->query("SELECT b.*, c.name as category_name FROM blogs b LEFT JOIN categories c ON b.category_id = c.id WHERE b.is_published = 1 ORDER BY b.is_featured DESC, b.published_at DESC LIMIT 3")->fetchAll();

// Fetch testimonials
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order LIMIT 6")->fetchAll();

// Settings
$heroTitle    = getSetting('hero_title', 'Transform Your Business');
$heroSubtitle = getSetting('hero_subtitle', '');

include __DIR__ . '/includes/header.php';
?>

<!-- PAGE LOADER -->
<div class="page-loader" id="pageLoader">
    <div class="loader-inner"></div>
</div>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Hero Content -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hero-content">
                    <div class="hero-badge">
                        <span class="hero-badge-dot"></span>
                        Available for New Projects
                    </div>
                    <h1 class="hero-title">
                        <?= nl2br(htmlspecialchars($heroTitle)) ?>
                    </h1>
                    <p class="hero-subtitle"><?= htmlspecialchars($heroSubtitle) ?></p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= SITE_URL ?>/services.php" class="btn btn-primary btn-hero">
                            <i class="fas fa-rocket"></i> Explore Services
                        </a>
                        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline-light btn-hero">
                            <i class="fas fa-comments"></i> Let's Talk
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="hero-stats">
                        <div class="hero-stat-item">
                            <span class="stat-number" data-counter="500" data-suffix="+">0+</span>
                            <span class="stat-label">Projects Done</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="stat-number" data-counter="98" data-suffix="%">0%</span>
                            <span class="stat-label">Client Satisfaction</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="stat-number" data-counter="10" data-suffix="+ yrs">0 yrs</span>
                            <span class="stat-label">Experience</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <div class="hero-visual">
                    <div class="hero-card">
                        <div class="row g-3">
                            <div class="col-6">
                                <div style="background:rgba(108,99,255,0.15);border-radius:12px;padding:20px;text-align:center;">
                                    <i class="fas fa-code text-primary-color" style="font-size:2rem;"></i>
                                    <p style="color:#fff;margin:8px 0 0;font-size:0.85rem;font-weight:600;">Web Dev</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(168,85,247,0.15);border-radius:12px;padding:20px;text-align:center;">
                                    <i class="fas fa-mobile-alt" style="font-size:2rem;color:#a855f7;"></i>
                                    <p style="color:#fff;margin:8px 0 0;font-size:0.85rem;font-weight:600;">Mobile Apps</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(236,72,153,0.15);border-radius:12px;padding:20px;text-align:center;">
                                    <i class="fas fa-palette" style="font-size:2rem;color:#ec4899;"></i>
                                    <p style="color:#fff;margin:8px 0 0;font-size:0.85rem;font-weight:600;">UI/UX Design</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:rgba(67,233,123,0.15);border-radius:12px;padding:20px;text-align:center;">
                                    <i class="fas fa-chart-line" style="font-size:2rem;color:#43e97b;"></i>
                                    <p style="color:#fff;margin:8px 0 0;font-size:0.85rem;font-weight:600;">Marketing</p>
                                </div>
                            </div>
                        </div>

                        <!-- Live Chart Bars -->
                        <div class="mt-3 p-3" style="background:rgba(255,255,255,0.05);border-radius:12px;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small style="color:rgba(255,255,255,0.7);font-weight:600;">Project Success Rate</small>
                                <small style="color:#43e97b;font-weight:700;">98%</small>
                            </div>
                            <div style="display:flex;align-items:flex-end;gap:6px;height:60px;">
                                <?php $heights = [40,55,35,70,45,80,60,75,50,90,65,85]; foreach($heights as $h): ?>
                                <div style="flex:1;background:linear-gradient(to top,#6c63ff,#a855f7);border-radius:4px 4px 0 0;height:<?=$h?>%;opacity:0.8;animation:float1 <?=rand(3,5)?>s ease-in-out infinite;"></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Cards -->
                    <div class="hero-float-card card-1">
                        <div class="hfc-icon" style="background:rgba(67,233,123,0.2);color:#43e97b;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="hfc-text">
                            <strong>Project Delivered</strong>
                            <span>On time, every time</span>
                        </div>
                    </div>

                    <div class="hero-float-card card-2">
                        <div class="hfc-icon" style="background:rgba(236,72,153,0.2);color:#ec4899;">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="hfc-text">
                            <strong>5-Star Rating</strong>
                            <span>Trusted by 500+ clients</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="text-center" style="position:absolute;bottom:30px;left:50%;transform:translateX(-50%);z-index:5;">
        <a href="#services" style="color:rgba(255,255,255,0.5);animation:float1 2s ease-in-out infinite;display:block;">
            <i class="fas fa-chevron-down fa-lg"></i>
        </a>
    </div>
</section>

<!-- ===== SERVICES SECTION ===== -->
<section class="section-py" id="services">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <div class="section-label"><i class="fas fa-cog"></i> What We Offer</div>
            <h2 class="section-title">Our Premium Services</h2>
            <p class="section-subtitle mx-auto">From concept to launch, we provide end-to-end digital solutions that drive real, measurable results for your business.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($services as $i => $service): ?>
            <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
                    </div>
                    <h4><?= htmlspecialchars($service['title']) ?></h4>
                    <p><?= htmlspecialchars($service['short_description']) ?></p>
                    <?php if ($service['price']): ?>
                    <div class="service-price mb-3">
                        $<?= number_format($service['price'], 0) ?> <span>starting</span>
                    </div>
                    <?php endif; ?>
                    <a href="<?= SITE_URL ?>/service-detail.php?slug=<?= urlencode($service['slug']) ?>" class="btn btn-outline-primary btn-sm">
                        Learn More <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/services.php" class="btn btn-primary">
                <i class="fas fa-th-large me-2"></i>View All Services
            </a>
        </div>
    </div>
</section>

<!-- ===== ABOUT PREVIEW ===== -->
<section class="section-py bg-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-visual">
                    <div style="background:var(--gradient-primary);border-radius:var(--border-radius-lg);padding:4px;">
                        <div style="background:var(--bg-secondary);border-radius:calc(var(--border-radius-lg) - 4px);padding:40px;text-align:center;">
                            <!-- Visual Representation -->
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                                <?php
                                $gridItems = [
                                    ['fas fa-award','Certified Team','#6c63ff'],
                                    ['fas fa-shield-alt','100% Secure','#43e97b'],
                                    ['fas fa-headset','24/7 Support','#a855f7'],
                                    ['fas fa-clock','On-Time Delivery','#ec4899'],
                                ];
                                foreach($gridItems as $item): ?>
                                <div style="background:var(--card-bg);border-radius:12px;padding:20px;border:1px solid var(--border-color);">
                                    <i class="<?= $item[0] ?>" style="font-size:1.5rem;color:<?= $item[2] ?>;display:block;margin-bottom:8px;"></i>
                                    <strong style="font-size:0.85rem;"><?= $item[1] ?></strong>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Animated Progress Ring -->
                            <div style="position:relative;width:140px;height:140px;margin:0 auto;">
                                <svg viewBox="0 0 140 140" style="transform:rotate(-90deg);">
                                    <circle cx="70" cy="70" r="60" fill="none" stroke="var(--border-color)" stroke-width="10"/>
                                    <circle cx="70" cy="70" r="60" fill="none" stroke="url(#grad)" stroke-width="10"
                                        stroke-dasharray="377" stroke-dashoffset="38" stroke-linecap="round"/>
                                    <defs>
                                        <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="0%">
                                            <stop offset="0%" style="stop-color:#6c63ff"/>
                                            <stop offset="100%" style="stop-color:#ec4899"/>
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;">
                                    <strong style="font-family:var(--font-display);font-size:2rem;background:var(--gradient-primary);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">98%</strong>
                                    <span style="display:block;font-size:0.7rem;color:var(--text-muted);">Success</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="section-label"><i class="fas fa-info-circle"></i> Our Story</div>
                <h2 class="section-title"><?= htmlspecialchars(getSetting('about_heading', 'Building the Future')) ?></h2>
                <p style="color:var(--text-secondary);margin-bottom:32px;line-height:1.8;"><?= htmlspecialchars(getSetting('about_text', '')) ?></p>

                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-rocket"></i></div>
                    <div class="feature-body">
                        <h5>Cutting-Edge Technology</h5>
                        <p>We use the latest technologies and best practices to build scalable, future-proof solutions.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <div class="feature-body">
                        <h5>Expert Team</h5>
                        <p>Our certified professionals bring years of expertise and passion to every project.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-headset"></i></div>
                    <div class="feature-body">
                        <h5>Dedicated Support</h5>
                        <p>We provide ongoing support and maintenance to ensure your digital presence always performs at its best.</p>
                    </div>
                </div>

                <a href="<?= SITE_URL ?>/about.php" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-right me-2"></i>More About Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="section-py">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <div class="section-label"><i class="fas fa-heart"></i> Client Love</div>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle mx-auto">Don't just take our word for it. Here's what our satisfied clients have to say about working with us.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($testimonials as $i => $t): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="testimonial-card h-100">
                    <div class="testimonial-stars">
                        <?= starRating($t['rating']) ?>
                    </div>
                    <p class="testimonial-text">"<?= htmlspecialchars($t['message']) ?>"</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">
                            <?php if ($t['avatar']): ?>
                                <img src="<?= UPLOAD_URL . $t['avatar'] ?>" alt="<?= htmlspecialchars($t['name']) ?>">
                            <?php else: ?>
                                <?= strtoupper(substr($t['name'], 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                        <div class="testimonial-info">
                            <strong><?= htmlspecialchars($t['name']) ?></strong>
                            <span><?= htmlspecialchars($t['position'] . ($t['company'] ? ', ' . $t['company'] : '')) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== BLOG SECTION ===== -->
<?php if (!empty($blogs)): ?>
<section class="section-py bg-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <div class="section-label"><i class="fas fa-newspaper"></i> Latest Insights</div>
            <h2 class="section-title">From Our Blog</h2>
            <p class="section-subtitle mx-auto">Stay up-to-date with the latest trends, tips, and insights from our industry experts.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($blogs as $i => $blog): ?>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="blog-card h-100">
                    <div class="blog-card-image">
                        <?php if ($blog['image']): ?>
                            <img src="<?= UPLOAD_URL . $blog['image'] ?>" alt="<?= htmlspecialchars($blog['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div style="height:220px;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-newspaper" style="font-size:3rem;color:rgba(255,255,255,0.5);"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="blog-card-body">
                        <?php if ($blog['category_name']): ?>
                        <span class="blog-category-badge"><?= htmlspecialchars($blog['category_name']) ?></span>
                        <?php endif; ?>
                        <h4><?= htmlspecialchars($blog['title']) ?></h4>
                        <p><?= htmlspecialchars(excerpt($blog['excerpt'] ?: $blog['content'], 120)) ?></p>
                        <div class="blog-meta mb-3">
                            <span><i class="far fa-calendar"></i> <?= formatDate($blog['published_at'] ?? $blog['created_at']) ?></span>
                            <span><i class="far fa-eye"></i> <?= number_format($blog['views']) ?> views</span>
                        </div>
                        <a href="<?= SITE_URL ?>/blog-detail.php?slug=<?= urlencode($blog['slug']) ?>" class="btn btn-outline-primary btn-sm">
                            Read More <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/blog.php" class="btn btn-primary">
                <i class="fas fa-newspaper me-2"></i>View All Posts
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== CTA SECTION ===== -->
<section class="section-py">
    <div class="container" data-aos="zoom-in">
        <div style="background:var(--gradient-primary);border-radius:var(--border-radius-lg);padding:70px 50px;text-align:center;position:relative;overflow:hidden;">
            <div style="position:absolute;top:-40%;right:-10%;width:400px;height:400px;background:rgba(255,255,255,0.05);border-radius:50%;"></div>
            <div style="position:absolute;bottom:-30%;left:-5%;width:300px;height:300px;background:rgba(255,255,255,0.05);border-radius:50%;"></div>
            <div style="position:relative;z-index:1;">
                <h2 style="color:#fff;font-family:var(--font-display);font-size:clamp(1.8rem,4vw,3rem);font-weight:900;margin-bottom:16px;">
                    Ready to Transform Your Business?
                </h2>
                <p style="color:rgba(255,255,255,0.8);font-size:1.1rem;max-width:550px;margin:0 auto 36px;">
                    Let's build something amazing together. Get a free consultation and project quote today.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="<?= SITE_URL ?>/contact.php" class="btn btn-light" style="background:#fff;color:var(--primary);font-weight:700;padding:14px 36px;border-radius:100px;font-size:1rem;">
                        <i class="fas fa-rocket me-2"></i>Start Your Project
                    </a>
                    <a href="<?= SITE_URL ?>/services.php" class="btn btn-outline-light" style="padding:14px 36px;border-radius:100px;font-size:1rem;border-width:2px;">
                        <i class="fas fa-eye me-2"></i>View Our Work
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
