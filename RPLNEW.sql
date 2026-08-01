-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.4.3 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk pos_parfum
CREATE DATABASE IF NOT EXISTS `pos_parfum` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `pos_parfum`;

-- membuang struktur untuk table pos_parfum.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_admin` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `admin_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.admin: ~1 rows (lebih kurang)
INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_admin`, `role`, `created_at`, `updated_at`) VALUES
	(1, 'admin01', '$2y$12$MpLJGPOZx3BAjkJGXlSyIO.aO1TkZCfsjzeno6ksEpcFdAWwh6asm', 'Rangga Pratama', 'admin', NULL, NULL);

-- membuang struktur untuk table pos_parfum.botol
CREATE TABLE IF NOT EXISTS `botol` (
  `id_botol` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_admin` bigint unsigned NOT NULL,
  `ukuran_botol` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_botol` decimal(12,2) NOT NULL,
  `stok_botol` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_botol`),
  KEY `botol_id_admin_foreign` (`id_admin`),
  CONSTRAINT `botol_id_admin_foreign` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.botol: ~4 rows (lebih kurang)
INSERT INTO `botol` (`id_botol`, `id_admin`, `ukuran_botol`, `harga_botol`, `stok_botol`, `created_at`, `updated_at`) VALUES
	(1, 1, '15ml', 5000.00, 85, NULL, '2026-07-24 16:25:05'),
	(2, 1, '30ml', 8000.00, 70, NULL, '2026-07-24 16:16:11'),
	(3, 1, '50ml', 12000.00, 60, NULL, NULL),
	(4, 1, '100ml', 18000.00, 26, NULL, '2026-07-24 14:17:58'),
	(6, 1, '67ml', 6.70, 67, '2026-07-28 08:55:09', '2026-07-28 08:55:09');

-- membuang struktur untuk table pos_parfum.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.cache: ~0 rows (lebih kurang)

-- membuang struktur untuk table pos_parfum.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.cache_locks: ~0 rows (lebih kurang)

