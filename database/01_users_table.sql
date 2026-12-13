-- =====================================================================
-- ACTIVITY 1 – Create the users table
-- 1. In phpMyAdmin, create a database named:  wst2_auth  (collation utf8mb4_unicode_ci)
-- 2. Complete the CREATE TABLE statement below, then run it in the SQL tab.
-- =====================================================================

-- CREATE DATABASE wst2_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wst2_auth;

CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    username        VARCHAR(30)  NOT NULL UNIQUE,
    email           VARCHAR(255) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,   -- the hash only, never the password
    role            ENUM('admin','instructor','student') NOT NULL DEFAULT 'student',
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- BONUS: account lockout
    failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until    DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB;

-- DELIVERABLE: after testing, export this table
-- (phpMyAdmin > wst2_auth > users > Export > SQL) and include the .sql file.
