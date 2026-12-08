/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - advance_ims
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Table structure for table `cache` */

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache` */

/*Table structure for table `cache_locks` */

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache_locks` */

/*Table structure for table `department_sub_department` */

DROP TABLE IF EXISTS `department_sub_department`;

CREATE TABLE `department_sub_department` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint(20) unsigned NOT NULL,
  `sub_department_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `department_sub_department_department_id_sub_department_id_unique` (`department_id`,`sub_department_id`),
  KEY `department_sub_department_sub_department_id_foreign` (`sub_department_id`),
  CONSTRAINT `department_sub_department_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `department_sub_department_sub_department_id_foreign` FOREIGN KEY (`sub_department_id`) REFERENCES `sub_departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `department_sub_department` */

/*Table structure for table `departments` */

DROP TABLE IF EXISTS `departments`;

CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `short_code` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `departments` */

/*Table structure for table `division_sub_department` */

DROP TABLE IF EXISTS `division_sub_department`;

CREATE TABLE `division_sub_department` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sub_department_id` bigint(20) unsigned NOT NULL,
  `division_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `division_sub_department_sub_department_id_division_id_unique` (`sub_department_id`,`division_id`),
  KEY `division_sub_department_division_id_foreign` (`division_id`),
  CONSTRAINT `division_sub_department_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `division_sub_department_sub_department_id_foreign` FOREIGN KEY (`sub_department_id`) REFERENCES `sub_departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `division_sub_department` */

/*Table structure for table `divisions` */

DROP TABLE IF EXISTS `divisions`;

CREATE TABLE `divisions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `short_code` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `divisions` */

/*Table structure for table `failed_jobs` */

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

/*Data for the table `failed_jobs` */

/*Table structure for table `grn_items` */

DROP TABLE IF EXISTS `grn_items`;

CREATE TABLE `grn_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `return_id` bigint(20) unsigned NOT NULL,
  `return_item_id` bigint(20) unsigned NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_category` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `location_code` varchar(255) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `grn_quantity` decimal(15,4) NOT NULL,
  `reference_number_1` varchar(255) DEFAULT NULL,
  `reference_number_2` varchar(255) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `processed_by` bigint(20) unsigned DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `grn_items_return_id_foreign` (`return_id`),
  KEY `grn_items_return_item_id_foreign` (`return_item_id`),
  CONSTRAINT `grn_items_return_id_foreign` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grn_items_return_item_id_foreign` FOREIGN KEY (`return_item_id`) REFERENCES `return_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `grn_items` */

/*Table structure for table `item_categories` */

DROP TABLE IF EXISTS `item_categories`;

CREATE TABLE `item_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_categories_code_unique` (`code`),
  KEY `item_categories_created_by_foreign` (`created_by`),
  KEY `item_categories_updated_by_foreign` (`updated_by`),
  CONSTRAINT `item_categories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_categories_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `item_categories` */

insert  into `item_categories`(`id`,`code`,`name`,`description`,`active`,`created_by`,`updated_by`,`created_at`,`updated_at`) values 
(1,'CAT1','Stationery',NULL,1,1,1,'2026-12-03 09:28:12','2026-12-03 09:28:12'),
(2,'CAT2','Phones','test 2',1,1,1,'2026-12-03 09:28:42','2026-12-03 09:28:42');

/*Table structure for table `item_units` */

DROP TABLE IF EXISTS `item_units`;

CREATE TABLE `item_units` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `conversion_factor` decimal(18,6) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_units_item_id_unit_id_unique` (`item_id`,`unit_id`),
  KEY `item_units_unit_id_foreign` (`unit_id`),
  CONSTRAINT `item_units_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_units_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `item_units` */

/*Table structure for table `items` */

DROP TABLE IF EXISTS `items`;

CREATE TABLE `items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_code` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `average_cost` decimal(15,4) NOT NULL DEFAULT 0.0000,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `base_unit_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sage300_items_item_code_unique` (`item_code`),
  KEY `items_category_id_foreign` (`category_id`),
  KEY `items_base_unit_id_foreign` (`base_unit_id`),
  KEY `items_created_by_foreign` (`created_by`),
  KEY `items_updated_by_foreign` (`updated_by`),
  CONSTRAINT `items_base_unit_id_foreign` FOREIGN KEY (`base_unit_id`) REFERENCES `units` (`id`),
  CONSTRAINT `items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `item_categories` (`id`),
  CONSTRAINT `items_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `items_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `items` */

insert  into `items`(`id`,`item_code`,`description`,`category`,`unit`,`average_cost`,`active`,`created_at`,`updated_at`,`name`,`category_id`,`base_unit_id`,`notes`,`created_by`,`updated_by`) values 
(1,'PPRL','Paper Roll','Stationery','KM',0.0000,1,'2026-12-03 09:50:53','2026-12-03 09:50:53','Paper Roll',1,3,NULL,1,1);

