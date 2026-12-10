-- =========================================================
-- Database : tubes_paw_forest
-- Proyek   : The Forest Island Purwokerto CMS (Kelompok 8)
-- Engine   : MySQL / MariaDB (Laragon)
-- =========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET time_zone = "+07:00";
START TRANSACTION;

CREATE DATABASE IF NOT EXISTS `tubes_paw_forest`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `tubes_paw_forest`;

-- ---------------------------------------------------------
-- 1. Tabel Utama: users (Manajemen User Admin)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'Admin Konten',
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Wisata', 'admin@forestisland.id', NULL, '$2y$12$uT0cyCC6fZbyzfWtttawG.sMJchhvkRphxBKye9g4scT8d0BInfoa', 'Super Admin', NULL, '2026-12-10 03:11:35', '2026-12-10 03:11:35');

-- ---------------------------------------------------------
-- 2. Tabel Utama: wahanas (Wahana & Fasilitas)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `wahanas`;
CREATE TABLE `wahanas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(255) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `foto` VARCHAR(255) NULL DEFAULT NULL,
  `tags` TEXT NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `wahanas` (`id`, `judul`, `tagline`, `deskripsi`, `foto`, `tags`, `created_at`, `updated_at`) VALUES
(1, 'Air Pegunungan Alami', 'SEGAR & MENENANGKAN', 'Rasakan sensasi air alami dengan suasana hijau yang menenangkan—cocok untuk refreshing keluarga.', 'images/hero.jpg', '["Air Dingin Alami","Taman Bermain Kolam"]', '2026-12-10 03:11:35', '2026-12-10 03:11:35'),
(2, 'Kolam Teduh Beratap', 'BEBAS HUJAN & PANAS', 'Spot kolam utama dengan kedalaman 120 cm. Cocok untuk bersantai dan berenang santai tanpa takut terik.', 'images/hero.jpg', '["Kolam Dengan Atap","Bebas Terik & Hujan"]', '2026-12-10 03:11:35', '2026-12-10 03:11:35'),
(3, 'Kolam Umum & Wanita', 'AMAN UNTUK SEMUA USIA', 'Area umum dan area wanita terpisah agar privasi terjaga tanpa khawatir. Zona bebas kamera dokumentasi.', 'images/hero.jpg', '["Penjaga Kolam Sigap","Privasi Terjamin"]', '2026-12-10 03:11:35', '2026-12-10 03:11:35'),
(4, 'Taman Dinosaurus', 'NYEMIL & BERSANTAI', 'Rasakan indahnya taman alami dengan adanya dinosaurus dan spot santai keluarga.', 'images/hero.jpg', '["Patung Dinosaurus Interaktif","Taman Asri"]', '2026-12-10 03:11:35', '2026-12-10 03:11:35');

-- ---------------------------------------------------------
-- 3. Tabel Utama: galleries (Galeri Foto)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `galleries`;
CREATE TABLE `galleries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `galleries` (`id`, `title`, `description`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 'Kolam Sehat', 'Kolam Baik', 'galleries/tum5TWFgmyAGxTvzszGNJxREHFGewga5DRPb4sLY.png', '2026-12-10 03:40:27', '2026-12-10 03:40:27');

-- ---------------------------------------------------------
-- 4. Tabel Utama: promos (Tiket & Promo)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `promos`;
CREATE TABLE `promos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(255) NULL DEFAULT NULL,
  `category` VARCHAR(255) NOT NULL DEFAULT 'Tiket Reguler',
  `price_label` VARCHAR(255) NOT NULL,
  `unit_label` VARCHAR(255) NOT NULL DEFAULT '/orang',
  `valid_until` DATE NULL DEFAULT NULL,
  `facilities` TEXT NULL DEFAULT NULL,
  `banner_path` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `promos` (`id`, `title`, `subtitle`, `category`, `price_label`, `unit_label`, `valid_until`, `facilities`, `banner_path`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Tiket Akhir Pekan', 'Akses Kolam Renang', 'Tiket Reguler', '15.000', '/orang', NULL, 'Akses Keseluruh Kolam Renang', 'promos/w9t87P4FZnoo5vMEeNoj6iF6zScgdsYUub0YKxCN.png', 1, '2026-12-10 03:40:00', '2026-12-10 03:40:00');

-- ---------------------------------------------------------
-- 5. Tabel Sistem Bawaan Laravel 13 & Sanctum
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_08_082831_create_personal_access_tokens_table', 1),
(5, '2026_12_08_104524_create_wahanas_table', 1),
(6, '2026_12_08_104618_create_galleries_table', 1),
(7, '2026_12_08_122256_create_promos_table', 1);

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL DEFAULT NULL,
  `cancelled_at` INT NULL DEFAULT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` TEXT NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` TEXT NULL DEFAULT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;