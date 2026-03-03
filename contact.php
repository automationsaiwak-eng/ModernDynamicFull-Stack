<?php
/**
 * ModernDynamic - Contact Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Us';
$metaDesc  = 'Get in touch with the ModernDynamic team. We\'d love to hear about your project and discuss how we can help.';

$mapsUrl = getSetting('google_maps_url', '');
$preService = sanitize($_GET['service'] ?? '');

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <h1>Contact Us</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol></nav>
        </div>
    </div>
</section>

<section class="section-py">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-4" data-aos="fade-right">
                <div class="section-label mb-3"><i class="fas fa-map-marker-alt"></i> Reach Us</div>
                <h2 class="section-title mb-4">Let's Start a Conversation</h2>
                <p style="color:var(--text-secondary);margin-bottom:36px;line-height:1.8;">Have a project in mind? Want to discuss how we can help your business grow? We'd love to hear from you. Our team typically responds within 24 hours.</p>

                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-info-body">
                        <strong>Our Office</strong>
                        <p><?= htmlspecialchars(getSetting('site_address', '123 Tech Street, Silicon Valley, CA')) ?></p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon" style="background:linear-gradient(135deg,#43e97b,#38f9d7);"><i class="fas fa-phone"></i></div>
                    <div class="contact-info-body">
                        <strong>Call Us</strong>
                        <a href="tel:<?= getSetting('site_phone', '') ?>"><?= htmlspecialchars(getSetting('site_phone', '+1 (555) 123-4567')) ?></a>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon" style="background:linear-gradient(135deg,#a855f7,#ec4899);"><i class="fas fa-envelope"></i></div>
                    <div class="contact-info-body">
                        <strong>Email Us</strong>
                        <a href="mailto:<?= getSetting('site_email', '') ?>"><?= htmlspecialchars(getSetting('site_email', 'info@moderndynamic.com')) ?></a>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon" style="background:linear-gradient(135deg,#f59e0b,#ef4444);"><i class="fas fa-clock"></i></div>
                    <div class="contact-info-body">
                        <strong>Business Hours</strong>
                        <p>Mon – Fri, 9:00 AM – 6:00 PM EST</p>
                    </div>
                </div>

                <!-- Social -->
                <div class="mt-4">
                    <h6 class="fw-bold mb-3">Follow Us</h6>
                    <div class="social-links">
                        <a href="<?= getSetting('facebook_url', '#') ?>" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?= getSetting('twitter_url', '#') ?>" class="social-link" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="<?= getSetting('instagram_url', '#') ?>" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="<?= getSetting('linkedin_url', '#') ?>" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="contact-form-card">
                    <h3 class="gradient-text mb-6" style="font-family:var(--font-display);font-weight:800;margin-bottom:28px;">Send Us a Message</h3>
                    <div id="contactMessage"></div>
                    <form id="contactForm" novalidate onsubmit="event.preventDefault();submitContactForm(this);">
                        <?= csrfField() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Your full name" required
                                    value="<?= isUserLoggedIn() ? htmlspecialchars(currentUser()['name'] ?? '') : '' ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="your@email.com" required
                                    value="<?= isUserLoggedIn() ? htmlspecialchars(currentUser()['email'] ?? '') : '' ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 000-0000"
                                    value="<?= isUserLoggedIn() ? htmlspecialchars(currentUser()['phone'] ?? '') : '' ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subject <span class="text-danger">*</span></label>
                                <select name="subject" class="form-select" required>
                                    <option value="">Select a subject</option>
                                    <?php
                                    $subjects = ['Web Development','Mobile App Development','UI/UX Design','Digital Marketing','SEO Services','E-Commerce','General Inquiry','Support'];
                                    foreach ($subjects as $s): ?>
                                    <option value="<?= $s ?>" <?= $preService === $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Your Message <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="6" placeholder="Tell us about your project, goals, and timeline..." required></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacyCheck" required>
                                    <label class="form-check-label" for="privacyCheck">
                                        I agree to the <a href="#" class="auth-link">Privacy Policy</a> and <a href="#" class="auth-link">Terms of Service</a>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" style="padding:14px 40px;font-size:1rem;">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Google Maps -->
        <?php if ($mapsUrl): ?>
        <div class="mt-5 contact-map" data-aos="fade-up">
            <iframe src="<?= htmlspecialchars($mapsUrl) ?>" width="100%" height="400" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