/*Table structure for table `job_batches` */

DROP TABLE IF EXISTS `job_batches`;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `job_batches` */

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `jobs` */

/*Table structure for table `locations` */

DROP TABLE IF EXISTS `locations`;

CREATE TABLE `locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'store',
  `main_slot` tinyint(3) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations_code_unique` (`code`),
  UNIQUE KEY `locations_main_slot_unique` (`main_slot`),
  KEY `locations_created_by_foreign` (`created_by`),
  KEY `locations_updated_by_foreign` (`updated_by`),
  CONSTRAINT `locations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `locations_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `locations` */

insert  into `locations`(`id`,`code`,`name`,`type`,`main_slot`,`description`,`active`,`created_by`,`updated_by`,`created_at`,`updated_at`) values 
(1,'MAIN','Main Store','main',1,NULL,1,NULL,NULL,'2026-12-07 04:58:19','2026-12-07 04:58:19'),
(2,'USED','Used Items','used',NULL,NULL,1,NULL,NULL,'2026-12-07 04:58:19','2026-12-07 04:58:19');

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2025_11_21_064225_create_roles_and_permissions_tables',1),
(5,'2025_11_21_085651_create_departments_table',1),
(6,'2025_11_21_085651_create_sub_departments_table',1),
(7,'2025_11_21_085652_create_divisions_table',1),
(8,'2025_11_21_090334_create_department_sub_department_table',1),
(9,'2025_11_21_090337_create_sub_department_division_table',1),
(10,'2025_11_24_051228_create_requisitions_table',1),
(11,'2025_11_24_051229_create_requisition_items_table',1),
(12,'2025_11_26_051019_create_purchase_order_items_table',1),
(13,'2025_11_26_051059_create_requisition_issued_items_table',1),
(14,'2025_11_28_042014_create_returns_table',1),
(15,'2025_11_28_042025_create_return_items_table',1),
(16,'2025_11_28_042036_create_grn_items_table',1),
(17,'2025_11_28_042047_create_scrap_items_table',1),
(18,'2025_11_28_043923_create_permission_user_table',1),
(19,'2025_12_01_063708_add_module_to_permissions_table',1),
(20,'2025_12_02_084633_add_admin_note_to_return_items_table',1),
(21,'2025_12_10_045514_remove_price_columns_from_requisition_items_table',1),
(22,'2025_12_10_050420_add_location_id_to_requisition_items_table',1),
(23,'2025_12_10_052452_modify_purchase_order_items_table',1),
(24,'2025_12_10_053113_add_location_id_to_requisition_issued_items_table',1),
(25,'2025_12_11_044120_add_ref_numbers_to_requisition_issued_items_table',1),
(26,'2025_12_22_055716_update_return_items_table_for_requisition_based_returns',1),
(27,'2025_12_22_110131_update_grn_scrap_tables_for_return_approval',1),
(28,'2026_05_19_033910_create_sage300_items_table',1),
(29,'2026_05_19_050235_drop_quantity_on_hand_from_sage300_items_table',1),
(30,'2026_05_19_104756_change_quantity_to_decimal_in_requisition_items_table',1),
(31,'2026_06_08_051349_create_user_department_table',1),
(32,'2026_06_23_034841_add_clear_requisitions_permission',1),
(33,'2026_07_01_090000_add_full_access_permission',1),
(34,'2026_07_17_090000_ensure_requisition_issued_items_notes_column',1),
(35,'2026_11_26_000001_create_gl_accounts_table',1),
(36,'2026_11_26_000002_add_gl_accounts_to_stock_movements',1),
(37,'2026_12_03_000001_remove_external_integrations',1),
(38,'2026_12_03_000002_preserve_fractional_movement_quantities',2),
(39,'2026_12_03_000003_create_item_master_files',3),
(40,'2026_12_03_000004_move_conversions_to_units',4),
(41,'2026_12_07_000001_create_inventory_foundation',5);

/*Table structure for table `opening_stock_lines` */

DROP TABLE IF EXISTS `opening_stock_lines`;

