-- ============================================================
-- Obeng Plus POS: struktur database + data dummy (siap impor)
-- Cocok untuk MySQL 5.7+/8 dan MariaDB 10.3+ (phpMyAdmin/XAMPP).
-- Buat database kosong (mis. obengplus), pilih database itu, lalu Import file ini.
-- Login demo (password semua: password):
--   admin@obengplus.test, kasir1@obengplus.test, kasir2@obengplus.test
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
SET time_zone='+00:00';

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT
  ,`migration` varchar(255) NOT NULL
  ,`batch` int NOT NULL
  ,PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`name` varchar(255) NOT NULL
  ,`email` varchar(255) NOT NULL
  ,`role` varchar(255) NOT NULL DEFAULT 'kasir'
  ,`is_active` tinyint(1) NOT NULL DEFAULT 1
  ,`email_verified_at` timestamp NULL DEFAULT NULL
  ,`password` varchar(255) NOT NULL
  ,`remember_token` varchar(100) DEFAULT NULL
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL
  ,`token` varchar(255) NOT NULL
  ,`created_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL
  ,`user_id` bigint unsigned DEFAULT NULL
  ,`ip_address` varchar(45) DEFAULT NULL
  ,`user_agent` text
  ,`payload` longtext NOT NULL
  ,`last_activity` int NOT NULL
  ,PRIMARY KEY (`id`)
  ,KEY `sessions_user_id_index` (`user_id`)
  ,KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL
  ,`value` mediumtext NOT NULL
  ,`expiration` int NOT NULL
  ,PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL
  ,`owner` varchar(255) NOT NULL
  ,`expiration` int NOT NULL
  ,PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`queue` varchar(255) NOT NULL
  ,`payload` longtext NOT NULL
  ,`attempts` tinyint unsigned NOT NULL
  ,`reserved_at` int unsigned DEFAULT NULL
  ,`available_at` int unsigned NOT NULL
  ,`created_at` int unsigned NOT NULL
  ,PRIMARY KEY (`id`)
  ,KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL
  ,`name` varchar(255) NOT NULL
  ,`total_jobs` int NOT NULL
  ,`pending_jobs` int NOT NULL
  ,`failed_jobs` int NOT NULL
  ,`failed_job_ids` longtext NOT NULL
  ,`options` mediumtext
  ,`cancelled_at` int DEFAULT NULL
  ,`created_at` int NOT NULL
  ,`finished_at` int DEFAULT NULL
  ,PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`uuid` varchar(255) NOT NULL
  ,`connection` text NOT NULL
  ,`queue` text NOT NULL
  ,`payload` longtext NOT NULL
  ,`exception` longtext NOT NULL
  ,`failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`name` varchar(100) NOT NULL
  ,`description` text
  ,`is_active` tinyint(1) NOT NULL DEFAULT 1
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`category_id` bigint unsigned NOT NULL
  ,`sku` varchar(50) NOT NULL
  ,`name` varchar(150) NOT NULL
  ,`brand` varchar(100) DEFAULT NULL
  ,`compatible_vehicle` varchar(150) DEFAULT NULL
  ,`purchase_price` decimal(12,2) NOT NULL DEFAULT 0.00
  ,`selling_price` decimal(12,2) NOT NULL DEFAULT 0.00
  ,`stock` int unsigned NOT NULL DEFAULT 0
  ,`minimum_stock` int unsigned NOT NULL DEFAULT 0
  ,`description` text
  ,`image` varchar(255) DEFAULT NULL
  ,`is_active` tinyint(1) NOT NULL DEFAULT 1
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `products_sku_unique` (`sku`)
  ,KEY `products_category_id_foreign` (`category_id`)
  ,CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`name` varchar(150) NOT NULL
  ,`company_name` varchar(150) DEFAULT NULL
  ,`phone` varchar(30) DEFAULT NULL
  ,`email` varchar(150) DEFAULT NULL
  ,`address` text
  ,`notes` text
  ,`is_active` tinyint(1) NOT NULL DEFAULT 1
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,KEY `suppliers_name_index` (`name`)
  ,KEY `suppliers_phone_index` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `purchases`;
CREATE TABLE `purchases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`purchase_number` varchar(40) NOT NULL
  ,`supplier_id` bigint unsigned NOT NULL
  ,`user_id` bigint unsigned NOT NULL
  ,`purchase_date` date NOT NULL
  ,`total` decimal(15,2) NOT NULL DEFAULT 0.00
  ,`status` enum('draft','received') NOT NULL DEFAULT 'draft'
  ,`received_at` timestamp NULL DEFAULT NULL
  ,`notes` text
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `purchases_purchase_number_unique` (`purchase_number`)
  ,KEY `purchases_supplier_id_foreign` (`supplier_id`)
  ,KEY `purchases_user_id_foreign` (`user_id`)
  ,CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE RESTRICT
  ,CONSTRAINT `purchases_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `purchase_items`;
