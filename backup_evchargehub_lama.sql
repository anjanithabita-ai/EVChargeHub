-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: evchargehub
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Table structure for table `charger_reports`
--

DROP TABLE IF EXISTS `charger_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `charger_reports` (
  `id_report` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `id_charger` bigint unsigned NOT NULL,
  `kategori` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('baru','diproses','selesai','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `catatan_operator` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_report`),
  KEY `charger_reports_id_user_foreign` (`id_user`),
  KEY `charger_reports_id_charger_foreign` (`id_charger`),
  CONSTRAINT `charger_reports_id_charger_foreign` FOREIGN KEY (`id_charger`) REFERENCES `chargers` (`id_charger`) ON DELETE CASCADE,
  CONSTRAINT `charger_reports_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `charger_reports`
--

LOCK TABLES `charger_reports` WRITE;
/*!40000 ALTER TABLE `charger_reports` DISABLE KEYS */;
INSERT INTO `charger_reports` VALUES (1,4,5,'Layar atau sistem error','jelek tidak bisa di pakai colokannya patah','selesai',NULL,'2026-10-11 12:02:49','2026-11-09 12:25:03'),(2,4,8,'Kabel atau konektor rusak','tidak bisa dicolok patah','baru',NULL,'2026-11-10 04:43:21','2026-11-10 04:43:21');
/*!40000 ALTER TABLE `charger_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chargers`
--

DROP TABLE IF EXISTS `chargers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chargers` (
  `id_charger` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_location` bigint unsigned NOT NULL,
  `kode_perangkat` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_konektor` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `daya_kw` decimal(6,2) NOT NULL,
  `status` enum('tersedia','digunakan','offline','rusak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_charger`),
  UNIQUE KEY `chargers_kode_perangkat_unique` (`kode_perangkat`),
  KEY `chargers_id_location_foreign` (`id_location`),
  CONSTRAINT `chargers_id_location_foreign` FOREIGN KEY (`id_location`) REFERENCES `locations` (`id_location`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chargers`
--

LOCK TABLES `chargers` WRITE;
/*!40000 ALTER TABLE `chargers` DISABLE KEYS */;
INSERT INTO `chargers` VALUES (1,1,'CH-RAM-01','CCS2',180.00,'tersedia','2026-09-15 21:32:53','2026-11-17 08:31:16'),(2,2,'CH-IGR-01','CCS2',120.00,'tersedia','2026-09-15 21:32:53','2026-09-15 21:32:53'),(3,3,'CH-GDG-01','CCS2',100.00,'tersedia','2026-09-15 21:32:53','2026-09-20 19:07:18'),(4,4,'CH-TSR-01','CCS2',60.00,'tersedia','2026-09-15 21:32:53','2026-09-15 21:32:53'),(5,5,'CH-BGS-01','CCS2',25.00,'tersedia','2026-09-15 21:32:53','2026-09-15 21:32:53'),(6,5,'CH-BGS-02','Type 2',22.00,'tersedia','2026-09-15 21:32:53','2026-09-20 09:52:03'),(7,6,'CH-DIA-01','Type 2',22.00,'tersedia','2026-09-15 21:32:53','2026-11-17 12:00:32'),(8,7,'CH-GAI-01','Type 2',22.00,'tersedia','2026-09-15 21:32:53','2026-11-17 12:05:56'),(9,8,'CH-BAR-01','Type 2',22.00,'tersedia','2026-09-15 21:32:53','2026-11-18 15:44:36'),(10,9,'CH-SAP-01','Type 2',7.00,'tersedia','2026-09-15 21:32:54','2026-10-07 13:45:41');
/*!40000 ALTER TABLE `chargers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `charging_sessions`
--

DROP TABLE IF EXISTS `charging_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `charging_sessions` (
  `id_session` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `id_vehicle` bigint unsigned NOT NULL,
  `id_charger` bigint unsigned NOT NULL,
  `id_tariff` bigint unsigned NOT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `energi_kwh` decimal(10,4) DEFAULT '0.0000',
  `durasi_menit` int NOT NULL DEFAULT '0',
  `total_biaya` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('berlangsung','selesai','dibatalkan','gagal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berlangsung',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_session`),
  KEY `charging_sessions_id_user_foreign` (`id_user`),
  KEY `charging_sessions_id_vehicle_foreign` (`id_vehicle`),
  KEY `charging_sessions_id_charger_foreign` (`id_charger`),
  KEY `charging_sessions_id_tariff_foreign` (`id_tariff`),
  CONSTRAINT `charging_sessions_id_charger_foreign` FOREIGN KEY (`id_charger`) REFERENCES `chargers` (`id_charger`),
  CONSTRAINT `charging_sessions_id_tariff_foreign` FOREIGN KEY (`id_tariff`) REFERENCES `tariffs` (`id_tariff`),
  CONSTRAINT `charging_sessions_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  CONSTRAINT `charging_sessions_id_vehicle_foreign` FOREIGN KEY (`id_vehicle`) REFERENCES `vehicles` (`id_vehicle`)
) ENGINE=InnoDB AUTO_INCREMENT=119 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `charging_sessions`
--

LOCK TABLES `charging_sessions` WRITE;
/*!40000 ALTER TABLE `charging_sessions` DISABLE KEYS */;
INSERT INTO `charging_sessions` VALUES (1,4,2,9,3,'2026-09-19 08:47:45','2026-09-19 08:47:55',0.0000,0,0.00,'dibatalkan','2026-09-19 08:47:45','2026-09-19 08:47:55'),(2,4,2,9,3,'2026-09-19 08:48:03','2026-09-19 08:48:09',0.0400,0,99.06,'selesai','2026-09-19 08:48:03','2026-09-19 08:48:09'),(3,4,2,9,3,'2026-09-19 08:56:23','2026-09-19 08:56:31',0.0500,0,127.10,'selesai','2026-09-19 08:56:23','2026-09-19 08:56:31'),(4,4,2,9,3,'2026-09-19 08:57:17','2026-09-19 08:57:22',0.0300,0,76.78,'selesai','2026-09-19 08:57:17','2026-09-19 08:57:22'),(5,4,2,9,3,'2026-09-19 09:02:45','2026-09-19 09:02:48',0.0200,0,60.17,'selesai','2026-09-19 09:02:45','2026-09-19 09:02:48'),(6,4,2,9,3,'2026-09-19 09:08:36','2026-09-19 09:08:40',0.0300,0,72.66,'selesai','2026-09-19 09:08:36','2026-09-19 09:08:40'),(7,4,2,9,3,'2026-09-19 09:09:00','2026-09-19 09:09:02',0.0200,0,45.69,'selesai','2026-09-19 09:09:00','2026-09-19 09:09:02'),(8,4,2,9,3,'2026-09-19 09:12:22','2026-09-19 09:12:26',0.0200,0,62.43,'selesai','2026-09-19 09:12:22','2026-09-19 09:12:26'),(9,4,2,9,3,'2026-09-19 09:12:45','2026-09-19 09:12:49',0.0300,0,69.84,'selesai','2026-09-19 09:12:45','2026-09-19 09:12:49'),(10,4,2,1,1,'2026-09-19 11:50:00','2026-09-19 11:50:05',0.2800,0,707.49,'selesai','2026-09-19 11:50:00','2026-09-19 11:50:05'),(11,4,2,3,2,'2026-09-19 11:50:41',NULL,0.0000,0,0.00,'berlangsung','2026-09-19 11:50:41','2026-09-19 11:50:41'),(12,4,2,9,3,'2026-09-20 07:52:30','2026-09-20 07:52:34',0.0300,0,64.09,'selesai','2026-09-20 07:52:30','2026-09-20 07:52:34'),(13,4,2,7,7,'2026-09-20 09:50:59','2026-09-20 09:51:04',0.0300,0,84.65,'selesai','2026-09-20 09:50:59','2026-09-20 09:51:04'),(14,4,2,8,8,'2026-09-20 09:51:39','2026-09-20 09:51:42',0.0200,0,59.84,'selesai','2026-09-20 09:51:39','2026-09-20 09:51:42'),(15,4,2,6,6,'2026-09-20 09:51:59','2026-09-20 09:52:03',0.0300,0,64.38,'selesai','2026-09-20 09:51:59','2026-09-20 09:52:03'),(16,4,2,9,3,'2026-09-20 10:02:00','2026-09-20 10:02:03',0.0200,0,55.66,'selesai','2026-09-20 10:02:00','2026-09-20 10:02:03'),(17,4,2,7,7,'2026-09-20 10:03:22','2026-09-20 10:03:37',0.0000,0,0.00,'dibatalkan','2026-09-20 10:03:22','2026-09-20 10:03:37'),(18,4,2,9,3,'2026-09-20 11:14:59','2026-09-20 11:22:56',0.0000,1,0.00,'selesai','2026-09-20 11:14:59','2026-09-20 11:22:56'),(19,4,2,9,3,'2026-09-20 11:25:14','2026-09-20 11:25:21',0.0400,0,100.00,'selesai','2026-09-20 11:25:14','2026-09-20 11:25:21'),(20,4,2,9,3,'2026-09-20 11:53:50','2026-09-20 11:53:56',0.0400,0,100.00,'selesai','2026-09-20 11:53:50','2026-09-20 11:53:56'),(21,4,2,9,3,'2026-09-20 12:01:01','2026-09-20 12:04:32',0.0000,0,0.00,'dibatalkan','2026-09-20 12:01:01','2026-09-20 12:04:32'),(22,4,2,7,7,'2026-09-20 12:02:26','2026-09-20 12:02:32',0.0400,0,100.00,'selesai','2026-09-20 12:02:26','2026-09-20 12:02:32'),(23,4,2,9,3,'2026-09-20 12:07:56','2026-09-20 12:08:00',0.0300,0,75.00,'selesai','2026-09-20 12:07:56','2026-09-20 12:08:00'),(24,4,2,9,3,'2026-09-20 12:08:32','2026-09-20 12:08:37',0.0300,0,75.00,'selesai','2026-09-20 12:08:32','2026-09-20 12:08:37'),(25,4,2,9,3,'2026-09-20 12:11:16','2026-09-20 12:11:21',0.0300,1,82.73,'selesai','2026-09-20 12:11:16','2026-09-20 12:11:21'),(26,4,2,9,3,'2026-09-21 11:15:09','2026-09-21 11:15:13',0.0300,1,76.11,'selesai','2026-09-21 11:15:09','2026-09-21 11:15:13'),(27,4,2,9,3,'2026-09-21 18:19:29','2026-09-21 18:19:33',0.0200,1,61.24,'selesai','2026-09-21 18:19:29','2026-09-21 18:19:33'),(28,4,2,9,3,'2026-09-21 18:21:46','2026-09-21 18:21:50',0.0300,1,74.89,'selesai','2026-09-21 18:21:46','2026-09-21 18:21:50'),(29,4,2,9,3,'2026-09-21 18:25:07','2026-09-21 18:25:10',0.0200,1,59.53,'selesai','2026-09-21 18:25:07','2026-09-21 18:25:10'),(30,4,2,9,3,'2026-09-21 18:41:22','2026-09-21 18:41:52',0.1900,1,471.27,'selesai','2026-09-21 18:41:22','2026-09-21 18:41:52'),(31,4,2,9,3,'2026-09-23 13:47:23','2026-09-23 13:47:32',0.0600,1,140.82,'selesai','2026-09-23 13:47:23','2026-09-23 13:47:32'),(32,4,2,9,3,'2026-09-23 13:50:41','2026-09-23 13:50:45',0.0300,1,74.61,'selesai','2026-09-23 13:50:41','2026-09-23 13:50:45'),(33,4,2,9,3,'2026-09-23 13:51:07','2026-09-23 13:51:18',0.0700,1,177.76,'selesai','2026-09-23 13:51:07','2026-09-23 13:51:18'),(34,4,2,9,3,'2026-09-23 14:04:59','2026-09-23 14:05:18',0.1200,1,290.59,'selesai','2026-09-23 14:04:59','2026-09-23 14:05:18'),(35,4,2,9,3,'2026-09-25 21:50:53','2026-09-25 21:50:57',0.0300,1,73.60,'selesai','2026-09-25 21:50:53','2026-09-25 21:50:57'),(36,4,2,9,3,'2026-09-25 22:06:18','2026-09-25 22:06:21',0.0200,1,58.90,'selesai','2026-09-25 22:06:18','2026-09-25 22:06:21'),(37,4,2,9,3,'2026-09-25 22:14:08','2026-09-25 22:14:12',0.0300,1,74.11,'selesai','2026-09-25 22:14:08','2026-09-25 22:14:12'),(38,4,2,9,3,'2026-09-25 22:32:25','2026-09-25 22:32:28',0.0200,1,52.61,'selesai','2026-09-25 22:32:25','2026-09-25 22:32:28'),(39,4,2,9,3,'2026-09-25 22:54:43','2026-09-25 22:54:50',0.0400,1,107.12,'selesai','2026-09-25 22:54:43','2026-09-25 22:54:50'),(40,4,2,9,3,'2026-09-25 22:57:10','2026-09-25 22:57:13',0.0200,1,49.43,'selesai','2026-09-25 22:57:10','2026-09-25 22:57:13'),(41,4,2,9,3,'2026-09-27 18:04:37','2026-09-27 18:04:40',0.0200,1,61.00,'selesai','2026-09-27 18:04:37','2026-09-27 18:04:41'),(42,4,2,9,3,'2026-09-27 18:19:25','2026-09-27 18:19:30',0.0300,1,84.10,'selesai','2026-09-27 18:19:25','2026-09-27 18:19:30'),(43,4,2,9,3,'2026-09-28 17:49:53','2026-09-28 17:49:58',0.0300,1,78.41,'selesai','2026-09-28 17:49:53','2026-09-28 17:49:58'),(44,4,2,9,3,'2026-09-28 18:00:14','2026-09-28 18:02:17',0.7600,3,1889.76,'selesai','2026-09-28 18:00:14','2026-09-28 18:02:17'),(45,4,2,9,3,'2026-09-28 18:02:59','2026-09-28 18:03:04',0.0300,1,81.22,'selesai','2026-09-28 18:02:59','2026-09-28 18:03:04'),(46,4,2,9,3,'2026-09-28 18:22:05','2026-09-28 18:22:09',0.0300,1,68.78,'selesai','2026-09-28 18:22:05','2026-09-28 18:22:09'),(47,4,2,9,3,'2026-09-29 11:19:27','2026-09-29 11:19:31',0.0300,1,75.00,'selesai','2026-09-29 11:19:27','2026-09-29 11:19:31'),(48,4,2,9,3,'2026-09-30 13:32:51','2026-09-30 13:35:36',1.0100,3,2529.77,'selesai','2026-09-30 13:32:51','2026-09-30 13:35:36'),(49,4,2,9,3,'2026-09-30 13:49:31','2026-09-30 13:49:38',0.0500,1,114.33,'selesai','2026-09-30 13:49:31','2026-09-30 13:49:38'),(50,4,2,9,3,'2026-09-30 13:49:58','2026-09-30 13:50:07',0.0600,1,137.60,'selesai','2026-09-30 13:49:58','2026-09-30 13:50:07'),(51,4,2,9,3,'2026-09-30 13:52:32','2026-09-30 13:52:36',0.0300,1,74.31,'selesai','2026-09-30 13:52:32','2026-09-30 13:52:36'),(52,4,2,9,3,'2026-10-04 17:13:25','2026-10-04 17:13:35',0.0600,1,157.75,'selesai','2026-10-04 17:13:25','2026-10-04 17:13:35'),(53,4,2,9,3,'2026-10-04 17:34:42','2026-10-04 17:34:46',0.0300,1,67.08,'selesai','2026-10-04 17:34:42','2026-10-04 17:34:46'),(54,4,2,9,3,'2026-10-04 17:36:12','2026-10-04 17:36:17',0.0400,1,89.77,'selesai','2026-10-04 17:36:12','2026-10-04 17:36:17'),(55,4,2,9,3,'2026-10-04 17:41:08','2026-10-04 17:41:13',0.0300,1,76.39,'selesai','2026-10-04 17:41:08','2026-10-04 17:41:13'),(56,4,2,9,3,'2026-10-04 18:20:22','2026-10-04 18:20:26',0.0300,1,69.37,'selesai','2026-10-04 18:20:22','2026-10-04 18:20:26'),(57,4,2,9,3,'2026-10-04 18:21:53','2026-10-04 18:21:56',0.0200,1,60.12,'selesai','2026-10-04 18:21:53','2026-10-04 18:21:56'),(58,4,2,9,3,'2026-10-04 18:24:11','2026-10-04 18:33:37',3.4600,10,8660.07,'selesai','2026-10-04 18:24:11','2026-10-04 18:33:37'),(59,4,2,9,3,'2026-10-04 18:36:58','2026-10-04 18:37:01',0.0200,1,56.44,'selesai','2026-10-04 18:36:58','2026-10-04 18:37:01'),(60,4,2,9,3,'2026-10-04 20:00:59','2026-10-04 20:01:02',0.0200,1,51.80,'selesai','2026-10-04 20:00:59','2026-10-04 20:01:02'),(61,4,2,9,3,'2026-10-04 20:07:52','2026-10-04 20:07:55',0.0200,1,52.50,'selesai','2026-10-04 20:07:52','2026-10-04 20:07:55'),(62,4,2,9,3,'2026-10-04 22:33:27','2026-10-04 22:33:30',0.0200,1,59.34,'selesai','2026-10-04 22:33:27','2026-10-04 22:33:30'),(63,4,2,9,3,'2026-10-04 22:45:45','2026-10-04 22:45:52',0.0500,1,114.07,'selesai','2026-10-04 22:45:45','2026-10-04 22:45:52'),(64,4,2,9,3,'2026-10-04 22:54:06','2026-10-04 22:54:09',0.0000,0,0.00,'dibatalkan','2026-10-04 22:54:06','2026-10-04 22:54:09'),(65,4,2,9,3,'2026-10-04 22:54:28','2026-10-04 22:54:33',0.0300,1,77.09,'selesai','2026-10-04 22:54:28','2026-10-04 22:54:33'),(66,4,2,9,3,'2026-10-04 22:55:10','2026-10-04 22:55:14',0.0200,1,62.46,'selesai','2026-10-04 22:55:10','2026-10-04 22:55:14'),(67,4,2,9,3,'2026-10-04 22:59:02','2026-10-04 22:59:05',0.0200,1,55.00,'selesai','2026-10-04 22:59:02','2026-10-04 22:59:05'),(68,4,2,7,7,'2026-10-06 11:46:42',NULL,0.0000,0,0.00,'berlangsung','2026-10-06 11:46:42','2026-10-06 11:46:42'),(69,4,2,8,8,'2026-10-07 13:31:31','2026-10-07 13:32:34',0.3900,2,976.95,'selesai','2026-10-07 13:31:31','2026-10-07 13:32:34'),(70,4,2,10,9,'2026-10-07 13:45:38','2026-10-07 13:45:41',0.0100,1,18.05,'selesai','2026-10-07 13:45:38','2026-10-07 13:45:41'),(71,4,2,9,3,'2026-10-07 14:33:49','2026-10-07 14:33:53',0.0300,1,76.10,'selesai','2026-10-07 14:33:49','2026-10-07 14:33:53'),(72,4,2,9,3,'2026-10-07 14:34:47','2026-10-07 14:34:52',0.0300,1,85.03,'selesai','2026-10-07 14:34:47','2026-10-07 14:34:52'),(73,4,2,9,3,'2026-10-07 18:58:48','2026-10-07 18:58:51',0.0200,1,50.05,'selesai','2026-10-07 18:58:48','2026-10-07 18:58:51'),(74,4,2,9,3,'2026-10-07 19:00:17','2026-10-07 19:00:20',0.0200,1,51.00,'selesai','2026-10-07 19:00:17','2026-10-07 19:00:20'),(75,4,6,1,1,'2026-10-07 19:10:27','2026-10-07 19:10:30',0.1900,1,464.67,'selesai','2026-10-07 19:10:27','2026-10-07 19:10:30'),(76,4,2,9,3,'2026-10-10 20:41:52','2026-10-10 20:41:55',0.0200,1,49.32,'selesai','2026-10-10 20:41:52','2026-10-10 20:41:55'),(77,4,2,9,3,'2026-10-11 15:14:21','2026-10-11 15:14:25',0.0200,1,61.50,'selesai','2026-10-11 15:14:21','2026-10-11 15:14:25'),(78,4,2,9,3,'2026-11-04 15:34:59','2026-11-04 15:35:03',0.0300,1,75.37,'selesai','2026-11-04 15:34:59','2026-11-04 15:35:03'),(79,4,2,9,3,'2026-11-09 12:08:23','2026-11-09 12:08:28',0.0400,1,88.04,'selesai','2026-11-09 12:08:23','2026-11-09 12:08:28'),(80,4,2,8,8,'2026-11-09 12:38:00','2026-11-09 12:38:12',0.0800,1,195.03,'selesai','2026-11-09 12:38:00','2026-11-09 12:38:12'),(81,4,2,8,8,'2026-11-09 12:48:37','2026-11-09 12:48:43',0.0400,1,104.90,'selesai','2026-11-09 12:48:37','2026-11-09 12:48:43'),(82,4,2,9,3,'2026-11-09 12:59:56','2026-11-09 13:00:03',0.0000,0,0.00,'dibatalkan','2026-11-09 12:59:56','2026-11-09 13:00:03'),(83,4,2,9,3,'2026-11-09 13:13:42','2026-11-09 13:13:46',0.0000,0,0.00,'dibatalkan','2026-11-09 13:13:42','2026-11-09 13:13:46'),(84,4,2,7,7,'2026-11-09 13:19:28','2026-11-09 13:19:33',0.0300,1,78.81,'selesai','2026-11-09 13:19:28','2026-11-09 13:19:33'),(85,4,2,9,3,'2026-11-09 13:33:04','2026-11-09 13:33:09',0.0300,1,84.40,'selesai','2026-11-09 13:33:04','2026-11-09 13:33:09'),(86,4,2,7,7,'2026-11-09 13:47:57','2026-11-09 13:48:00',0.0200,1,60.11,'selesai','2026-11-09 13:47:57','2026-11-09 13:48:00'),(87,4,2,9,3,'2026-11-09 13:51:09','2026-11-09 13:51:13',0.0300,1,73.43,'selesai','2026-11-09 13:51:09','2026-11-09 13:51:13'),(88,4,2,9,3,'2026-11-09 13:55:18','2026-11-09 13:55:21',0.0200,1,48.93,'selesai','2026-11-09 13:55:18','2026-11-09 13:55:21'),(89,4,2,9,3,'2026-11-10 10:47:32','2026-11-10 10:47:37',0.0300,1,76.83,'selesai','2026-11-10 10:47:32','2026-11-10 10:47:37'),(90,4,2,9,3,'2026-11-10 10:49:18','2026-11-10 10:49:22',0.0300,1,63.97,'selesai','2026-11-10 10:49:18','2026-11-10 10:49:22'),(91,4,2,9,3,'2026-11-10 10:58:32','2026-11-10 10:58:35',0.0200,1,57.68,'selesai','2026-11-10 10:58:32','2026-11-10 10:58:35'),(92,4,2,9,3,'2026-11-10 11:05:59','2026-11-10 11:06:03',0.0300,1,69.32,'selesai','2026-11-10 11:05:59','2026-11-10 11:06:03'),(93,4,2,9,3,'2026-11-10 11:06:54','2026-11-10 11:06:59',0.0300,1,84.48,'selesai','2026-11-10 11:06:54','2026-11-10 11:06:59'),(94,4,2,9,3,'2026-11-10 11:13:20','2026-11-10 11:13:24',0.0300,1,75.50,'selesai','2026-11-10 11:13:20','2026-11-10 11:13:24'),(95,4,2,9,3,'2026-11-10 11:15:20','2026-11-10 11:15:24',0.0300,1,62.77,'selesai','2026-11-10 11:15:20','2026-11-10 11:15:24'),(96,4,2,9,3,'2026-11-10 11:17:18','2026-11-10 11:17:22',0.0300,1,74.09,'selesai','2026-11-10 11:17:18','2026-11-10 11:17:22'),(97,4,2,9,3,'2026-11-10 11:23:48','2026-11-10 11:23:52',0.0300,1,63.74,'selesai','2026-11-10 11:23:48','2026-11-10 11:23:52'),(98,4,2,9,3,'2026-11-10 11:24:31','2026-11-10 11:24:35',0.0300,1,72.07,'selesai','2026-11-10 11:24:31','2026-11-10 11:24:35'),(99,4,2,9,3,'2026-11-10 11:25:51','2026-11-10 11:25:54',0.0200,1,55.34,'selesai','2026-11-10 11:25:51','2026-11-10 11:25:54'),(100,4,2,9,3,'2026-11-10 11:41:11','2026-11-10 11:41:16',0.0300,1,76.58,'selesai','2026-11-10 11:41:11','2026-11-10 11:41:16'),(101,4,2,9,3,'2026-11-10 11:50:50','2026-11-10 11:50:53',0.0200,1,49.72,'selesai','2026-11-10 11:50:50','2026-11-10 11:50:53'),(102,4,2,9,3,'2026-11-11 11:21:21','2026-11-11 11:21:25',0.0300,1,71.72,'selesai','2026-11-11 11:21:21','2026-11-11 11:21:25'),(103,4,2,9,3,'2026-11-13 22:28:40','2026-11-13 22:28:43',0.0200,1,60.82,'selesai','2026-11-13 22:28:40','2026-11-13 22:28:43'),(104,4,2,9,3,'2026-11-13 22:29:01','2026-11-13 22:29:03',0.0200,1,41.15,'selesai','2026-11-13 22:29:01','2026-11-13 22:29:03'),(105,4,2,9,3,'2026-11-16 17:51:53','2026-11-16 17:51:56',0.0200,1,57.38,'selesai','2026-11-16 17:51:53','2026-11-16 17:51:56'),(106,4,2,9,3,'2026-11-16 17:57:15','2026-11-16 17:57:25',0.0000,0,0.00,'dibatalkan','2026-11-16 17:57:15','2026-11-16 17:57:25'),(107,4,2,9,3,'2026-11-16 17:57:37','2026-11-16 18:02:49',1.9100,6,4775.95,'selesai','2026-11-16 17:57:37','2026-11-16 18:02:49'),(108,4,2,9,3,'2026-11-17 08:22:08','2026-11-17 08:22:34',0.1600,1,400.30,'selesai','2026-11-17 08:22:08','2026-11-17 08:22:34'),(109,4,2,9,3,'2026-11-17 10:05:30','2026-11-17 10:05:46',0.1000,1,258.18,'selesai','2026-11-17 10:05:30','2026-11-17 10:05:46'),(110,4,2,9,3,'2026-11-17 10:30:05','2026-11-17 10:30:09',0.0300,1,72.64,'selesai','2026-11-17 10:30:05','2026-11-17 10:30:09'),(111,4,2,9,3,'2026-11-17 10:32:02','2026-11-17 10:32:05',0.0200,1,60.38,'selesai','2026-11-17 10:32:02','2026-11-17 10:32:05'),(112,4,2,7,7,'2026-11-17 11:35:00','2026-11-17 11:35:06',0.0400,1,94.35,'selesai','2026-11-17 11:35:00','2026-11-17 11:35:06'),(113,4,2,7,7,'2026-11-17 11:40:06','2026-11-17 11:40:10',0.0300,1,68.09,'selesai','2026-11-17 11:40:06','2026-11-17 11:40:10'),(114,4,2,7,7,'2026-11-17 11:48:43','2026-11-17 11:48:48',0.0300,1,80.64,'selesai','2026-11-17 11:48:43','2026-11-17 11:48:48'),(115,4,2,7,7,'2026-11-17 11:50:48','2026-11-17 11:50:51',0.0200,1,55.62,'selesai','2026-11-17 11:50:48','2026-11-17 11:50:51'),(116,4,2,7,7,'2026-11-17 12:00:26','2026-11-17 12:00:32',0.0400,1,106.52,'selesai','2026-11-17 12:00:26','2026-11-17 12:00:32'),(117,4,2,8,8,'2026-11-17 12:05:52','2026-11-17 12:05:56',0.0300,1,71.62,'selesai','2026-11-17 12:05:52','2026-11-17 12:05:56'),(118,4,2,9,3,'2026-11-18 15:44:32','2026-11-18 15:44:36',0.0300,1,73.10,'selesai','2026-11-18 15:44:32','2026-11-18 15:44:36');
/*!40000 ALTER TABLE `charging_sessions` ENABLE KEYS */;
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
-- Table structure for table `locations`
--

DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `id_location` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_lokasi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `jam_buka` time DEFAULT NULL,
  `jam_tutup` time DEFAULT NULL,
  `fasilitas` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','tutup','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_location`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `locations`