CREATE TABLE `opening_stock_lines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `opening_stock_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `stock_unit_id` bigint(20) unsigned NOT NULL,
  `quantity` decimal(20,6) NOT NULL,
  `unit_cost` decimal(24,8) NOT NULL,
  `stock_quantity` decimal(20,6) NOT NULL,
  `stock_unit_cost` decimal(24,10) NOT NULL,
  `total_value` decimal(24,8) NOT NULL,
  `fifo_date` date NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `location_code` varchar(255) NOT NULL,
  `location_name` varchar(255) NOT NULL,
  `unit_code` varchar(255) NOT NULL,
  `stock_unit_code` varchar(255) NOT NULL,
  `conversion_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`conversion_snapshot`)),
  `unit_path_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`unit_path_ids`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `opening_stock_lines_opening_stock_id_foreign` (`opening_stock_id`),
  KEY `opening_stock_lines_item_id_foreign` (`item_id`),
  KEY `opening_stock_lines_location_id_foreign` (`location_id`),
  KEY `opening_stock_lines_unit_id_foreign` (`unit_id`),
  KEY `opening_stock_lines_stock_unit_id_foreign` (`stock_unit_id`),
  CONSTRAINT `opening_stock_lines_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  CONSTRAINT `opening_stock_lines_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `opening_stock_lines_opening_stock_id_foreign` FOREIGN KEY (`opening_stock_id`) REFERENCES `opening_stocks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `opening_stock_lines_stock_unit_id_foreign` FOREIGN KEY (`stock_unit_id`) REFERENCES `units` (`id`),
  CONSTRAINT `opening_stock_lines_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `opening_stock_lines` */

/*Table structure for table `opening_stocks` */

DROP TABLE IF EXISTS `opening_stocks`;

CREATE TABLE `opening_stocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(30) DEFAULT NULL,
  `submission_key` char(36) NOT NULL,
  `opening_date` date NOT NULL,
  `reference` varchar(150) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'draft',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `posted_by` bigint(20) unsigned DEFAULT NULL,
  `posted_at` timestamp NULL DEFAULT NULL,
  `reversed_by` bigint(20) unsigned DEFAULT NULL,
  `reversed_at` timestamp NULL DEFAULT NULL,
  `reversal_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opening_stocks_submission_key_unique` (`submission_key`),
  UNIQUE KEY `opening_stocks_number_unique` (`number`),
  KEY `opening_stocks_created_by_foreign` (`created_by`),
  KEY `opening_stocks_updated_by_foreign` (`updated_by`),
  KEY `opening_stocks_posted_by_foreign` (`posted_by`),
  KEY `opening_stocks_reversed_by_foreign` (`reversed_by`),
  KEY `opening_stocks_status_index` (`status`),
  CONSTRAINT `opening_stocks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `opening_stocks_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `opening_stocks_reversed_by_foreign` FOREIGN KEY (`reversed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `opening_stocks_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `opening_stocks` */

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `permission_role` */

DROP TABLE IF EXISTS `permission_role`;

CREATE TABLE `permission_role` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  KEY `permission_role_permission_id_foreign` (`permission_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `permission_role` */