-- membuang struktur untuk table pos_parfum.detail_transaksi
CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` bigint unsigned NOT NULL,
  `id_parfum` bigint unsigned NOT NULL,
  `id_botol` bigint unsigned NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `detail_transaksi_id_transaksi_foreign` (`id_transaksi`),
  KEY `detail_transaksi_id_parfum_foreign` (`id_parfum`),
  KEY `detail_transaksi_id_botol_foreign` (`id_botol`),
  CONSTRAINT `detail_transaksi_id_botol_foreign` FOREIGN KEY (`id_botol`) REFERENCES `botol` (`id_botol`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detail_transaksi_id_parfum_foreign` FOREIGN KEY (`id_parfum`) REFERENCES `parfum` (`id_parfum`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `detail_transaksi_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.detail_transaksi: ~38 rows (lebih kurang)
INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_parfum`, `id_botol`, `jumlah`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 2, 1, 93000.00, 93000.00, NULL, NULL),
	(2, 2, 2, 3, 1, 132000.00, 132000.00, NULL, NULL),
	(3, 2, 4, 1, 1, 70000.00, 70000.00, NULL, NULL),
	(4, 3, 3, 2, 1, 83000.00, 83000.00, NULL, NULL),
	(5, 3, 4, 1, 1, 70000.00, 70000.00, NULL, NULL),
	(6, 4, 1, 2, 1, 93000.00, 93000.00, '2026-07-09 05:23:02', '2026-07-09 05:23:02'),
	(7, 4, 3, 1, 2, 80000.00, 160000.00, '2026-07-09 05:23:02', '2026-07-09 05:23:02'),
	(8, 4, 4, 1, 1, 70000.00, 70000.00, '2026-07-09 05:23:02', '2026-07-09 05:23:02'),
	(9, 5, 3, 4, 2, 93000.00, 186000.00, '2026-07-09 06:23:02', '2026-07-09 06:23:02'),
	(10, 6, 3, 4, 1, 93000.00, 93000.00, '2026-07-09 18:19:29', '2026-07-09 18:19:29'),
	(11, 7, 4, 4, 1, 83000.00, 83000.00, '2026-07-09 18:21:32', '2026-07-09 18:21:32'),
	(12, 8, 4, 4, 1, 83000.00, 83000.00, '2026-07-09 18:23:10', '2026-07-09 18:23:10'),
	(13, 9, 4, 1, 1, 70000.00, 70000.00, '2026-07-09 18:32:48', '2026-07-09 18:32:48'),
	(14, 10, 4, 4, 1, 83000.00, 83000.00, '2026-07-09 23:10:06', '2026-07-09 23:10:06'),
	(15, 11, 4, 1, 1, 70000.00, 70000.00, '2026-07-10 04:47:26', '2026-07-10 04:47:26'),
	(16, 12, 4, 4, 1, 83000.00, 83000.00, '2026-07-10 04:49:17', '2026-07-10 04:49:17'),
	(17, 13, 1, 1, 1, 90000.00, 90000.00, '2026-07-10 04:50:12', '2026-07-10 04:50:12'),
	(18, 14, 4, 1, 1, 70000.00, 70000.00, '2026-07-10 04:50:47', '2026-07-10 04:50:47'),
	(19, 15, 4, 4, 1, 83000.00, 83000.00, '2026-07-11 01:29:58', '2026-07-11 01:29:58'),
	(20, 16, 4, 1, 1, 70000.00, 70000.00, '2026-07-13 02:32:52', '2026-07-13 02:32:52'),
	(21, 17, 4, 4, 1, 83000.00, 83000.00, '2026-07-13 21:00:17', '2026-07-13 21:00:17'),
	(22, 18, 4, 4, 1, 83000.00, 83000.00, '2026-07-21 08:32:23', '2026-07-21 08:32:23'),
	(23, 19, 4, 4, 1, 83000.00, 83000.00, '2026-07-24 14:14:20', '2026-07-24 14:14:20'),
	(24, 20, 4, 4, 1, 83000.00, 83000.00, '2026-07-24 14:15:09', '2026-07-24 14:15:09'),
	(25, 21, 2, 4, 1, 138000.00, 138000.00, '2026-07-24 14:16:04', '2026-07-24 14:16:04'),
	(26, 22, 1, 4, 1, 103000.00, 103000.00, '2026-07-24 14:17:58', '2026-07-24 14:17:58'),
	(27, 22, 5, 4, 1, 113000.00, 113000.00, '2026-07-24 14:17:58', '2026-07-24 14:17:58'),
	(28, 23, 2, 1, 1, 125000.00, 125000.00, '2026-07-24 15:16:18', '2026-07-24 15:16:18'),
	(29, 24, 1, 1, 1, 90000.00, 90000.00, '2026-07-24 15:16:37', '2026-07-24 15:16:37'),
	(30, 25, 2, 1, 1, 125000.00, 125000.00, '2026-07-24 15:27:59', '2026-07-24 15:27:59'),
	(31, 26, 4, 1, 1, 70000.00, 70000.00, '2026-07-24 15:40:48', '2026-07-24 15:40:48'),
	(32, 27, 4, 1, 1, 70000.00, 70000.00, '2026-07-24 15:41:58', '2026-07-24 15:41:58'),
	(33, 28, 2, 2, 1, 128000.00, 128000.00, '2026-07-24 15:45:04', '2026-07-24 15:45:04'),
	(34, 29, 2, 2, 1, 128000.00, 128000.00, '2026-07-24 15:54:57', '2026-07-24 15:54:57'),
	(35, 30, 2, 2, 1, 128000.00, 128000.00, '2026-07-24 15:55:31', '2026-07-24 15:55:31'),
	(36, 31, 2, 2, 1, 128000.00, 128000.00, '2026-07-24 15:56:02', '2026-07-24 15:56:02'),
	(37, 32, 3, 2, 1, 83000.00, 83000.00, '2026-07-24 15:56:25', '2026-07-24 15:56:25'),
	(38, 33, 1, 2, 1, 93000.00, 93000.00, '2026-07-24 16:02:08', '2026-07-24 16:02:08'),
	(39, 34, 2, 2, 1, 128000.00, 128000.00, '2026-07-24 16:10:33', '2026-07-24 16:10:33'),
	(40, 35, 2, 2, 1, 128000.00, 128000.00, '2026-07-24 16:16:06', '2026-07-24 16:16:06'),
	(41, 36, 2, 2, 1, 128000.00, 128000.00, '2026-07-24 16:16:11', '2026-07-24 16:16:11'),
	(42, 37, 1, 1, 1, 90000.00, 90000.00, '2026-07-24 16:18:01', '2026-07-24 16:18:01'),
	(43, 38, 2, 1, 1, 125000.00, 125000.00, '2026-07-24 16:25:05', '2026-07-24 16:25:05');