CREATE TABLE `purchase_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`purchase_id` bigint unsigned NOT NULL
  ,`product_id` bigint unsigned NOT NULL
  ,`quantity` int unsigned NOT NULL
  ,`unit_price` decimal(15,2) NOT NULL
  ,`subtotal` decimal(15,2) NOT NULL
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,KEY `purchase_items_purchase_id_foreign` (`purchase_id`)
  ,KEY `purchase_items_product_id_foreign` (`product_id`)
  ,CONSTRAINT `purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE
  ,CONSTRAINT `purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`invoice_number` varchar(50) NOT NULL
  ,`user_id` bigint unsigned NOT NULL
  ,`total` decimal(15,2) NOT NULL DEFAULT 0.00
  ,`paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00
  ,`change_amount` decimal(15,2) NOT NULL DEFAULT 0.00
  ,`payment_method` enum('cash','transfer','qris') NOT NULL DEFAULT 'cash'
  ,`sale_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
  ,`notes` text
  ,`customer_name` varchar(100) DEFAULT NULL
  ,`customer_phone` varchar(30) DEFAULT NULL
  ,`discount` decimal(15,2) NOT NULL DEFAULT 0.00
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `sales_invoice_number_unique` (`invoice_number`)
  ,KEY `sales_user_id_foreign` (`user_id`)
  ,CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`sale_id` bigint unsigned NOT NULL
  ,`product_id` bigint unsigned NOT NULL
  ,`quantity` int unsigned NOT NULL
  ,`unit_price` decimal(15,2) NOT NULL
  ,`unit_cost` decimal(15,2) DEFAULT NULL
  ,`subtotal` decimal(15,2) NOT NULL
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,KEY `sale_items_sale_id_foreign` (`sale_id`)
  ,KEY `sale_items_product_id_foreign` (`product_id`)
  ,CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
  ,CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`user_id` bigint unsigned NOT NULL
  ,`expense_number` varchar(255) NOT NULL
  ,`category` varchar(255) NOT NULL
  ,`description` varchar(255) NOT NULL
  ,`amount` decimal(15,2) NOT NULL
  ,`expense_date` date NOT NULL
  ,`payment_method` varchar(255) NOT NULL DEFAULT 'cash'
  ,`notes` text
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `expenses_expense_number_unique` (`expense_number`)
  ,KEY `expenses_expense_date_index` (`expense_date`)
  ,KEY `expenses_category_index` (`category`)
  ,KEY `expenses_user_id_foreign` (`user_id`)
  ,CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE `stock_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`product_id` bigint unsigned NOT NULL
  ,`user_id` bigint unsigned NOT NULL
  ,`type` enum('masuk','keluar') NOT NULL
  ,`quantity` int unsigned NOT NULL
  ,`stock_before` int unsigned NOT NULL
  ,`stock_after` int unsigned NOT NULL
  ,`source` varchar(255) DEFAULT NULL
  ,`reference` varchar(255) DEFAULT NULL
  ,`notes` text
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,KEY `stock_movements_type_index` (`type`)
  ,KEY `stock_movements_created_at_index` (`created_at`)
  ,KEY `stock_movements_product_id_foreign` (`product_id`)
  ,KEY `stock_movements_user_id_foreign` (`user_id`)
  ,CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
  ,CONSTRAINT `stock_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Riwayat migrasi Laravel (agar 'php artisan migrate' tidak mengulang)
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (4,'2026_11_21_195125_add_role_to_users_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (5,'2026_11_21_204810_create_categories_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (6,'2026_11_21_211607_create_products_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (7,'2026_11_22_002458_add_image_to_products_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (8,'2026_11_22_010353_create_suppliers_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (9,'2026_11_22_011958_create_purchases_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (10,'2026_11_22_012006_create_purchase_items_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (11,'2026_11_22_013558_create_sales_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (12,'2026_11_22_013607_create_sale_items_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (13,'2026_11_22_022554_create_expenses_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (14,'2026_11_22_024123_add_unit_cost_to_sale_items_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (15,'2026_11_22_030315_create_stock_movements_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (16,'2026_11_22_234838_add_is_active_to_users_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (17,'2026_11_25_000001_add_customer_and_discount_to_sales_table',1);

-- users (4 baris)
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (1,'Nanda Rizki Ramadhan','admin@obengplus.test','2026-11-29 00:16:42','$2y$12$PhXd5fDU59sRce62U4xDfO2E0NIrGusz5NGxIfEn6zLhuU18KVX3O',NULL,'2026-11-29 00:16:42','2026-11-29 00:16:42','admin',1);
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (2,'Sari Kasir','kasir1@obengplus.test','2026-11-29 00:16:42','$2y$12$PhXd5fDU59sRce62U4xDfO2E0NIrGusz5NGxIfEn6zLhuU18KVX3O',NULL,'2026-11-29 00:16:42','2026-11-29 00:16:42','kasir',1);
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (3,'Dimas Pratama','kasir2@obengplus.test','2026-11-29 00:16:42','$2y$12$PhXd5fDU59sRce62U4xDfO2E0NIrGusz5NGxIfEn6zLhuU18KVX3O',NULL,'2026-11-29 00:16:42','2026-11-29 00:16:42','kasir',1);
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (4,'Budi Santoso','kasir3@obengplus.test','2026-11-29 00:16:42','$2y$12$PhXd5fDU59sRce62U4xDfO2E0NIrGusz5NGxIfEn6zLhuU18KVX3O',NULL,'2026-11-29 00:16:42','2026-11-29 00:16:42','kasir',0);

-- categories (6 baris)
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (1,'Head Unit & Monitor','Head unit, monitor, dan layar audio mobil',1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (2,'Speaker & Subwoofer','Speaker, tweeter, subwoofer, dan power',1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (3,'Lampu Mobil','Lampu utama, kabut, sein, dan interior',1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (4,'Aksesoris Interior','Sarung jok, karpet, dan perlengkapan kabin',1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (5,'Kelistrikan','Aki, klakson, kabel, dan sekering',1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (6,'Perawatan Mobil','Pembersih, wax, dan perawatan bodi',0,'2026-11-29 00:16:42','2026-11-29 00:16:42');

-- products (20 baris)
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (1,1,'AUD-001','Head Unit Android 9 inch 2/32GB','Pioneer','Universal 2DIN',1250000,1650000,6,3,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (2,1,'AUD-002','Head Unit Android 10 inch 4/64GB','Kenwood','Universal 2DIN',1850000,2400000,4,3,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (3,1,'AUD-003','Kamera Mundur HD Night Vision','Alpine','Universal',85000,140000,18,6,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (4,2,'SPK-001','Speaker Coaxial 6.5 inch','JBL','Universal',210000,310000,14,5,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (5,2,'SPK-002','Speaker Split 2 Way 6.5 inch','Hertz','Universal',650000,890000,7,3,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (6,2,'SPK-003','Subwoofer Aktif Kolong 8 inch','Pioneer','Universal',780000,1050000,5,3,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (7,2,'SPK-004','Power Amplifier 4 Channel','Kenwood','Universal',720000,980000,8,3,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (8,3,'LMP-001','Lampu LED Headlight H4 6000K','Philips','Avanza, Xenia, Jazz',185000,265000,24,8,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (9,3,'LMP-002','Lampu Kabut Fog Lamp Universal','Osram','Universal',120000,175000,5,8,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (10,3,'LMP-003','Bohlam Sein LED Amber T20','Hella','Universal',22000,38000,55,20,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (11,3,'LMP-004','Lampu Plafon LED Interior Set','Philips','Universal',45000,75000,20,8,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (12,4,'INT-001','Sarung Jok Kulit Sintetis Set Full','Mobilku','Avanza, Ertiga',780000,1150000,4,4,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (13,4,'INT-002','Karpet Dasar Karet 3 Baris','Lasfit','Innova Reborn',340000,495000,11,5,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (14,4,'INT-003','Cover Setir Kulit Universal','Momo','Universal',60000,110000,16,6,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (15,5,'ELK-001','Aki Kering 45Ah NS60','GS Astra','Universal',720000,895000,9,4,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (16,5,'ELK-002','Klakson Keong Twin Tone 12V','Denso','Universal',85000,135000,2,6,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (17,5,'ELK-003','Kabel Power Audio 8 Gauge (5 m)','Kicker','Universal',120000,185000,12,5,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (18,6,'CLN-001','Wax Poles Body Mobil 500ml','Meguiars','Universal',68000,105000,30,10,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (19,6,'CLN-002','Kanebo Microfiber Premium 40x40','Sonax','Universal',18000,32000,40,15,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',1,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (20,4,'INT-004','Karpet Dasar Karet 2 Baris (Lama)','Lasfit','Avanza Lama',280000,390000,0,3,'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',0,'2026-11-29 00:16:42','2026-11-29 00:16:42',NULL);

-- suppliers (4 baris)
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (1,'Hendra Wijaya','PT Sinar Otomotif','081234567801','hendra@sinarotomotif.test','Jl. Pemuda No. 12, Semarang',NULL,1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (2,'Dewi Lestari','CV Maju Jaya Auto','081298765402','dewi@majujaya.test','Jl. Gajah Mada No. 45, Semarang',NULL,1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (3,'Agus Prasetyo','UD Prima Audio','082112345603',NULL,'Jl. Veteran No. 8, Pemalang',NULL,1,'2026-11-29 00:16:42','2026-11-29 00:16:42');
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (4,'Rina Kusuma','PT Cahaya Elektrik','085712345604','rina@cahayaelektrik.test','Jl. Pandanaran No. 20, Semarang',NULL,0,'2026-11-29 00:16:42','2026-11-29 00:16:42');

-- purchases (6 baris)
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (1,'PB-20261015-0001',1,1,'2026-10-15',15920000,'received','2026-10-15 14:00:00',NULL,'2026-10-15 10:00:00','2026-10-15 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (2,'PB-20261022-0002',3,1,'2026-10-22',13440000,'received','2026-10-22 14:00:00',NULL,'2026-10-22 10:00:00','2026-10-22 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (3,'PB-20261030-0003',2,1,'2026-10-30',6215000,'received','2026-10-30 14:00:00',NULL,'2026-10-30 10:00:00','2026-10-30 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (4,'PB-20261108-0004',4,1,'2026-11-08',7640000,'received','2026-11-08 14:00:00',NULL,'2026-11-08 10:00:00','2026-11-08 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (5,'PB-20261117-0005',1,1,'2026-11-17',9392000,'received','2026-11-17 14:00:00',NULL,'2026-11-17 10:00:00','2026-11-17 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (6,'PB-20261126-0006',3,1,'2026-11-26',7890000,'draft',NULL,'Pesanan menunggu konfirmasi supplier','2026-11-26 10:00:00','2026-11-26 14:00:00');

-- purchase_items (22 baris)
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (1,1,1,6,1250000,7500000,'2026-10-15 10:00:00','2026-10-15 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (2,1,2,4,1850000,7400000,'2026-10-15 10:00:00','2026-10-15 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (3,1,3,12,85000,1020000,'2026-10-15 10:00:00','2026-10-15 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (4,2,4,10,210000,2100000,'2026-10-22 10:00:00','2026-10-22 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (5,2,5,6,650000,3900000,'2026-10-22 10:00:00','2026-10-22 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (6,2,6,4,780000,3120000,'2026-10-22 10:00:00','2026-10-22 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (7,2,7,6,720000,4320000,'2026-10-22 10:00:00','2026-10-22 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (8,3,8,20,185000,3700000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (9,3,9,8,120000,960000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (10,3,10,40,22000,880000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (11,3,11,15,45000,675000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (12,4,15,8,720000,5760000,'2026-11-08 10:00:00','2026-11-08 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (13,4,16,8,85000,680000,'2026-11-08 10:00:00','2026-11-08 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (14,4,17,10,120000,1200000,'2026-11-08 10:00:00','2026-11-08 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (15,5,12,5,780000,3900000,'2026-11-17 10:00:00','2026-11-17 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (16,5,13,8,340000,2720000,'2026-11-17 10:00:00','2026-11-17 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (17,5,14,10,60000,600000,'2026-11-17 10:00:00','2026-11-17 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (18,5,18,24,68000,1632000,'2026-11-17 10:00:00','2026-11-17 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (19,5,19,30,18000,540000,'2026-11-17 10:00:00','2026-11-17 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (20,6,1,3,1250000,3750000,'2026-11-26 10:00:00','2026-11-26 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (21,6,4,6,210000,1260000,'2026-11-26 10:00:00','2026-11-26 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (22,6,7,4,720000,2880000,'2026-11-26 10:00:00','2026-11-26 10:00:00');

-- sales (36 baris)
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (1,'INV-20261031161300-0001',3,1870000,1900000,30000,'cash','2026-10-31 16:13:00',NULL,'2026-10-31 16:13:00','2026-10-31 16:13:00','Siti Aminah','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (2,'INV-20261101132600-0002',2,1867000,1867000,0,'transfer','2026-11-01 13:26:00',NULL,'2026-11-01 13:26:00','2026-11-01 13:26:00','Rudi Hartono','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (3,'INV-20261102103900-0003',3,1960000,1960000,0,'qris','2026-11-02 10:39:00',NULL,'2026-11-02 10:39:00','2026-11-02 10:39:00','Ahmad Fauzi','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (4,'INV-20261103175200-0004',2,2355000,2400000,45000,'cash','2026-11-03 17:52:00',NULL,'2026-11-03 17:52:00','2026-11-03 17:52:00','Dewi Anggraini','087812345670',25000);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (5,'INV-20261104140500-0005',3,805000,850000,45000,'cash','2026-11-04 14:05:00',NULL,'2026-11-04 14:05:00','2026-11-04 14:05:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (6,'INV-20261105111800-0006',2,185000,185000,0,'transfer','2026-11-05 11:18:00',NULL,'2026-11-05 11:18:00','2026-11-05 11:18:00','Budi Santoso','081234567890',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (7,'INV-20261105183100-0007',3,2575000,2575000,0,'qris','2026-11-05 18:31:00','Pemasangan dilakukan di toko','2026-11-05 18:31:00','2026-11-05 18:31:00','Siti Aminah','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (8,'INV-20261106154400-0008',2,2270000,2300000,30000,'cash','2026-11-06 15:44:00',NULL,'2026-11-06 15:44:00','2026-11-06 15:44:00','Rudi Hartono','085612345678',40000);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (9,'INV-20261107125700-0009',3,980000,1000000,20000,'cash','2026-11-07 12:57:00',NULL,'2026-11-07 12:57:00','2026-11-07 12:57:00','Ahmad Fauzi','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (10,'INV-20261108091000-0010',2,2000000,2000000,0,'transfer','2026-11-08 09:10:00',NULL,'2026-11-08 09:10:00','2026-11-08 09:10:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (11,'INV-20261109162300-0011',3,2588000,2588000,0,'qris','2026-11-09 16:23:00',NULL,'2026-11-09 16:23:00','2026-11-09 16:23:00','Bengkel Maju Motor','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (12,'INV-20261110133600-0012',2,330000,350000,20000,'cash','2026-11-10 13:36:00',NULL,'2026-11-10 13:36:00','2026-11-10 13:36:00','Budi Santoso','081234567890',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (13,'INV-20261110104900-0013',3,2510000,2550000,40000,'cash','2026-11-10 10:49:00',NULL,'2026-11-10 10:49:00','2026-11-10 10:49:00','Siti Aminah','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (14,'INV-20261111170200-0014',2,1960000,1960000,0,'transfer','2026-11-11 17:02:00','Pemasangan dilakukan di toko','2026-11-11 17:02:00','2026-11-11 17:02:00','Rudi Hartono','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (15,'INV-20261112141500-0015',3,135000,135000,0,'qris','2026-11-12 14:15:00',NULL,'2026-11-12 14:15:00','2026-11-12 14:15:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (16,'INV-20261113112800-0016',2,1455000,1500000,45000,'cash','2026-11-13 11:28:00',NULL,'2026-11-13 11:28:00','2026-11-13 11:28:00','Dewi Anggraini','087812345670',20000);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (17,'INV-20261114184100-0017',3,3418000,3450000,32000,'cash','2026-11-14 18:41:00',NULL,'2026-11-14 18:41:00','2026-11-14 18:41:00','Bengkel Maju Motor','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (18,'INV-20261115155400-0018',2,310000,310000,0,'transfer','2026-11-15 15:54:00',NULL,'2026-11-15 15:54:00','2026-11-15 15:54:00','Budi Santoso','081234567890',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (19,'INV-20261115120700-0019',3,1420000,1420000,0,'qris','2026-11-15 12:07:00',NULL,'2026-11-15 12:07:00','2026-11-15 12:07:00','Siti Aminah','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (20,'INV-20261116092000-0020',2,1370000,1400000,30000,'cash','2026-11-16 09:20:00',NULL,'2026-11-16 09:20:00','2026-11-16 09:20:00',NULL,NULL,50000);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (21,'INV-20261117163300-0021',3,895000,900000,5000,'cash','2026-11-17 16:33:00','Pemasangan dilakukan di toko','2026-11-17 16:33:00','2026-11-17 16:33:00','Ahmad Fauzi','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (22,'INV-20261118134600-0022',2,1164000,1164000,0,'transfer','2026-11-18 13:46:00',NULL,'2026-11-18 13:46:00','2026-11-18 13:46:00','Dewi Anggraini','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (23,'INV-20261119105900-0023',3,955000,955000,0,'qris','2026-11-19 10:59:00',NULL,'2026-11-19 10:59:00','2026-11-19 10:59:00','Bengkel Maju Motor','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (24,'INV-20261120171200-0024',2,3260000,3300000,40000,'cash','2026-11-20 17:12:00',NULL,'2026-11-20 17:12:00','2026-11-20 17:12:00','Budi Santoso','081234567890',40000);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (25,'INV-20261120142500-0025',3,1460000,1500000,40000,'cash','2026-11-20 14:25:00',NULL,'2026-11-20 14:25:00','2026-11-20 14:25:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (26,'INV-20261121113800-0026',2,2190000,2190000,0,'transfer','2026-11-21 11:38:00',NULL,'2026-11-21 11:38:00','2026-11-21 11:38:00','Rudi Hartono','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (27,'INV-20261122185100-0027',3,135000,135000,0,'qris','2026-11-22 18:51:00',NULL,'2026-11-22 18:51:00','2026-11-22 18:51:00','Ahmad Fauzi','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (28,'INV-20261123150400-0028',2,480000,500000,20000,'cash','2026-11-23 15:04:00','Pemasangan dilakukan di toko','2026-11-23 15:04:00','2026-11-23 15:04:00','Dewi Anggraini','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (29,'INV-20261124121700-0029',3,2355000,2400000,45000,'cash','2026-11-24 12:17:00',NULL,'2026-11-24 12:17:00','2026-11-24 12:17:00','Bengkel Maju Motor','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (30,'INV-20261125093000-0030',2,105000,105000,0,'transfer','2026-11-25 09:30:00',NULL,'2026-11-25 09:30:00','2026-11-25 09:30:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (31,'INV-20261125164300-0031',3,630000,630000,0,'qris','2026-11-25 16:43:00',NULL,'2026-11-25 16:43:00','2026-11-25 16:43:00','Siti Aminah','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (32,'INV-20261126135600-0032',2,2250000,2250000,0,'cash','2026-11-26 13:56:00',NULL,'2026-11-26 13:56:00','2026-11-26 13:56:00','Rudi Hartono','085612345678',10000);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (33,'INV-20261127100900-0033',3,225000,250000,25000,'cash','2026-11-27 10:09:00',NULL,'2026-11-27 10:09:00','2026-11-27 10:09:00','Ahmad Fauzi','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (34,'INV-20261128172200-0034',2,1390000,1390000,0,'transfer','2026-11-28 17:22:00',NULL,'2026-11-28 17:22:00','2026-11-28 17:22:00','Dewi Anggraini','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (35,'INV-20261129143500-0035',3,1865000,1865000,0,'qris','2026-11-29 14:35:00','Pemasangan dilakukan di toko','2026-11-29 14:35:00','2026-11-29 14:35:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (36,'INV-20261129114800-0036',2,1040000,1050000,10000,'cash','2026-11-29 11:48:00',NULL,'2026-11-29 11:48:00','2026-11-29 11:48:00','Budi Santoso','081234567890',10000);

-- sale_items (72 baris)
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (1,1,5,1,890000,890000,'2026-10-31 16:13:00','2026-10-31 16:13:00',650000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (2,1,7,1,980000,980000,'2026-10-31 16:13:00','2026-10-31 16:13:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (3,2,17,1,185000,185000,'2026-11-01 13:26:00','2026-11-01 13:26:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (4,2,1,1,1650000,1650000,'2026-11-01 13:26:00','2026-11-01 13:26:00',1250000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (5,2,19,1,32000,32000,'2026-11-01 13:26:00','2026-11-01 13:26:00',18000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (6,3,7,2,980000,1960000,'2026-11-02 10:39:00','2026-11-02 10:39:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (7,4,3,2,140000,280000,'2026-11-03 17:52:00','2026-11-03 17:52:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (8,4,6,2,1050000,2100000,'2026-11-03 17:52:00','2026-11-03 17:52:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (9,5,13,1,495000,495000,'2026-11-04 14:05:00','2026-11-04 14:05:00',340000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (10,5,16,1,135000,135000,'2026-11-04 14:05:00','2026-11-04 14:05:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (11,5,9,1,175000,175000,'2026-11-04 14:05:00','2026-11-04 14:05:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (12,6,17,1,185000,185000,'2026-11-05 11:18:00','2026-11-05 11:18:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (13,7,2,1,2400000,2400000,'2026-11-05 18:31:00','2026-11-05 18:31:00',1850000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (14,7,9,1,175000,175000,'2026-11-05 18:31:00','2026-11-05 18:31:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (15,8,17,2,185000,370000,'2026-11-06 15:44:00','2026-11-06 15:44:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (16,8,5,1,890000,890000,'2026-11-06 15:44:00','2026-11-06 15:44:00',650000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (17,8,6,1,1050000,1050000,'2026-11-06 15:44:00','2026-11-06 15:44:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (18,9,7,1,980000,980000,'2026-11-07 12:57:00','2026-11-07 12:57:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (19,10,15,2,895000,1790000,'2026-11-08 09:10:00','2026-11-08 09:10:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (20,10,18,2,105000,210000,'2026-11-08 09:10:00','2026-11-08 09:10:00',68000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (21,11,10,1,38000,38000,'2026-11-09 16:23:00','2026-11-09 16:23:00',22000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (22,11,11,2,75000,150000,'2026-11-09 16:23:00','2026-11-09 16:23:00',45000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (23,11,2,1,2400000,2400000,'2026-11-09 16:23:00','2026-11-09 16:23:00',1850000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (24,12,14,3,110000,330000,'2026-11-10 13:36:00','2026-11-10 13:36:00',60000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (25,13,18,2,105000,210000,'2026-11-10 10:49:00','2026-11-10 10:49:00',68000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (26,13,12,2,1150000,2300000,'2026-11-10 10:49:00','2026-11-10 10:49:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (27,14,15,1,895000,895000,'2026-11-11 17:02:00','2026-11-11 17:02:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (28,14,5,1,890000,890000,'2026-11-11 17:02:00','2026-11-11 17:02:00',650000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (29,14,9,1,175000,175000,'2026-11-11 17:02:00','2026-11-11 17:02:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (30,15,16,1,135000,135000,'2026-11-12 14:15:00','2026-11-12 14:15:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (31,16,7,1,980000,980000,'2026-11-13 11:28:00','2026-11-13 11:28:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (32,16,13,1,495000,495000,'2026-11-13 11:28:00','2026-11-13 11:28:00',340000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (33,17,7,1,980000,980000,'2026-11-14 18:41:00','2026-11-14 18:41:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (34,17,10,1,38000,38000,'2026-11-14 18:41:00','2026-11-14 18:41:00',22000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (35,17,2,1,2400000,2400000,'2026-11-14 18:41:00','2026-11-14 18:41:00',1850000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (36,18,4,1,310000,310000,'2026-11-15 15:54:00','2026-11-15 15:54:00',210000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (37,19,12,1,1150000,1150000,'2026-11-15 12:07:00','2026-11-15 12:07:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (38,19,16,2,135000,270000,'2026-11-15 12:07:00','2026-11-15 12:07:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (39,20,8,1,265000,265000,'2026-11-16 09:20:00','2026-11-16 09:20:00',185000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (40,20,7,1,980000,980000,'2026-11-16 09:20:00','2026-11-16 09:20:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (41,20,9,1,175000,175000,'2026-11-16 09:20:00','2026-11-16 09:20:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (42,21,15,1,895000,895000,'2026-11-17 16:33:00','2026-11-17 16:33:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (43,22,10,3,38000,114000,'2026-11-18 13:46:00','2026-11-18 13:46:00',22000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (44,22,6,1,1050000,1050000,'2026-11-18 13:46:00','2026-11-18 13:46:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (45,23,18,3,105000,315000,'2026-11-19 10:59:00','2026-11-19 10:59:00',68000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (46,23,3,3,140000,420000,'2026-11-19 10:59:00','2026-11-19 10:59:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (47,23,14,2,110000,220000,'2026-11-19 10:59:00','2026-11-19 10:59:00',60000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (48,24,1,2,1650000,3300000,'2026-11-20 17:12:00','2026-11-20 17:12:00',1250000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (49,25,12,1,1150000,1150000,'2026-11-20 14:25:00','2026-11-20 14:25:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (50,25,4,1,310000,310000,'2026-11-20 14:25:00','2026-11-20 14:25:00',210000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (51,26,3,3,140000,420000,'2026-11-21 11:38:00','2026-11-21 11:38:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (52,26,4,2,310000,620000,'2026-11-21 11:38:00','2026-11-21 11:38:00',210000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (53,26,12,1,1150000,1150000,'2026-11-21 11:38:00','2026-11-21 11:38:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (54,27,16,1,135000,135000,'2026-11-22 18:51:00','2026-11-22 18:51:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (55,28,17,2,185000,370000,'2026-11-23 15:04:00','2026-11-23 15:04:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (56,28,14,1,110000,110000,'2026-11-23 15:04:00','2026-11-23 15:04:00',60000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (57,29,12,1,1150000,1150000,'2026-11-24 12:17:00','2026-11-24 12:17:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (58,29,4,1,310000,310000,'2026-11-24 12:17:00','2026-11-24 12:17:00',210000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (59,29,15,1,895000,895000,'2026-11-24 12:17:00','2026-11-24 12:17:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (60,30,18,1,105000,105000,'2026-11-25 09:30:00','2026-11-25 09:30:00',68000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (61,31,3,2,140000,280000,'2026-11-25 16:43:00','2026-11-25 16:43:00',85000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (62,31,9,2,175000,350000,'2026-11-25 16:43:00','2026-11-25 16:43:00',120000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (63,32,14,2,110000,220000,'2026-11-26 13:56:00','2026-11-26 13:56:00',60000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (64,32,12,1,1150000,1150000,'2026-11-26 13:56:00','2026-11-26 13:56:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (65,32,5,1,890000,890000,'2026-11-26 13:56:00','2026-11-26 13:56:00',650000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (66,33,11,3,75000,225000,'2026-11-27 10:09:00','2026-11-27 10:09:00',45000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (67,34,13,1,495000,495000,'2026-11-28 17:22:00','2026-11-28 17:22:00',340000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (68,34,15,1,895000,895000,'2026-11-28 17:22:00','2026-11-28 17:22:00',720000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (69,35,12,1,1150000,1150000,'2026-11-29 14:35:00','2026-11-29 14:35:00',780000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (70,35,13,1,495000,495000,'2026-11-29 14:35:00','2026-11-29 14:35:00',340000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (71,35,14,2,110000,220000,'2026-11-29 14:35:00','2026-11-29 14:35:00',60000);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`) VALUES (72,36,6,1,1050000,1050000,'2026-11-29 11:48:00','2026-11-29 11:48:00',780000);

