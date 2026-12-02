-- Tambahan untuk database yang sudah diimpor dari obengplus_database_lengkap.sql
-- (fitur Jasa + Kategori Pengeluaran). Jalankan sekali pada MySQL/MariaDB.

CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NULL,
  `price` decimal(15,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `sale_items`
  MODIFY `product_id` bigint unsigned NULL,
  ADD COLUMN `service_id` bigint unsigned NULL AFTER `product_id`,
  ADD COLUMN `item_name` varchar(255) NULL AFTER `service_id`,
  ADD CONSTRAINT `sale_items_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`);

CREATE TABLE IF NOT EXISTS `expense_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expense_categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `expense_categories` (`name`, `created_at`, `updated_at`)
SELECT DISTINCT `category`, NOW(), NOW() FROM `expenses` WHERE `category` IS NOT NULL AND `category` <> '';
INSERT IGNORE INTO `expense_categories` (`name`, `created_at`, `updated_at`) VALUES
 ('Listrik', NOW(), NOW()), ('Air', NOW(), NOW()), ('Internet', NOW(), NOW()), ('Transportasi', NOW(), NOW()),
 ('Perlengkapan Toko', NOW(), NOW()), ('Gaji', NOW(), NOW()), ('Perawatan', NOW(), NOW()), ('Lainnya', NOW(), NOW());

INSERT INTO `services` (`name`, `description`, `price`, `is_active`, `created_at`, `updated_at`) VALUES
 ('Jasa Pasang Head Unit', 'Pasang head unit/monitor, termasuk kabel pengait', 150000, 1, NOW(), NOW()),
 ('Jasa Pasang Speaker', 'Per titik speaker', 75000, 1, NOW(), NOW()),
 ('Jasa Pasang Subwoofer & Power', 'Termasuk perapian kabel', 200000, 1, NOW(), NOW()),
 ('Jasa Pasang Lampu', 'Lampu utama/kabut', 100000, 1, NOW(), NOW()),
 ('Jasa Pasang Kamera Mundur', NULL, 125000, 1, NOW(), NOW());
