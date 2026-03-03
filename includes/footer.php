<?php
/**
 * ModernDynamic - Global Footer
 * Included on all public-facing pages
 */
$siteName  = getSetting('site_name', SITE_NAME);
$siteEmail = getSetting('site_email', SITE_EMAIL);
$sitePhone = getSetting('site_phone', '');
$siteAddr  = getSetting('site_address', '');
$fbUrl     = getSetting('facebook_url', '#');
$twUrl     = getSetting('twitter_url', '#');
$igUrl     = getSetting('instagram_url', '#');
$liUrl     = getSetting('linkedin_url', '#');
?>
</main>
<!-- PAGE CONTENT END -->

<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <!-- Brand Column -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <a href="<?= SITE_URL ?>" class="footer-logo">
                            <span class="brand-icon"><i class="fas fa-bolt"></i></span>
                            <span class="brand-text"><?= htmlspecialchars($siteName) ?></span>
                        </a>
                        <p class="footer-tagline"><?= getSetting('site_tagline', '') ?></p>
                        <p class="footer-desc">We craft premium digital experiences that drive growth and inspire audiences worldwide.</p>
                        <div class="social-links">
                            <a href="<?= $fbUrl ?>" class="social-link" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?= $twUrl ?>" class="social-link" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="<?= $igUrl ?>" class="social-link" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="<?= $liUrl ?>" class="social-link" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-heading">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="<?= SITE_URL ?>"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="<?= SITE_URL ?>/about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> Services</a></li>
                        <li><a href="<?= SITE_URL ?>/blog.php"><i class="fas fa-chevron-right"></i> Blog</a></li>
                        <li><a href="<?= SITE_URL ?>/contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-heading">Our Services</h5>
                    <ul class="footer-links">
                        <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> Web Development</a></li>
                        <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> Mobile Apps</a></li>
                        <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> UI/UX Design</a></li>
                        <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> Digital Marketing</a></li>
                        <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> SEO Optimization</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-heading">Contact Info</h5>
                    <ul class="footer-contact">
                        <?php if ($siteAddr): ?>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= htmlspecialchars($siteAddr) ?></span>
                        </li>
                        <?php endif; ?>
                        <?php if ($sitePhone): ?>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?= htmlspecialchars($sitePhone) ?>"><?= htmlspecialchars($sitePhone) ?></a>
                        </li>
                        <?php endif; ?>
                        <?php if ($siteEmail): ?>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?= htmlspecialchars($siteEmail) ?>"><?= htmlspecialchars($siteEmail) ?></a>
                        </li>
                        <?php endif; ?>
                    </ul>

                    <!-- Newsletter -->
                    <div class="footer-newsletter mt-3">
                        <h6 class="fw-semibold mb-2">Newsletter</h6>
                        <form class="newsletter-form" id="newsletterForm">
                            <div class="input-group">
                                <input type="email" class="form-control" placeholder="Your email..." required>
                                <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; <?= date('Y') ?> <strong><?= htmlspecialchars($siteName) ?></strong>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#">Privacy Policy</a> &nbsp;|&nbsp;
                    <a href="#">Terms of Service</a> &nbsp;|&nbsp;
                    <a href="#">Sitemap</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- BACK TO TOP -->
<button class="back-to-top" id="backToTop" title="Back to Top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<!-- Main JS -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>

</body>
</html>