--

LOCK TABLES `locations` WRITE;
/*!40000 ALTER TABLE `locations` DISABLE KEYS */;
INSERT INTO `locations` VALUES (1,'Hotel Royal Ambarukmo','Jl. Laksda Adi Sucipto No.81, Ambarukmo, Caturtunggal, Depok, Sleman, DIY',-7.7823000,110.4030500,'00:00:00','23:59:59','Hotel, parkir, charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(2,'iGreen+ 107 Yogyakarta','Jl. Menukan No.12-6, Brontokusuman, Mergangsan, Kota Yogyakarta, DIY',-7.8244000,110.3695000,'00:00:00','23:59:59','Charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(3,'Istana Gedung Agung Yogyakarta','Jalan Ahmad Yani, Ngupasan, Gondomanan, Kota Yogyakarta, DIY 55122',-7.8001900,110.3638700,'00:00:00','23:59:59','Charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(4,'Hotel Taman Sari','Jl. Letjen S Parman, Yogyakarta, DIY',-7.8086200,110.3553700,'00:00:00','23:59:59','Hotel, parkir, charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(5,'PT Bagas Setto','Jl. Kebun Raya, Yogyakarta, DIY',-7.8026000,110.3984800,'00:00:00','23:59:59','Charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(6,'Diamond Hotel Yogyakarta','Jl. Laksda Adi Sucipto, Yogyakarta, DIY',-7.7830000,110.4050000,'00:00:00','23:59:59','Hotel, parkir, charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(7,'Gaia Cosmo Hotel','Jl. Ipda Tut Harsono No.16, Muja Muju, Umbulharjo, Kota Yogyakarta, DIY 55165',-7.7989800,110.3926900,'00:00:00','23:59:59','Hotel, parkir, charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(8,'Barsa City by Ciputra','Jl. Laksda Adi Sucipto, Yogyakarta, DIY',-7.7835000,110.4090000,'00:00:00','23:59:59','Apartemen, parkir, charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59'),(9,'Hotel New Saphir Yogyakarta','Jl. Laksda Adi Sucipto No.38, Demangan, Gondokusuman, Kota Yogyakarta, DIY',-7.7835000,110.3940000,'00:00:00','23:59:59','Hotel, parkir, charging kendaraan listrik',NULL,'aktif','2026-09-15 21:31:59','2026-09-15 21:31:59');
/*!40000 ALTER TABLE `locations` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_09_11_032531_create_vehicles_table',1),(5,'2026_09_11_032532_create_locations_table',1),(6,'2026_09_11_032542_create_chargers_table',1),(7,'2026_09_11_032543_create_tariffs_table',1),(8,'2026_09_11_032544_create_charging_sessions_table',1),(9,'2026_09_11_032545_create_payments_table',1),(10,'2026_09_14_064044_add_username_to_users_table',2),(11,'2026_09_20_092443_create_notifications_table',3),(12,'2026_09_29_095259_create_station_reviews_table',1),(13,'2026_09_29_095259_create_station_reviews_table',3),(14,'2026_10_04_185518_add_foto_to_users_table',4),(15,'2026_10_04_201644_update_metode_payment_add_virtual_account',5),(16,'2026_10_11_000001_create_charger_reports_table',6),(17,'2026_11_10_105555_add_virtual_account_to_payments_metode_enum',7),(18,'2026_11_10_105736_add_virtual_account_to_payments_metode_enum',8),(19,'2026_11_13_000001_add_saldo_to_users_table',9),(20,'2026_11_13_000002_create_wallet_transactions_table',9);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('payment','charging','vehicle','system') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'system',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #37 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-25 15:14:18','2026-09-25 15:54:27'),(2,4,'Selamat datang di EVChargeHub','Akun Anda berhasil masuk ke sistem EVChargeHub. Selamat menggunakan layanan kami.','system',1,'2026-09-25 15:19:18','2026-09-25 15:54:27'),(3,4,'Tambahkan kendaraan','Silakan tambahkan kendaraan listrik Anda sebelum melakukan charging.','vehicle',1,'2026-09-25 15:19:18','2026-09-25 15:54:27'),(4,4,'Charging Station tersedia','Anda dapat melihat lokasi charging station dan charger yang tersedia.','system',1,'2026-09-25 15:19:18','2026-09-25 15:54:27'),(5,4,'Siap melakukan charging','Pilih charging station dan charger yang tersedia untuk memulai sesi charging.','charging',1,'2026-09-25 15:19:18','2026-09-25 15:54:27'),(10,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #38 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-25 15:32:34','2026-09-25 15:54:27'),(11,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #39 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-25 15:54:57','2026-09-25 15:55:27'),(12,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #40 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-25 15:57:18','2026-09-25 15:57:24'),(13,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #41 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-27 11:04:51','2026-09-29 04:19:14'),(14,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #42 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-27 11:19:41','2026-09-29 04:19:14'),(15,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #43 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-28 10:50:08','2026-09-29 04:19:14'),(16,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #44 telah berhasil diproses.','payment',1,'2026-09-28 11:02:40','2026-09-29 04:19:14'),(17,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #45 telah berhasil diproses.','payment',1,'2026-09-28 11:03:28','2026-09-29 04:19:14'),(18,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #46 telah berhasil diproses.','payment',1,'2026-09-28 11:22:18','2026-09-29 04:19:14'),(19,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #47 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-29 04:19:39','2026-09-29 04:19:43'),(20,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #48 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-30 06:35:45','2026-09-30 06:35:50'),(21,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #50 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-09-30 06:50:17','2026-09-30 06:50:23'),(22,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #51 telah berhasil diproses.','payment',1,'2026-09-30 06:53:13','2026-09-30 07:01:05'),(23,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #54 telah berhasil diproses.','payment',1,'2026-10-04 10:40:56','2026-10-04 11:42:48'),(24,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #55 telah berhasil diproses.','payment',1,'2026-10-04 11:20:11','2026-10-04 11:42:48'),(25,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #56 telah berhasil diproses.','payment',1,'2026-10-04 11:21:40','2026-10-04 11:42:48'),(26,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #58 telah berhasil diproses.','payment',1,'2026-10-04 11:33:50','2026-10-04 11:42:48'),(27,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #59 telah berhasil diproses.','payment',1,'2026-10-04 11:40:38','2026-10-04 11:42:48'),(28,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #62 telah berhasil diproses.','payment',1,'2026-10-04 15:33:43','2026-10-04 15:34:00'),(29,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #63 telah berhasil diproses.','payment',1,'2026-10-04 15:53:00','2026-10-04 15:53:55'),(30,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #65 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-10-04 15:54:40','2026-10-04 15:54:53'),(31,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #66 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-10-04 15:55:20','2026-10-04 15:55:36'),(32,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #67 telah berhasil diproses.','payment',1,'2026-10-04 15:59:22','2026-10-04 15:59:27'),(33,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #69 telah berhasil diproses.','payment',1,'2026-10-07 06:33:53','2026-10-07 06:34:01'),(34,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #70 telah berhasil diproses.','payment',1,'2026-10-07 06:46:10','2026-10-07 06:46:17'),(35,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #71 telah berhasil diproses.','payment',1,'2026-10-07 07:34:29','2026-10-07 07:35:49'),(36,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #72 telah berhasil diproses.','payment',1,'2026-10-07 07:35:02','2026-10-07 07:35:49'),(37,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #73 telah berhasil diproses.','payment',1,'2026-10-07 11:58:59','2026-10-07 11:59:03'),(38,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #74 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-10-07 12:00:25','2026-10-07 12:00:39'),(39,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #74 telah berhasil diproses.','payment',1,'2026-10-07 12:00:35','2026-10-07 12:00:39'),(40,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #75 telah berhasil diproses.','payment',1,'2026-10-07 12:10:42','2026-10-07 12:10:47'),(41,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #76 telah berhasil diproses.','payment',1,'2026-10-10 13:42:24','2026-10-10 13:42:30'),(42,4,'Pembayaran Gagal','Pembayaran untuk sesi charging #77 gagal diproses. Silakan coba metode pembayaran kembali.','payment',1,'2026-10-11 08:14:32','2026-10-11 08:18:53'),(43,5,'Selamat datang di EVChargeHub','Akun Anda berhasil masuk ke sistem EVChargeHub. Selamat menggunakan layanan kami.','system',0,'2026-10-11 09:09:35','2026-10-11 09:09:35'),(44,5,'Tambahkan kendaraan','Silakan tambahkan kendaraan listrik Anda sebelum melakukan charging.','vehicle',0,'2026-10-11 09:09:35','2026-10-11 09:09:35'),(45,5,'Charging Station tersedia','Anda dapat melihat lokasi charging station dan charger yang tersedia.','system',0,'2026-10-11 09:09:35','2026-10-11 09:09:35'),(46,5,'Siap melakukan charging','Pilih charging station dan charger yang tersedia untuk memulai sesi charging.','charging',0,'2026-10-11 09:09:35','2026-10-11 09:09:35'),(47,4,'Laporan charger berhasil dikirim','Laporan #1 berhasil dikirim dan menunggu pemeriksaan operator.','system',1,'2026-10-11 12:02:49','2026-10-11 12:07:35'),(48,4,'Pembaruan laporan charger','Status laporan #1 sedang diproses.','system',1,'2026-10-11 12:13:05','2026-10-11 12:30:46'),(49,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #78 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-04 15:35:09','2026-11-09 12:07:52'),(50,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #78 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-04 15:35:15','2026-11-09 12:07:52'),(51,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #78 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-04 15:36:52','2026-11-09 12:07:52'),(52,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #79 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 12:08:35','2026-11-09 12:16:29'),(53,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #79 telah berhasil diproses.','payment',1,'2026-11-09 12:15:55','2026-11-09 12:16:29'),(54,4,'Pembaruan laporan charger','Status laporan #1 telah diselesaikan.','system',1,'2026-11-09 12:25:03','2026-11-09 12:25:22'),(55,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #80 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 12:38:21','2026-11-09 12:58:56'),(56,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #80 telah berhasil diproses.','payment',1,'2026-11-09 12:48:14','2026-11-09 12:58:56'),(57,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #81 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 12:49:01','2026-11-09 12:58:56'),(58,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #81 telah berhasil diproses.','payment',1,'2026-11-09 12:53:59','2026-11-09 12:58:56'),(59,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #84 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 13:19:44','2026-11-09 13:32:45'),(60,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #84 telah berhasil diproses.','payment',1,'2026-11-09 13:32:37','2026-11-09 13:32:45'),(61,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #85 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 13:43:48','2026-11-10 10:47:17'),(62,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #85 telah berhasil diproses.','payment',1,'2026-11-09 13:47:46','2026-11-10 10:47:17'),(63,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #86 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 13:48:05','2026-11-10 10:47:17'),(64,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #86 telah berhasil diproses.','payment',1,'2026-11-09 13:50:57','2026-11-10 10:47:17'),(65,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #87 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 13:51:23','2026-11-10 10:47:17'),(66,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #87 telah berhasil diproses.','payment',1,'2026-11-09 13:55:09','2026-11-10 10:47:17'),(67,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #88 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-09 13:55:29','2026-11-10 10:47:17'),(68,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #89 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 10:47:47','2026-11-10 11:13:44'),(69,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #89 telah berhasil diproses.','payment',1,'2026-11-10 10:47:55','2026-11-10 11:13:44'),(70,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #90 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 10:49:31','2026-11-10 11:13:44'),(71,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #90 telah berhasil diproses.','payment',1,'2026-11-10 10:58:22','2026-11-10 11:13:44'),(72,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #91 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 10:58:41','2026-11-10 11:13:44'),(73,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #91 telah berhasil diproses.','payment',1,'2026-11-10 11:05:49','2026-11-10 11:13:44'),(74,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #92 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 11:06:10','2026-11-10 11:13:44'),(75,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #92 telah berhasil diproses.','payment',1,'2026-11-10 11:06:17','2026-11-10 11:13:44'),(76,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #93 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 11:07:06','2026-11-10 11:13:44'),(77,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #93 telah berhasil diproses.','payment',1,'2026-11-10 11:13:12','2026-11-10 11:13:44'),(78,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #94 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 11:13:32','2026-11-10 11:13:44'),(79,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #94 telah berhasil diproses.','payment',1,'2026-11-10 11:13:39','2026-11-10 11:13:44'),(80,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #95 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 11:15:31','2026-11-10 04:24:51'),(81,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #95 telah berhasil diproses.','payment',1,'2026-11-10 11:17:07','2026-11-10 04:24:51'),(82,4,'Pembayaran Kadaluarsa','Pembayaran untuk sesi charging #96 telah melewati batas waktu 15 menit dan dinyatakan gagal.','payment',1,'2026-11-10 11:17:33','2026-11-10 04:24:51'),(83,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #96 telah berhasil diproses.','payment',1,'2026-11-10 04:22:36','2026-11-10 04:24:51'),(84,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #97 telah berhasil diproses.','payment',1,'2026-11-10 04:24:07','2026-11-10 04:24:51'),(85,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #98 telah berhasil diproses.','payment',1,'2026-11-10 04:24:46','2026-11-10 04:24:51'),(86,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #99 telah berhasil diproses.','payment',1,'2026-11-10 04:26:02','2026-11-10 04:26:07'),(87,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #100 telah berhasil diproses.','payment',1,'2026-11-10 04:41:25','2026-11-10 04:41:31'),(88,4,'Laporan charger berhasil dikirim','Laporan #2 berhasil dikirim dan menunggu pemeriksaan operator.','system',1,'2026-11-10 04:43:21','2026-11-10 04:43:57'),(89,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #101 telah berhasil diproses.','payment',1,'2026-11-10 04:51:06','2026-11-11 04:20:27'),(90,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #102 telah berhasil diproses.','payment',1,'2026-11-11 04:21:36','2026-11-11 04:21:41'),(91,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #103 telah berhasil diproses.','payment',1,'2026-11-13 15:28:53','2026-11-13 15:29:31'),(92,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #104 telah berhasil diproses.','payment',1,'2026-11-13 15:29:11','2026-11-13 15:29:31'),(93,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #105 telah berhasil diproses.','payment',1,'2026-11-16 10:52:06','2026-11-16 10:52:10'),(94,4,'Charging Dibatalkan','Sesi pengisian daya kendaraan Anda berhasil dibatalkan.','charging',1,'2026-11-16 10:57:25','2026-11-16 11:03:05'),(95,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #107 telah berhasil diproses.','payment',1,'2026-11-16 11:02:57','2026-11-16 11:03:05'),(96,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #108 telah berhasil diproses.','payment',1,'2026-11-17 01:23:03','2026-11-17 01:25:29'),(97,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #109 telah berhasil diproses.','payment',1,'2026-11-17 03:06:06','2026-11-17 03:29:28'),(98,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #111 telah berhasil diproses.','payment',1,'2026-11-17 03:37:20','2026-11-17 04:49:30'),(99,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #112 telah berhasil diproses.','payment',1,'2026-11-17 04:35:15','2026-11-17 04:49:30'),(100,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #113 telah berhasil diproses.','payment',1,'2026-11-17 04:40:21','2026-11-17 04:49:30'),(101,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #114 telah berhasil diproses.','payment',1,'2026-11-17 04:48:57','2026-11-17 04:49:30'),(102,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #115 telah berhasil diproses.','payment',1,'2026-11-17 04:50:58','2026-11-17 05:09:50'),(103,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #116 telah berhasil diproses.','payment',1,'2026-11-17 05:00:41','2026-11-17 05:09:50'),(104,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #117 telah berhasil diproses.','payment',1,'2026-11-17 05:06:04','2026-11-17 05:09:50'),(105,4,'Pembayaran Berhasil','Pembayaran untuk sesi charging #118 telah berhasil diproses.','payment',1,'2026-11-18 08:44:46','2026-11-20 14:08:32');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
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
INSERT INTO `password_reset_tokens` VALUES ('anjani.thabita@si.ukdw.ac.id','$2y$12$jSJFHQ22ZeMWHamqpaUvaehj0VTXLS7lKLsp4AdAnZ8IK5qmz6qfa','2026-09-14 19:09:02');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id_payment` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_session` bigint unsigned NOT NULL,
  `metode` enum('ewallet','virtual_account','card','qr','saldo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `status` enum('pending','berhasil','gagal','refund') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `waktu_pembayaran` datetime DEFAULT NULL,
  `referensi_gateway` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_payment`),
  UNIQUE KEY `payments_id_session_unique` (`id_session`),
  CONSTRAINT `payments_id_session_foreign` FOREIGN KEY (`id_session`) REFERENCES `charging_sessions` (`id_session`)
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,4,'qr',76.78,'pending',NULL,'SIM-6AAE4F4605E57','2026-09-19 16:00:54'),(2,5,'',60.17,'berhasil','2026-09-19 09:03:02','SIM-6AAE4FBF0B294','2026-09-19 16:02:55'),(3,6,'card',72.66,'berhasil','2026-09-19 09:08:50','SIM-6AAE511D81699','2026-09-19 16:08:45'),(4,7,'qr',45.69,'berhasil','2026-09-19 09:09:13','SIM-6AAE5133B13DD','2026-09-19 16:09:07'),(5,8,'qr',62.43,'pending',NULL,'SIM-6AAE5203850AA','2026-09-19 16:12:35'),(6,9,'saldo',69.84,'berhasil','2026-09-19 09:12:58','SIM-6AAE52167C039','2026-09-19 16:12:54'),(7,10,'qr',707.49,'pending',NULL,'SIM-6AAE76F62926B','2026-09-19 18:50:14'),(8,12,'qr',64.09,'berhasil','2026-09-20 07:52:47','SIM-6AAF90CB4FD17','2026-09-20 14:52:43'),(9,13,'qr',84.65,'berhasil','2026-09-20 09:51:21','SIM-6AAFAC9031DEC','2026-09-20 16:51:12'),(10,15,'qr',64.38,'berhasil','2026-09-20 09:52:24','SIM-6AAFACCEC4BAB','2026-09-20 16:52:14'),(11,19,'',100.00,'berhasil','2026-09-20 11:51:01','SIM-6C66D283E5A26','2026-09-20 18:40:45'),(12,20,'qr',100.00,'pending',NULL,'SIM-97E7938C3CF4A','2026-09-20 18:54:03'),(13,23,'',75.00,'berhasil','2026-09-20 12:08:12','SIM-7E5CDF56BA436','2026-09-20 19:08:09'),(14,25,'qr',82.73,'berhasil','2026-09-20 12:20:18','SIM-0E8C15A6BA9A9','2026-09-20 19:11:43'),(15,26,'',76.11,'pending',NULL,'SIM-127EC5AD6E0AE','2026-09-21 18:15:29'),(16,27,'',61.24,'pending',NULL,'SIM-A8FCADB72245D','2026-09-21 18:19:40'),(17,28,'qr',74.89,'berhasil','2026-09-21 18:24:28','SIM-2FBCFE0B7E68A','2026-09-21 18:21:55'),(18,29,'qr',59.53,'berhasil','2026-09-21 18:25:21','SIM-1EDC37A741EE4','2026-09-21 18:25:17'),(19,30,'',471.27,'berhasil','2026-09-21 18:42:04','SIM-014FFA27CF369','2026-09-21 18:42:00'),(20,31,'qr',140.82,'berhasil','2026-09-23 13:47:44','SIM-3E8A3BC5E5185','2026-09-23 13:47:39'),(21,35,'qr',73.60,'gagal',NULL,'SIM-3C07C1C5F12B6','2026-09-25 21:51:04'),(22,36,'qr',58.90,'gagal',NULL,'SIM-F3C22CD59462A','2026-09-25 22:06:26'),(23,37,'qr',74.11,'gagal',NULL,'SIM-53F08787BB2EA','2026-09-25 22:14:16'),(24,38,'qr',52.61,'gagal',NULL,'SIM-E8788BCEAA044','2026-09-25 22:32:32'),(25,39,'qr',107.12,'gagal',NULL,'SIM-11DE81222AF63','2026-09-25 22:54:55'),(26,40,'qr',49.43,'gagal',NULL,'SIM-0B26EF66330D6','2026-09-25 22:57:17'),(27,41,'qr',61.00,'gagal',NULL,'SIM-C6DF74CEEAC89','2026-09-27 18:04:48'),(28,42,'qr',84.10,'gagal',NULL,'SIM-CB666E7F60A40','2026-09-27 18:19:35'),(29,43,'qr',78.41,'gagal',NULL,'SIM-2FE0CC2A34816','2026-09-28 17:50:03'),(30,44,'',1889.76,'berhasil','2026-09-28 18:02:40','SIM-1A196CC87AA2D','2026-09-28 18:02:27'),(31,45,'saldo',81.22,'berhasil','2026-09-28 18:03:28','SIM-26B0657FEA894','2026-09-28 18:03:17'),(32,46,'qr',68.78,'berhasil','2026-09-28 18:22:18','SIM-AABB3D356FC45','2026-09-28 18:22:15'),(33,47,'qr',75.00,'gagal',NULL,'SIM-E00EEEB25DDE5','2026-09-29 11:19:37'),(34,48,'qr',2529.77,'gagal',NULL,'SIM-056BFD822103B','2026-09-30 13:35:42'),(35,50,'qr',137.60,'gagal',NULL,'SIM-8C7E40D41180B','2026-09-30 13:50:13'),(36,51,'qr',74.31,'berhasil','2026-09-30 13:53:13','SIM-167F3A1B3DF6A','2026-09-30 13:52:55'),(37,53,'qr',67.08,'pending',NULL,'SIM-8BAB745B0566C','2026-10-04 17:35:58'),(38,54,'qr',89.77,'berhasil','2026-10-04 17:40:56','SIM-BD9BE02B159DC','2026-10-04 17:40:46'),(39,55,'virtual_account',76.39,'berhasil','2026-10-04 18:20:11','VA|bni|BNI|8808009000055','2026-10-04 18:19:10'),(40,56,'card',69.37,'berhasil','2026-10-04 18:21:40','CARD|MASTERCARD|SIM-8CF74EBAE3','2026-10-04 18:21:37'),(41,58,'virtual_account',8660.07,'berhasil','2026-10-04 18:33:50','VA|bni|BNI|8808009000058','2026-10-04 18:33:46'),(42,59,'virtual_account',56.44,'berhasil','2026-10-04 18:40:38','VA|bni|BNI|8808009000059','2026-10-04 18:40:33'),(43,62,'virtual_account',59.34,'berhasil','2026-10-04 22:33:43','VA|bni|BNI|8808009000062','2026-10-04 22:33:40'),(44,63,'virtual_account',114.07,'berhasil','2026-10-04 22:53:00','VA|cimb|CIMB Niaga|8808022000063','2026-10-04 22:52:49'),(45,65,'qr',77.09,'gagal',NULL,'QRIS|SIM-E7CA6812BB','2026-10-04 22:54:37'),(46,66,'qr',62.46,'gagal',NULL,'QRIS|SIM-A8E719A625','2026-10-04 22:55:18'),(47,67,'qr',55.00,'berhasil','2026-10-04 22:59:22','QRIS|SIM-97C01A9B88','2026-10-04 22:59:11'),(48,69,'virtual_account',976.95,'berhasil','2026-10-07 13:33:53','VA|bni|BNI|8808009000069','2026-10-07 13:32:45'),(49,70,'qr',18.05,'berhasil','2026-10-07 13:46:10','QRIS|SIM-0546CB853E','2026-10-07 13:45:46'),(50,71,'virtual_account',76.10,'berhasil','2026-10-07 14:34:29','VA|bni|BNI|8808009000071','2026-10-07 14:34:23'),(51,72,'qr',85.03,'berhasil','2026-10-07 14:35:02','QRIS|SIM-6B1E1BD58F','2026-10-07 14:34:58'),(52,73,'virtual_account',50.05,'berhasil','2026-10-07 18:58:59','VA|bni|BNI|8808009000073','2026-10-07 18:58:57'),(53,74,'qr',51.00,'berhasil','2026-10-07 19:00:35','QRIS|SIM-F46836F290','2026-10-07 19:00:24'),(54,75,'virtual_account',464.67,'berhasil','2026-10-07 19:10:42','VA|bni|BNI|8808009000075','2026-10-07 19:10:37'),(55,76,'virtual_account',49.32,'berhasil','2026-10-10 20:42:24','VA|bni|BNI|8808009000076','2026-10-10 20:42:19'),(56,77,'qr',61.50,'gagal',NULL,'QRIS|SIM-DB6CB40D3C','2026-10-11 15:14:30'),(57,78,'qr',75.37,'gagal',NULL,'QRIS|SIM-9BDD28A415','2026-11-04 08:35:09'),(58,79,'qr',88.04,'berhasil','2026-11-09 12:15:55','QRIS|SIM-AA402CD28A','2026-11-09 12:15:38'),(59,80,'virtual_account',195.03,'berhasil','2026-11-09 12:48:14','VA|bni|BNI|8808009000080','2026-11-09 12:44:55'),(60,81,'virtual_account',104.90,'berhasil','2026-11-09 12:53:59','VA|bni|BNI|8808009000081','2026-11-09 12:53:56'),(61,84,'qr',78.81,'berhasil','2026-11-09 13:32:37','QRIS|SIM-9D68915A30','2026-11-09 13:32:32'),(62,85,'virtual_account',84.40,'berhasil','2026-11-09 13:47:46','VA|bri|BRI|8808002000085','2026-11-09 13:47:42'),(63,86,'qr',60.11,'berhasil','2026-11-09 13:50:57','QRIS|SIM-5B3DFDDB65','2026-11-09 13:50:54'),(64,87,'qr',73.43,'berhasil','2026-11-09 13:55:09','QRIS|SIM-FEA73593BD','2026-11-09 13:55:05'),(65,88,'virtual_account',48.93,'gagal',NULL,'VA|bni|BNI|8808009000088','2026-11-09 06:55:29'),(66,89,'qr',76.83,'berhasil','2026-11-10 10:47:55','QRIS|SIM-08EA71F10D','2026-11-10 10:47:51'),(67,90,'virtual_account',63.97,'berhasil','2026-11-10 10:58:22','VA|bni|BNI|8808009000090','2026-11-10 10:58:18'),(68,91,'qr',57.68,'berhasil','2026-11-10 11:05:49','QRIS|SIM-3956281C1A','2026-11-10 11:05:47'),(69,92,'qr',69.32,'berhasil','2026-11-10 11:06:17','QRIS|SIM-CAE36BDD75','2026-11-10 11:06:15'),(70,93,'qr',84.48,'berhasil','2026-11-10 11:13:12','QRIS|SIM-4D1CCE8DE5','2026-11-10 11:08:13'),(71,94,'qr',75.50,'berhasil','2026-11-10 11:13:39','QRIS|SIM-24EF68DCF6','2026-11-10 11:13:37'),(72,95,'qr',62.77,'berhasil','2026-11-10 11:17:07','QRIS|SIM-723BBECF57','2026-11-10 11:15:35'),(73,96,'qr',74.09,'berhasil','2026-11-10 11:22:36','QRIS|SIM-0E2068AAB9','2026-11-10 11:22:33'),(74,97,'virtual_account',63.74,'berhasil','2026-11-10 11:24:07','VA|bni|BNI|8808009000097','2026-11-10 11:24:01'),(75,98,'qr',72.07,'berhasil','2026-11-10 11:24:46','QRIS|SIM-27637A15ED','2026-11-10 11:24:42'),(76,99,'qr',55.34,'berhasil','2026-11-10 11:26:02','QRIS|SIM-9DCEB5F1BD','2026-11-10 11:26:00'),(77,100,'qr',76.58,'berhasil','2026-11-10 11:41:25','QRIS|SIM-C077124F14','2026-11-10 11:41:22'),(78,101,'qr',49.72,'berhasil','2026-11-10 11:51:06','QRIS|SIM-2EBA26F7B2','2026-11-10 11:50:58'),(79,102,'virtual_account',71.72,'berhasil','2026-11-11 11:21:36','VA|bni|BNI|8808009000102','2026-11-11 11:21:33'),(80,103,'qr',60.82,'berhasil','2026-11-13 22:28:53','QRIS|SIM-BB505932FC','2026-11-13 22:28:51'),(81,104,'virtual_account',41.15,'berhasil','2026-11-13 22:29:11','VA|bni|BNI|8808009000104','2026-11-13 22:29:09'),(82,105,'qr',57.38,'berhasil','2026-11-16 17:52:06','QRIS|SIM-4022C51469','2026-11-16 17:52:04'),(83,107,'qr',4775.95,'berhasil','2026-11-16 18:02:57','QRIS|SIM-FBB833D6DB','2026-11-16 18:02:55'),(84,108,'virtual_account',400.30,'berhasil','2026-11-17 08:23:03','VA|bni|BNI|8808009000108','2026-11-17 08:22:54'),(85,109,'qr',258.18,'berhasil','2026-11-17 10:06:06','QRIS|SIM-95380CF720','2026-11-17 10:06:04'),(86,111,'saldo',60.38,'berhasil','2026-11-17 10:37:20','SALDO|SIM-B797787BC1','2026-11-17 10:37:12'),(87,112,'saldo',94.35,'berhasil','2026-11-17 11:35:15','SALDO|SIM-BC20CFE214','2026-11-17 11:35:12'),(88,113,'saldo',68.09,'berhasil','2026-11-17 11:40:21','SALDO|SIM-540BCC54D6','2026-11-17 11:40:17'),(89,114,'saldo',80.64,'berhasil','2026-11-17 11:48:57','SALDO|SIM-DD5861BC10','2026-11-17 11:48:54'),(90,115,'saldo',55.62,'berhasil','2026-11-17 11:50:58','SALDO|SIM-E62105F44A','2026-11-17 11:50:56'),(91,116,'saldo',106.52,'berhasil','2026-11-17 12:00:41','SALDO|SIM-3E4612A699','2026-11-17 12:00:38'),(92,117,'saldo',71.62,'berhasil','2026-11-17 12:06:04','SALDO|SIM-46161B41F5','2026-11-17 12:06:01'),(93,118,'saldo',73.10,'berhasil','2026-11-18 15:44:46','SALDO|SIM-943910E69B','2026-11-18 15:44:42');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('4IxnuqNUt5oBDeOOlGbzwXEKoc4EIJO42qnM7xFR',3,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJsMzZzNEFRc1VGVzhkWk1MaUIwSXZoYnltdllYYmFOYklzQnY0R2NxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9vcGVyYXRvclwvZGFzaGJvYXJkIiwicm91dGUiOiJvcGVyYXRvci5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6M30=',1795184341),('4Qgk89zhTU25e1qk4IrNhHWqKr2PrlAQeR17P0Ah',3,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJzaG5mYUViVlFMR0lFTFFLRkwwNGZ2eDJCcXhvNlFtZG9PMk5MYkF3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9vcGVyYXRvclwvZGFzaGJvYXJkIiwicm91dGUiOiJvcGVyYXRvci5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6M30=',1795482338),('9VU9ZxpS8hzGpFguph0qYNZtlcztegnUjegMt5Kx',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJZTlJ4Y3VKYmpvN2lSS2hLV21UQVNNcUxaYlVYcWVqck5BR05NeGY1IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1795184216),('CmTAZ28edYkQl3kDJFiSffJ4Aho8utAHFUqEAoK5',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36','eyJfdG9rZW4iOiJhZDNXMUcxRUNpc2ZvWERHY1hyUVlnMkpYS2NSSmxTSU5MWHV6YjVKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795184684),('K2YLQ2RUHenb27E9ZToqM0iDfeW5mUzBZ7VjIIJA',3,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJmRXY4MTM4RWlMVmlIcU11cEFUbGlZelpkS3lIR21FWDNYU3VMMWhWIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL29wZXJhdG9yXC9kYXNoYm9hcmQiLCJyb3V0ZSI6Im9wZXJhdG9yLmRhc2hib2FyZCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6M30=',1794991514),('N7Sj1O9zMcklrBemTVYjxqZZax2oD8ereYh9TaVc',3,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJRNDdJbmlUUDZibHd2a21ZSngxc3dyNko4ZkRUaUdhYXAzUjNXVEdJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9vcGVyYXRvclwvZGFzaGJvYXJkIiwicm91dGUiOiJvcGVyYXRvci5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6M30=',1795184429),('OBbUC7utSSFhNglmEWEIjChSQIDXeGCb7TMxLSL1',4,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJmeHlQdEl5d0FzbWQwZXlxT0k2NHQxR0dZbmFVdXROcWdrY0p6RHJXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC91c2VyXC9kYXNoYm9hcmQiLCJyb3V0ZSI6InVzZXIuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjR9',1795593550),('PVRT9oCcbnex7bwAIBqDkqzbvV2iVzCNFownTE0z',4,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJlWllaanFKODNJZTNNVE1UTWNHVVJuUEIyTm9Ha2xpeVZpUzFEcVdqIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC91c2VyXC9kYXNoYm9hcmQiLCJyb3V0ZSI6InVzZXIuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjR9',1795482609),('rUwZ9I5mELY8NYI2YkWJKoavdUxvOIV3ndCAFM7z',4,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJwcUowN1BWNGJpZFVtU1BDWFl0NjhlRjlXY1ZjZWsxZmZVS0U0MGlSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC91c2VyXC9kYXNoYm9hcmQiLCJyb3V0ZSI6InVzZXIuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjR9',1795482573),('sa4PytYKP3UJ3Xi2pczSxJDoqxaj2RylFLzANBXk',3,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJoYVdzWENpbkdrNnByUlJ4RkZVc25HT3ZHVFJTUTZZcXNDcFZVeVNXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9vcGVyYXRvclwvZGFzaGJvYXJkIiwicm91dGUiOiJvcGVyYXRvci5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6M30=',1795482365),('tQGsXeWzO82ZwNH2Ms3JdWoP7fccjSWi5mrGdX6c',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJKbWIyU3RmTFFONEZ3b0dXQ2ZreGZLeVhsR3dmQkw4TFFTd2ZXbkdXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795598794),('UHepD5vq5U6ZzGgSXlcXcI1UIoF7h319QM98kAEj',3,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJPdHByOUFHNUdES01Jc3ladElac3dhaFdEWFUycUMwYnV0Z2FwcWFnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9vcGVyYXRvclwvZGFzaGJvYXJkIiwicm91dGUiOiJvcGVyYXRvci5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6M30=',1795184446),('v0lJWZ4XZJWzQqtiAL7ZkvUU9x73mZPsYYuhcKQ5',4,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ0VksxUGRIVzAwOFdnRFFNTHU4M3VIT2tQQzFVV0pIYnBOVVhBanFWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC91c2VyXC9kYXNoYm9hcmQiLCJyb3V0ZSI6InVzZXIuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjR9',1795184257);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `station_reviews`
--

DROP TABLE IF EXISTS `station_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `station_reviews` (
  `id_review` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_station` bigint unsigned NOT NULL,
  `id_user` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `ulasan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_review`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `station_reviews`
--

LOCK TABLES `station_reviews` WRITE;
/*!40000 ALTER TABLE `station_reviews` DISABLE KEYS */;
INSERT INTO `station_reviews` VALUES (1,8,4,3,'bagus','2026-09-29 04:05:16','2026-10-11 11:48:41'),(2,3,4,3,'lumayan','2026-10-04 15:56:05','2026-10-04 15:56:05'),(3,6,4,5,'sudah keren','2026-11-17 05:00:59','2026-11-17 05:00:59'),(4,7,4,5,'sudah bagus','2026-11-17 05:06:18','2026-11-17 05:06:18');
/*!40000 ALTER TABLE `station_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tariffs`
--

DROP TABLE IF EXISTS `tariffs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tariffs` (
  `id_tariff` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_location` bigint unsigned NOT NULL,
  `harga_per_kwh` decimal(12,2) NOT NULL,
  `biaya_minimum` decimal(12,2) NOT NULL DEFAULT '0.00',
  `biaya_parkir` decimal(12,2) NOT NULL DEFAULT '0.00',
  `berlaku_mulai` datetime NOT NULL,
  `berlaku_selesai` datetime DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id_tariff`),
  KEY `tariffs_id_location_foreign` (`id_location`),
  CONSTRAINT `tariffs_id_location_foreign` FOREIGN KEY (`id_location`) REFERENCES `locations` (`id_location`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tariffs`
--

LOCK TABLES `tariffs` WRITE;
/*!40000 ALTER TABLE `tariffs` DISABLE KEYS */;
INSERT INTO `tariffs` VALUES (1,1,2500.00,0.00,0.00,'2026-09-19 15:44:21',NULL,'aktif'),(2,3,2500.00,0.00,0.00,'2026-09-19 15:45:31',NULL,'aktif'),(3,8,2500.00,0.00,0.00,'2026-09-19 15:47:18',NULL,'aktif'),(4,2,2500.00,0.00,0.00,'2026-09-20 16:50:32',NULL,'aktif'),(5,4,2500.00,0.00,0.00,'2026-09-20 16:50:32',NULL,'aktif'),(6,5,2500.00,0.00,0.00,'2026-09-20 16:50:32',NULL,'aktif'),(7,6,2500.00,0.00,0.00,'2026-09-20 16:50:32',NULL,'aktif'),(8,7,2500.00,0.00,0.00,'2026-09-20 16:50:32',NULL,'aktif'),(9,9,2500.00,0.00,0.00,'2026-09-20 16:50:32',NULL,'aktif');
/*!40000 ALTER TABLE `tariffs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','operator','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `status_akun` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `saldo` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin EVChargeHub','admin','admin@evchargehub.test','$2y$12$l2JBjzvYYuLoSvuG1Wvws.YH95u9H7kVHUmOtKT49TLFFi4IsvjNC',NULL,NULL,'admin','aktif',0.00,'2026-09-14 06:47:54','2026-10-04 19:16:56'),(2,'Pengemudi EV','pengemudi01','pengemudi@evchargehub.test','$2y$12$aeFwoXxNXH6NxA0cM6ze8.jvcoqClc8Kj8AFX1b6ezx4WGHqaup5e',NULL,NULL,'user','aktif',0.00,'2026-09-14 06:48:12','2026-09-14 06:48:12'),(3,'Anton Supriadi','operator01','operator@evchargehub.test','$2y$12$Y/0Z9/2BlJewgKfX9qFFaOx6ZWWOEi3lmBBhLziRb9DaX7m9BN89S','085544213247',NULL,'operator','aktif',0.00,'2026-09-14 06:48:20','2026-10-09 23:27:42'),(4,'Anjani Thabita Tahiya','anjani','anjani.thabita@si.ukdw.ac.id','$2y$12$bVwY1OwPRx2HMPbdf04uTOv3J7P.FL5WrL3UY3YRgdez7YonfCIJa','082199230099','profile/nTgLlTGF1J1nP4OIXr4408QRolv8tqVYfRdGnqCb.jpg','user','aktif',99926.90,'2026-09-14 17:13:35','2026-11-18 15:44:46'),(5,'esther sitindaon','esther','esther.sitindaon@gmail.com','$2y$12$VEukg0Uv7F6cf2SRCYKnBuZ.Myjh5ooQoMWZ79ABFgxvauGwhucPu','085544718899',NULL,'user','aktif',0.00,'2026-09-16 03:47:24','2026-09-16 03:47:24'),(6,'esther','pengemudi02','esther@gmail','$2y$12$dwnWMnJyIVh2/cjnqrbhh.t29lA4bkalykGBpEy/BGvgo0E8Z1wni','09888',NULL,'user','aktif',0.00,'2026-09-16 07:05:19','2026-09-16 07:05:19'),(7,'Thessalonika Priscila Simanjuntak','Tesa','thessalonika.priscila@si.ukdw.ac.id','$2y$12$L8TI5OQrMu/nifSARJsLX.7gtxZPCeEJRgmP6vMiqyd3mzsNa.y6O','081264793377',NULL,'user','aktif',0.00,'2026-09-19 11:47:09','2026-09-19 11:47:09'),(8,'Passionista Amellya Nivia Ngago','Amel','Passionista.Amellya@si.ukdw.ac.id','$2y$12$Zz0a6Wmq3rKljPRwILUf6OOIsvSxl2LPYCGHsZARRAL5KRP4eeMBG','081239286619',NULL,'user','aktif',0.00,'2026-09-19 11:49:10','2026-09-19 11:49:10');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id_vehicle` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `merek` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_polisi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_konektor` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_vehicle`),
  KEY `vehicles_id_user_foreign` (`id_user`),
  CONSTRAINT `vehicles_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (2,4,'wuling','ioniq 5','AB 4308 PX','Type 2','2026-09-15 22:00:45'),(3,5,'wuling','Air ev','AB 3421 AW','CHAdeMO','2026-09-16 10:48:48'),(6,4,'BMW','i7','AB 1234 AD','CCS2','2026-10-07 19:09:55');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wallet_transactions`
--

DROP TABLE IF EXISTS `wallet_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wallet_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `type` enum('debit','refund','credit') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallet_transactions_reference_unique` (`reference`),
  KEY `wallet_transactions_id_user_created_at_index` (`id_user`,`created_at`),
  CONSTRAINT `wallet_transactions_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wallet_transactions`
--

LOCK TABLES `wallet_transactions` WRITE;
/*!40000 ALTER TABLE `wallet_transactions` DISABLE KEYS */;
INSERT INTO `wallet_transactions` VALUES (1,4,'credit',100000.00,'TOPUP-859285a3-2345-4d0a-aace-32091f5fbef8','Top up saldo (simulasi pembayaran)','2026-11-17 03:29:46','2026-11-17 03:29:46'),(2,4,'debit',60.38,'PAYMENT-86','Pembayaran charging #111','2026-11-17 03:37:20','2026-11-17 03:37:20'),(3,4,'credit',50000.00,'TOPUP-f8ce90a1-dc1b-4e7a-9384-12c1316c8622','Top up saldo (simulasi pembayaran)','2026-11-17 04:34:36','2026-11-17 04:34:36'),(4,4,'credit',100000.00,'TOPUP-84de0245-93e5-42ad-bb16-b50fd9d05da5','Top up saldo (simulasi pembayaran)','2026-11-17 04:34:48','2026-11-17 04:34:48'),(5,4,'debit',94.35,'PAYMENT-87','Pembayaran charging #112','2026-11-17 04:35:15','2026-11-17 04:35:15'),(6,4,'debit',68.09,'PAYMENT-88','Pembayaran charging #113','2026-11-17 04:40:21','2026-11-17 04:40:21'),(7,4,'debit',80.64,'PAYMENT-89','Pembayaran charging #114','2026-11-17 04:48:57','2026-11-17 04:48:57'),(8,4,'debit',55.62,'PAYMENT-90','Pembayaran charging #115','2026-11-17 04:50:58','2026-11-17 04:50:58'),(9,4,'debit',106.52,'PAYMENT-91','Pembayaran charging #116','2026-11-17 05:00:41','2026-11-17 05:00:41'),(10,4,'debit',71.62,'PAYMENT-92','Pembayaran charging #117','2026-11-17 05:06:04','2026-11-17 05:06:04'),(11,4,'credit',100000.00,'TOPUP-870bc705-66b6-4127-ade5-26fdc394b6ec','Top up saldo (simulasi pembayaran)','2026-11-18 08:44:13','2026-11-18 08:44:13'),(12,4,'debit',73.10,'PAYMENT-93','Pembayaran charging #118','2026-11-18 08:44:46','2026-11-18 08:44:46');
/*!40000 ALTER TABLE `wallet_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'evchargehub'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-01 13:25:26
