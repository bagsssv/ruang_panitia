SET FOREIGN_KEY_CHECKS=0;
-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table ruang_panitia.divisions
CREATE TABLE IF NOT EXISTS `divisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.divisions: ~2 rows (approximately)
INSERT INTO `divisions` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
	(1, 'Pengurus Inti (BPH)', 'Ketua, Sekretaris, dan Bendahara Umum', '2026-12-05 13:44:54', '2026-12-05 13:44:54'),
	(2, 'Divisi Acara & Perlengkapan', 'Mengatur rundown kegiatan dan sarana prasarana', '2026-12-05 13:44:54', '2026-12-05 13:44:54');

-- Dumping structure for table ruang_panitia.documents
CREATE TABLE IF NOT EXISTS `documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `doc_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('surat_peminjaman','proposal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_theme` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_recipient` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date` date NOT NULL,
  `event_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `letter_body` text COLLATE utf8mb4_unicode_ci,
  `background` text COLLATE utf8mb4_unicode_ci,
  `basis_and_goals` text COLLATE utf8mb4_unicode_ci,
  `participants_concept` text COLLATE utf8mb4_unicode_ci,
  `rundown` text COLLATE utf8mb4_unicode_ci,
  `status` enum('menunggu','revisi','siap_print') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `documents_doc_number_unique` (`doc_number`),
  KEY `documents_user_id_foreign` (`user_id`),
  CONSTRAINT `documents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.documents: ~1 rows (approximately)
