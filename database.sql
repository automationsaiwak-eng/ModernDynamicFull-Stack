-- ============================================
-- ModernDynamic Full-Stack Website Database
-- Version: 1.0
-- Created: 2026-03-03
-- ============================================

CREATE DATABASE IF NOT EXISTS `moderndynamic_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `moderndynamic_db`;

-- ============================================
-- TABLE: categories
-- ============================================
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(120) NOT NULL UNIQUE,
    `type` ENUM('service', 'blog') NOT NULL DEFAULT 'service',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_type` (`type`),
    INDEX `idx_slug` (`slug`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: admins
-- ============================================
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `last_login` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: users
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `bio` TEXT DEFAULT NULL,
    `role` ENUM('user', 'moderator') NOT NULL DEFAULT 'user',
    `is_active` TINYINT(1) DEFAULT 1,
    `reset_token` VARCHAR(100) DEFAULT NULL,
    `reset_expires` TIMESTAMP NULL DEFAULT NULL,
    `last_login` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: services
-- ============================================
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL UNIQUE,
    `short_description` VARCHAR(300) DEFAULT NULL,
    `description` LONGTEXT DEFAULT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `icon` VARCHAR(100) DEFAULT 'fas fa-cog',
    `price` DECIMAL(10,2) DEFAULT NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `sort_order` INT DEFAULT 0,
    `meta_title` VARCHAR(200) DEFAULT NULL,
    `meta_description` VARCHAR(300) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_featured` (`is_featured`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: blogs
-- ============================================
CREATE TABLE IF NOT EXISTS `blogs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED DEFAULT NULL,
    `admin_id` INT UNSIGNED DEFAULT NULL,
    `title` VARCHAR(250) NOT NULL,
    `slug` VARCHAR(270) NOT NULL UNIQUE,
    `excerpt` VARCHAR(400) DEFAULT NULL,
    `content` LONGTEXT NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `tags` VARCHAR(500) DEFAULT NULL,
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_published` TINYINT(1) DEFAULT 0,
    `views` INT UNSIGNED DEFAULT 0,
    `meta_title` VARCHAR(250) DEFAULT NULL,
    `meta_description` VARCHAR(400) DEFAULT NULL,
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`) ON DELETE SET NULL,
    INDEX `idx_slug` (`slug`),
    INDEX `idx_published` (`is_published`),
    INDEX `idx_featured` (`is_featured`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: contact_messages
-- ============================================
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `subject` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `is_replied` TINYINT(1) DEFAULT 0,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_is_read` (`is_read`),
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: testimonials
-- ============================================
CREATE TABLE IF NOT EXISTS `testimonials` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `position` VARCHAR(150) DEFAULT NULL,
    `company` VARCHAR(150) DEFAULT NULL,
    `avatar` VARCHAR(255) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `rating` TINYINT(1) DEFAULT 5,
    `is_active` TINYINT(1) DEFAULT 1,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: site_settings
-- ============================================
CREATE TABLE IF NOT EXISTS `site_settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA
-- ============================================

-- Admin account (password: Admin@123)
INSERT INTO `admins` (`name`, `email`, `password`, `is_active`) VALUES
('Super Admin', 'admin@moderndynamic.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Categories
INSERT INTO `categories` (`name`, `slug`, `type`) VALUES
('Web Development', 'web-development', 'service'),
('Mobile Apps', 'mobile-apps', 'service'),
('UI/UX Design', 'ui-ux-design', 'service'),
('Digital Marketing', 'digital-marketing', 'service'),
('Technology', 'technology', 'blog'),
('Business', 'business', 'blog'),
('Design', 'design', 'blog');

-- Services
INSERT INTO `services` (`category_id`, `title`, `slug`, `short_description`, `description`, `icon`, `price`, `is_featured`, `is_active`, `sort_order`) VALUES
(1, 'Custom Web Development', 'custom-web-development', 'We build fast, secure, and scalable web applications tailored to your business needs.', '<p>Our custom web development service delivers cutting-edge websites and web applications built with the latest technologies. From simple landing pages to complex enterprise solutions, we have you covered.</p><ul><li>Responsive Design</li><li>SEO Optimized</li><li>Fast Performance</li><li>Secure & Scalable</li></ul>', 'fas fa-code', 999.00, 1, 1, 1),
(2, 'Mobile App Development', 'mobile-app-development', 'Native and cross-platform mobile apps for iOS and Android that users love.', '<p>We create stunning mobile applications that work seamlessly across all devices. Our team of expert developers ensures your app delivers the best user experience.</p><ul><li>iOS & Android</li><li>Cross-Platform</li><li>Offline Support</li><li>Push Notifications</li></ul>', 'fas fa-mobile-alt', 1499.00, 1, 1, 2),
(3, 'UI/UX Design', 'ui-ux-design-service', 'Beautiful, user-centered designs that convert visitors into customers.', '<p>Our design team creates intuitive and visually stunning interfaces that delight users and drive conversions. We combine aesthetics with functionality for the perfect user experience.</p><ul><li>User Research</li><li>Wireframing</li><li>Prototyping</li><li>Design Systems</li></ul>', 'fas fa-palette', 699.00, 1, 1, 3),
(4, 'Digital Marketing', 'digital-marketing-service', 'Data-driven marketing strategies that grow your online presence and revenue.', '<p>Our digital marketing experts will help you reach your target audience and grow your business online. From SEO to social media, we cover all aspects of digital marketing.</p><ul><li>SEO & SEM</li><li>Social Media</li><li>Content Marketing</li><li>Email Campaigns</li></ul>', 'fas fa-chart-line', 799.00, 0, 1, 4),
(1, 'E-Commerce Solutions', 'e-commerce-solutions', 'Powerful online stores that drive sales and provide excellent shopping experiences.', '<p>Launch your online store with our comprehensive e-commerce solutions. We build fast, secure, and feature-rich online stores that help you sell more.</p><ul><li>Payment Integration</li><li>Inventory Management</li><li>Order Tracking</li><li>Analytics Dashboard</li></ul>', 'fas fa-shopping-cart', 1199.00, 0, 1, 5),
(4, 'SEO Optimization', 'seo-optimization', 'Rank higher on Google and drive organic traffic to grow your business.', '<p>Our SEO experts will optimize your website to rank higher in search results and attract more organic traffic. We use proven strategies and the latest techniques.</p><ul><li>Keyword Research</li><li>On-Page SEO</li><li>Link Building</li><li>Performance Tracking</li></ul>', 'fas fa-search', 499.00, 0, 1, 6);

-- Blog posts
INSERT INTO `blogs` (`category_id`, `admin_id`, `title`, `slug`, `excerpt`, `content`, `is_featured`, `is_published`, `views`, `published_at`) VALUES
(5, 1, '10 Web Development Trends to Watch in 2026', '10-web-development-trends-2026', 'Explore the most exciting web development trends that will shape the digital landscape in 2026 and beyond.', '<p>The web development landscape is constantly evolving. Here are the top 10 trends you should be aware of in 2026:</p><h3>1. AI-Powered Development</h3><p>Artificial intelligence is revolutionizing how we build websites and applications. From code generation to automated testing, AI tools are becoming indispensable for developers.</p><h3>2. Progressive Web Apps (PWAs)</h3><p>PWAs continue to blur the line between web and native apps, offering offline capabilities, push notifications, and app-like experiences directly in the browser.</p><h3>3. WebAssembly</h3><p>WebAssembly is enabling near-native performance in web browsers, opening up new possibilities for complex applications.</p><h3>4. Edge Computing</h3><p>Moving computation closer to users through edge computing is becoming mainstream, resulting in faster response times and better user experiences.</p><h3>5. Serverless Architecture</h3><p>Serverless computing continues to grow, allowing developers to focus on code without managing infrastructure.</p>', 1, 1, 245, NOW()),
(6, 1, 'How to Build a Successful Digital Agency in 2026', 'build-successful-digital-agency-2026', 'A comprehensive guide to starting and growing a thriving digital agency in today''s competitive market.', '<p>Starting a digital agency can be incredibly rewarding, but it requires careful planning and execution. Here''s a step-by-step guide to building a successful digital agency.</p><h3>Define Your Niche</h3><p>The most successful agencies focus on a specific niche rather than trying to be everything to everyone. Whether it''s healthcare, e-commerce, or startups, find your specialty.</p><h3>Build Your Team</h3><p>Your team is your greatest asset. Hire talented professionals and invest in their continuous learning and development.</p><h3>Create Systems & Processes</h3><p>Documented processes and systems are key to scaling your agency without sacrificing quality.</p>', 1, 1, 182, NOW()),
(7, 1, 'The Ultimate Guide to UI/UX Design Principles', 'ultimate-guide-ui-ux-design-principles', 'Master the fundamental principles of UI/UX design to create stunning interfaces that users love.', '<p>Good design is more than just aesthetics — it''s about creating experiences that are intuitive, accessible, and delightful. Let''s explore the core principles of UI/UX design.</p><h3>User-Centered Design</h3><p>Always start with the user. Understanding your users'' needs, goals, and pain points is fundamental to creating effective designs.</p><h3>Hierarchy & Visual Emphasis</h3><p>Create clear visual hierarchies to guide users through your interface. Use size, color, and contrast to emphasize important elements.</p><h3>Consistency</h3><p>Consistent design patterns reduce cognitive load and make interfaces easier to learn and use.</p>', 0, 1, 134, NOW()),
(5, 1, 'Why Your Business Needs a Mobile-First Website', 'why-business-needs-mobile-first-website', 'With over 60% of web traffic coming from mobile devices, a mobile-first approach is no longer optional.', '<p>Mobile devices now account for the majority of internet traffic worldwide. If your website isn''t optimized for mobile, you''re losing customers and revenue.</p><h3>The Mobile-First Reality</h3><p>Over 60% of all web traffic comes from mobile devices. Google uses mobile-first indexing, meaning your site''s mobile version determines your search rankings.</p><h3>What Mobile-First Means</h3><p>Mobile-first isn''t just about making your site look good on phones — it''s about designing for mobile from the ground up and then scaling up for desktop.</p>', 0, 1, 98, NOW());

-- Testimonials
INSERT INTO `testimonials` (`name`, `position`, `company`, `message`, `rating`, `is_active`, `sort_order`) VALUES
('Sarah Johnson', 'CEO', 'TechStart Inc.', 'ModernDynamic delivered an exceptional website that exceeded our expectations. The attention to detail and the quality of work is outstanding. Our online presence has improved dramatically.', 5, 1, 1),
('Michael Chen', 'Marketing Director', 'GrowthLabs', 'Working with this team was a pleasure from start to finish. They understood our vision perfectly and delivered a stunning website on time and within budget. Highly recommended!', 5, 1, 2),
('Emily Rodriguez', 'Founder', 'DesignCo', 'The UI/UX work they did for our app was phenomenal. User engagement increased by 300% after the redesign. These guys really know their craft.', 5, 1, 3),
('David Kim', 'CTO', 'InnovateTech', 'Professional, responsive, and incredibly talented. They built our entire platform from scratch in record time. The code quality is excellent and the support has been fantastic.', 5, 1, 4),
('Lisa Thompson', 'Product Manager', 'CloudSoft', 'Our SEO rankings went from page 5 to page 1 within 3 months of working with them. The ROI has been incredible. Cannot recommend them enough.', 4, 1, 5),
('James Wilson', 'Owner', 'Wilson Retail', 'They built our e-commerce store and sales tripled within the first month. The site is fast, beautiful, and incredibly easy to manage. Best investment we''ve made.', 5, 1, 6);

-- Site settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'ModernDynamic'),
('site_tagline', 'Premium Digital Solutions for Modern Businesses'),
('site_email', 'info@moderndynamic.com'),
('site_phone', '+1 (555) 123-4567'),
('site_address', '123 Tech Street, Silicon Valley, CA 94025'),
('google_maps_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3168.639!2d-122.0838511!3d37.3860517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb24ca8a7b7e7%3A0x31861fe5078e5b36!2sSilicon+Valley!5e0!3m2!1sen!2sus!4v1'),
('facebook_url', 'https://facebook.com'),
('twitter_url', 'https://twitter.com'),
('instagram_url', 'https://instagram.com'),
('linkedin_url', 'https://linkedin.com'),
('about_heading', 'Building the Future of Digital Business'),
('about_text', 'We are a team of passionate developers, designers, and digital marketers dedicated to helping businesses succeed online. With years of experience and a track record of delivering exceptional results, we are your trusted digital partner.'),
('hero_title', 'Transform Your Business with Premium Digital Solutions'),
('hero_subtitle', 'We build stunning websites, powerful apps, and data-driven marketing strategies that help your business grow and thrive in the digital age.'),
('meta_description', 'ModernDynamic - Premium web development, mobile apps, UI/UX design and digital marketing services for modern businesses.');
