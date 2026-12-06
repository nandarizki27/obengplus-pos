-- ============================================================
-- Rahayu Gemilang Sejahtera POS: struktur database + data dummy (siap impor)
-- Cocok untuk MySQL 5.7+/8 dan MariaDB 10.3+ (phpMyAdmin/XAMPP).
-- Buat database kosong (mis. rgs_pos), pilih database itu, lalu Import file ini.
-- Login demo (password semua: password):
--   admin@rgs.test, kasir1@rgs.test, kasir2@rgs.test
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

DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`name` varchar(255) NOT NULL
  ,`description` text
  ,`price` decimal(15,2) NOT NULL
  ,`is_active` tinyint(1) NOT NULL DEFAULT 1
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`sale_id` bigint unsigned NOT NULL
  ,`product_id` bigint unsigned DEFAULT NULL
  ,`service_id` bigint unsigned DEFAULT NULL
  ,`item_name` varchar(255) DEFAULT NULL
  ,`quantity` int unsigned NOT NULL
  ,`unit_price` decimal(15,2) NOT NULL
  ,`unit_cost` decimal(15,2) DEFAULT NULL
  ,`subtotal` decimal(15,2) NOT NULL
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,KEY `sale_items_sale_id_foreign` (`sale_id`)
  ,KEY `sale_items_product_id_foreign` (`product_id`)
  ,KEY `sale_items_service_id_foreign` (`service_id`)
  ,CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
  ,CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
  ,CONSTRAINT `sale_items_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT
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

DROP TABLE IF EXISTS `expense_categories`;
CREATE TABLE `expense_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT
  ,`name` varchar(255) NOT NULL
  ,`created_at` timestamp NULL DEFAULT NULL
  ,`updated_at` timestamp NULL DEFAULT NULL
  ,PRIMARY KEY (`id`)
  ,UNIQUE KEY `expense_categories_name_unique` (`name`)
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
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (18,'2026_12_02_000001_create_services_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (19,'2026_12_02_000002_add_service_to_sale_items_table',1);
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES (20,'2026_12_02_000003_create_expense_categories_table',1);

-- users (4 baris)
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (1,'Nanda Rizki Ramadhan','admin@rgs.test','2026-12-07 05:53:31','$2y$12$q06Ijqs8GU76aZhW0OKePeq/DPA0X7eU.o6zKGKlIkp.QcUn0krke',NULL,'2026-12-07 05:53:31','2026-12-07 05:53:31','admin',1);
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (2,'Sari Kasir','kasir1@rgs.test','2026-12-07 05:53:31','$2y$12$q06Ijqs8GU76aZhW0OKePeq/DPA0X7eU.o6zKGKlIkp.QcUn0krke',NULL,'2026-12-07 05:53:31','2026-12-07 05:53:31','kasir',1);
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (3,'Dimas Pratama','kasir2@rgs.test','2026-12-07 05:53:31','$2y$12$q06Ijqs8GU76aZhW0OKePeq/DPA0X7eU.o6zKGKlIkp.QcUn0krke',NULL,'2026-12-07 05:53:31','2026-12-07 05:53:31','kasir',1);
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`,`role`,`is_active`) VALUES (4,'Budi Santoso','kasir3@rgs.test','2026-12-07 05:53:31','$2y$12$q06Ijqs8GU76aZhW0OKePeq/DPA0X7eU.o6zKGKlIkp.QcUn0krke',NULL,'2026-12-07 05:53:31','2026-12-07 05:53:31','kasir',0);

-- categories (6 baris)
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (1,'Disinfektan & Antiseptik','Disinfektan, antiseptik, alkohol, dan hand sanitizer',1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (2,'Pembersih Lantai & Permukaan','Pembersih lantai, kaca, toilet, dan permukaan',1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (3,'Peralatan Pel & Sapu','Mop, kain pel, sapu, dan troli cleaning service',1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (4,'Perlengkapan Sanitasi','Tisu, paper towel, dan sabun cuci tangan',1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (5,'APD & Sarung Tangan','Masker, sarung tangan, dan apron sekali pakai',1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `categories` (`id`,`name`,`description`,`is_active`,`created_at`,`updated_at`) VALUES (6,'Pengelolaan Limbah','Kantong sampah medis, tempat sampah, dan safety box',1,'2026-12-07 05:53:31','2026-12-07 05:53:31');

-- expense_categories (8 baris)
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (1,'Listrik','2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (2,'Air','2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (3,'Internet','2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (4,'Transportasi','2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (5,'Perlengkapan Toko','2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (6,'Gaji','2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (7,'Perawatan','2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `expense_categories` (`id`,`name`,`created_at`,`updated_at`) VALUES (8,'Lainnya','2026-12-07 05:53:31','2026-12-07 05:53:31');

-- services (0 baris)

-- products (20 baris)
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (1,1,'DIS-001','Disinfektan Hospital Grade 5 L','Wipol Pro','Jerigen 5 L',95000,135000,24,8,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (2,1,'DIS-002','Antiseptik Chlorhexidine 4% 1 L','Hibiscrub','Botol 1 L',110000,155000,18,6,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (3,1,'DIS-003','Hand Sanitizer Gel 500 ml','Dettol','Botol pump 500 ml',32000,52000,60,20,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (4,1,'DIS-004','Cairan Alkohol 70% 5 L','OneMed','Jerigen 5 L',120000,170000,14,6,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (5,2,'LNT-001','Pembersih Lantai Antibakteri 5 L','SOS','Jerigen 5 L',58000,89000,30,10,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (6,2,'LNT-002','Pembersih Kaca & Permukaan 1 L','Mr Muscle','Botol 1 L',24000,39000,36,12,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (7,2,'LNT-003','Pembersih Toilet 1 L','Harpic','Botol 1 L',21000,35000,40,12,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (8,3,'PEL-001','Mop Microfiber Set + Ember Peras','Kleenco','Set',185000,265000,19,5,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (9,3,'PEL-002','Kain Pel Microfiber 40 cm (Refill)','Kleenco','Pcs',28000,45000,45,15,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (10,3,'PEL-003','Sapu Lantai Nylon Gagang Panjang','Lion Star','Pcs',22000,38000,38,10,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (11,3,'PEL-004','Troli Cleaning Service 2 Ember','Kleenco','Unit',1250000,1650000,13,2,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (12,4,'SAN-001','Tisu Toilet Jumbo Roll Isi 12','Nice','Karton',68000,98000,22,8,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (13,4,'SAN-002','Sabun Cuci Tangan Antiseptik 5 L','Lifebuoy','Jerigen 5 L',85000,125000,5,6,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (14,4,'SAN-003','Paper Towel Interfold Isi 20','Paseo','Karton',74000,110000,16,6,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (15,5,'APD-001','Masker Medis 3 Ply (Box 50)','Sensi','Box 50 pcs',24000,38000,80,30,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (16,5,'APD-002','Sarung Tangan Nitrile M (Box 100)','Sensi','Box 100 pcs',62000,92000,50,20,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (17,5,'APD-003','Apron Plastik Sekali Pakai (Isi 100)','OneMed','Pak',48000,75000,5,6,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (18,6,'LMB-001','Kantong Sampah Medis Kuning 60x80 (Isi 50)','Medibag','Pak',42000,68000,35,12,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (19,6,'LMB-002','Tempat Sampah Injak 50 L','Lion Star','Unit',145000,215000,29,4,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',1,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);
INSERT INTO `products` (`id`,`category_id`,`sku`,`name`,`brand`,`compatible_vehicle`,`purchase_price`,`selling_price`,`stock`,`minimum_stock`,`description`,`is_active`,`created_at`,`updated_at`,`image`) VALUES (20,6,'LMB-003','Safety Box Limbah Tajam 5 L (Lama)','OneMed','Pcs',9000,15000,0,10,'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',0,'2026-12-07 05:53:31','2026-12-07 05:53:31',NULL);

-- suppliers (4 baris)
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (1,'Hendra Wijaya','PT Medika Sanitasi Nusantara','081234567801','hendra@medikasanitasi.test','Jl. Raya Industri No. 12, Jakarta Timur',NULL,1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (2,'Dewi Lestari','CV Bersih Sehat Abadi','081298765402','dewi@bersihsehat.test','Jl. Gajah Mada No. 45, Semarang',NULL,1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (3,'Agus Prasetyo','UD Prima Kimia','082112345603',NULL,'Jl. Rungkut Industri No. 8, Surabaya',NULL,1,'2026-12-07 05:53:31','2026-12-07 05:53:31');
INSERT INTO `suppliers` (`id`,`name`,`company_name`,`phone`,`email`,`address`,`notes`,`is_active`,`created_at`,`updated_at`) VALUES (4,'Rina Kusuma','PT Alkes Mitra Utama','085712345604','rina@alkesmitra.test','Jl. Pandanaran No. 20, Semarang',NULL,0,'2026-12-07 05:53:31','2026-12-07 05:53:31');

-- purchases (6 baris)
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (1,'PB-20261023-0001',1,1,'2026-10-23',1394000,'received','2026-10-23 14:00:00',NULL,'2026-10-23 10:00:00','2026-10-23 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (2,'PB-20261030-0002',3,1,'2026-10-30',1770000,'received','2026-10-30 14:00:00',NULL,'2026-10-30 10:00:00','2026-10-30 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (3,'PB-20261107-0003',2,1,'2026-11-07',23554000,'received','2026-11-07 14:00:00',NULL,'2026-11-07 10:00:00','2026-11-07 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (4,'PB-20261116-0004',4,1,'2026-11-16',1168000,'received','2026-11-16 14:00:00',NULL,'2026-11-16 10:00:00','2026-11-16 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (5,'PB-20261125-0005',1,1,'2026-11-25',7118000,'received','2026-11-25 14:00:00',NULL,'2026-11-25 10:00:00','2026-11-25 14:00:00');
INSERT INTO `purchases` (`id`,`purchase_number`,`supplier_id`,`user_id`,`purchase_date`,`total`,`status`,`received_at`,`notes`,`created_at`,`updated_at`) VALUES (6,'PB-20261204-0006',3,1,'2026-12-04',1089000,'draft',NULL,'Pesanan menunggu konfirmasi supplier','2026-12-04 10:00:00','2026-12-04 14:00:00');

-- purchase_items (22 baris)
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (1,1,1,6,95000,570000,'2026-10-23 10:00:00','2026-10-23 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (2,1,2,4,110000,440000,'2026-10-23 10:00:00','2026-10-23 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (3,1,3,12,32000,384000,'2026-10-23 10:00:00','2026-10-23 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (4,2,4,10,120000,1200000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (5,2,5,6,58000,348000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (6,2,6,4,24000,96000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (7,2,7,6,21000,126000,'2026-10-30 10:00:00','2026-10-30 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (8,3,8,20,185000,3700000,'2026-11-07 10:00:00','2026-11-07 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (9,3,9,8,28000,224000,'2026-11-07 10:00:00','2026-11-07 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (10,3,10,40,22000,880000,'2026-11-07 10:00:00','2026-11-07 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (11,3,11,15,1250000,18750000,'2026-11-07 10:00:00','2026-11-07 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (12,4,15,8,24000,192000,'2026-11-16 10:00:00','2026-11-16 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (13,4,16,8,62000,496000,'2026-11-16 10:00:00','2026-11-16 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (14,4,17,10,48000,480000,'2026-11-16 10:00:00','2026-11-16 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (15,5,12,5,68000,340000,'2026-11-25 10:00:00','2026-11-25 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (16,5,13,8,85000,680000,'2026-11-25 10:00:00','2026-11-25 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (17,5,14,10,74000,740000,'2026-11-25 10:00:00','2026-11-25 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (18,5,18,24,42000,1008000,'2026-11-25 10:00:00','2026-11-25 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (19,5,19,30,145000,4350000,'2026-11-25 10:00:00','2026-11-25 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (20,6,1,3,95000,285000,'2026-12-04 10:00:00','2026-12-04 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (21,6,4,6,120000,720000,'2026-12-04 10:00:00','2026-12-04 10:00:00');
INSERT INTO `purchase_items` (`id`,`purchase_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`) VALUES (22,6,7,4,21000,84000,'2026-12-04 10:00:00','2026-12-04 10:00:00');

-- sales (36 baris)
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (1,'INV-20261108161300-0001',3,194000,200000,6000,'cash','2026-11-08 16:13:00',NULL,'2026-11-08 16:13:00','2026-11-08 16:13:00','Klinik Pratama Medika','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (2,'INV-20261109132600-0002',2,425000,425000,0,'transfer','2026-11-09 13:26:00',NULL,'2026-11-09 13:26:00','2026-11-09 13:26:00','RSIA Kasih Bunda','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (3,'INV-20261110103900-0003',3,70000,70000,0,'qris','2026-11-10 10:39:00',NULL,'2026-11-10 10:39:00','2026-11-10 10:39:00','Lab Klinik Husada','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (4,'INV-20261111175200-0004',2,182000,200000,18000,'cash','2026-11-11 17:52:00',NULL,'2026-11-11 17:52:00','2026-11-11 17:52:00','Apotek Sehat Farma','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (5,'INV-20261112140500-0005',3,1867000,1900000,33000,'cash','2026-11-12 14:05:00',NULL,'2026-11-12 14:05:00','2026-11-12 14:05:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (6,'INV-20261113111800-0006',2,45000,45000,0,'transfer','2026-11-13 11:18:00',NULL,'2026-11-13 11:18:00','2026-11-13 11:18:00','RS Sehat Sentosa','081234567890',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (7,'INV-20261113183100-0007',3,230000,230000,0,'qris','2026-11-13 18:31:00','Pengiriman ke lokasi pelanggan','2026-11-13 18:31:00','2026-11-13 18:31:00','Klinik Pratama Medika','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (8,'INV-20261114154400-0008',2,374000,400000,26000,'cash','2026-11-14 15:44:00',NULL,'2026-11-14 15:44:00','2026-11-14 15:44:00','RSIA Kasih Bunda','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (9,'INV-20261115125700-0009',3,39000,50000,11000,'cash','2026-11-15 12:57:00',NULL,'2026-11-15 12:57:00','2026-11-15 12:57:00','Lab Klinik Husada','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (10,'INV-20261116091000-0010',2,260000,260000,0,'transfer','2026-11-16 09:10:00',NULL,'2026-11-16 09:10:00','2026-11-16 09:10:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (11,'INV-20261117162300-0011',3,356000,356000,0,'qris','2026-11-17 16:23:00',NULL,'2026-11-17 16:23:00','2026-11-17 16:23:00','Puskesmas Mekar Jaya','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (12,'INV-20261118133600-0012',2,1620000,1650000,30000,'cash','2026-11-18 13:36:00',NULL,'2026-11-18 13:36:00','2026-11-18 13:36:00','RS Sehat Sentosa','081234567890',30000);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (13,'INV-20261118104900-0013',3,246000,250000,4000,'cash','2026-11-18 10:49:00',NULL,'2026-11-18 10:49:00','2026-11-18 10:49:00','Klinik Pratama Medika','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (14,'INV-20261119170200-0014',2,301000,301000,0,'transfer','2026-11-19 17:02:00','Pengiriman ke lokasi pelanggan','2026-11-19 17:02:00','2026-11-19 17:02:00','RSIA Kasih Bunda','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (15,'INV-20261120141500-0015',3,45000,45000,0,'qris','2026-11-20 14:15:00',NULL,'2026-11-20 14:15:00','2026-11-20 14:15:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (16,'INV-20261121112800-0016',2,381000,400000,19000,'cash','2026-11-21 11:28:00',NULL,'2026-11-21 11:28:00','2026-11-21 11:28:00','Apotek Sehat Farma','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (17,'INV-20261122184100-0017',3,441000,450000,9000,'cash','2026-11-22 18:41:00',NULL,'2026-11-22 18:41:00','2026-11-22 18:41:00','Puskesmas Mekar Jaya','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (18,'INV-20261123155400-0018',2,76000,76000,0,'transfer','2026-11-23 15:54:00',NULL,'2026-11-23 15:54:00','2026-11-23 15:54:00','RS Sehat Sentosa','081234567890',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (19,'INV-20261123120700-0019',3,325000,325000,0,'qris','2026-11-23 12:07:00',NULL,'2026-11-23 12:07:00','2026-11-23 12:07:00','Klinik Pratama Medika','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (20,'INV-20261124092000-0020',2,455000,500000,45000,'cash','2026-11-24 09:20:00',NULL,'2026-11-24 09:20:00','2026-11-24 09:20:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (21,'INV-20261125163300-0021',3,70000,100000,30000,'cash','2026-11-25 16:33:00','Pengiriman ke lokasi pelanggan','2026-11-25 16:33:00','2026-11-25 16:33:00','Lab Klinik Husada','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (22,'INV-20261126134600-0022',2,179000,179000,0,'transfer','2026-11-26 13:46:00',NULL,'2026-11-26 13:46:00','2026-11-26 13:46:00','Apotek Sehat Farma','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (23,'INV-20261127105900-0023',3,269000,269000,0,'qris','2026-11-27 10:59:00',NULL,'2026-11-27 10:59:00','2026-11-27 10:59:00','Puskesmas Mekar Jaya','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (24,'INV-20261128171200-0024',2,68000,100000,32000,'cash','2026-11-28 17:12:00',NULL,'2026-11-28 17:12:00','2026-11-28 17:12:00','RS Sehat Sentosa','081234567890',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (25,'INV-20261128142500-0025',3,214000,250000,36000,'cash','2026-11-28 14:25:00',NULL,'2026-11-28 14:25:00','2026-11-28 14:25:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (26,'INV-20261129113800-0026',2,350000,350000,0,'transfer','2026-11-29 11:38:00',NULL,'2026-11-29 11:38:00','2026-11-29 11:38:00','RSIA Kasih Bunda','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (27,'INV-20261130185100-0027',3,170000,170000,0,'qris','2026-11-30 18:51:00',NULL,'2026-11-30 18:51:00','2026-11-30 18:51:00','Lab Klinik Husada','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (28,'INV-20261201150400-0028',2,274000,300000,26000,'cash','2026-12-01 15:04:00','Pengiriman ke lokasi pelanggan','2026-12-01 15:04:00','2026-12-01 15:04:00','Apotek Sehat Farma','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (29,'INV-20261202121700-0029',3,265000,300000,35000,'cash','2026-12-02 12:17:00',NULL,'2026-12-02 12:17:00','2026-12-02 12:17:00','Puskesmas Mekar Jaya','081911122233',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (30,'INV-20261203093000-0030',2,110000,110000,0,'transfer','2026-12-03 09:30:00',NULL,'2026-12-03 09:30:00','2026-12-03 09:30:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (31,'INV-20261203164300-0031',3,438000,438000,0,'qris','2026-12-03 16:43:00',NULL,'2026-12-03 16:43:00','2026-12-03 16:43:00','Klinik Pratama Medika','082145678901',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (32,'INV-20261204135600-0032',2,382000,400000,18000,'cash','2026-12-04 13:56:00',NULL,'2026-12-04 13:56:00','2026-12-04 13:56:00','RSIA Kasih Bunda','085612345678',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (33,'INV-20261205100900-0033',3,68000,100000,32000,'cash','2026-12-05 10:09:00',NULL,'2026-12-05 10:09:00','2026-12-05 10:09:00','Lab Klinik Husada','081377788899',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (34,'INV-20261206172200-0034',2,194000,194000,0,'transfer','2026-12-06 17:22:00',NULL,'2026-12-06 17:22:00','2026-12-06 17:22:00','Apotek Sehat Farma','087812345670',0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (35,'INV-20261207143500-0035',3,386000,386000,0,'qris','2026-12-07 14:35:00','Pengiriman ke lokasi pelanggan','2026-12-07 14:35:00','2026-12-07 14:35:00',NULL,NULL,0);
INSERT INTO `sales` (`id`,`invoice_number`,`user_id`,`total`,`paid_amount`,`change_amount`,`payment_method`,`sale_date`,`notes`,`created_at`,`updated_at`,`customer_name`,`customer_phone`,`discount`) VALUES (36,'INV-20261207114800-0036',2,155000,200000,45000,'cash','2026-12-07 11:48:00',NULL,'2026-12-07 11:48:00','2026-12-07 11:48:00','RS Sehat Sentosa','081234567890',0);

-- sale_items (72 baris)
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (1,1,5,1,89000,89000,'2026-11-08 16:13:00','2026-11-08 16:13:00',58000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (2,1,7,3,35000,105000,'2026-11-08 16:13:00','2026-11-08 16:13:00',21000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (3,2,17,1,75000,75000,'2026-11-09 13:26:00','2026-11-09 13:26:00',48000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (4,2,1,1,135000,135000,'2026-11-09 13:26:00','2026-11-09 13:26:00',95000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (5,2,19,1,215000,215000,'2026-11-09 13:26:00','2026-11-09 13:26:00',145000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (6,3,7,2,35000,70000,'2026-11-10 10:39:00','2026-11-10 10:39:00',21000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (7,4,3,2,52000,104000,'2026-11-11 17:52:00','2026-11-11 17:52:00',32000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (8,4,6,2,39000,78000,'2026-11-11 17:52:00','2026-11-11 17:52:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (9,5,11,1,1650000,1650000,'2026-11-12 14:05:00','2026-11-12 14:05:00',1250000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (10,5,13,1,125000,125000,'2026-11-12 14:05:00','2026-11-12 14:05:00',85000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (11,5,16,1,92000,92000,'2026-11-12 14:05:00','2026-11-12 14:05:00',62000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (12,6,9,1,45000,45000,'2026-11-13 11:18:00','2026-11-13 11:18:00',28000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (13,7,17,1,75000,75000,'2026-11-13 18:31:00','2026-11-13 18:31:00',48000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (14,7,2,1,155000,155000,'2026-11-13 18:31:00','2026-11-13 18:31:00',110000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (15,8,9,3,45000,135000,'2026-11-14 15:44:00','2026-11-14 15:44:00',28000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (16,8,17,2,75000,150000,'2026-11-14 15:44:00','2026-11-14 15:44:00',48000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (17,8,5,1,89000,89000,'2026-11-14 15:44:00','2026-11-14 15:44:00',58000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (18,9,6,1,39000,39000,'2026-11-15 12:57:00','2026-11-15 12:57:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (19,10,2,1,155000,155000,'2026-11-16 09:10:00','2026-11-16 09:10:00',110000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (20,10,7,3,35000,105000,'2026-11-16 09:10:00','2026-11-16 09:10:00',21000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (21,11,15,3,38000,114000,'2026-11-17 16:23:00','2026-11-17 16:23:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (22,11,18,3,68000,204000,'2026-11-17 16:23:00','2026-11-17 16:23:00',42000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (23,11,10,1,38000,38000,'2026-11-17 16:23:00','2026-11-17 16:23:00',22000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (24,12,11,1,1650000,1650000,'2026-11-18 13:36:00','2026-11-18 13:36:00',1250000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (25,13,14,1,110000,110000,'2026-11-18 10:49:00','2026-11-18 10:49:00',74000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (26,13,18,2,68000,136000,'2026-11-18 10:49:00','2026-11-18 10:49:00',42000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (27,14,12,1,98000,98000,'2026-11-19 17:02:00','2026-11-19 17:02:00',68000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (28,14,15,3,38000,114000,'2026-11-19 17:02:00','2026-11-19 17:02:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (29,14,5,1,89000,89000,'2026-11-19 17:02:00','2026-11-19 17:02:00',58000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (30,15,9,1,45000,45000,'2026-11-20 14:15:00','2026-11-20 14:15:00',28000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (31,16,16,3,92000,276000,'2026-11-21 11:28:00','2026-11-21 11:28:00',62000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (32,16,7,3,35000,105000,'2026-11-21 11:28:00','2026-11-21 11:28:00',21000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (33,17,13,2,125000,250000,'2026-11-22 18:41:00','2026-11-22 18:41:00',85000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (34,17,3,3,52000,156000,'2026-11-22 18:41:00','2026-11-22 18:41:00',32000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (35,17,7,1,35000,35000,'2026-11-22 18:41:00','2026-11-22 18:41:00',21000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (36,18,10,2,38000,76000,'2026-11-23 15:54:00','2026-11-23 15:54:00',22000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (37,19,2,1,155000,155000,'2026-11-23 12:07:00','2026-11-23 12:07:00',110000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (38,19,4,1,170000,170000,'2026-11-23 12:07:00','2026-11-23 12:07:00',120000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (39,20,12,1,98000,98000,'2026-11-24 09:20:00','2026-11-24 09:20:00',68000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (40,20,16,1,92000,92000,'2026-11-24 09:20:00','2026-11-24 09:20:00',62000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (41,20,8,1,265000,265000,'2026-11-24 09:20:00','2026-11-24 09:20:00',185000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (42,21,7,2,35000,70000,'2026-11-25 16:33:00','2026-11-25 16:33:00',21000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (43,22,9,2,45000,90000,'2026-11-26 13:46:00','2026-11-26 13:46:00',28000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (44,22,5,1,89000,89000,'2026-11-26 13:46:00','2026-11-26 13:46:00',58000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (45,23,15,3,38000,114000,'2026-11-27 10:59:00','2026-11-27 10:59:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (46,23,10,1,38000,38000,'2026-11-27 10:59:00','2026-11-27 10:59:00',22000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (47,23,6,3,39000,117000,'2026-11-27 10:59:00','2026-11-27 10:59:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (48,24,18,1,68000,68000,'2026-11-28 17:12:00','2026-11-28 17:12:00',42000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (49,25,3,2,52000,104000,'2026-11-28 14:25:00','2026-11-28 14:25:00',32000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (50,25,14,1,110000,110000,'2026-11-28 14:25:00','2026-11-28 14:25:00',74000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (51,26,1,1,135000,135000,'2026-11-29 11:38:00','2026-11-29 11:38:00',95000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (52,26,6,3,39000,117000,'2026-11-29 11:38:00','2026-11-29 11:38:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (53,26,12,1,98000,98000,'2026-11-29 11:38:00','2026-11-29 11:38:00',68000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (54,27,4,1,170000,170000,'2026-11-30 18:51:00','2026-11-30 18:51:00',120000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (55,28,3,2,52000,104000,'2026-12-01 15:04:00','2026-12-01 15:04:00',32000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (56,28,4,1,170000,170000,'2026-12-01 15:04:00','2026-12-01 15:04:00',120000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (57,29,12,1,98000,98000,'2026-12-02 12:17:00','2026-12-02 12:17:00',68000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (58,29,16,1,92000,92000,'2026-12-02 12:17:00','2026-12-02 12:17:00',62000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (59,29,17,1,75000,75000,'2026-12-02 12:17:00','2026-12-02 12:17:00',48000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (60,30,14,1,110000,110000,'2026-12-03 09:30:00','2026-12-03 09:30:00',74000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (61,31,12,1,98000,98000,'2026-12-03 16:43:00','2026-12-03 16:43:00',68000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (62,31,4,2,170000,340000,'2026-12-03 16:43:00','2026-12-03 16:43:00',120000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (63,32,12,1,98000,98000,'2026-12-04 13:56:00','2026-12-04 13:56:00',68000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (64,32,4,1,170000,170000,'2026-12-04 13:56:00','2026-12-04 13:56:00',120000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (65,32,15,3,38000,114000,'2026-12-04 13:56:00','2026-12-04 13:56:00',24000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (66,33,18,1,68000,68000,'2026-12-05 10:09:00','2026-12-05 10:09:00',42000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (67,34,3,2,52000,104000,'2026-12-06 17:22:00','2026-12-06 17:22:00',32000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (68,34,9,2,45000,90000,'2026-12-06 17:22:00','2026-12-06 17:22:00',28000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (69,35,14,1,110000,110000,'2026-12-07 14:35:00','2026-12-07 14:35:00',74000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (70,35,12,1,98000,98000,'2026-12-07 14:35:00','2026-12-07 14:35:00',68000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (71,35,5,2,89000,178000,'2026-12-07 14:35:00','2026-12-07 14:35:00',58000,NULL,NULL);
INSERT INTO `sale_items` (`id`,`sale_id`,`product_id`,`quantity`,`unit_price`,`subtotal`,`created_at`,`updated_at`,`unit_cost`,`service_id`,`item_name`) VALUES (72,36,2,1,155000,155000,'2026-12-07 11:48:00','2026-12-07 11:48:00',110000,NULL,NULL);

-- expenses (11 baris)
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (1,1,'EXP-20261109-001','Listrik','Tagihan listrik kantor dan gudang bulan lalu',850000,'2026-11-09','transfer',NULL,'2026-11-09 11:00:00','2026-11-09 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (2,1,'EXP-20261109-002','Internet','Langganan internet kantor',350000,'2026-11-09','transfer',NULL,'2026-11-09 11:00:00','2026-11-09 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (3,1,'EXP-20261111-003','Gaji','Gaji karyawan',3500000,'2026-11-11','transfer',NULL,'2026-11-11 11:00:00','2026-11-11 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (4,1,'EXP-20261113-004','Perlengkapan Toko','Kertas nota dan alat tulis',185000,'2026-11-13','cash',NULL,'2026-11-13 11:00:00','2026-11-13 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (5,1,'EXP-20261117-005','Transportasi','Ongkos kirim barang dari supplier',120000,'2026-11-17','cash',NULL,'2026-11-17 11:00:00','2026-11-17 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (6,1,'EXP-20261120-006','Air','Tagihan air',95000,'2026-11-20','cash',NULL,'2026-11-20 11:00:00','2026-11-20 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (7,1,'EXP-20261122-007','Perawatan','Servis AC dan kebersihan kantor',250000,'2026-11-22','cash',NULL,'2026-11-22 11:00:00','2026-11-22 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (8,1,'EXP-20261126-008','Lainnya','Konsumsi tamu dan pelanggan',75000,'2026-11-26','cash',NULL,'2026-11-26 11:00:00','2026-11-26 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (9,1,'EXP-20261128-009','Perlengkapan Toko','Rak gudang tambahan',650000,'2026-11-28','qris',NULL,'2026-11-28 11:00:00','2026-11-28 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (10,1,'EXP-20261201-010','Transportasi','Bensin pengiriman barang ke rumah sakit',100000,'2026-12-01','cash',NULL,'2026-12-01 11:00:00','2026-12-01 11:00:00');
INSERT INTO `expenses` (`id`,`user_id`,`expense_number`,`category`,`description`,`amount`,`expense_date`,`payment_method`,`notes`,`created_at`,`updated_at`) VALUES (11,1,'EXP-20261205-011','Listrik','Token listrik tambahan',200000,'2026-12-05','qris',NULL,'2026-12-05 11:00:00','2026-12-05 11:00:00');

-- stock_movements (4 baris)
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (1,15,1,'keluar',1,81,80,'manual','MAN-20261110163000','Kemasan bocor saat penyimpanan','2026-11-10 16:30:00','2026-11-10 16:30:00');
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (2,10,1,'masuk',2,36,38,'manual','MAN-20261123163000','Koreksi hasil stok opname','2026-11-23 16:30:00','2026-11-23 16:30:00');
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (3,16,1,'keluar',1,51,50,'manual','MAN-20261129163000','Dipakai sebagai sampel untuk calon pelanggan','2026-11-29 16:30:00','2026-11-29 16:30:00');
INSERT INTO `stock_movements` (`id`,`product_id`,`user_id`,`type`,`quantity`,`stock_before`,`stock_after`,`source`,`reference`,`notes`,`created_at`,`updated_at`) VALUES (4,3,1,'masuk',5,55,60,'manual','MAN-20261203163000','Retur dari pelanggan','2026-12-03 16:30:00','2026-12-03 16:30:00');

SET FOREIGN_KEY_CHECKS=1;
