SET FOREIGN_KEY_CHECKS = 0;

-- MySQL Database Schema for INLAPMS
-- Phase 1: System Foundation & Authentication
CREATE DATABASE IF NOT EXISTS `inlapms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `inlapms`;

-- Temporarily disable foreign key checks to allow dropping tables
SET FOREIGN_KEY_CHECKS = 0;

-- DROP TABLES IF EXIST (Ensures clean database installation)
DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `system_settings`;
DROP TABLE IF EXISTS `roles`;

-- Re-enable foreign key checks for table creation
SET FOREIGN_KEY_CHECKS = 1;

-- 1. ROLES TABLE
CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) UNIQUE NOT NULL,
    `display_name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
-- 2. USERS TABLE
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `role_id` INT NOT NULL,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `status` ENUM('pending', 'active', 'rejected') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT,
    INDEX `idx_username` (`username`),
    INDEX `idx_email` (`email`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB;
-- 3. SYSTEM SETTINGS TABLE
CREATE TABLE IF NOT EXISTS `system_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(50) UNIQUE NOT NULL,
    `setting_value` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_key` (`setting_key`)
) ENGINE=InnoDB;
-- 4. AUDIT LOGS TABLE
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `action` VARCHAR(50) NOT NULL,
    `details` TEXT NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_action` (`action`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB;
-- SEED DATA
-- Insert default roles
INSERT INTO `roles` (`id`, `name`, `display_name`) VALUES
(1, 'super_admin', 'Super Administrator'),
(2, 'municipality_admin', 'Municipality Administrator'),
(3, 'public_works_admin', 'Public Works Administrator'),
(4, 'court_admin', 'Court Administrator'),
(5, 'citizen', 'Citizen')
ON DUPLICATE KEY UPDATE `display_name`=VALUES(`display_name`);
-- Insert default system settings for Email and SMTP
INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES
('admin_email', 'admin@inlapms.gov.so'),
('smtp_host', 'smtp.mailtrap.io'),
('smtp_port', '2525'),
('smtp_auth', 'true'),
('smtp_username', 'your_smtp_username_here'),
('smtp_password', 'your_smtp_password_here'),
('smtp_secure', 'tls'),
('smtp_from_email', 'noreply@inlapms.gov.so'),
('smtp_from_name', 'INLAPMS Government Notifications')
ON DUPLICATE KEY UPDATE `setting_value`=VALUES(`setting_value`);
SET FOREIGN_KEY_CHECKS = 1;
