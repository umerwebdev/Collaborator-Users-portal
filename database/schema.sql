-- =============================================================================
-- UNVERIFIED DRAFT DATABASE SCHEMA — Collaborator-Users-Portal
-- =============================================================================
-- WARNING:
-- This file is an UNVERIFIED DRAFT schema, NOT a tested database migration.
--
-- Provenance:
--   - Base columns (id, username, email, password, role, profile_photo, bio,
--     created_at) were preserved from the repository's original draft snippet
--     (previously named `untitiled`).
--   - Additional columns (profile_name, site_logo, site_title,
--     site_discription) were inferred statically from SQL queries in the PHP
--     source code and have NOT been verified against the original database.
--
-- Review and confirm table names, column names, data types, character limits,
-- and constraints before applying this draft to any MySQL/MariaDB server.
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `user_portal_management`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `user_portal_management`;

CREATE TABLE IF NOT EXISTS `site_users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'editor', 'user') NOT NULL DEFAULT 'user',
    `profile_name` VARCHAR(50) DEFAULT NULL,
    `profile_photo` VARCHAR(255) DEFAULT NULL,
    `bio` TEXT DEFAULT NULL,
    `site_logo` VARCHAR(255) DEFAULT NULL,
    `site_title` VARCHAR(150) DEFAULT NULL,
    `site_discription` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