insert  into `permission_role`(`id`,`role_id`,`permission_id`,`status`,`created_at`,`created_by`,`updated_at`,`updated_by`) values 
(1,1,1,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(2,1,2,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(4,1,4,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(5,1,5,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(6,1,6,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(7,1,7,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(8,1,8,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(9,1,9,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(10,1,10,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(11,1,11,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(12,1,12,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(13,1,13,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(14,1,14,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(15,1,15,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(16,1,16,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(17,1,17,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(18,1,18,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(19,1,19,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(20,1,20,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(21,1,21,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(22,1,22,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(23,1,23,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(24,1,24,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(25,1,25,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(26,1,26,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(27,1,27,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(28,1,28,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(29,1,29,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(30,1,30,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(31,1,31,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(32,1,32,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(33,1,33,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(34,1,34,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(35,1,35,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(36,1,36,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(37,1,37,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(38,1,38,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(39,1,39,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(40,1,40,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(41,1,41,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(42,1,42,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(43,1,43,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(44,1,44,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(45,1,45,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(46,1,46,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(47,2,34,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(48,2,42,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(49,2,37,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(50,2,19,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(51,2,27,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(52,2,23,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(53,2,20,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(54,2,28,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(55,2,24,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(56,2,44,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(57,2,35,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(58,2,4,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(59,2,18,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(60,2,26,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(61,2,36,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(62,2,43,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(63,2,30,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(64,2,38,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(65,2,22,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(66,3,31,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(67,3,39,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(68,3,32,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(69,3,40,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(70,3,4,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(71,3,43,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(72,3,30,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(73,3,38,'active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(74,1,47,'active','2026-12-03 14:49:50',0,'2026-12-03 14:49:50',0),
(75,1,48,'active','2026-12-03 14:49:50',0,'2026-12-03 14:49:50',0),
(76,1,49,'active','2026-12-03 14:49:50',0,'2026-12-03 14:49:50',0),
(77,1,50,'active','2026-12-03 14:49:50',0,'2026-12-03 14:49:50',0),
(78,1,51,'active','2026-12-03 14:49:50',0,'2026-12-03 14:49:50',0),
(79,1,52,'active','2026-12-03 14:49:50',0,'2026-12-03 14:49:50',0),
(80,1,53,'active','2026-12-07 10:28:21',0,'2026-12-07 10:28:21',0),
(81,1,54,'active','2026-12-07 10:28:21',0,'2026-12-07 10:28:21',0),
(82,1,55,'active','2026-12-07 10:28:21',0,'2026-12-07 10:28:21',0),
(83,1,56,'active','2026-12-07 10:28:21',0,'2026-12-07 10:28:21',0),
(84,1,57,'active','2026-12-07 10:28:21',0,'2026-12-07 10:28:21',0),
(85,1,58,'active','2026-12-07 10:28:21',0,'2026-12-07 10:28:21',0),
(86,1,59,'active','2026-12-07 10:28:21',0,'2026-12-07 10:28:21',0);

/*Table structure for table `permission_user` */

DROP TABLE IF EXISTS `permission_user`;

CREATE TABLE `permission_user` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_user_user_id_permission_id_unique` (`user_id`,`permission_id`),
  KEY `permission_user_permission_id_foreign` (`permission_id`),
  CONSTRAINT `permission_user_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `permission_user` */

insert  into `permission_user`(`id`,`user_id`,`permission_id`,`status`,`created_at`,`created_by`,`updated_at`,`updated_by`) values 
(1,1,1,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(2,1,2,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(4,1,4,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(5,1,5,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(6,1,6,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(7,1,7,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(8,1,8,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(9,1,9,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(10,1,10,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(11,1,11,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(12,1,12,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(13,1,13,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(14,1,14,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(15,1,15,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(16,1,16,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(17,1,17,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(18,1,18,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(19,1,19,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(20,1,20,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(21,1,21,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(22,1,22,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(23,1,23,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(24,1,24,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(25,1,25,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(26,1,26,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(27,1,27,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(28,1,28,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(29,1,29,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(30,1,30,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(31,1,31,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(32,1,32,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(33,1,33,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(34,1,34,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(35,1,35,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(36,1,36,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(37,1,37,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(38,1,38,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(39,1,39,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(40,1,40,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(41,1,41,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(42,1,42,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(43,1,43,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(44,1,44,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(45,1,45,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(46,1,46,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0);

/*Table structure for table `permissions` */

DROP TABLE IF EXISTS `permissions`;

CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `permissions` */

insert  into `permissions`(`id`,`module`,`name`,`description`,`status`,`created_at`,`created_by`,`updated_at`,`updated_by`) values 
(1,'requisitions','clear-requisitions','Manually force-clear requisition status','active','2026-12-03 05:12:20',0,'2026-12-03 05:12:20',0),
(2,'system','full-access','Full access — bypasses all permission checks','active','2026-12-03 05:12:20',0,'2026-12-03 05:12:20',0),
(4,'dashboard','view-dashboard','View dashboard','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(5,'users','view-users','View users list','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(6,'users','create-users','Create new users','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(7,'users','edit-users','Edit existing users','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(8,'users','delete-users','Delete users','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(9,'users','assign-user-permissions','Assign permissions to users','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(10,'roles','view-roles','View roles list','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(11,'roles','create-roles','Create new roles','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(12,'roles','edit-roles','Edit existing roles','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(13,'roles','delete-roles','Delete roles','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(14,'permissions','view-permissions','View permissions list','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(15,'permissions','create-permissions','Create new permissions','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(16,'permissions','edit-permissions','Edit existing permissions','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(17,'permissions','delete-permissions','Delete permissions','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(18,'departments','view-departments','View departments list','active','2026-12-03 05:14:01',0,'2026-12-03 05:14:01',0),
(19,'departments','create-departments','Create new departments','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(20,'departments','edit-departments','Edit existing departments','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(21,'departments','delete-departments','Delete departments','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(22,'sub-departments','view-sub-departments','View sub-departments list','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(23,'sub-departments','create-sub-departments','Create new sub-departments','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(24,'sub-departments','edit-sub-departments','Edit existing sub-departments','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(25,'sub-departments','delete-sub-departments','Delete sub-departments','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(26,'divisions','view-divisions','View divisions list','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(27,'divisions','create-divisions','Create new divisions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(28,'divisions','edit-divisions','Edit existing divisions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(29,'divisions','delete-divisions','Delete divisions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(30,'requisitions','view-requisitions','View requisitions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(31,'requisitions','create-requisitions','Create requisitions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(32,'requisitions','edit-requisitions','Edit requisitions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(33,'requisitions','delete-requisitions','Delete requisitions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(34,'requisitions','approve-requisitions','Approve/reject requisitions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(35,'requisitions','issue-requisitions','Issue items for requisitions','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(36,'purchase-orders','view-purchase-orders','View purchase orders','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(37,'purchase-orders','clear-purchase-orders','Clear purchase orders','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(38,'returns','view-returns','View returns','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(39,'returns','create-returns','Create returns','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(40,'returns','edit-returns','Edit returns','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(41,'returns','delete-returns','Delete returns','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(42,'returns','approve-returns','Approve return items (GRN/Scrap)','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(43,'reports','view-reports','View reports','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(44,'reports','export-reports','Export reports','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(45,'settings','view-settings','View system settings','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(46,'settings','edit-settings','Edit system settings','active','2026-12-03 05:14:02',0,'2026-12-03 05:14:02',0),
(47,'item-masters','view-items','View items','active','2026-12-03 09:19:50',0,'2026-12-03 09:19:50',0),
(48,'item-masters','manage-items','Manage items','active','2026-12-03 09:19:50',0,'2026-12-03 09:19:50',0),
(49,'item-masters','view-item-categories','View item categories','active','2026-12-03 09:19:50',0,'2026-12-03 09:19:50',0),
(50,'item-masters','manage-item-categories','Manage item categories','active','2026-12-03 09:19:50',0,'2026-12-03 09:19:50',0),
(51,'item-masters','view-units','View units','active','2026-12-03 09:19:50',0,'2026-12-03 09:19:50',0),
(52,'item-masters','manage-units','Manage units','active','2026-12-03 09:19:50',0,'2026-12-03 09:19:50',0),
(53,'inventory','view-locations','View locations','active','2026-12-07 04:58:20',0,'2026-12-07 04:58:20',0),
(54,'inventory','manage-locations','Manage locations','active','2026-12-07 04:58:20',0,'2026-12-07 04:58:20',0),
(55,'inventory','view-opening-stock','View opening stock','active','2026-12-07 04:58:20',0,'2026-12-07 04:58:20',0),
(56,'inventory','manage-opening-stock','Manage opening stock','active','2026-12-07 04:58:20',0,'2026-12-07 04:58:20',0),
(57,'inventory','post-opening-stock','Post opening stock','active','2026-12-07 04:58:20',0,'2026-12-07 04:58:20',0),
(58,'inventory','reverse-opening-stock','Reverse opening stock','active','2026-12-07 04:58:20',0,'2026-12-07 04:58:20',0),
(59,'inventory','view-stock','View stock','active','2026-12-07 04:58:21',0,'2026-12-07 04:58:21',0);

/*Table structure for table `purchase_order_items` */

DROP TABLE IF EXISTS `purchase_order_items`;

CREATE TABLE `purchase_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `location_code` varchar(50) DEFAULT NULL,
  `requisition_id` bigint(20) unsigned NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_category` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `quantity` decimal(15,4) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `cleared_by` bigint(20) unsigned DEFAULT NULL,
  `cleared_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `purchase_order_items_requisition_id_foreign` (`requisition_id`),
  KEY `purchase_order_items_cleared_by_foreign` (`cleared_by`),
  CONSTRAINT `purchase_order_items_cleared_by_foreign` FOREIGN KEY (`cleared_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_items_requisition_id_foreign` FOREIGN KEY (`requisition_id`) REFERENCES `requisitions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `purchase_order_items` */

/*Table structure for table `requisition_issued_items` */

DROP TABLE IF EXISTS `requisition_issued_items`;

CREATE TABLE `requisition_issued_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `location_code` varchar(50) DEFAULT NULL,
  `reference_number_1` varchar(255) DEFAULT NULL,
  `reference_number_2` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `requisition_id` bigint(20) unsigned NOT NULL,
  `requisition_item_id` bigint(20) unsigned NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_category` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `issued_quantity` decimal(15,4) NOT NULL,
  `issued_by` bigint(20) unsigned NOT NULL,
  `issued_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `requisition_issued_items_requisition_id_foreign` (`requisition_id`),
  KEY `requisition_issued_items_requisition_item_id_foreign` (`requisition_item_id`),
  KEY `requisition_issued_items_issued_by_foreign` (`issued_by`),
  CONSTRAINT `requisition_issued_items_issued_by_foreign` FOREIGN KEY (`issued_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `requisition_issued_items_requisition_id_foreign` FOREIGN KEY (`requisition_id`) REFERENCES `requisitions` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `requisition_issued_items_requisition_item_id_foreign` FOREIGN KEY (`requisition_item_id`) REFERENCES `requisition_items` (`id`) ON DELETE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `requisition_issued_items` */

/*Table structure for table `requisition_items` */

DROP TABLE IF EXISTS `requisition_items`;

CREATE TABLE `requisition_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `location_code` varchar(50) DEFAULT NULL,
  `requisition_id` bigint(20) unsigned NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_category` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `quantity` decimal(10,4) NOT NULL,
  `specifications` text DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `requisition_items_requisition_id_foreign` (`requisition_id`),
  CONSTRAINT `requisition_items_requisition_id_foreign` FOREIGN KEY (`requisition_id`) REFERENCES `requisitions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `requisition_items` */

/*Table structure for table `requisitions` */

DROP TABLE IF EXISTS `requisitions`;

CREATE TABLE `requisitions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `requisition_number` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `sub_department_id` bigint(20) unsigned DEFAULT NULL,
  `division_id` bigint(20) unsigned DEFAULT NULL,
  `approve_status` varchar(50) NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `clear_status` varchar(50) NOT NULL DEFAULT 'pending',
  `cleared_by` bigint(20) unsigned DEFAULT NULL,
  `cleared_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `requisitions_requisition_number_unique` (`requisition_number`),
  KEY `requisitions_department_id_foreign` (`department_id`),
  KEY `requisitions_sub_department_id_foreign` (`sub_department_id`),
  KEY `requisitions_division_id_foreign` (`division_id`),
  KEY `requisitions_user_id_foreign` (`user_id`),
  KEY `requisitions_approved_by_foreign` (`approved_by`),
  KEY `requisitions_cleared_by_foreign` (`cleared_by`),
  CONSTRAINT `requisitions_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `requisitions_cleared_by_foreign` FOREIGN KEY (`cleared_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `requisitions_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `requisitions_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `requisitions_sub_department_id_foreign` FOREIGN KEY (`sub_department_id`) REFERENCES `sub_departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `requisitions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `requisitions` */

/*Table structure for table `return_items` */

DROP TABLE IF EXISTS `return_items`;

CREATE TABLE `return_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `return_id` bigint(20) unsigned NOT NULL,
  `requisition_issued_item_id` bigint(20) unsigned DEFAULT NULL,
  `return_type` varchar(50) NOT NULL,
  `location_code` varchar(255) DEFAULT NULL,
  `item_code` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_category` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `quantity` decimal(15,4) NOT NULL,
  `approve_status` varchar(50) NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `return_items_return_id_foreign` (`return_id`),
  KEY `return_items_approved_by_foreign` (`approved_by`),
  KEY `return_items_requisition_issued_item_id_foreign` (`requisition_issued_item_id`),
  CONSTRAINT `return_items_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `return_items_requisition_issued_item_id_foreign` FOREIGN KEY (`requisition_issued_item_id`) REFERENCES `requisition_issued_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `return_items_return_id_foreign` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `return_items` */

/*Table structure for table `returns` */

DROP TABLE IF EXISTS `returns`;

CREATE TABLE `returns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `returned_by` bigint(20) unsigned NOT NULL,
  `requisition_id` bigint(20) unsigned DEFAULT NULL,
  `returned_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `returns_returned_by_foreign` (`returned_by`),
  KEY `returns_requisition_id_foreign` (`requisition_id`),
  CONSTRAINT `returns_requisition_id_foreign` FOREIGN KEY (`requisition_id`) REFERENCES `requisitions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `returns_returned_by_foreign` FOREIGN KEY (`returned_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `returns` */

/*Table structure for table `role_user` */

DROP TABLE IF EXISTS `role_user`;

CREATE TABLE `role_user` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `role_user_user_id_foreign` (`user_id`),
  KEY `role_user_role_id_foreign` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `role_user` */

insert  into `role_user`(`id`,`user_id`,`role_id`,`status`,`created_at`,`created_by`,`updated_at`,`updated_by`) values 
(1,1,1,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(2,2,2,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(3,3,3,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0);

/*Table structure for table `roles` */

DROP TABLE IF EXISTS `roles`;

CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `roles` */

insert  into `roles`(`id`,`name`,`description`,`status`,`created_at`,`created_by`,`updated_at`,`updated_by`) values 
(1,'admin','Administrator with full access','active','2026-12-03 05:12:58',0,'2026-12-03 05:12:58',0),
(2,'manager','Manager with limited administrative access','active','2026-12-03 05:12:58',0,'2026-12-03 05:12:58',0),
(3,'user','Regular User','active','2026-12-03 05:12:58',0,'2026-12-03 05:12:58',0);

/*Table structure for table `scrap_items` */

DROP TABLE IF EXISTS `scrap_items`;

CREATE TABLE `scrap_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `return_id` bigint(20) unsigned NOT NULL,
  `return_item_id` bigint(20) unsigned NOT NULL,
  `item_code` varchar(255) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_category` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `location_code` varchar(255) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `scrap_quantity` decimal(15,4) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `processed_by` bigint(20) unsigned DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `scrap_items_return_id_foreign` (`return_id`),
  KEY `scrap_items_return_item_id_foreign` (`return_item_id`),
  CONSTRAINT `scrap_items_return_id_foreign` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE,
  CONSTRAINT `scrap_items_return_item_id_foreign` FOREIGN KEY (`return_item_id`) REFERENCES `return_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `scrap_items` */

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values 
('5TcULSjOojGse0DANmMGYpskew2XQSZS6eDZ0ifS',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiemlER3lLdWlqM2MxaUZGRzVKcFhySHByVXo2alNJbDJNNkFxQ1hLYiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYWRtaW4vaXRlbXMiO3M6NToicm91dGUiO3M6MTE6Iml0ZW1zLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjQ6ImF1dGgiO2E6MTp7czoyMToicGFzc3dvcmRfY29uZmlybWVkX2F0IjtpOjE3OTYyODkyMjc7fX0=',1796291496),
('iGIjz5dYCjjDiXXIzeXSjVW3LbRtVaxYWS4SknfR',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoieWxzVXJLNFNvUWNuNVoyWHFrUnpHSWgydnNaSndqdVJhbm1nSGtHNSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYWRtaW4vc3RvY2siO3M6NToicm91dGUiO3M6MTE6InN0b2NrLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjQ6ImF1dGgiO2E6MTp7czoyMToicGFzc3dvcmRfY29uZmlybWVkX2F0IjtpOjE3OTY2MjA2NDM7fX0=',1796622214),
('JVODpAnxQTkb7VeG9rU15196de2FTfhuaMIxWsry',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoidThNbHZWV1VqWGdmUG95WVJ6cXlTU3IwUjZ0eTNZOU9teXpkWUV1SSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi91bml0cy9jcmVhdGUiO3M6NToicm91dGUiO3M6MTI6InVuaXRzLmNyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzk2Mjg5ODIwO319',1796290930),
('KaUd782XYcAafSPZv5rrqh4Jr9PofJXb0YTXgAEu',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiczh5OE5maW9WMVJUcVI4alIwMTdKZEFvRTJ4dkNnZGhpaHVuWUM1RSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI2OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvaG9tZSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjQ6ImF1dGgiO2E6MTp7czoyMToicGFzc3dvcmRfY29uZmlybWVkX2F0IjtpOjE3OTY2MTk3ODU7fX0=',1796620630),
('NqMIut8NTddvLEdJ0rYc2LyMyPZDV76guPS62ORs',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-US) PowerShell/7.6.9','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTEdYVkFlVWZhdnhLYlg0UW9paVBxMm9tNEtoQ3A1ZHR4RzlBYzdBTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9yZXBvcnRzL2ludmVudG9yeS1tb3ZlbWVudCI7czo1OiJyb3V0ZSI7czoyNjoicmVwb3J0cy5pbnZlbnRvcnktbW92ZW1lbnQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NDoiYXV0aCI7YToxOntzOjIxOiJwYXNzd29yZF9jb25maXJtZWRfYXQiO2k6MTc5NjI4Njc4MTt9fQ==',1796286790),
('pElThZdCyysI7Ga6E2dBMz9YlkaPhFGshPBAQOD3',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26300; en-US) PowerShell/7.6.9','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiV2poTkxMcHZhMzluTVVPb0lvbnhxdjhpc3h5OVlobDJOclVWNTc4ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9ob21lIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NDoiYXV0aCI7YToxOntzOjIxOiJwYXNzd29yZF9jb25maXJtZWRfYXQiO2k6MTc5NjYyMDYxNzt9fQ==',1796620619),
('woqAOY2SZrKYV5no3YlHT0y6e2zxPz5UwR9GvDRd',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26300; en-US) PowerShell/7.6.9','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSTVHam1sMU5zMUhiUGt6WWh5dENDbm9jc3poQVNWaDhFZDRQYWtRbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1796620594);

/*Table structure for table `stock_balances` */

DROP TABLE IF EXISTS `stock_balances`;

CREATE TABLE `stock_balances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `quantity` decimal(20,6) NOT NULL DEFAULT 0.000000,
  `value` decimal(24,8) NOT NULL DEFAULT 0.00000000,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_balances_item_id_location_id_unique` (`item_id`,`location_id`),
  KEY `stock_balances_location_id_foreign` (`location_id`),
  KEY `stock_balances_unit_id_foreign` (`unit_id`),
  CONSTRAINT `stock_balances_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  CONSTRAINT `stock_balances_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `stock_balances_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `stock_balances` */

/*Table structure for table `stock_layers` */

DROP TABLE IF EXISTS `stock_layers`;

CREATE TABLE `stock_layers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `opening_stock_line_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `fifo_date` date NOT NULL,
  `original_quantity` decimal(20,6) NOT NULL,
  `remaining_quantity` decimal(20,6) NOT NULL,
  `unit_cost` decimal(24,10) NOT NULL,
  `original_value` decimal(24,8) NOT NULL,
  `remaining_value` decimal(24,8) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_layers_opening_stock_line_id_unique` (`opening_stock_line_id`),
  KEY `stock_layers_location_id_foreign` (`location_id`),
  KEY `stock_layers_unit_id_foreign` (`unit_id`),
  KEY `stock_layers_fifo_index` (`item_id`,`location_id`,`fifo_date`,`id`),
  CONSTRAINT `stock_layers_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  CONSTRAINT `stock_layers_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `stock_layers_opening_stock_line_id_foreign` FOREIGN KEY (`opening_stock_line_id`) REFERENCES `opening_stock_lines` (`id`),
  CONSTRAINT `stock_layers_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `stock_layers` */

/*Table structure for table `stock_movements` */

DROP TABLE IF EXISTS `stock_movements`;

CREATE TABLE `stock_movements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `opening_stock_line_id` bigint(20) unsigned NOT NULL,
  `stock_layer_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `unit_id` bigint(20) unsigned NOT NULL,
  `type` varchar(30) NOT NULL,
  `movement_date` date NOT NULL,
  `quantity` decimal(20,6) NOT NULL,
  `value` decimal(24,8) NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_movements_opening_stock_line_id_type_unique` (`opening_stock_line_id`,`type`),
  KEY `stock_movements_stock_layer_id_foreign` (`stock_layer_id`),
  KEY `stock_movements_item_id_foreign` (`item_id`),
  KEY `stock_movements_location_id_foreign` (`location_id`),
  KEY `stock_movements_unit_id_foreign` (`unit_id`),
  KEY `stock_movements_created_by_foreign` (`created_by`),
  KEY `stock_movements_movement_date_index` (`movement_date`),
  CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_movements_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  CONSTRAINT `stock_movements_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `stock_movements_opening_stock_line_id_foreign` FOREIGN KEY (`opening_stock_line_id`) REFERENCES `opening_stock_lines` (`id`),
  CONSTRAINT `stock_movements_stock_layer_id_foreign` FOREIGN KEY (`stock_layer_id`) REFERENCES `stock_layers` (`id`),
  CONSTRAINT `stock_movements_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `stock_movements` */

/*Table structure for table `stock_opening_positions` */

DROP TABLE IF EXISTS `stock_opening_positions`;

CREATE TABLE `stock_opening_positions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `opening_stock_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_opening_positions_item_id_location_id_unique` (`item_id`,`location_id`),
  KEY `stock_opening_positions_location_id_foreign` (`location_id`),
  KEY `stock_opening_positions_opening_stock_id_foreign` (`opening_stock_id`),
  CONSTRAINT `stock_opening_positions_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  CONSTRAINT `stock_opening_positions_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `stock_opening_positions_opening_stock_id_foreign` FOREIGN KEY (`opening_stock_id`) REFERENCES `opening_stocks` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `stock_opening_positions` */

/*Table structure for table `sub_departments` */

DROP TABLE IF EXISTS `sub_departments`;

CREATE TABLE `sub_departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `short_code` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sub_departments` */

/*Table structure for table `units` */

DROP TABLE IF EXISTS `units`;

CREATE TABLE `units` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `allows_fractional` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `conversion_unit_id` bigint(20) unsigned DEFAULT NULL,
  `conversion_quantity` decimal(18,6) DEFAULT NULL,
  `converted_quantity` decimal(18,6) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `units_code_unique` (`code`),
  KEY `units_created_by_foreign` (`created_by`),
  KEY `units_updated_by_foreign` (`updated_by`),
  KEY `units_conversion_unit_id_foreign` (`conversion_unit_id`),
  CONSTRAINT `units_conversion_unit_id_foreign` FOREIGN KEY (`conversion_unit_id`) REFERENCES `units` (`id`),
  CONSTRAINT `units_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `units_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `units` */

insert  into `units`(`id`,`code`,`name`,`allows_fractional`,`active`,`created_by`,`updated_by`,`created_at`,`updated_at`,`conversion_unit_id`,`conversion_quantity`,`converted_quantity`) values 
(1,'PCS','Piece',0,1,1,1,'2026-12-03 09:29:27','2026-12-03 09:29:27',NULL,NULL,NULL),
(2,'MT','Meters',1,1,1,1,'2026-12-03 09:30:06','2026-12-03 09:30:06',NULL,NULL,NULL),
(3,'KM','Kilo Meters',1,1,1,1,'2026-12-03 09:49:16','2026-12-03 09:49:16',2,1.000000,1000.000000);

/*Table structure for table `user_department` */

DROP TABLE IF EXISTS `user_department`;

CREATE TABLE `user_department` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `department_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_department_user_id_department_id_unique` (`user_id`,`department_id`),
  KEY `user_department_department_id_foreign` (`department_id`),
  CONSTRAINT `user_department_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_department_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `user_department` */

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`status`,`created_at`,`created_by`,`updated_at`,`updated_by`) values 
(1,'Admin User','admin@lanmic.com',NULL,'$2y$12$QrA6GG5EESdHvSdW6qVdpeYsKbfhPa/fWn8KOYmPEusxiBOK7FFVW',NULL,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(2,'Manager User','manager@lanmic.com',NULL,'$2y$12$gLOQk8s3ez5cdo/l9y6iY.YCUipkgUIhh6za3gRjonRzzorGTfNC.',NULL,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0),
(3,'Regular User','user@lanmic.com',NULL,'$2y$12$dcLT6E0mvArPDnC9ToRByOzl/FDTq4B7.nhuGuzwROpjJxwn5KX0G',NULL,'active','2026-12-03 05:14:03',0,'2026-12-03 05:14:03',0);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