-- membuang struktur untuk table pos_parfum.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table pos_parfum.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table pos_parfum.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.job_batches: ~0 rows (lebih kurang)

-- membuang struktur untuk table pos_parfum.kasir
CREATE TABLE IF NOT EXISTS `kasir` (
  `id_kasir` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kasir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_kasir`),
  UNIQUE KEY `kasir_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.kasir: ~2 rows (lebih kurang)
INSERT INTO `kasir` (`id_kasir`, `username`, `password`, `nama_kasir`, `no_telepon`, `created_at`, `updated_at`) VALUES
	(1, 'kasir01', '$2y$12$MpLJGPOZx3BAjkJGXlSyIO.aO1TkZCfsjzeno6ksEpcFdAWwh6asm', 'Siti Amelia', '081234567890', NULL, NULL),
	(2, 'kasir02', '$2y$12$MpLJGPOZx3BAjkJGXlSyIO.aO1TkZCfsjzeno6ksEpcFdAWwh6asm', 'Budi Santoso', '081298765432', NULL, NULL);

-- membuang struktur untuk table pos_parfum.keranjang
CREATE TABLE IF NOT EXISTS `keranjang` (
  `id_keranjang` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_kasir` bigint unsigned NOT NULL,
  `id_parfum` bigint unsigned NOT NULL,
  `id_botol` bigint unsigned NOT NULL,
  `jumlah_barang` int NOT NULL DEFAULT '1',
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_keranjang`),
  KEY `keranjang_id_kasir_foreign` (`id_kasir`),
  KEY `keranjang_id_parfum_foreign` (`id_parfum`),
  KEY `keranjang_id_botol_foreign` (`id_botol`),
  CONSTRAINT `keranjang_id_botol_foreign` FOREIGN KEY (`id_botol`) REFERENCES `botol` (`id_botol`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `keranjang_id_kasir_foreign` FOREIGN KEY (`id_kasir`) REFERENCES `kasir` (`id_kasir`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `keranjang_id_parfum_foreign` FOREIGN KEY (`id_parfum`) REFERENCES `parfum` (`id_parfum`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.keranjang: ~0 rows (lebih kurang)

-- membuang struktur untuk table pos_parfum.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.migrations: ~13 rows (lebih kurang)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_07_09_000001_create_admin_table', 1),
	(5, '2026_07_09_000002_create_kasir_table', 1),
	(6, '2026_07_09_000003_create_pelanggan_table', 1),
	(7, '2026_07_09_000004_create_parfum_table', 1),
	(8, '2026_07_09_000005_create_botol_table', 1),
	(9, '2026_07_09_000006_create_keranjang_table', 1),
	(10, '2026_07_09_000007_create_transaksi_table', 1),
	(11, '2026_07_09_000008_create_detail_transaksi_table', 1),
	(14, '2026_07_09_000009_create_struk_table', 2),
	(15, '2026_07_25_045249_safe_change_payment_method', 3);

-- membuang struktur untuk table pos_parfum.parfum
CREATE TABLE IF NOT EXISTS `parfum` (
  `id_parfum` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_admin` bigint unsigned NOT NULL,
  `nama_parfum` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_aroma` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok_parfum` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_parfum`),
  KEY `parfum_id_admin_foreign` (`id_admin`),
  CONSTRAINT `parfum_id_admin_foreign` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.parfum: ~5 rows (lebih kurang)
INSERT INTO `parfum` (`id_parfum`, `id_admin`, `nama_parfum`, `kategori_aroma`, `harga`, `stok_parfum`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Ocean Breeze', 'Aquatic', 85000.00, 44, NULL, '2026-07-24 16:18:01'),
	(2, 1, 'Midnight Oud', 'Woody', 120000.00, 19, NULL, '2026-07-24 16:25:05'),
	(3, 1, 'Sweet Vanilla', 'Gourmand', 75000.00, 34, NULL, '2026-07-24 15:56:25'),
	(4, 1, 'Citrus Splash', 'Citrus', 65000.00, 37, NULL, '2026-07-24 15:41:58'),
	(5, 1, 'Rose Garden', 'Floral', 95000.00, 24, NULL, '2026-07-24 14:17:58'),
	(8, 1, 'Amba', 'Tukam', 67.00, 67, '2026-07-28 08:54:40', '2026-07-28 08:54:40');

-- membuang struktur untuk table pos_parfum.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.password_reset_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table pos_parfum.pelanggan
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.pelanggan: ~7 rows (lebih kurang)
INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_telepon`, `alamat`, `created_at`, `updated_at`) VALUES
	(1, 'Dewi Lestari', '082211223344', 'Jl. Merdeka No. 12, Bandung', NULL, NULL),
	(2, 'Ahmad Fauzi', '085566778899', 'Jl. Dago No. 45, Bandung', NULL, NULL),
	(3, 'Nabila Putri', '087712345678', 'Jl. Sukajadi No. 8, Bandung', NULL, NULL),
	(4, 'nanduy', '089662737916', NULL, '2026-07-09 18:32:48', '2026-07-24 15:56:02'),
	(5, 'miaw', '081953721262', NULL, '2026-07-09 23:10:06', '2026-07-09 23:10:06'),
	(6, 'anjay', '0812345678', 'Jalan Miaw Sigma No.67,Kecamatan Six Seven, Kabupaten Enam Tujuh', '2026-07-13 02:32:52', '2026-07-24 15:55:31'),
	(7, 'aren', '081234567822', 'miaw', '2026-07-21 08:32:23', '2026-07-21 08:32:23');

-- membuang struktur untuk table pos_parfum.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.sessions: ~2 rows (lebih kurang)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('ja0170xXVGkXEk2ouRCbhsgk0oY4yDZyNj4iOdKB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI5aDkycnVuRkUyUEhnVll5SlRram1neHYzTldCV1JQNHM4V2NieTVKIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1785254278);

-- membuang struktur untuk table pos_parfum.struk
CREATE TABLE IF NOT EXISTS `struk` (
  `id_struk` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` bigint unsigned NOT NULL,
  `tanggal_cetak` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_pembayaran` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_struk`),
  UNIQUE KEY `struk_id_transaksi_unique` (`id_transaksi`),
  CONSTRAINT `struk_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.struk: ~14 rows (lebih kurang)
INSERT INTO `struk` (`id_struk`, `id_transaksi`, `tanggal_cetak`, `total_pembayaran`, `created_at`, `updated_at`) VALUES
	(1, 23, '2026-07-24 22:16:18', 125000.00, '2026-07-24 15:16:18', '2026-07-24 15:16:18'),
	(2, 24, '2026-07-24 22:16:37', 90000.00, '2026-07-24 15:16:37', '2026-07-24 15:16:37'),
	(3, 25, '2026-07-24 22:27:59', 125000.00, '2026-07-24 15:27:59', '2026-07-24 15:27:59'),
	(4, 26, '2026-07-24 22:40:48', 70000.00, '2026-07-24 15:40:48', '2026-07-24 15:40:48'),
	(5, 27, '2026-07-24 22:41:58', 70000.00, '2026-07-24 15:41:58', '2026-07-24 15:41:58'),
	(6, 28, '2026-07-24 22:45:04', 128000.00, '2026-07-24 15:45:04', '2026-07-24 15:45:04'),
	(7, 29, '2026-07-24 22:54:57', 128000.00, '2026-07-24 15:54:57', '2026-07-24 15:54:57'),
	(8, 30, '2026-07-24 22:55:31', 128000.00, '2026-07-24 15:55:31', '2026-07-24 15:55:31'),
	(9, 31, '2026-07-24 22:56:02', 128000.00, '2026-07-24 15:56:02', '2026-07-24 15:56:02'),
	(10, 32, '2026-07-24 22:56:25', 83000.00, '2026-07-24 15:56:25', '2026-07-24 15:56:25'),
	(11, 33, '2026-07-24 23:02:08', 93000.00, '2026-07-24 16:02:08', '2026-07-24 16:02:08'),
	(12, 34, '2026-07-24 23:10:33', 128000.00, '2026-07-24 16:10:33', '2026-07-24 16:10:33'),
	(13, 35, '2026-07-24 23:16:06', 128000.00, '2026-07-24 16:16:06', '2026-07-24 16:16:06'),
	(14, 36, '2026-07-24 23:16:11', 128000.00, '2026-07-24 16:16:11', '2026-07-24 16:16:11'),
	(15, 37, '2026-07-24 23:18:01', 90000.00, '2026-07-24 16:18:01', '2026-07-24 16:18:01'),
	(16, 38, '2026-07-24 23:25:05', 125000.00, '2026-07-24 16:25:05', '2026-07-24 16:25:05');

-- membuang struktur untuk table pos_parfum.transaksi
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id_transaksi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal_transaksi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_kasir` bigint unsigned NOT NULL,
  `id_pelanggan` bigint unsigned DEFAULT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `metode_pembayaran` enum('tunai','debit','qris','transfer_bank') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tunai',
  `status_transaksi` enum('diproses','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`),
  KEY `transaksi_id_kasir_foreign` (`id_kasir`),
  KEY `transaksi_id_pelanggan_foreign` (`id_pelanggan`),
  CONSTRAINT `transaksi_id_kasir_foreign` FOREIGN KEY (`id_kasir`) REFERENCES `kasir` (`id_kasir`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `transaksi_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.transaksi: ~36 rows (lebih kurang)
INSERT INTO `transaksi` (`id_transaksi`, `tanggal_transaksi`, `id_kasir`, `id_pelanggan`, `total_harga`, `metode_pembayaran`, `status_transaksi`, `created_at`, `updated_at`) VALUES
	(1, '2026-07-01 10:15:00', 1, 1, 93000.00, 'tunai', 'selesai', NULL, NULL),
	(2, '2026-07-02 13:40:00', 2, 2, 202000.00, 'qris', 'selesai', NULL, NULL),
	(3, '2026-07-03 16:05:00', 1, NULL, 153000.00, 'debit', 'selesai', NULL, NULL),
	(4, '2026-07-09 12:23:02', 1, NULL, 323000.00, 'tunai', 'selesai', '2026-07-09 05:23:02', '2026-07-09 05:23:02'),
	(5, '2026-07-09 13:23:02', 1, 1, 186000.00, 'tunai', 'selesai', '2026-07-09 06:23:02', '2026-07-09 06:23:02'),
	(6, '2026-07-10 01:19:29', 1, NULL, 93000.00, 'tunai', 'selesai', '2026-07-09 18:19:29', '2026-07-09 18:19:29'),
	(7, '2026-07-10 01:21:32', 1, NULL, 83000.00, 'tunai', 'selesai', '2026-07-09 18:21:32', '2026-07-09 18:21:32'),
	(8, '2026-07-10 01:23:10', 1, 2, 83000.00, 'tunai', 'selesai', '2026-07-09 18:23:10', '2026-07-09 18:23:10'),
	(9, '2026-07-10 01:32:48', 1, 4, 70000.00, 'qris', 'selesai', '2026-07-09 18:32:48', '2026-07-09 18:32:48'),
	(10, '2026-07-10 06:10:06', 1, 5, 83000.00, 'qris', 'selesai', '2026-07-09 23:10:06', '2026-07-09 23:10:06'),
	(11, '2026-07-10 11:47:26', 1, NULL, 70000.00, 'tunai', 'selesai', '2026-07-10 04:47:26', '2026-07-10 04:47:26'),
	(12, '2026-07-10 11:49:17', 1, 4, 83000.00, 'tunai', 'selesai', '2026-07-10 04:49:17', '2026-07-10 04:49:17'),
	(13, '2026-07-10 11:50:12', 1, NULL, 90000.00, 'tunai', 'selesai', '2026-07-10 04:50:12', '2026-07-10 04:50:12'),
	(14, '2026-07-10 11:50:47', 1, 4, 70000.00, 'tunai', 'selesai', '2026-07-10 04:50:47', '2026-07-10 04:50:47'),
	(15, '2026-07-11 08:29:58', 1, 4, 83000.00, 'tunai', 'selesai', '2026-07-11 01:29:58', '2026-07-11 01:29:58'),
	(16, '2026-07-13 09:32:52', 1, 6, 70000.00, 'qris', 'selesai', '2026-07-13 02:32:52', '2026-07-13 02:32:52'),
	(17, '2026-07-14 04:00:17', 1, 6, 83000.00, 'tunai', 'selesai', '2026-07-13 21:00:17', '2026-07-13 21:00:17'),
	(18, '2026-07-21 15:32:23', 1, 7, 83000.00, 'qris', 'selesai', '2026-07-21 08:32:23', '2026-07-21 08:32:23'),
	(19, '2026-07-24 21:14:20', 1, NULL, 83000.00, 'tunai', 'selesai', '2026-07-24 14:14:20', '2026-07-24 14:14:20'),
	(20, '2026-07-24 21:15:09', 1, NULL, 83000.00, 'debit', 'selesai', '2026-07-24 14:15:09', '2026-07-24 14:15:09'),
	(21, '2026-07-24 21:16:04', 1, NULL, 138000.00, 'transfer_bank', 'selesai', '2026-07-24 14:16:04', '2026-07-24 14:16:04'),
	(22, '2026-07-24 21:17:58', 1, NULL, 216000.00, 'tunai', 'selesai', '2026-07-24 14:17:58', '2026-07-24 14:17:58'),
	(23, '2026-07-24 22:16:18', 1, NULL, 125000.00, 'tunai', 'selesai', '2026-07-24 15:16:18', '2026-07-24 15:16:18'),
	(24, '2026-07-24 22:16:37', 1, NULL, 90000.00, 'transfer_bank', 'selesai', '2026-07-24 15:16:37', '2026-07-24 15:16:37'),
	(25, '2026-07-24 22:27:59', 1, NULL, 125000.00, 'transfer_bank', 'selesai', '2026-07-24 15:27:59', '2026-07-24 15:27:59'),
	(26, '2026-07-24 22:40:48', 1, NULL, 70000.00, 'qris', 'selesai', '2026-07-24 15:40:48', '2026-07-24 15:40:48'),
	(27, '2026-07-24 22:41:58', 1, NULL, 70000.00, 'qris', 'selesai', '2026-07-24 15:41:58', '2026-07-24 15:41:58'),
	(28, '2026-07-24 22:45:04', 1, NULL, 128000.00, 'qris', 'selesai', '2026-07-24 15:45:04', '2026-07-24 15:45:04'),
	(29, '2026-07-24 22:54:57', 1, NULL, 128000.00, 'qris', 'selesai', '2026-07-24 15:54:57', '2026-07-24 15:54:57'),
	(30, '2026-07-24 22:55:31', 1, 6, 128000.00, 'qris', 'selesai', '2026-07-24 15:55:31', '2026-07-24 15:55:31'),
	(31, '2026-07-24 22:56:02', 1, 4, 128000.00, 'tunai', 'selesai', '2026-07-24 15:56:02', '2026-07-24 15:56:02'),
	(32, '2026-07-24 22:56:25', 1, 6, 83000.00, 'qris', 'selesai', '2026-07-24 15:56:25', '2026-07-24 15:56:25'),
	(33, '2026-07-24 23:02:08', 1, NULL, 93000.00, 'tunai', 'selesai', '2026-07-24 16:02:08', '2026-07-24 16:02:08'),
	(34, '2026-07-24 23:10:33', 1, NULL, 128000.00, 'tunai', 'selesai', '2026-07-24 16:10:33', '2026-07-24 16:10:33'),
	(35, '2026-07-24 23:16:06', 1, NULL, 128000.00, 'tunai', 'selesai', '2026-07-24 16:16:06', '2026-07-24 16:16:06'),
	(36, '2026-07-24 23:16:11', 1, NULL, 128000.00, 'qris', 'selesai', '2026-07-24 16:16:11', '2026-07-24 16:16:11'),
	(37, '2026-07-24 23:18:01', 1, NULL, 90000.00, 'qris', 'selesai', '2026-07-24 16:18:01', '2026-07-24 16:18:01'),
	(38, '2026-07-24 23:25:05', 1, NULL, 125000.00, 'transfer_bank', 'selesai', '2026-07-24 16:25:05', '2026-07-24 16:25:05');

-- membuang struktur untuk table pos_parfum.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel pos_parfum.users: ~0 rows (lebih kurang)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
