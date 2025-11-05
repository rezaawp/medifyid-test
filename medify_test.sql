-- Adminer 5.4.2-dev MariaDB 10.11.13-MariaDB-0ubuntu0.24.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `kategori_items`;
CREATE TABLE `kategori_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_items_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `kategori_items` (`id`, `kode`, `nama`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1,	'00001',	'Kategori 1 Update',	NULL,	'2025-11-04 19:36:00',	'2025-11-04 19:56:11'),
(5,	'00002',	'Kategori Test',	NULL,	'2025-11-04 20:01:14',	'2025-11-04 20:01:14'),
(6,	'00003',	'Barang Test Foto 2 Update',	'2025-11-04 22:14:58',	'2025-11-04 22:14:35',	'2025-11-04 22:14:58'),
(7,	'00004',	'Narkotika',	NULL,	'2025-11-04 22:16:29',	'2025-11-04 22:16:29');

DROP TABLE IF EXISTS `kategori_item_master_item`;
CREATE TABLE `kategori_item_master_item` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kategori_item_id` bigint(20) unsigned NOT NULL,
  `master_item_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kategori_item_master_item_kategori_item_id_foreign` (`kategori_item_id`),
  KEY `kategori_item_master_item_master_item_id_foreign` (`master_item_id`),
  CONSTRAINT `kategori_item_master_item_kategori_item_id_foreign` FOREIGN KEY (`kategori_item_id`) REFERENCES `kategori_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kategori_item_master_item_master_item_id_foreign` FOREIGN KEY (`master_item_id`) REFERENCES `master_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `kategori_item_master_item` (`id`, `kategori_item_id`, `master_item_id`, `created_at`, `updated_at`) VALUES
(1,	5,	6,	NULL,	NULL),
(2,	1,	7,	NULL,	NULL),
(4,	5,	7,	NULL,	NULL),
(5,	7,	8,	NULL,	NULL),
(6,	1,	8,	NULL,	NULL);

DROP TABLE IF EXISTS `master_items`;
CREATE TABLE `master_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga_beli` int(11) NOT NULL,
  `laba` int(11) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `master_items` (`id`, `kode`, `nama`, `harga_beli`, `laba`, `supplier`, `jenis`, `foto`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1,	'00001',	'Barang Test',	10000,	1,	'Tokopaedi',	'Obat',	NULL,	'2025-11-03 23:49:09',	'2025-11-03 23:49:09',	NULL),
(2,	'00002',	'Barang Test Foto',	10000,	1,	'Tokopaedi',	'Obat',	'foto_barang/WkaghzwkguO7v1Tjgz5kYjIVWL1R6EdL6ypIUQiw.png',	'2025-11-04 19:08:41',	'2025-11-04 19:08:41',	NULL),
(3,	'00003',	'Barang Test Foto 2',	100000,	1,	'Bukulapuk',	'Obat',	'foto_barang/zmLdVMLmDCSCZ4RoBLDY7c1ASqlGufOJgsOVx1Ig.png',	'2025-11-04 19:10:42',	'2025-11-04 19:10:42',	NULL),
(5,	'00005',	'Barang Test Kategori',	10000,	10,	'Tokopaedi',	'Obat',	'foto_barang/PW5g5weyr5AVVQpLzp4u88tKHUE2qBM80hrrSXrl.png',	'2025-11-04 20:17:32',	'2025-11-04 20:17:32',	NULL),
(6,	'00005',	'Kategori Test',	10000,	10,	'Tokopaedi',	'Obat',	'foto_barang/c38v9TtukZ58l6r066Owjcg9XGGbbIUpxL7muWSY.png',	'2025-11-04 20:34:27',	'2025-11-04 20:34:27',	NULL),
(7,	'00006',	'Barang Test',	10000,	10,	'Tokopaedi',	'Obat',	'foto_barang/jke8GFPosF2CjAuA3zFTdp8mOymLzbPjnIDD7KRb.png',	'2025-11-04 20:35:07',	'2025-11-04 20:35:07',	NULL),
(8,	'00007',	'Barang Narkotika Updated',	10000,	1,	'Tokopaedi',	'Obat',	'foto_barang/rWgl0zAdw1Ql2IDXVFCYWDWGAUpE7GA3ade2Qr6m.png',	'2025-11-04 22:17:02',	'2025-11-04 22:17:44',	'2025-11-04 22:17:44');

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1,	'2014_10_12_000000_create_users_table',	1),
(2,	'2014_10_12_100000_create_password_resets_table',	1),
(3,	'2019_08_19_000000_create_failed_jobs_table',	1),
(4,	'2019_12_14_000001_create_personal_access_tokens_table',	1),
(5,	'2022_11_05_005605_create_master_items_table',	1),
(6,	'2025_11_05_020747_add_foto_items_table',	2),
(7,	'2025_11_05_021841_create_kategori_items_table',	3),
(8,	'2025_11_05_030610_create_kategori_item_master_item_table',	4),
(9,	'2025_11_05_031155_add_kode_kategori_in_master_items',	5);

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1,	'Test User',	'test@example.com',	'2025-11-03 23:48:18',	'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',	'UYc8ucaH2r',	'2025-11-03 23:48:18',	'2025-11-03 23:48:18');

-- 2025-11-05 05:18:08 UTC