INSERT INTO `documents` (`id`, `user_id`, `doc_number`, `type`, `title`, `academic_year`, `event_theme`, `target_recipient`, `event_date`, `event_time`, `event_location`, `letter_body`, `background`, `basis_and_goals`, `participants_concept`, `rundown`, `status`, `created_at`, `updated_at`) VALUES
	(1, 4, '001/PROP-OSIS/XII/2026', 'proposal', 'Proposal Kegiatan Lomba Classmeeting', NULL, NULL, 'Kepala SMK Negeri 4 Bojonegoro', '2026-12-15', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'menunggu', '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(2, 1, '002/SP-OSIS/XII/2026', 'surat_peminjaman', 'Peminjaman sound', NULL, NULL, 'Waka Sarana & Prasarana SMKN 4 Bojonegoro', '2026-12-05', '07.30 WIB - Selesai', 'Aula Utama SMK Negeri 4 Bojonegoro', 'Dengan hormat, sehubungan dengan akan dilaksanakannya kegiatan kepanitiaan OSIS SMK Negeri 4 Bojonegoro, kami selaku pengurus bermaksud mengajukan permohonan peminjaman sarana dan prasarana sekolah guna kelancaran kegiatan tersebut. Adapun rincian barang/ruangan yang kami perlukan adalah sebagai berikut:', NULL, NULL, NULL, NULL, 'siap_print', '2026-12-05 14:40:14', '2026-12-05 14:44:09');

-- Dumping structure for table ruang_panitia.document_approvals
CREATE TABLE IF NOT EXISTS `document_approvals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_id` bigint unsigned NOT NULL,
  `approver_role` enum('sekretaris','bendahara','ketua','pembina') COLLATE utf8mb4_unicode_ci NOT NULL,
  `approver_id` bigint unsigned DEFAULT NULL,
  `step_order` int NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_approvals_document_id_foreign` (`document_id`),
  KEY `document_approvals_approver_id_foreign` (`approver_id`),
  CONSTRAINT `document_approvals_approver_id_foreign` FOREIGN KEY (`approver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `document_approvals_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.document_approvals: ~7 rows (approximately)
INSERT INTO `document_approvals` (`id`, `document_id`, `approver_role`, `approver_id`, `step_order`, `status`, `approved_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 'sekretaris', NULL, 1, 'pending', NULL, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(2, 1, 'bendahara', NULL, 2, 'pending', NULL, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(3, 1, 'ketua', NULL, 3, 'pending', NULL, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(4, 1, 'pembina', NULL, 4, 'pending', NULL, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(5, 2, 'sekretaris', 2, 1, 'approved', '2026-12-05 14:42:38', '2026-12-05 14:40:14', '2026-12-05 14:42:38'),
	(6, 2, 'ketua', 1, 2, 'approved', '2026-12-05 14:43:06', '2026-12-05 14:40:14', '2026-12-05 14:43:06'),
	(7, 2, 'pembina', 5, 3, 'approved', '2026-12-05 14:44:09', '2026-12-05 14:40:14', '2026-12-05 14:44:09');

-- Dumping structure for table ruang_panitia.document_items
CREATE TABLE IF NOT EXISTS `document_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_id` bigint unsigned NOT NULL,
  `item_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` int NOT NULL,
  `unit_price` bigint NOT NULL DEFAULT '0',
  `subtotal` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_items_document_id_foreign` (`document_id`),
  CONSTRAINT `document_items_document_id_foreign` FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.document_items: ~5 rows (approximately)
INSERT INTO `document_items` (`id`, `document_id`, `item_category`, `item_name`, `qty`, `unit_price`, `subtotal`, `created_at`, `updated_at`) VALUES
	(1, 1, NULL, 'Sewa Sound System Aula', 1, 500000, 500000, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(2, 1, NULL, 'Konsumsi Juri & Panitia', 20, 15000, 300000, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(3, 2, NULL, 'kkkk', 1, 0, 0, '2026-12-05 14:40:14', '2026-12-05 14:40:14'),
	(4, 2, NULL, 'sasas', 1, 0, 0, '2026-12-05 14:40:14', '2026-12-05 14:40:14'),
	(5, 2, NULL, 'dede', 1, 0, 0, '2026-12-05 14:40:14', '2026-12-05 14:40:14');

-- Dumping structure for table ruang_panitia.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table ruang_panitia.finances
CREATE TABLE IF NOT EXISTS `finances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `type` enum('masuk','keluar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` bigint NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `receipt_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `finances_user_id_foreign` (`user_id`),
  CONSTRAINT `finances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.finances: ~2 rows (approximately)
INSERT INTO `finances` (`id`, `user_id`, `type`, `category`, `amount`, `description`, `receipt_image`, `transaction_date`, `created_at`, `updated_at`) VALUES
	(1, 3, 'masuk', 'Dana Kesiswaan', 2500000, 'Anggaran awal kegiatan Classmeeting Semester Ganjil', NULL, '2026-11-30', '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(2, 3, 'keluar', 'Perlengkapan', 350000, 'Pembelian banner panggung dan tali rafia', NULL, '2026-12-03', '2026-12-05 13:44:55', '2026-12-05 13:44:55');

-- Dumping structure for table ruang_panitia.meetings
CREATE TABLE IF NOT EXISTS `meetings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('rutin','koordinasi','evaluasi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rutin',
  `meeting_date` datetime NOT NULL,
  `location_or_link` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `meetings_created_by_foreign` (`created_by`),
  CONSTRAINT `meetings_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.meetings: ~1 rows (approximately)
INSERT INTO `meetings` (`id`, `created_by`, `title`, `category`, `meeting_date`, `location_or_link`, `created_at`, `updated_at`) VALUES
	(1, 2, 'pembahasan lomba agustus', 'rutin', '2026-12-14 03:54:00', 'menyesuaikan', '2026-12-05 13:55:27', '2026-12-05 13:55:27');

-- Dumping structure for table ruang_panitia.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2019_08_19_000000_create_failed_jobs_table', 1),
	(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(4, '2026_12_05_204416_add_letter_fields_to_documents_table', 1),
	(5, '2026_12_05_221149_add_proposal_fields_to_documents_table', 2);

-- Dumping structure for table ruang_panitia.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table ruang_panitia.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table ruang_panitia.sessions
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

-- Dumping data for table ruang_panitia.sessions: ~0 rows (approximately)

-- Dumping structure for table ruang_panitia.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `division_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('ketua','sekretaris','bendahara','anggota','pembina') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `signature_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_division_id_foreign` (`division_id`),
  CONSTRAINT `users_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ruang_panitia.users: ~5 rows (approximately)
INSERT INTO `users` (`id`, `division_id`, `name`, `email`, `password`, `role`, `signature_path`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Bagus (Ketua OSIS)', 'ketua@sekolah.sch.id', '$2y$12$tw0FjAQV2GL8.J2Z1KhaAudurV4DZwF5GLYXkR6hdbBe7zeSl7jG.', 'ketua', 'signatures/CQmJ0znWW8OOb6qYaNNqYFfv01T3zvELXuGFr0jB.png', NULL, '2026-12-05 13:44:54', '2026-12-05 14:40:53'),
	(2, 1, 'Siti (Sekretaris)', 'sekretaris@sekolah.sch.id', '$2y$12$9xHfEHIKaZ6uc8hoI36lq.gO9n84GlyF3lwy6lEGMf2lKg10cUGyu', 'sekretaris', 'signatures/KWk5bjUlO38m3CNBRvOSHaRIErbxSbYnDE855Vde.png', NULL, '2026-12-05 13:44:54', '2026-12-05 14:42:33'),
	(3, 1, 'Rina (Bendahara Umum)', 'bendahara@sekolah.sch.id', '$2y$12$KTAFxpxTi0goWko2WeYlNe4WZ6tkZm9NNPrg5/a8SOkhrNbvmmBBm', 'bendahara', NULL, NULL, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(4, 2, 'Dimas (Anggota Panitia)', 'anggota@sekolah.sch.id', '$2y$12$wOokcaNRq6v3LKEwnGjkMeg/ZYAmnSvC3zYzEA5ogHdTRMwypSeRa', 'anggota', NULL, NULL, '2026-12-05 13:44:55', '2026-12-05 13:44:55'),
	(5, NULL, 'Pak Hendra (Pembina)', 'pembina@sekolah.sch.id', '$2y$12$bLZEMEL./sFdkS5j4Y35YuBMXSa8throLXFnvRTdVSLx2Thnez8QC', 'pembina', 'signatures/wEL6nzmhsKlx5fFaULb5Zxku44bkkoKelxSfGhzu.png', NULL, '2026-12-05 13:44:55', '2026-12-05 14:44:04');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