-- expenses (11 baris)
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (1,1,'EXP-20261101-001','Listrik','Tagihan listrik toko bulan lalu',850000,'2026-11-01','transfer',NULL,'2026-11-01 11:00:00','2026-11-01 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (2,1,'EXP-20261101-002','Internet','Langganan internet toko',350000,'2026-11-01','transfer',NULL,'2026-11-01 11:00:00','2026-11-01 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (3,1,'EXP-20261103-003','Gaji','Gaji karyawan kasir',3500000,'2026-11-03','transfer',NULL,'2026-11-03 11:00:00','2026-11-03 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (4,1,'EXP-20261105-004','Perlengkapan Toko','Kertas nota dan alat tulis',185000,'2026-11-05','cash',NULL,'2026-11-05 11:00:00','2026-11-05 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (5,1,'EXP-20261109-005','Transportasi','Ongkos kirim barang dari supplier',120000,'2026-11-09','cash',NULL,'2026-11-09 11:00:00','2026-11-09 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (6,1,'EXP-20261112-006','Air','Tagihan air',95000,'2026-11-12','cash',NULL,'2026-11-12 11:00:00','2026-11-12 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (7,1,'EXP-20261114-007','Perawatan','Servis AC dan kebersihan ruko',250000,'2026-11-14','cash',NULL,'2026-11-14 11:00:00','2026-11-14 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (8,1,'EXP-20261118-008','Lainnya','Konsumsi pelanggan dan tamu',75000,'2026-11-18','cash',NULL,'2026-11-18 11:00:00','2026-11-18 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (9,1,'EXP-20261120-009','Perlengkapan Toko','Rak etalase tambahan',650000,'2026-11-20','qris',NULL,'2026-11-20 11:00:00','2026-11-20 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (10,1,'EXP-20261123-010','Transportasi','Bensin pengantaran barang',100000,'2026-11-23','cash',NULL,'2026-11-23 11:00:00','2026-11-23 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (11,1,'EXP-20261127-011','Listrik','Token listrik tambahan',200000,'2026-11-27','qris',NULL,'2026-11-27 11:00:00','2026-11-27 11:00:00');

-- stock_movements (4 baris)
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (1,15,1,'keluar',1,10,9,'manual','MAN-20261102163000','Barang rusak saat pemasangan','2026-11-02 16:30:00','2026-11-02 16:30:00');
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (2,10,1,'masuk',2,53,55,'manual','MAN-20261115163000','Koreksi hasil stok opname','2026-11-15 16:30:00','2026-11-15 16:30:00');
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (3,16,1,'keluar',1,3,2,'manual','MAN-20261121163000','Dipakai untuk demo di etalase','2026-11-21 16:30:00','2026-11-21 16:30:00');
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (4,3,1,'masuk',5,13,18,'manual','MAN-20261125163000','Retur dari pelanggan','2026-11-25 16:30:00','2026-11-25 16:30:00');

SET FOREIGN_KEY_CHECKS=1;
