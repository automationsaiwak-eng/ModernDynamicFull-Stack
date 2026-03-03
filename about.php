<?php
/**
 * ModernDynamic - About Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'About Us';
$metaDesc  = 'Learn about ModernDynamic - our team, mission, vision, and the values that drive us to deliver exceptional digital solutions.';

include __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <h1>About Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                    <li class="breadcrumb-item active">About</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- INTRO SECTION -->
<section class="section-py">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-label"><i class="fas fa-star"></i> Who We Are</div>
                <h2 class="section-title"><?= htmlspecialchars(getSetting('about_heading', 'Building the Future of Digital Business')) ?></h2>
                <p style="color:var(--text-secondary);line-height:1.9;margin-bottom:20px;"><?= htmlspecialchars(getSetting('about_text', '')) ?></p>
                <p style="color:var(--text-secondary);line-height:1.9;margin-bottom:32px;">Founded with a passion for innovation, we've helped hundreds of businesses transform their digital presence and achieve measurable growth. Our team of certified professionals is dedicated to delivering results that exceed expectations.</p>
                <div class="row g-3 mb-4">
                    <?php $stats = [['500+','Projects Completed','fas fa-check'],['98%','Client Satisfaction','fas fa-heart'],['10+','Years Experience','fas fa-calendar'],['50+','Team Members','fas fa-users']]; foreach($stats as $s): ?>
                    <div class="col-6">
                        <div class="glass-card text-center py-3 px-2">
                            <i class="<?= $s[2] ?> gradient-text mb-2" style="font-size:1.5rem;"></i>
                            <div style="font-family:var(--font-display);font-size:1.8rem;font-weight:800;" class="gradient-text"><?= $s[0] ?></div>
                            <small style="color:var(--text-muted);"><?= $s[1] ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary">
                    <i class="fas fa-comments me-2"></i>Get In Touch
                </a>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div style="background:var(--gradient-primary);border-radius:var(--border-radius-lg);padding:3px;">
                    <div style="background:var(--bg-secondary);border-radius:calc(var(--border-radius-lg) - 3px);padding:36px;">
                        <h4 class="gradient-text mb-4" style="font-family:var(--font-display);font-weight:800;">Why Choose Us?</h4>
                        <?php
                        $features = [
                            ['fas fa-shield-alt','#6c63ff','Enterprise-Grade Security','Your data and applications protected with industry-leading security practices.'],
                            ['fas fa-rocket','#a855f7','Blazing Fast Performance','Optimized code and infrastructure for lightning-fast load times.'],
                            ['fas fa-headset','#ec4899','24/7 Expert Support','Round-the-clock support from our dedicated team of experts.'],
                            ['fas fa-sync-alt','#43e97b','Agile Development','Flexible, iterative approach that adapts to your evolving business needs.'],
                            ['fas fa-chart-bar','#f59e0b','Data-Driven Results','Analytics-backed strategies that deliver measurable business outcomes.'],
                        ];
                        foreach ($features as $f): ?>
                        <div class="feature-item">
                            <div class="feature-icon" style="border-color:<?= $f[1] ?>20;color:<?= $f[1] ?>;background:<?= $f[1] ?>15;">
                                <i class="<?= $f[0] ?>"></i>
                            </div>
                            <div class="feature-body">
                                <h5><?= $f[2] ?></h5>
                                <p><?= $f[3] ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section class="section-py bg-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <div class="section-label"><i class="fas fa-bullseye"></i> Our Direction</div>
            <h2 class="section-title">Mission & Vision</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="glass-card h-100 text-center">
                    <div style="width:80px;height:80px;background:var(--gradient-primary);border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;box-shadow:0 8px 32px rgba(108,99,255,0.4);">
                        <i class="fas fa-bullseye" style="font-size:2rem;color:#fff;"></i>
                    </div>
                    <h3 class="gradient-text" style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;">Our Mission</h3>
                    <p style="color:var(--text-secondary);line-height:1.9;margin-top:16px;">To empower businesses of all sizes with cutting-edge digital solutions that drive growth, improve user experiences, and create lasting competitive advantages in an ever-evolving digital landscape.</p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="glass-card h-100 text-center">
                    <div style="width:80px;height:80px;background:linear-gradient(135deg,#a855f7,#ec4899);border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;box-shadow:0 8px 32px rgba(168,85,247,0.4);">
                        <i class="fas fa-eye" style="font-size:2rem;color:#fff;"></i>
                    </div>
                    <h3 class="gradient-text" style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;">Our Vision</h3>
                    <p style="color:var(--text-secondary);line-height:1.9;margin-top:16px;">To be the most trusted and innovative digital solutions partner globally, known for transforming businesses through technology, creativity, and an unwavering commitment to excellence and client success.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS SECTION -->
<section class="section-py">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-label"><i class="fas fa-code"></i> Our Expertise</div>
                <h2 class="section-title">Skills & Technologies</h2>
                <p style="color:var(--text-secondary);margin-bottom:36px;line-height:1.8;">We stay at the forefront of technology, constantly learning and adapting to deliver the most effective solutions.</p>
                <?php
                $skills = [
                    ['Web Development', 95],['UI/UX Design', 90],['Mobile Apps', 85],
                    ['Digital Marketing', 88],['Cloud & DevOps', 80],['SEO & Analytics', 92],
                ];
                foreach ($skills as $skill): ?>
                <div class="skill-item">
                    <div class="skill-header">
                        <span><?= $skill[0] ?></span>
                        <span class="skill-percent"><?= $skill[1] ?>%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-fill" data-width="<?= $skill[1] ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="section-label"><i class="fas fa-tools"></i> Tech Stack</div>
                <h3 class="mb-4" style="font-family:var(--font-display);font-weight:700;">Tools We Master</h3>
                <div class="row g-3">
                    <?php
                    $techs = [
                        ['HTML5','fab fa-html5','#e34f26'],['CSS3','fab fa-css3-alt','#1572b6'],
                        ['JavaScript','fab fa-js','#f7df1e'],['PHP','fab fa-php','#777bb4'],
                        ['Laravel','fab fa-laravel','#ff2d20'],['React','fab fa-react','#61dafb'],
                        ['Node.js','fab fa-node-js','#339933'],['MySQL','fas fa-database','#4479a1'],
                        ['WordPress','fab fa-wordpress','#21759b'],['Git','fab fa-git-alt','#f05032'],
                        ['Docker','fab fa-docker','#2496ed'],['AWS','fab fa-aws','#ff9900'],
                    ];
                    foreach ($techs as $tech): ?>
                    <div class="col-4 col-md-3">
                        <div class="glass-card p-3 text-center" style="cursor:default;">
                            <i class="<?= $tech[1] ?>" style="font-size:1.8rem;color:<?= $tech[2] ?>;display:block;margin-bottom:6px;"></i>
                            <small style="font-weight:600;font-size:0.75rem;"><?= $tech[0] ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TEAM SECTION -->
<section class="section-py bg-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <div class="section-label"><i class="fas fa-users"></i> Meet the Team</div>
            <h2 class="section-title">Our Expert Team</h2>
            <p class="section-subtitle mx-auto">Behind every great project is a great team. Meet the passionate professionals who make it happen.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $team = [
                ['Alex Johnson','CEO & Founder','Visionary leader with 15+ years in tech entrepreneurship.','fas fa-user'],
                ['Sarah Chen','Lead Designer','Award-winning UI/UX designer passionate about user-centered design.','fas fa-paint-brush'],
                ['Michael Davis','Head of Development','Full-stack architect building scalable enterprise solutions.','fas fa-code'],
                ['Emily Rodriguez','Marketing Director','Data-driven marketer driving growth and brand awareness.','fas fa-chart-line'],
            ];
            foreach ($team as $i => $member): ?>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="service-card text-center h-100">
                    <div style="width:90px;height:90px;background:var(--gradient-primary);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 32px rgba(108,99,255,0.3);">
                        <i class="<?= $member[3] ?>" style="font-size:2rem;color:#fff;"></i>
                    </div>
                    <h5 style="font-family:var(--font-display);font-weight:700;"><?= $member[0] ?></h5>
                    <span class="blog-category-badge d-inline-block mb-3"><?= $member[1] ?></span>
                    <p style="font-size:0.875rem;"><?= $member[2] ?></p>
                    <div class="social-links justify-content-center">
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-py">
    <div class="container text-center" data-aos="zoom-in">
        <div class="section-label mx-auto mb-4"><i class="fas fa-handshake"></i> Let's Work Together</div>
        <h2 class="section-title">Ready to Start Your Project?</h2>
        <p class="section-subtitle mx-auto mb-5">Join hundreds of satisfied clients who trusted us to transform their digital presence.</p>
        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary btn-hero">
            <i class="fas fa-rocket"></i> Get Started Today
        </a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
