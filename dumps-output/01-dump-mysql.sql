-- MySQL dump 10.13  Distrib 8.4.13, for Linux (aarch64)
--
-- Host: localhost    Database: lost_found
-- ------------------------------------------------------
-- Server version	8.4.13

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Elektronik','2026-12-04 12:30:59','2026-12-04 12:30:59'),(2,'Dokumen','2026-12-04 12:30:59','2026-12-04 12:30:59'),(3,'Aksesori','2026-12-04 12:30:59','2026-12-04 12:30:59'),(4,'Kunci','2026-12-04 12:30:59','2026-12-04 12:30:59'),(5,'Lainnya','2026-12-04 12:30:59','2026-12-04 12:30:59');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `claims`
--

DROP TABLE IF EXISTS `claims`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `claims` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `found_item_id` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `claims_user_id_found_item_id_unique` (`user_id`,`found_item_id`),
  KEY `claims_found_item_id_foreign` (`found_item_id`),
  KEY `claims_status_index` (`status`),
  CONSTRAINT `claims_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `claims`
--

LOCK TABLES `claims` WRITE;
/*!40000 ALTER TABLE `claims` DISABLE KEYS */;
INSERT INTO `claims` VALUES (1,14,'6b12d4d9d84b7cc39f007ad2','Kunci saya sama seperti yang di temukan dan cocok','claims/Ba1aBpkhRhkoEHHmiwEcGow0rlKUvkwhu3f7Su5w.jpg','menunggu',NULL,'2026-12-05 15:18:40','2026-12-05 15:18:40'),(2,6,'6b12b94bd702fda30c094c25','Saya kehilangan barang ini dua hari yang lalu saat terburu-buru menuju kelas. Saya memiliki foto pendukung dan siap datang langsung ke lokasi untuk membuktikan kepemilikan barang ini.',NULL,'diterima',NULL,'2026-12-07 13:41:34','2026-12-07 13:41:34'),(3,9,'6b12b94bd702fda30c094c26','Halo, saya sangat yakin barang ini adalah milik saya. Saya kehilangan barang tersebut di sekitar area yang sama persis seperti yang disebutkan kemarin siang. Sebagai bukti tambahan, ada goresan kecil di bagian ujung barang tersebut.',NULL,'diterima',NULL,'2026-12-07 13:41:34','2026-12-07 13:41:34'),(4,12,'6b12b94bd702fda30c094c27','Selamat pagi/siang, barang yang ditemukan ini memiliki ciri-ciri yang cocok dengan milik saya. Di dalamnya terdapat tanda pengenal khusus yang bisa saya sebutkan detail spesifiknya saat verifikasi langsung.',NULL,'diterima',NULL,'2026-12-07 13:41:34','2026-12-07 13:41:34'),(5,14,'6b12b94bd702fda30c094c28','Ini benar-benar barang saya yang hilang. Terdapat tanda khusus berupa inisial nama saya di bagian bawahnya. Saya sangat berharap barang ini bisa dikembalikan.',NULL,'diterima',NULL,'2026-12-07 13:41:34','2026-12-07 13:41:34'),(6,19,'6b12b94bd702fda30c094c29','Selamat pagi/siang, barang yang ditemukan ini memiliki ciri-ciri yang cocok dengan milik saya. Di dalamnya terdapat tanda pengenal khusus yang bisa saya sebutkan detail spesifiknya saat verifikasi langsung.',NULL,'diterima',NULL,'2026-12-07 13:41:35','2026-12-07 13:41:35'),(7,14,'6b12b94bd702fda30c094c2a','Ini benar-benar barang saya yang hilang. Terdapat tanda khusus berupa inisial nama saya di bagian bawahnya. Saya sangat berharap barang ini bisa dikembalikan.',NULL,'diterima',NULL,'2026-12-07 13:41:35','2026-12-07 13:41:35'),(8,18,'6b12b94bd702fda30c094c20','Selamat pagi/siang, barang yang ditemukan ini memiliki ciri-ciri yang cocok dengan milik saya. Di dalamnya terdapat tanda pengenal khusus yang bisa saya sebutkan detail spesifiknya saat verifikasi langsung.',NULL,'menunggu',NULL,'2026-12-07 13:41:35','2026-12-07 13:41:35'),(9,7,'6b12b94bd702fda30c094c21','Halo, saya sangat yakin barang ini adalah milik saya. Saya kehilangan barang tersebut di sekitar area yang sama persis seperti yang disebutkan kemarin siang. Sebagai bukti tambahan, ada goresan kecil di bagian ujung barang tersebut.',NULL,'menunggu',NULL,'2026-12-07 13:41:35','2026-12-07 13:41:35'),(10,7,'6b12b94bd702fda30c094c22','Ini benar-benar barang saya yang hilang. Terdapat tanda khusus berupa inisial nama saya di bagian bawahnya. Saya sangat berharap barang ini bisa dikembalikan.',NULL,'menunggu',NULL,'2026-12-07 13:41:35','2026-12-07 13:41:35'),(11,11,'6b12b94bd702fda30c094c23','Selamat pagi/siang, barang yang ditemukan ini memiliki ciri-ciri yang cocok dengan milik saya. Di dalamnya terdapat tanda pengenal khusus yang bisa saya sebutkan detail spesifiknya saat verifikasi langsung.',NULL,'menunggu',NULL,'2026-12-07 13:41:35','2026-12-07 13:41:35'),(12,9,'6b12b94bd702fda30c094c24','Selamat pagi/siang, barang yang ditemukan ini memiliki ciri-ciri yang cocok dengan milik saya. Di dalamnya terdapat tanda pengenal khusus yang bisa saya sebutkan detail spesifiknya saat verifikasi langsung.',NULL,'menunggu',NULL,'2026-12-07 13:41:35','2026-12-07 13:41:35');
/*!40000 ALTER TABLE `claims` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `found_items`
--

DROP TABLE IF EXISTS `found_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `found_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `item_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `incident_date` date NOT NULL,
  `location` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reporter_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ditemukan',
  `diklaim_at` timestamp NULL DEFAULT NULL,
  `dikembalikan_at` timestamp NULL DEFAULT NULL,
  `selesai_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `lost_item_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `found_items_user_id_foreign` (`user_id`),
  KEY `found_items_category_status_index` (`category`,`status`),
  KEY `found_items_incident_date_index` (`incident_date`),
  KEY `found_items_category_id_foreign` (`category_id`),
  KEY `found_items_lost_item_id_foreign` (`lost_item_id`),
  CONSTRAINT `found_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `found_items_lost_item_id_foreign` FOREIGN KEY (`lost_item_id`) REFERENCES `lost_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `found_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `found_items`
--

LOCK TABLES `found_items` WRITE;
/*!40000 ALTER TABLE `found_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `found_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lost_items`
--

