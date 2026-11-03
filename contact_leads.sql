-- SQL Schema for Sysarc Infomatix Contact Form Submissions
-- Compatible with MySQL 5.7+ / 8.0+ and MariaDB 10.3+ on Hostinger

CREATE TABLE IF NOT EXISTS `contact_leads` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(100) NOT NULL COMMENT 'First name of sender',
    `last_name` VARCHAR(100) DEFAULT NULL COMMENT 'Last name of sender',
    `email` VARCHAR(191) NOT NULL COMMENT 'Contact email address',
    `phone` VARCHAR(50) NOT NULL COMMENT 'Contact phone number',
    `company` VARCHAR(191) NOT NULL COMMENT 'Company or organization',
    `message` TEXT NOT NULL COMMENT 'Message submitted by user',
    `ip_address` VARCHAR(45) DEFAULT NULL COMMENT 'IPv4 or IPv6 address',
    `user_agent` VARCHAR(255) DEFAULT NULL COMMENT 'Browser user agent string',
    `mail_status` ENUM('pending', 'sent', 'failed') DEFAULT 'pending' COMMENT 'Email delivery status',
    `mail_error` TEXT DEFAULT NULL COMMENT 'Error message if email delivery failed',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Submission timestamp',
    INDEX `idx_email` (`email`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores contact form leads from sysarcinfomatix.com';
