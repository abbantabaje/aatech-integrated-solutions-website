-- ==========================================================================
-- AATech Integrated Solutions Ltd
-- Corporate Website & Admin Management System - MySQL schema
-- Charset: utf8mb4 | Engine: InnoDB
-- ==========================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------------------------
-- Administrators / staff
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`           VARCHAR(120) NOT NULL,
    `email`          VARCHAR(190) NOT NULL,
    `password_hash`  VARCHAR(255) NOT NULL,
    `role`           ENUM('admin','editor') NOT NULL DEFAULT 'editor',
    `is_active`      TINYINT(1) NOT NULL DEFAULT 1,
    `reset_token`    VARCHAR(64) DEFAULT NULL,
    `reset_expires`  DATETIME DEFAULT NULL,
    `last_login_at`  DATETIME DEFAULT NULL,
    `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_reset` (`reset_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Editable site settings (company info, homepage content, contact, social)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `key`        VARCHAR(120) NOT NULL,
    `value`      TEXT,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_settings_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Categories (projects & blog)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(120) NOT NULL,
    `slug`        VARCHAR(140) NOT NULL,
    `type`        ENUM('project','blog') NOT NULL DEFAULT 'project',
    `description` TEXT,
    `sort_order`  INT NOT NULL DEFAULT 0,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_slug_type` (`slug`, `type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Projects (portfolio)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `projects` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`             VARCHAR(190) NOT NULL,
    `slug`              VARCHAR(200) NOT NULL,
    `category_id`       INT UNSIGNED DEFAULT NULL,
    `short_description` VARCHAR(300) DEFAULT NULL,
    `description`       MEDIUMTEXT,
    `technologies`      VARCHAR(500) DEFAULT NULL,
    `client_name`       VARCHAR(190) DEFAULT NULL,
    `client_authorised` TINYINT(1) NOT NULL DEFAULT 0,
    `location`          VARCHAR(190) DEFAULT NULL,
    `completion_date`   DATE DEFAULT NULL,
    `live_url`          VARCHAR(300) DEFAULT NULL,
    `github_url`        VARCHAR(300) DEFAULT NULL,
    `status`            ENUM('draft','published') NOT NULL DEFAULT 'draft',
    `is_featured`       TINYINT(1) NOT NULL DEFAULT 0,
    `is_demo`           TINYINT(1) NOT NULL DEFAULT 0,
    `views`             INT UNSIGNED NOT NULL DEFAULT 0,
    `meta_title`        VARCHAR(190) DEFAULT NULL,
    `meta_description`  VARCHAR(300) DEFAULT NULL,
    `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_projects_slug` (`slug`),
    KEY `idx_projects_status` (`status`),
    KEY `idx_projects_category` (`category_id`),
    KEY `idx_projects_featured` (`is_featured`),
    CONSTRAINT `fk_projects_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `project_images` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `project_id` INT UNSIGNED NOT NULL,
    `file_path`  VARCHAR(300) NOT NULL,
    `caption`    VARCHAR(190) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_project_images_project` (`project_id`),
    CONSTRAINT `fk_project_images_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `project_videos` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `project_id` INT UNSIGNED NOT NULL,
    `title`      VARCHAR(190) DEFAULT NULL,
    `file_path`  VARCHAR(300) DEFAULT NULL,
    `embed_url`  VARCHAR(300) DEFAULT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_project_videos_project` (`project_id`),
    CONSTRAINT `fk_project_videos_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Services
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`             VARCHAR(190) NOT NULL,
    `slug`              VARCHAR(200) NOT NULL,
    `icon`              VARCHAR(60) DEFAULT NULL,
    `short_description` VARCHAR(300) DEFAULT NULL,
    `description`       MEDIUMTEXT,
    `image_path`        VARCHAR(300) DEFAULT NULL,
    `sort_order`        INT NOT NULL DEFAULT 0,
    `status`            ENUM('draft','published') NOT NULL DEFAULT 'published',
    `meta_title`        VARCHAR(190) DEFAULT NULL,
    `meta_description`  VARCHAR(300) DEFAULT NULL,
    `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_services_slug` (`slug`),
    KEY `idx_services_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `service_features` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `service_id` INT UNSIGNED NOT NULL,
    `feature`    VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_service_features_service` (`service_id`),
    CONSTRAINT `fk_service_features_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Blog / news
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `posts` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`        VARCHAR(190) NOT NULL,
    `slug`         VARCHAR(200) NOT NULL,
    `category_id`  INT UNSIGNED DEFAULT NULL,
    `excerpt`      VARCHAR(300) DEFAULT NULL,
    `content`      MEDIUMTEXT,
    `image_path`   VARCHAR(300) DEFAULT NULL,
    `author_id`    INT UNSIGNED DEFAULT NULL,
    `status`       ENUM('draft','published') NOT NULL DEFAULT 'draft',
    `is_demo`      TINYINT(1) NOT NULL DEFAULT 0,
    `views`        INT UNSIGNED NOT NULL DEFAULT 0,
    `published_at` DATETIME DEFAULT NULL,
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_posts_slug` (`slug`),
    KEY `idx_posts_status` (`status`),
    CONSTRAINT `fk_posts_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Testimonials (only publish genuine, authorised ones)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `testimonials` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `client_name`  VARCHAR(150) NOT NULL,
    `position`     VARCHAR(150) DEFAULT NULL,
    `company`      VARCHAR(190) DEFAULT NULL,
    `content`      TEXT NOT NULL,
    `image_path`   VARCHAR(300) DEFAULT NULL,
    `rating`       TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `is_published` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order`   INT NOT NULL DEFAULT 0,
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_testimonials_published` (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Enquiries & quotation requests
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `enquiries` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `type`        ENUM('contact','quotation') NOT NULL DEFAULT 'contact',
    `name`        VARCHAR(150) NOT NULL,
    `email`       VARCHAR(190) NOT NULL,
    `phone`       VARCHAR(60) DEFAULT NULL,
    `company`     VARCHAR(190) DEFAULT NULL,
    `service_id`  INT UNSIGNED DEFAULT NULL,
    `subject`     VARCHAR(190) DEFAULT NULL,
    `message`     TEXT NOT NULL,
    `budget`      VARCHAR(60) DEFAULT NULL,
    `timeline`    VARCHAR(60) DEFAULT NULL,
    `status`      ENUM('new','in_progress','replied','closed') NOT NULL DEFAULT 'new',
    `admin_reply` TEXT,
    `replied_at`  DATETIME DEFAULT NULL,
    `replied_by`  INT UNSIGNED DEFAULT NULL,
    `ip_address`  VARCHAR(45) DEFAULT NULL,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_enquiries_type` (`type`),
    KEY `idx_enquiries_status` (`status`),
    KEY `idx_enquiries_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Static pages (privacy policy, terms and conditions, etc.)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pages` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug`       VARCHAR(120) NOT NULL,
    `title`      VARCHAR(190) NOT NULL,
    `content`    MEDIUMTEXT,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_pages_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Activity log (audit trail for the dashboard)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_log` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED DEFAULT NULL,
    `action`      VARCHAR(60) NOT NULL,
    `entity_type` VARCHAR(60) DEFAULT NULL,
    `entity_id`   INT UNSIGNED DEFAULT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `ip_address`  VARCHAR(45) DEFAULT NULL,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_activity_created` (`created_at`),
    KEY `idx_activity_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