DROP TABLE IF EXISTS `lost_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lost_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `item_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `incident_date` date NOT NULL,
  `location` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reporter_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hilang',
  `dicari_at` timestamp NULL DEFAULT NULL,
  `ditemukan_at` timestamp NULL DEFAULT NULL,
  `selesai_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lost_items_user_id_foreign` (`user_id`),
  KEY `lost_items_category_status_index` (`category`,`status`),
  KEY `lost_items_incident_date_index` (`incident_date`),
  KEY `lost_items_category_id_foreign` (`category_id`),
  CONSTRAINT `lost_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `lost_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lost_items`
--

LOCK TABLES `lost_items` WRITE;
/*!40000 ALTER TABLE `lost_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `lost_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_07_01_000000_create_lost_items_table',1),(5,'2026_07_03_132008_add_profile_fields_to_users_table',1),(6,'2026_07_05_000000_create_found_items_table',1),(7,'2026_07_05_000001_create_claims_table',1),(8,'2026_07_06_122808_create_categories_table',1),(9,'2026_07_06_131227_add_category_id_to_lost_items_table',1),(10,'2026_07_06_131235_add_category_id_to_found_items_table',1),(11,'2026_07_07_000000_add_lost_item_id_to_found_items_table',1),(12,'2026_07_07_000001_add_status_timestamps_to_items_tables',1),(13,'2026_07_07_005806_migrate_category_to_category_id',1),(14,'2026_07_07_100000_add_photo_to_claims_table',1),(15,'2026_07_07_110000_backfill_missing_category_ids',1),(16,'2026_12_05_000000_prepare_claims_for_mongodb_items',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_angkatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program_studi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fakultas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin User',NULL,'gunggek@gmail.com','081234567890','admin','2301010001','2023','Teknik Informatika','Teknik',NULL,'2026-12-04 10:04:41','$2y$12$5wK.DsYP97UScLb9ggBCyehR/vq/wcZod3gRTs5aU2h6prAuOnlOi','ZJr8Fh88Cl2bw6ymXbktiMPUzU7ekMM13n7EKXsd0P0omhItwcUchrYxGGYm','2026-12-04 10:04:42','2026-12-04 11:54:12'),(2,'Test User','imagesdemo/profilemale2.png','user@example.net','081234567890','user','2301010001','2024','Teknik Informatika','Teknik','Mahasiswa Biologi angkatan 2020 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','FpgulORqYC','2026-12-04 10:04:42','2026-12-04 10:04:42'),(3,'Susanna Moen','imagesdemo/profilemale1.png','metz.annamarie@example.com','081624232516','user','2022352128','2022','Kimia','MIPA','Mahasiswa Kimia angkatan 2022 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','lCcMnB9PaM','2026-12-04 10:04:42','2026-12-04 10:04:42'),(4,'Mrs. Cordia Dickinson','imagesdemo/profilefemale1.png','eschmeler@example.net','082590768280','user','2020780994','2020','Manajemen','Ekonomi dan Bisnis','Mahasiswa Manajemen angkatan 2020 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','cIZ7D21wip','2026-12-04 10:04:42','2026-12-04 10:04:42'),(5,'Colleen Rowe',NULL,'wolf.luciano@example.com','084086268041','user','2022330146','2022','Fisika','MIPA','Mahasiswa Fisika angkatan 2022 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','OSu9YFPYRX','2026-12-04 10:04:42','2026-12-04 10:04:42'),(6,'Chanelle Hansen',NULL,'mstehr@example.net','089218633403','user','2022559095','2022','Kedokteran Umum','Kedokteran','Mahasiswa Kedokteran Umum angkatan 2022 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','8t5rxhzWn6','2026-12-04 10:04:42','2026-12-04 10:04:42'),(7,'Layne Lindgren',NULL,'hherzog@example.com','088959042898','user','2021695436','2021','Fisika','MIPA',NULL,'2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','yddksfQIrh','2026-12-04 10:04:42','2026-12-04 10:04:42'),(8,'Ofelia Hartmann','imagesdemo/profilefemale1.png','vlesch@example.com','088440177272','user','2021591765','2021','Teknik Informatika','Teknik','Mahasiswa Teknik Informatika angkatan 2021 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','VSBeHYsqYw','2026-12-04 10:04:42','2026-12-04 10:04:42'),(9,'Dr. Keenan McGlynn',NULL,'georgiana.reinger@example.org','088048849981','user','2021680557','2021','Fisika','MIPA',NULL,'2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','EuwEUfo8ZJ','2026-12-04 10:04:42','2026-12-04 10:04:42'),(10,'Jillian Kshlerin',NULL,'sheridan.rowe@example.org','081946714238','user','2020234842','2020','Ilmu Hukum','Hukum','Mahasiswa Ilmu Hukum angkatan 2020 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','pJ2UrXfwvF','2026-12-04 10:04:42','2026-12-04 10:04:42'),(11,'Verona Hansen','imagesdemo/profilefemale2.png','bart.deckow@example.net','086563862042','user','2023506550','2023','Arsitektur','Teknik','Mahasiswa Arsitektur angkatan 2023 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','xk3WubeeII','2026-12-04 10:04:42','2026-12-04 10:04:42'),(12,'Mr. Madyson Marquardt DDS','imagesdemo/profilemale2.png','pollich.maggie@example.com','084585572264','user','2021299150','2021','Kimia','MIPA','Mahasiswa Kimia angkatan 2021 Universitas Udayana.','2026-12-04 10:04:42','$2y$12$p0hRHbOD8LPb0V/5IDVvQOGt8AJkhb26WPrU9tuTD5iJMHl8IOca6','rjzbl9Ar31','2026-12-04 10:04:42','2026-12-04 10:04:42'),(14,'gunggek',NULL,'2408561126@student.unud.ac.id',NULL,'user',NULL,NULL,NULL,NULL,NULL,NULL,'$2y$12$l3o8Ld.2n7R0vB1jajBnk.l8KhN812/JYo/ZdUHYdarkWVxwtkFIq',NULL,'2026-12-04 10:07:05','2026-12-04 10:07:05'),(16,'Admin User','imagesdemo/profilefemale2.png','admin@example.net','081234567890','admin','2301010001','2023','Teknik Informatika','Teknik',NULL,'2026-12-04 12:28:13','$2y$12$pkV7nil9jcXg8qMMEfQg7.TIDey13fUM/2AdbzPki95IPsETawefy','ktINTjtL4b','2026-12-04 12:28:13','2026-12-04 12:28:13'),(18,'Ayu Puspa',NULL,'2508561126@gmail.com',NULL,'user',NULL,NULL,NULL,NULL,NULL,NULL,'$2y$12$XXG23Ddf6fadzoZFG6XcKOX/UJVMAplypDUy8/JlFSYJtP7iO5LGS',NULL,'2026-12-05 02:19:01','2026-12-05 02:19:01'),(19,'ayu puspa',NULL,'ayupuspa@student.unud.ac.id',NULL,'user',NULL,NULL,NULL,NULL,NULL,NULL,'$2y$12$HB0eF5Y3vNmFPUy3IugFfeZ.Sl5PlXM97RPWvDvsblGJYBE.Gi0gu',NULL,'2026-12-07 12:00:45','2026-12-07 12:00:45');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 13:45:30
