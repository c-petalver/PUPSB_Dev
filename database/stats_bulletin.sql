-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: stats_bulletin
-- ------------------------------------------------------
-- Server version	8.0.39

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `two_factor_enabled` tinyint(1) DEFAULT '1',
  `two_factor_backup_codes` json DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `totp_secret` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) NOT NULL,
  `campus_id` int DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `device_verification_enabled` tinyint(1) DEFAULT '1',
  `trusted_devices_limit` int DEFAULT '5',
  `risk_tolerance` enum('LOW','MEDIUM','HIGH') DEFAULT 'MEDIUM',
  `auto_trust_threshold` decimal(5,2) DEFAULT '75.00',
  `security_notifications` tinyint(1) DEFAULT '1',
  `suspicious_activity_alerts` tinyint(1) DEFAULT '1',
  `geographic_restrictions` json DEFAULT NULL,
  `allowed_hours` json DEFAULT NULL,
  `require_2fa_new_device` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `email` (`email`),
  KEY `campus_id` (`campus_id`),
  CONSTRAINT `admin_campus_fk` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (26,'gwynethannemalanum69@gmail.com',1,NULL,'$2y$12$yYcp6Ha.GdL.c7zajStATOpSYBfJFcludEBWce5OTly4ykut7nz6K',NULL,NULL,'Malanum','Quiambao',22,'Gwyneth','2025-05-31 23:55:36','2025-09-12 12:25:31',NULL,1,5,'MEDIUM',75.00,1,1,NULL,NULL,1),(32,'jbilog021@gmail.com',1,NULL,'$2y$12$.G.nMaTP2tNFoqTSDwLmouP9cpjPcDZ4EBM3tkdVbThKg..5.uP0K',NULL,NULL,'Bilog','Capalaran',22,'Joshua','2025-06-16 20:25:48','2025-09-12 12:25:55',NULL,1,5,'MEDIUM',75.00,1,1,NULL,NULL,1),(33,'codejiraofficial@gmail.com',1,NULL,'$2y$12$Ujg9s0zLdIAkUc.6.zVko.aA9NkLUE0mzOoo3IrPRmzBFcCfNxiui',NULL,NULL,'Account','',22,'Codejira','2025-08-05 21:52:02','2025-09-12 12:25:50',NULL,1,5,'MEDIUM',75.00,1,1,NULL,NULL,1),(43,'codejiratestemail@gmail.com',1,NULL,'$argon2id$v=19$m=65536,t=4,p=2$bXJLMFF6Zng3enhmdDFhZQ$x8I5XYOpHF+vwnvhIlHcttim0PDHtx8YeNTlWNtYTbI',NULL,NULL,'Test','',22,'Codejira','2025-10-21 14:31:16','2025-10-21 14:33:19',NULL,1,5,'MEDIUM',75.00,1,1,NULL,NULL,1);
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_trusted_devices`
--

DROP TABLE IF EXISTS `admin_trusted_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_trusted_devices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `platform` varchar(100) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `is_trusted` tinyint(1) DEFAULT '0',
  `verification_token` varchar(255) DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `expires_at` timestamp NULL DEFAULT NULL,
  `trust_score` decimal(5,2) DEFAULT '50.00',
  `risk_level` enum('LOW','MEDIUM','HIGH','CRITICAL') DEFAULT 'MEDIUM',
  `last_risk_assessment` timestamp NULL DEFAULT NULL,
  `device_reputation` decimal(5,2) DEFAULT '50.00',
  `security_violations` int DEFAULT '0',
  `login_frequency_score` decimal(5,2) DEFAULT '50.00',
  `geographic_consistency_score` decimal(5,2) DEFAULT '50.00',
  `behavioral_score` decimal(5,2) DEFAULT '50.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_admin_device` (`admin_id`,`device_fingerprint`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_device_fingerprint` (`device_fingerprint`),
  KEY `idx_verification_token` (`verification_token`),
  KEY `idx_is_trusted` (`is_trusted`),
  KEY `idx_trust_score` (`trust_score`),
  KEY `idx_risk_level` (`risk_level`),
  KEY `idx_last_risk_assessment` (`last_risk_assessment`),
  KEY `idx_security_violations` (`security_violations`),
  CONSTRAINT `admin_trusted_devices_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_trusted_devices`
--

LOCK TABLES `admin_trusted_devices` WRITE;
/*!40000 ALTER TABLE `admin_trusted_devices` DISABLE KEYS */;
INSERT INTO `admin_trusted_devices` VALUES (1,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','Chrome on Windows','Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36',1,'5hECyxTbpaEsDK5FDUaVsNkkIVDYDul9XcJTNY6Wkwm6ERhYN1eqe9LA7zUG5gln','2025-09-04 18:39:09','2025-09-04 18:39:09','2025-09-04 16:29:45','2025-09-04 18:39:09','2025-10-04 18:39:09',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(2,32,'9584c692c5fc096d50d0f1068fc8972466835f1c26a2d727c66def9b064e1361','Unknown on Unknown','Unknown','Unknown','127.0.0.1','Iphone',0,NULL,NULL,'2025-09-04 16:31:00','2025-09-04 16:31:00','2025-09-04 18:10:18','2025-09-04 18:10:18',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(3,32,'9a3cd7563bbd6f436100690acd824448784d908de57826ac5b0079801d0aeb96',NULL,'Unknown','Unknown','127.0.0.1','Iphone X',0,'G4I53DCMaP6TDyLwwDrSET4te1XpZ3qEy6eH1R3oopFLeVpSJmU61TT36Xt6lyJc',NULL,'2025-09-04 17:53:45','2025-09-04 16:57:46','2025-09-04 17:57:40','2025-09-04 17:57:40',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(4,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d',NULL,'Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',1,'ltqeqPxcVx10pnhFZCyvrzPKuqfsGRM0F6Y2wUzi2JBEhQQYXJeOe3gjXeh4JAOz','2025-09-10 12:11:46','2025-09-15 08:31:54','2025-09-10 12:11:46','2025-09-15 08:31:54','2025-10-10 12:11:46',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(5,32,'a975df26be938d036dcaf4a06f48b4f3f7af747db12490bef612f39c88321ee4',NULL,'Safari','iOS','127.0.0.1','Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X) AppleWebKit/603.1.30 (KHTML, like Gecko) Version/17.5 Mobile/15A5370a Safari/602.1',1,'BE0JCyg3EPxP77dAykXIbmrKL8Ons2Voq1Kpfd9YSImLXIJxa3DX0qxLjycedf1F','2025-09-11 01:08:23','2025-09-11 01:08:23','2025-09-11 01:08:23','2025-09-11 01:08:23','2025-10-11 01:08:23',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(6,32,'92bd2bc977df571370fe4e429dbc304e096ef9313257f3e07c1fa35c13186bb7',NULL,'Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',1,'QVY55mnMBaoagoAL29uuaR2bNTWtFugdwJXH9Szwo99LoNvFrofGPoKJ7u75k92X','2025-09-17 11:24:09','2025-09-17 11:24:09','2025-09-17 11:24:09','2025-09-17 11:24:09','2025-10-17 11:24:09',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(7,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af',NULL,'Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',1,'MibUdxURXvEFrs9Eb6wQyn9ggCvzlLwSWyQRc0cqhcWtAAYjvT3fkXitzGE0nKE8','2025-09-24 09:13:29','2025-10-01 14:41:17','2025-09-24 09:13:29','2025-10-01 14:41:17','2025-10-24 09:13:29',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(8,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463',NULL,'Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',1,'lfVNQSXYL5YWkBK8CQOJOmsVLXfT5Hm3OaGfLYTdIb9MFDqCADhVJxDRqbrPHIhp','2025-10-04 12:23:30','2025-10-24 09:03:56','2025-10-04 12:23:29','2025-10-24 09:03:56','2025-11-03 12:23:30',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(9,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25',NULL,'Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',1,'Z3jlAIF0jCpOyZP0oKxMkCmquhWFuRXxUyiyXi2eKm5RYTu4ZFfi6R9qm2vF95b3','2025-10-21 13:50:39','2025-10-21 14:29:28','2025-10-21 13:50:39','2025-10-21 14:29:28','2025-11-20 13:50:39',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(12,43,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25',NULL,'Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',1,'omXkL4XKkI8Oe3gMbUHsQ83InXgz94BSJW3CBbsXoxcezQUfOD3SSboUNoYACPhJ','2025-10-21 14:32:27','2025-10-21 14:34:06','2025-10-21 14:32:26','2025-10-21 14:34:06','2025-11-20 14:32:27',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00),(13,32,'afbca1ed37b91756475201148b53b588acc5244e9c369509430f57d36e82e8bd',NULL,'Chrome','Windows','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',1,'kf0z5w08stjGGAi3TsCgu3JF3qNLUBqdCFAvHtH2FwZ1anchJpUYyMXkzYBRMBL3','2025-11-08 13:45:31','2025-11-13 12:19:57','2025-11-08 13:45:31','2025-11-13 12:19:57','2025-12-08 13:45:31',50.00,'MEDIUM',NULL,50.00,0,50.00,50.00,50.00);
/*!40000 ALTER TABLE `admin_trusted_devices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `analysis_reports`
--

DROP TABLE IF EXISTS `analysis_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `analysis_reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `report_title` varchar(200) NOT NULL,
  `report_type` enum('comprehensive','statistical','predictive','benchmark','custom') NOT NULL,
  `analysis_scope` enum('program','campus','university','multi_program') NOT NULL,
  `programs_analyzed` json DEFAULT NULL,
  `campuses_analyzed` json DEFAULT NULL,
  `date_range_start` date DEFAULT NULL,
  `date_range_end` date DEFAULT NULL,
  `metrics_included` json DEFAULT NULL,
  `analysis_methods` json DEFAULT NULL,
  `confidence_threshold` decimal(5,2) DEFAULT '95.00',
  `executive_summary` text,
  `key_findings` text,
  `recommendations` text,
  `analysis_data` json DEFAULT NULL,
  `generation_status` enum('pending','generating','completed','failed') DEFAULT 'pending',
  `file_path` varchar(500) DEFAULT NULL,
  `file_size` int DEFAULT NULL,
  `export_formats` json DEFAULT NULL,
  `generated_by` int DEFAULT NULL,
  `generated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_report_type` (`report_type`),
  KEY `idx_generation_status` (`generation_status`),
  KEY `idx_generated_date` (`generated_at`),
  KEY `idx_analysis_scope` (`analysis_scope`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `analysis_reports`
--

LOCK TABLES `analysis_reports` WRITE;
/*!40000 ALTER TABLE `analysis_reports` DISABLE KEYS */;
INSERT INTO `analysis_reports` VALUES (1,'System Default Comprehensive Analysis','comprehensive','university',NULL,NULL,NULL,NULL,NULL,NULL,95.00,'Default comprehensive analysis template for enrollment data',NULL,NULL,NULL,'pending',NULL,NULL,NULL,NULL,'2025-10-17 06:59:19','2025-10-17 06:59:19','2025-10-17 06:59:19'),(2,'Program Performance Analysis','statistical','program',NULL,NULL,NULL,NULL,NULL,NULL,95.00,'Statistical analysis template for individual program performance',NULL,NULL,NULL,'pending',NULL,NULL,NULL,NULL,'2025-10-17 06:59:19','2025-10-17 06:59:19','2025-10-17 06:59:19'),(3,'Predictive Enrollment Forecasting','predictive','multi_program',NULL,NULL,NULL,NULL,NULL,NULL,95.00,'Predictive analysis template for enrollment forecasting',NULL,NULL,NULL,'pending',NULL,NULL,NULL,NULL,'2025-10-17 06:59:19','2025-10-17 06:59:19','2025-10-17 06:59:19'),(4,'System Default Comprehensive Analysis','comprehensive','university',NULL,NULL,NULL,NULL,NULL,NULL,95.00,'Default comprehensive analysis template for enrollment data',NULL,NULL,NULL,'pending',NULL,NULL,NULL,NULL,'2025-10-17 07:00:28','2025-10-17 07:00:28','2025-10-17 07:00:28'),(5,'Program Performance Analysis','statistical','program',NULL,NULL,NULL,NULL,NULL,NULL,95.00,'Statistical analysis template for individual program performance',NULL,NULL,NULL,'pending',NULL,NULL,NULL,NULL,'2025-10-17 07:00:28','2025-10-17 07:00:28','2025-10-17 07:00:28'),(6,'Predictive Enrollment Forecasting','predictive','multi_program',NULL,NULL,NULL,NULL,NULL,NULL,95.00,'Predictive analysis template for enrollment forecasting',NULL,NULL,NULL,'pending',NULL,NULL,NULL,NULL,'2025-10-17 07:00:28','2025-10-17 07:00:28','2025-10-17 07:00:28');
/*!40000 ALTER TABLE `analysis_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `backup_authentication_methods`
--

DROP TABLE IF EXISTS `backup_authentication_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `backup_authentication_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `method_type` enum('backup_codes','trusted_contact','security_questions','hardware_key') NOT NULL,
  `method_data` json DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `last_used_at` timestamp NULL DEFAULT NULL,
  `usage_count` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `expires_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_method_type` (`method_type`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_expires_at` (`expires_at`),
  CONSTRAINT `backup_authentication_methods_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backup_authentication_methods`
--

LOCK TABLES `backup_authentication_methods` WRITE;
/*!40000 ALTER TABLE `backup_authentication_methods` DISABLE KEYS */;
/*!40000 ALTER TABLE `backup_authentication_methods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bulletin_posts`
--

DROP TABLE IF EXISTS `bulletin_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bulletin_posts` (
  `post_id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `post_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `upload_id` int NOT NULL,
  `expiry_date` datetime DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT '0',
  `priority` int DEFAULT '0',
  `last_updated` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`),
  KEY `admin_id` (`admin_id`),
  KEY `upload_id` (`upload_id`),
  KEY `is_published` (`is_published`),
  KEY `priority` (`priority`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `bulletin_posts_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE,
  CONSTRAINT `bulletin_posts_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL,
  CONSTRAINT `bulletin_posts_ibfk_3` FOREIGN KEY (`upload_id`) REFERENCES `upload_file` (`upload_id`) ON DELETE CASCADE,
  CONSTRAINT `bulletin_posts_chk_1` CHECK ((`priority` between 0 and 10))
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bulletin_posts`
--

LOCK TABLES `bulletin_posts` WRITE;
/*!40000 ALTER TABLE `bulletin_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `bulletin_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `campuses`
--

DROP TABLE IF EXISTS `campuses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campuses` (
  `campus_id` int NOT NULL AUTO_INCREMENT,
  `campus_name` varchar(100) NOT NULL,
  PRIMARY KEY (`campus_id`),
  UNIQUE KEY `campus_name` (`campus_name`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campuses`
--

LOCK TABLES `campuses` WRITE;
/*!40000 ALTER TABLE `campuses` DISABLE KEYS */;
INSERT INTO `campuses` VALUES (25,'Alfonso, Cavite'),(24,'Bansud, Oriental Mindoro'),(26,'Binan, Laguna'),(27,'Cabiao, Nueva Ecija'),(28,'Calauan, Laguna'),(29,'General Luna, Quezon'),(30,'Lopez, Quezon'),(31,'Maragondon, Cavite'),(32,'Mariveles, Bataan'),(33,'Mulanay, Quezon'),(34,'Parañaque'),(35,'Pulilan, Bulacan'),(23,'Quezon'),(36,'Ragay, Camarines Sur'),(37,'Sablayan, Occidental Mindoro'),(38,'San Juan'),(39,'San Pedro, Laguna'),(41,'Sta. Maria, Bulacan'),(40,'Sta. Rosa Laguna'),(42,'Sto. Tomas, Batangas'),(22,'Taguig'),(43,'Unisan, Quezon');
/*!40000 ALTER TABLE `campuses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campuses_title`
--

DROP TABLE IF EXISTS `campuses_title`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campuses_title` (
  `campus_title_id` int NOT NULL AUTO_INCREMENT,
  `campus_title_name` varchar(255) NOT NULL,
  PRIMARY KEY (`campus_title_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campuses_title`
--

LOCK TABLES `campuses_title` WRITE;
/*!40000 ALTER TABLE `campuses_title` DISABLE KEYS */;
/*!40000 ALTER TABLE `campuses_title` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `centralized_audit_log`
--

DROP TABLE IF EXISTS `centralized_audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `centralized_audit_log` (
  `audit_id` int NOT NULL AUTO_INCREMENT,
  `table_name` varchar(100) NOT NULL,
  `operation_type` enum('INSERT','UPDATE','DELETE','CREATE','LOGIN','LOGOUT','VIEW','DOWNLOAD','UPLOAD','EXPORT') NOT NULL,
  `record_id` varchar(255) DEFAULT NULL,
  `old_values` longtext,
  `new_values` longtext,
  `changed_by` int DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `change_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `campus_id` int DEFAULT NULL,
  `campus_name` varchar(255) DEFAULT NULL,
  `action_description` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`audit_id`),
  KEY `changed_by` (`changed_by`),
  KEY `idx_table_operation` (`table_name`,`operation_type`),
  KEY `idx_change_date` (`change_date`),
  KEY `idx_campus_id` (`campus_id`),
  CONSTRAINT `centralized_audit_log_ibfk_1` FOREIGN KEY (`changed_by`) REFERENCES `admin` (`admin_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_audit_campus` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=1171 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `centralized_audit_log`
--

LOCK TABLES `centralized_audit_log` WRITE;
/*!40000 ALTER TABLE `centralized_audit_log` DISABLE KEYS */;
INSERT INTO `centralized_audit_log` VALUES (1042,'gender','INSERT',NULL,NULL,'{\"ImportedFileId\":132,\"ProgramId\":58,\"MaleCount\":102,\"MalePercentage\":44.54,\"FemaleCount\":127,\"FemalePercentage\":55.46,\"GrandTotal\":229,\"GrandPercentage\":100,\"CreatedBy\":32}',32,'Joshua Bilog','2025-10-05 17:46:07','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created gender record for program: Bachelor of Science in Accountancy'),(1043,'gender','INSERT',NULL,NULL,'{\"ImportedFileId\":132,\"ProgramId\":56,\"MaleCount\":121,\"MalePercentage\":85.21,\"FemaleCount\":21,\"FemalePercentage\":14.79,\"GrandTotal\":142,\"GrandPercentage\":100,\"CreatedBy\":32}',32,'Joshua Bilog','2025-10-05 17:46:07','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created gender record for program: Bachelor of Science in Mechanical Engineering'),(1044,'gender','INSERT',NULL,NULL,'{\"ImportedFileId\":132,\"ProgramId\":59,\"MaleCount\":23,\"MalePercentage\":35.94,\"FemaleCount\":41,\"FemalePercentage\":64.06,\"GrandTotal\":64,\"GrandPercentage\":100,\"CreatedBy\":32}',32,'Joshua Bilog','2025-10-05 17:46:07','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created gender record for program: Bachelor of Secondary Education - major in English'),(1045,'gender','INSERT',NULL,NULL,'{\"ImportedFileId\":132,\"ProgramId\":60,\"MaleCount\":130,\"MalePercentage\":83.33,\"FemaleCount\":26,\"FemalePercentage\":16.67,\"GrandTotal\":156,\"GrandPercentage\":100,\"CreatedBy\":32}',32,'Joshua Bilog','2025-10-05 17:46:07','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created gender record for program: Bachelor of Secondary Education - major in Mathematics'),(1046,'imported_file','INSERT','140',NULL,'{\"upload_file_id\":140,\"imported_file_id\":null,\"file_name\":\"AlfonsoCaviteTestDemo-2021-2022-GenderwithGT.xlsx\",\"records_created\":4,\"template_id\":\"3\",\"campus_id\":\"41\",\"school_year_id\":\"20\",\"completion_time\":\"2025-10-06 01:46:07\"}',32,'Joshua Bilog','2025-10-05 17:46:07','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: AlfonsoCaviteTestDemo-2021-2022-GenderwithGT.xlsx with 4 records'),(1047,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-12 15:10:23','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1048,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"_Taguig Graduation 2022.xlsx\",\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"27\",\"attempt_time\":\"2025-10-12 23:12:16\"}',32,'Joshua Bilog','2025-10-12 15:12:16','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: _Taguig Graduation 2022.xlsx'),(1049,'imported_file','UPDATE','133',NULL,'{\"imported_file_id\":133,\"timestamp\":\"2025-10-12T15:12:21.525829Z\",\"issues\":[\"Graduation record has zero count (ID: 145)\"],\"quality_score\":90}',32,'Joshua Bilog','2025-10-12 15:12:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data quality check found 1 issues (Score: 90%)'),(1050,'imported_file','INSERT','141',NULL,'{\"upload_file_id\":141,\"imported_file_id\":null,\"file_name\":\"_Taguig Graduation 2022.xlsx\",\"records_created\":11,\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"27\",\"completion_time\":\"2025-10-12 23:12:21\"}',32,'Joshua Bilog','2025-10-12 15:12:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: _Taguig Graduation 2022.xlsx with 11 records'),(1051,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-12 15:12:25','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1052,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"Taguig Graduation 2024.xlsx\",\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"29\",\"attempt_time\":\"2025-10-12 23:13:53\"}',32,'Joshua Bilog','2025-10-12 15:13:53','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: Taguig Graduation 2024.xlsx'),(1053,'imported_file','UPDATE','134',NULL,'{\"imported_file_id\":134,\"timestamp\":\"2025-10-12T15:13:53.807500Z\",\"issues\":[\"Graduation record has zero count (ID: 158)\"],\"quality_score\":90}',32,'Joshua Bilog','2025-10-12 15:13:53','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data quality check found 1 issues (Score: 90%)'),(1054,'imported_file','INSERT','142',NULL,'{\"upload_file_id\":142,\"imported_file_id\":null,\"file_name\":\"Taguig Graduation 2024.xlsx\",\"records_created\":11,\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"29\",\"completion_time\":\"2025-10-12 23:13:53\"}',32,'Joshua Bilog','2025-10-12 15:13:53','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: Taguig Graduation 2024.xlsx with 11 records'),(1055,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-12 15:13:57','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1056,'upload_file','VIEW','142',NULL,NULL,32,'Joshua Bilog','2025-10-12 15:13:59','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Taguig Graduation 2024.xlsx'),(1057,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-12 16:19:10','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1058,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"Taguig Graduation 2025.xlsx\",\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"30\",\"attempt_time\":\"2025-10-13 00:19:47\"}',32,'Joshua Bilog','2025-10-12 16:19:47','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: Taguig Graduation 2025.xlsx'),(1059,'imported_file','INSERT','143',NULL,'{\"upload_file_id\":143,\"imported_file_id\":null,\"file_name\":\"Taguig Graduation 2025.xlsx\",\"records_created\":12,\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"30\",\"completion_time\":\"2025-10-13 00:19:47\"}',32,'Joshua Bilog','2025-10-12 16:19:47','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: Taguig Graduation 2025.xlsx with 12 records'),(1060,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"Graduation 2021.xlsx\",\"template_id\":\"2\",\"campus_id\":\"43\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-13 00:20:02\"}',32,'Joshua Bilog','2025-10-12 16:20:02','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: Graduation 2021.xlsx'),(1061,'imported_file','INSERT','144',NULL,'{\"upload_file_id\":144,\"imported_file_id\":null,\"file_name\":\"Graduation 2021.xlsx\",\"records_created\":5,\"template_id\":\"2\",\"campus_id\":\"43\",\"school_year_id\":\"23\",\"completion_time\":\"2025-10-13 00:20:02\"}',32,'Joshua Bilog','2025-10-12 16:20:02','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: Graduation 2021.xlsx with 5 records'),(1062,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"Taguig Graduation 2021.xlsx\",\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-13 00:20:19\"}',32,'Joshua Bilog','2025-10-12 16:20:19','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: Taguig Graduation 2021.xlsx'),(1063,'imported_file','UPDATE','137',NULL,'{\"imported_file_id\":137,\"timestamp\":\"2025-10-12T16:20:19.958411Z\",\"issues\":[\"Graduation record has zero count (ID: 182)\",\"Graduation record has zero count (ID: 185)\",\"Graduation record has zero count (ID: 186)\",\"Graduation record has zero count (ID: 187)\",\"Graduation record has zero count (ID: 188)\",\"Graduation record has zero count (ID: 189)\",\"Graduation record has zero count (ID: 192)\"],\"quality_score\":30}',32,'Joshua Bilog','2025-10-12 16:20:19','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data quality check found 7 issues (Score: 30%)'),(1064,'imported_file','INSERT','145',NULL,'{\"upload_file_id\":145,\"imported_file_id\":null,\"file_name\":\"Taguig Graduation 2021.xlsx\",\"records_created\":12,\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"23\",\"completion_time\":\"2025-10-13 00:20:19\"}',32,'Joshua Bilog','2025-10-12 16:20:19','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: Taguig Graduation 2021.xlsx with 12 records'),(1065,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"Taguig Graduation 2023.xlsx\",\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"28\",\"attempt_time\":\"2025-10-13 00:20:34\"}',32,'Joshua Bilog','2025-10-12 16:20:34','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: Taguig Graduation 2023.xlsx'),(1066,'imported_file','UPDATE','138',NULL,'{\"imported_file_id\":138,\"timestamp\":\"2025-10-12T16:20:34.377979Z\",\"issues\":[\"Graduation record has zero count (ID: 203)\"],\"quality_score\":90}',32,'Joshua Bilog','2025-10-12 16:20:34','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data quality check found 1 issues (Score: 90%)'),(1067,'imported_file','INSERT','146',NULL,'{\"upload_file_id\":146,\"imported_file_id\":null,\"file_name\":\"Taguig Graduation 2023.xlsx\",\"records_created\":11,\"template_id\":\"2\",\"campus_id\":\"22\",\"school_year_id\":\"28\",\"completion_time\":\"2025-10-13 00:20:34\"}',32,'Joshua Bilog','2025-10-12 16:20:34','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: Taguig Graduation 2023.xlsx with 11 records'),(1068,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-12 16:20:36','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1069,'upload_file','VIEW','146',NULL,NULL,32,'Joshua Bilog','2025-10-12 16:20:38','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Taguig Graduation 2023.xlsx'),(1070,'upload_file','VIEW','145',NULL,NULL,32,'Joshua Bilog','2025-10-12 16:20:42','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Taguig Graduation 2021.xlsx'),(1071,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-14 15:37:00','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1072,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-15 09:57:49','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1073,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-15 10:56:31','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1074,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-15 10:58:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1075,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-15 11:13:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1076,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-15 14:21:30','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1077,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"AlfonsoCaviteTestDemo-2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"25\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-15 22:22:45\"}',32,'Joshua Bilog','2025-10-15 14:22:45','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: AlfonsoCaviteTestDemo-2021-2022.xlsx'),(1079,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"BansudOrientalMindoroTestDemo-2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"24\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-15 22:23:18\"}',32,'Joshua Bilog','2025-10-15 14:23:18','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: BansudOrientalMindoroTestDemo-2021-2022.xlsx'),(1081,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"TaguigCityTestDemo2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-15 22:23:32\"}',32,'Joshua Bilog','2025-10-15 14:23:32','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: TaguigCityTestDemo2021-2022.xlsx'),(1083,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"TaguigCityTestDemo2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-15 22:23:54\"}',32,'Joshua Bilog','2025-10-15 14:23:54','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: TaguigCityTestDemo2021-2022.xlsx'),(1085,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"GeneralLunaQuezonTestDemo-2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"29\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-15 22:24:09\"}',32,'Joshua Bilog','2025-10-15 14:24:09','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: GeneralLunaQuezonTestDemo-2021-2022.xlsx'),(1087,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"TaguigCityTestDemo2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-15 22:24:28\"}',32,'Joshua Bilog','2025-10-15 14:24:28','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: TaguigCityTestDemo2021-2022.xlsx'),(1088,'imported_file','UPDATE','144',NULL,'{\"validation_issues\":[\"Row 2: Program \'Taguig\' not found in database\",\"Row 14: Program \'Total\' not found in database\",\"Row 14: Enrollment count must be numeric (found: \'  1,754 \')\"]}',32,'Joshua Bilog','2025-10-15 14:24:28','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data validation found 3 potential issues'),(1089,'imported_file','INSERT','152',NULL,'{\"upload_file_id\":152,\"imported_file_id\":null,\"file_name\":\"TaguigCityTestDemo2021-2022.xlsx\",\"records_created\":11,\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"23\",\"completion_time\":\"2025-10-15 22:24:29\"}',32,'Joshua Bilog','2025-10-15 14:24:29','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: TaguigCityTestDemo2021-2022.xlsx with 11 records'),(1090,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-15 14:24:32','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1091,'upload_file','VIEW','152',NULL,NULL,32,'Joshua Bilog','2025-10-15 14:24:37','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: TaguigCityTestDemo2021-2022.xlsx'),(1092,'upload_file','VIEW','152',NULL,NULL,32,'Joshua Bilog','2025-10-15 14:24:46','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: TaguigCityTestDemo2021-2022.xlsx'),(1093,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-16 12:19:25','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1094,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"AlfonsoCaviteTestDemo-2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"25\",\"school_year_id\":\"19\",\"attempt_time\":\"2025-10-16 20:20:16\"}',32,'Joshua Bilog','2025-10-16 12:20:16','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: AlfonsoCaviteTestDemo-2021-2022.xlsx'),(1095,'imported_file','UPDATE','145',NULL,'{\"validation_issues\":[\"Row 2: Program \'Alfonso, Cavite\' not found in database\",\"Row 7: Program \'Total\' not found in database\"]}',32,'Joshua Bilog','2025-10-16 12:20:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data validation found 2 potential issues'),(1096,'imported_file','INSERT','153',NULL,'{\"upload_file_id\":153,\"imported_file_id\":null,\"file_name\":\"AlfonsoCaviteTestDemo-2021-2022.xlsx\",\"records_created\":4,\"template_id\":\"1\",\"campus_id\":\"25\",\"school_year_id\":\"19\",\"completion_time\":\"2025-10-16 20:20:21\"}',32,'Joshua Bilog','2025-10-16 12:20:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: AlfonsoCaviteTestDemo-2021-2022.xlsx with 4 records'),(1097,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-16 14:10:20','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1098,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-17 07:54:36','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1099,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"TaguigCityTestDemo-2022-2023.xlsx\",\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"27\",\"attempt_time\":\"2025-10-17 17:52:34\"}',32,'Joshua Bilog','2025-10-17 09:52:34','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: TaguigCityTestDemo-2022-2023.xlsx'),(1100,'imported_file','UPDATE','146',NULL,'{\"validation_issues\":[\"Row 2: Program \'TAGUIG\' not found in database\",\"Row 14: Program \'Diploma in Office Management Technology with specialization in Legal Office Management\' not found in database\",\"Row 15: Program \'Total\' not found in database\",\"Row 15: Enrollment count must be numeric (found: \'  1,758 \')\"]}',32,'Joshua Bilog','2025-10-17 09:52:39','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data validation found 4 potential issues'),(1101,'imported_file','INSERT','154',NULL,'{\"upload_file_id\":154,\"imported_file_id\":null,\"file_name\":\"TaguigCityTestDemo-2022-2023.xlsx\",\"records_created\":12,\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"27\",\"completion_time\":\"2025-10-17 17:52:39\"}',32,'Joshua Bilog','2025-10-17 09:52:39','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: TaguigCityTestDemo-2022-2023.xlsx with 12 records'),(1102,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"Taguig.xlsx\",\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"29\",\"attempt_time\":\"2025-10-17 17:53:04\"}',32,'Joshua Bilog','2025-10-17 09:53:04','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: Taguig.xlsx'),(1103,'imported_file','UPDATE','147',NULL,'{\"validation_issues\":[\"Row 2: Program \'Taguig\' not found in database\",\"Row 10: Program \'Bachelor of Science in Office Administration - major in Legal Office Administration\' not found in database\",\"Row 13: Program \'Bachelor of Secondary Education  - major in Mathematics\' not found in database\",\"Row 16: Program \'Total\' not found in database\",\"Row 16: Enrollment count must be numeric (found: \'  1,818 \')\"]}',32,'Joshua Bilog','2025-10-17 09:53:04','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data validation found 5 potential issues'),(1104,'imported_file','INSERT','155',NULL,'{\"upload_file_id\":155,\"imported_file_id\":null,\"file_name\":\"Taguig.xlsx\",\"records_created\":13,\"template_id\":\"1\",\"campus_id\":\"22\",\"school_year_id\":\"29\",\"completion_time\":\"2025-10-17 17:53:04\"}',32,'Joshua Bilog','2025-10-17 09:53:04','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: Taguig.xlsx with 13 records'),(1105,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 13:50:43','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1106,'admin','INSERT','New admin account created for Codejira Test (codejiratestemail@gmail.com) - Credentials sent via email',NULL,'{\"first_name\":\"Codejira\",\"last_name\":\"Test\",\"middle_name\":\"\",\"email\":\"codejiratestemail@gmail.com\",\"campus_id\":\"22\",\"updated_at\":\"2025-10-21T13:52:04.000000Z\",\"created_at\":\"2025-10-21T13:52:04.000000Z\",\"admin_id\":40}',32,'Joshua Bilog','2025-10-21 13:52:09','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created new Admin'),(1107,'admin','LOGOUT','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 13:52:16','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged out successfully'),(1108,'admin','LOGIN','40',NULL,NULL,NULL,'Codejira Test','2025-10-21 13:52:55','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1109,'admin','LOGOUT','40',NULL,NULL,NULL,'Codejira Test','2025-10-21 13:53:51','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged out successfully'),(1110,'admin','LOGIN','40',NULL,NULL,NULL,'Codejira Test','2025-10-21 13:55:52','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1111,'admin','LOGIN','40',NULL,NULL,NULL,'Codejira Test','2025-10-21 13:59:11','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1112,'admin','LOGOUT','40',NULL,NULL,NULL,'Codejira Test','2025-10-21 13:59:19','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged out successfully'),(1113,'admin','LOGIN','40',NULL,NULL,NULL,'Codejira Test','2025-10-21 14:00:14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1114,'admin','LOGOUT','40',NULL,NULL,NULL,'Codejira Test','2025-10-21 14:00:30','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged out successfully'),(1115,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 14:01:12','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1116,'admin','INSERT','New admin account created for Codejira Test (codejiratestemail@gmail.com) - Credentials sent via email',NULL,'{\"first_name\":\"Codejira\",\"last_name\":\"Test\",\"middle_name\":\"\",\"email\":\"codejiratestemail@gmail.com\",\"campus_id\":\"22\",\"updated_at\":\"2025-10-21T14:15:11.000000Z\",\"created_at\":\"2025-10-21T14:15:11.000000Z\",\"admin_id\":41}',32,'Joshua Bilog','2025-10-21 14:15:16','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created new Admin'),(1117,'admin','LOGOUT','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 14:15:23','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged out successfully'),(1118,'admin','LOGIN','41',NULL,NULL,NULL,'Codejira Test','2025-10-21 14:16:44','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1119,'admin','LOGOUT','41',NULL,NULL,NULL,'Codejira Test','2025-10-21 14:19:13','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged out successfully'),(1120,'admin','LOGIN','41',NULL,NULL,NULL,'Codejira Test','2025-10-21 14:22:16','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1121,'admin','LOGOUT','41',NULL,NULL,NULL,'Codejira Test','2025-10-21 14:25:32','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged out successfully'),(1122,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 14:26:33','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1123,'admin','INSERT','New admin account created for Codejira Test (codejiratestemail@gmail.com) - Credentials sent via email',NULL,'{\"first_name\":\"Codejira\",\"last_name\":\"Test\",\"middle_name\":\"\",\"email\":\"codejiratestemail@gmail.com\",\"campus_id\":\"22\",\"updated_at\":\"2025-10-21T14:27:18.000000Z\",\"created_at\":\"2025-10-21T14:27:18.000000Z\",\"admin_id\":42}',32,'Joshua Bilog','2025-10-21 14:27:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created new Admin'),(1124,'admin','LOGOUT','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 14:28:38','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged out successfully'),(1125,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 14:29:28','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1126,'admin','INSERT','New admin account created for Codejira Test (codejiratestemail@gmail.com) - Credentials sent via email',NULL,'{\"first_name\":\"Codejira\",\"last_name\":\"Test\",\"middle_name\":\"\",\"email\":\"codejiratestemail@gmail.com\",\"campus_id\":\"22\",\"updated_at\":\"2025-10-21T14:31:16.000000Z\",\"created_at\":\"2025-10-21T14:31:16.000000Z\",\"admin_id\":43}',32,'Joshua Bilog','2025-10-21 14:31:20','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Created new Admin'),(1127,'admin','LOGOUT','32',NULL,NULL,32,'Joshua Bilog','2025-10-21 14:31:29','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged out successfully'),(1128,'admin','LOGIN','43',NULL,NULL,43,'Codejira Test','2025-10-21 14:32:30','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1129,'admin','LOGOUT','43',NULL,NULL,43,'Codejira Test','2025-10-21 14:32:37','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged out successfully'),(1130,'admin','LOGIN','43',NULL,NULL,43,'Codejira Test','2025-10-21 14:34:06','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Codejira Test logged in successfully'),(1131,'roles','INSERT',NULL,NULL,'{\"role_type\":\"Student\",\"status\":\"active\",\"updated_at\":\"2025-10-21T14:38:00.000000Z\",\"created_at\":\"2025-10-21T14:38:00.000000Z\",\"role_id\":18}',43,'Codejira Test','2025-10-21 14:38:00','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','INSERT operation on Roles'),(1132,'roles','UPDATE',NULL,'{\"role_id\":18,\"role_type\":\"Student\",\"created_at\":\"2025-10-21T14:38:00.000000Z\",\"updated_at\":\"2025-10-21T14:38:00.000000Z\",\"deleted_at\":null,\"status\":\"active\"}','{\"role_id\":18,\"role_type\":\"Student\",\"created_at\":\"2025-10-21T14:38:00.000000Z\",\"updated_at\":\"2025-10-21T14:38:28.000000Z\",\"deleted_at\":null,\"status\":\"inactive\"}',43,'Codejira Test','2025-10-21 14:38:28','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Updated Roles'),(1133,'roles','DELETE',NULL,'{\"role_id\":18,\"role_type\":\"Student\",\"created_at\":\"2025-10-21T14:38:00.000000Z\",\"updated_at\":\"2025-10-21T14:38:28.000000Z\",\"deleted_at\":null,\"status\":\"inactive\"}',NULL,43,'Codejira Test','2025-10-21 14:38:49','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Deleted Roles'),(1134,'maintenance','VIEW',NULL,NULL,NULL,43,'Codejira Test','2025-10-21 14:42:56','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1135,'upload_file','VIEW','155',NULL,NULL,43,'Codejira Test','2025-10-21 14:43:06','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Taguig.xlsx'),(1136,'upload_file_new','DELETE','File deleted: Taguig.xlsx - Removed 13 enrollment records, 0 graduate records, and 1 imported files','{\"Id\":155,\"Filename\":\"Taguig.xlsx\",\"Filesize\":9496,\"FileType\":\"application\\/vnd.openxmlformats-officedocument.spreadsheetml.sheet\",\"CreatedBy\":32,\"CreatedOn\":\"2025-10-17 17:53:04\"}',NULL,43,'Codejira Test','2025-10-21 14:43:37','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Deleted Upload file new'),(1137,'maintenance','VIEW',NULL,NULL,NULL,43,'Codejira Test','2025-10-21 14:43:37','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1138,'campuses','DELETE',NULL,'{\"campus_id\":44,\"campus_name\":\"Sta. Mesa\"}',NULL,43,'Codejira Test','2025-10-21 14:45:46','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Deleted Campuses'),(1139,'maintenance','VIEW',NULL,NULL,NULL,43,'Codejira Test','2025-10-21 14:46:06','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1140,'upload_file','VIEW','154',NULL,NULL,43,'Codejira Test','2025-10-21 14:46:15','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: TaguigCityTestDemo-2022-2023.xlsx'),(1141,'upload_file_new','DELETE','File deleted: TaguigCityTestDemo-2022-2023.xlsx - Removed 12 enrollment records, 0 graduate records, and 1 imported files','{\"Id\":154,\"Filename\":\"TaguigCityTestDemo-2022-2023.xlsx\",\"Filesize\":9330,\"FileType\":\"application\\/vnd.openxmlformats-officedocument.spreadsheetml.sheet\",\"CreatedBy\":32,\"CreatedOn\":\"2025-10-17 17:52:34\"}',NULL,43,'Codejira Test','2025-10-21 14:46:49','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Deleted Upload file new'),(1142,'maintenance','VIEW',NULL,NULL,NULL,43,'Codejira Test','2025-10-21 14:46:49','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1143,'campuses','INSERT',NULL,NULL,'{\"campus_name\":\"Sta. Mesa\",\"campus_id\":45}',43,'Codejira Test','2025-10-21 14:47:32','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','INSERT operation on Campuses'),(1144,'campuses','DELETE',NULL,'{\"campus_id\":45,\"campus_name\":\"Sta. Mesa\"}',NULL,43,'Codejira Test','2025-10-21 14:47:52','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Deleted Campuses'),(1145,'maintenance','VIEW',NULL,NULL,NULL,43,'Codejira Test','2025-10-21 14:49:24','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1146,'upload_file','VIEW','153',NULL,NULL,43,'Codejira Test','2025-10-21 14:49:36','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: AlfonsoCaviteTestDemo-2021-2022.xlsx'),(1147,'upload_file_new','DELETE','File deleted: AlfonsoCaviteTestDemo-2021-2022.xlsx - Removed 4 enrollment records, 0 graduate records, and 1 imported files','{\"Id\":153,\"Filename\":\"AlfonsoCaviteTestDemo-2021-2022.xlsx\",\"Filesize\":8132,\"FileType\":\"application\\/vnd.openxmlformats-officedocument.spreadsheetml.sheet\",\"CreatedBy\":32,\"CreatedOn\":\"2025-10-16 20:20:17\"}',NULL,43,'Codejira Test','2025-10-21 14:50:03','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Deleted Upload file new'),(1148,'maintenance','VIEW',NULL,NULL,NULL,43,'Codejira Test','2025-10-21 14:50:04','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1149,'campuses','INSERT',NULL,NULL,'{\"campus_name\":\"Sta. Mesa\",\"campus_id\":46}',43,'Codejira Test','2025-10-21 14:50:39','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','INSERT operation on Campuses'),(1150,'campuses','DELETE',NULL,'{\"campus_id\":46,\"campus_name\":\"Sta. Mesa\"}',NULL,43,'Codejira Test','2025-10-21 14:50:46','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Deleted Campuses'),(1151,'upload_file_new','INSERT',NULL,NULL,'{\"file_name\":\"AlfonsoCaviteTestDemo-2021-2022.xlsx\",\"template_id\":\"1\",\"campus_id\":\"25\",\"school_year_id\":\"23\",\"attempt_time\":\"2025-10-21 22:55:50\"}',43,'Codejira Test','2025-10-21 14:55:50','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Admin attempted to upload data file: AlfonsoCaviteTestDemo-2021-2022.xlsx'),(1152,'imported_file','UPDATE','148',NULL,'{\"validation_issues\":[\"Row 2: Program \'Alfonso, Cavite\' not found in database\",\"Row 7: Program \'Total\' not found in database\"]}',43,'Codejira Test','2025-10-21 14:55:57','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Data validation found 2 potential issues'),(1153,'imported_file','INSERT','156',NULL,'{\"upload_file_id\":156,\"imported_file_id\":null,\"file_name\":\"AlfonsoCaviteTestDemo-2021-2022.xlsx\",\"records_created\":4,\"template_id\":\"1\",\"campus_id\":\"25\",\"school_year_id\":\"23\",\"completion_time\":\"2025-10-21 22:55:58\"}',43,'Codejira Test','2025-10-21 14:55:58','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Successfully imported data file: AlfonsoCaviteTestDemo-2021-2022.xlsx with 4 records'),(1154,'maintenance','VIEW',NULL,NULL,NULL,43,'Codejira Test','2025-10-21 14:56:04','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1155,'upload_file','VIEW','156',NULL,NULL,43,'Codejira Test','2025-10-21 14:56:08','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: AlfonsoCaviteTestDemo-2021-2022.xlsx'),(1156,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-22 03:38:55','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1157,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-10-22 03:42:19','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1158,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-24 08:54:02','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1159,'admin','LOGOUT','32',NULL,NULL,32,'Joshua Bilog','2025-10-24 09:03:23','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged out successfully'),(1160,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-10-24 09:03:56','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1161,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-11-08 13:45:40','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1162,'admin','LOGIN','32',NULL,NULL,32,'Joshua Bilog','2025-11-13 12:19:57','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Joshua Bilog logged in successfully'),(1163,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:20:36','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1164,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:20:45','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1165,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:20:48','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1166,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:23:35','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1167,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:28:23','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1168,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:28:28','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1169,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:30:42','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page'),(1170,'maintenance','VIEW',NULL,NULL,NULL,32,'Joshua Bilog','2025-11-13 13:32:11','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',22,'Taguig','Viewed document: Statistics Maintenance Page');
/*!40000 ALTER TABLE `centralized_audit_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `current_enrollment_forecasts`
--

DROP TABLE IF EXISTS `current_enrollment_forecasts`;
/*!50001 DROP VIEW IF EXISTS `current_enrollment_forecasts`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `current_enrollment_forecasts` AS SELECT 
 1 AS `id`,
 1 AS `program_id`,
 1 AS `campus_id`,
 1 AS `forecast_period`,
 1 AS `forecast_type`,
 1 AS `predicted_enrollment`,
 1 AS `confidence_interval_low`,
 1 AS `confidence_interval_high`,
 1 AS `prediction_confidence`,
 1 AS `model_accuracy`,
 1 AS `trend_strength`,
 1 AS `seasonal_factor`,
 1 AS `base_data_points`,
 1 AS `model_parameters`,
 1 AS `created_at`,
 1 AS `forecast_date`,
 1 AS `model_version`,
 1 AS `program_name`,
 1 AS `campus_name`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `data_quality_metrics`
--

DROP TABLE IF EXISTS `data_quality_metrics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `data_quality_metrics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `dataset_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `school_year_id` int DEFAULT NULL,
  `completeness_score` decimal(5,2) DEFAULT NULL,
  `accuracy_score` decimal(5,2) DEFAULT NULL,
  `consistency_score` decimal(5,2) DEFAULT NULL,
  `timeliness_score` decimal(5,2) DEFAULT NULL,
  `overall_quality_score` decimal(5,2) DEFAULT NULL,
  `total_records` int DEFAULT NULL,
  `missing_values` int DEFAULT NULL,
  `duplicate_records` int DEFAULT NULL,
  `outlier_records` int DEFAULT NULL,
  `invalid_values` int DEFAULT NULL,
  `has_data_gaps` tinyint(1) DEFAULT '0',
  `has_anomalies` tinyint(1) DEFAULT '0',
  `requires_review` tinyint(1) DEFAULT '0',
  `analysis_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_dataset_quality` (`dataset_id`),
  KEY `idx_overall_quality` (`overall_quality_score`),
  KEY `idx_analysis_date` (`analysis_date`),
  KEY `program_id` (`program_id`),
  KEY `campus_id` (`campus_id`),
  KEY `school_year_id` (`school_year_id`),
  CONSTRAINT `data_quality_metrics_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `data_quality_metrics_ibfk_2` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE CASCADE,
  CONSTRAINT `data_quality_metrics_ibfk_3` FOREIGN KEY (`school_year_id`) REFERENCES `school_years` (`school_year_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `data_quality_metrics`
--

LOCK TABLES `data_quality_metrics` WRITE;
/*!40000 ALTER TABLE `data_quality_metrics` DISABLE KEYS */;
/*!40000 ALTER TABLE `data_quality_metrics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `device_activity_summary`
--

DROP TABLE IF EXISTS `device_activity_summary`;
/*!50001 DROP VIEW IF EXISTS `device_activity_summary`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `device_activity_summary` AS SELECT 
 1 AS `admin_id`,
 1 AS `device_fingerprint`,
 1 AS `device_name`,
 1 AS `trust_score`,
 1 AS `risk_level`,
 1 AS `last_used_at`,
 1 AS `total_activities`,
 1 AS `activities_last_7_days`,
 1 AS `activities_last_30_days`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `device_behavioral_analytics`
--

DROP TABLE IF EXISTS `device_behavioral_analytics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_behavioral_analytics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `login_time` time NOT NULL,
  `login_day_of_week` tinyint NOT NULL,
  `login_duration_minutes` int DEFAULT NULL,
  `pages_visited` int DEFAULT '0',
  `actions_performed` int DEFAULT '0',
  `typing_patterns` json DEFAULT NULL,
  `mouse_patterns` json DEFAULT NULL,
  `screen_resolution` varchar(20) DEFAULT NULL,
  `timezone_offset` int DEFAULT NULL,
  `language_preferences` varchar(255) DEFAULT NULL,
  `session_anomalies` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_device_fingerprint` (`device_fingerprint`),
  KEY `idx_login_time` (`login_time`),
  KEY `idx_login_day_of_week` (`login_day_of_week`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `device_behavioral_analytics_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_behavioral_analytics`
--

LOCK TABLES `device_behavioral_analytics` WRITE;
/*!40000 ALTER TABLE `device_behavioral_analytics` DISABLE KEYS */;
INSERT INTO `device_behavioral_analytics` VALUES (1,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','2UsKfxZQqYfYWbJcVv9rZgnZbIP9VdWAk5ACE4hd','01:51:10',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-04 17:51:10','2025-09-04 17:51:10'),(2,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','2UsKfxZQqYfYWbJcVv9rZgnZbIP9VdWAk5ACE4hd','01:51:56',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-04 17:51:56','2025-09-04 17:51:56'),(3,32,'9a3cd7563bbd6f436100690acd824448784d908de57826ac5b0079801d0aeb96','Tf1fFh9YefnrZUB5uGqLZfoKxFIx5njNHXsAtoEG','01:53:42',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-04 17:53:42','2025-09-04 17:53:42'),(4,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','45KL8pwT3RbMuQxIlJpn02qI40ydCIGHOjcd8bXV','01:57:55',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-04 17:57:55','2025-09-04 17:57:55'),(5,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','m69w3yDLWag5nEdZeXe9FYmBzj3oMDolv3oFT9oU','23:06:35',4,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-10 15:06:35','2025-09-10 15:06:35'),(6,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','OuBddpK2NaMP7CYedFWCYzckJt7WX3cPQojaFKen','02:14:54',5,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-10 18:14:54','2025-09-10 18:14:54'),(7,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','40QQDOINtSRkQks7JARbetFsjpBQkxN5gyzCJeoP','11:57:15',5,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-11 03:57:15','2025-09-11 03:57:15'),(8,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','DSpDl6nBVRqwKnqIqe6vzk0FoQcdZjqE8civeFHe','13:29:49',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-12 05:29:49','2025-09-12 05:29:49'),(9,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','OBDl7tNv2R3Grrt1WooSVsidISJLftQY2PfdkPlM','16:31:50',2,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-15 08:31:50','2025-09-15 08:31:50'),(10,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af','4xcWz3X6NEvNbrePd9uWI4rDd1V982FKNeNVUG5E','18:28:01',5,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-09-25 10:28:01','2025-09-25 10:28:01'),(11,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af','gwAbLOfEdJoYnEqadGa9XsqzLI6dLc8lnHdKAS2M','22:41:13',4,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-01 14:41:13','2025-10-01 14:41:13'),(12,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','X2hZdpNLG6Yo9vIvY2tw6LI7A21d7o0lRNIOoA7T','01:45:01',2,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-05 17:45:01','2025-10-05 17:45:01'),(13,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','TLu99xKl6aTfp09mJQ2f73hTGp19EDPghweRM1nv','23:10:20',1,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-12 15:10:20','2025-10-12 15:10:20'),(14,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','HZmoRJyQPMP58R42OAcJv0vM1zBLTb3gL21Qr9bE','23:36:56',3,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-14 15:36:56','2025-10-14 15:36:56'),(15,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','5mOyplYcxOAapM2lVkp5fLZkxdvNAfXvA0Koa7iZ','17:57:46',4,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-15 09:57:46','2025-10-15 09:57:46'),(16,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','uAicYEegK9JJrZ2noWOd6Vu5SEUiXundVzPwDGir','18:56:27',4,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-15 10:56:27','2025-10-15 10:56:27'),(17,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','zlzraV7ociofyd4rKgLWFLLIVzf189VABfbmyVuO','19:13:18',4,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-15 11:13:18','2025-10-15 11:13:18'),(18,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','0XX3BprEWV007ZduCmdCwymqbMzoPIwi1g0xBLQs','22:21:26',4,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-15 14:21:26','2025-10-15 14:21:26'),(19,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','zesE9jni816yMtAymug9NdSqEcfZw0Cwbf6dwmMp','20:19:21',5,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-16 12:19:21','2025-10-16 12:19:21'),(20,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','H7bcKeo2iA2czVoz24WCQhBsnlvAmURFLViFE4kE','15:54:30',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-17 07:54:30','2025-10-17 07:54:30'),(24,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','6M1wMOL3PM8GC7Kp9NaXC57nVrxep5NEPrVHRH3g','22:01:08',3,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-21 14:01:08','2025-10-21 14:01:08'),(26,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','Qd3dkxVAn7Xp93vpQYv5il3wEARuEj6ta63Bo3t1','22:26:30',3,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-21 14:26:30','2025-10-21 14:26:30'),(27,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','UXceV1rqryGGplHkILFvN5eYoWPIlFE9vsJO0yM6','22:29:25',3,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-21 14:29:25','2025-10-21 14:29:25'),(28,43,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','B1MQe9HhHxOYYBri2Jh6VuDaMV22vq5GZNlVqBxK','22:34:03',3,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-21 14:34:03','2025-10-21 14:34:03'),(29,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','ghBxFWlXYIQG9RwBApgAdSnK96oVanG5GW8g01iN','11:38:51',4,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-22 03:38:51','2025-10-22 03:38:51'),(30,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','UP2zIepjBhP781ywVAq4pMd7OL0iFvzhxSdJCmwy','16:53:53',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-24 08:53:53','2025-10-24 08:53:53'),(31,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','baboLRFhfExr4Z0lSVky5ognXhc52ufAYoYE85I9','17:03:52',6,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-10-24 09:03:52','2025-10-24 09:03:52'),(32,32,'afbca1ed37b91756475201148b53b588acc5244e9c369509430f57d36e82e8bd','uXdpxTJac0U3KgQGY1UfGJzYwe8Nw8N3y6JE8lFH','20:19:53',5,0,0,0,'[]','[]',NULL,NULL,NULL,'[]','2025-11-13 12:19:53','2025-11-13 12:19:53');
/*!40000 ALTER TABLE `device_behavioral_analytics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_families`
--

DROP TABLE IF EXISTS `device_families`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_families` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `family_name` varchar(255) NOT NULL,
  `family_type` enum('personal','work','shared','public') DEFAULT 'personal',
  `trust_inheritance` tinyint(1) DEFAULT '1',
  `max_devices` int DEFAULT '5',
  `auto_trust_similar` tinyint(1) DEFAULT '0',
  `similarity_threshold` decimal(5,2) DEFAULT '85.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_family_type` (`family_type`),
  CONSTRAINT `device_families_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_families`
--

LOCK TABLES `device_families` WRITE;
/*!40000 ALTER TABLE `device_families` DISABLE KEYS */;
/*!40000 ALTER TABLE `device_families` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_family_members`
--

DROP TABLE IF EXISTS `device_family_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_family_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `family_id` bigint unsigned NOT NULL,
  `device_id` bigint unsigned NOT NULL,
  `is_primary` tinyint(1) DEFAULT '0',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_device_family` (`family_id`,`device_id`),
  KEY `idx_family_id` (`family_id`),
  KEY `idx_device_id` (`device_id`),
  CONSTRAINT `device_family_members_ibfk_1` FOREIGN KEY (`family_id`) REFERENCES `device_families` (`id`) ON DELETE CASCADE,
  CONSTRAINT `device_family_members_ibfk_2` FOREIGN KEY (`device_id`) REFERENCES `admin_trusted_devices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_family_members`
--

LOCK TABLES `device_family_members` WRITE;
/*!40000 ALTER TABLE `device_family_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `device_family_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_geographic_patterns`
--

DROP TABLE IF EXISTS `device_geographic_patterns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_geographic_patterns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `country_code` varchar(10) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `timezone` varchar(50) DEFAULT NULL,
  `isp` varchar(255) DEFAULT NULL,
  `is_vpn` tinyint(1) DEFAULT '0',
  `is_proxy` tinyint(1) DEFAULT '0',
  `is_tor` tinyint(1) DEFAULT '0',
  `distance_from_previous` decimal(10,2) DEFAULT NULL,
  `time_since_previous` int DEFAULT NULL,
  `travel_speed_kmh` decimal(10,2) DEFAULT NULL,
  `is_impossible_travel` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_device_fingerprint` (`device_fingerprint`),
  KEY `idx_ip_address` (`ip_address`),
  KEY `idx_country_code` (`country_code`),
  KEY `idx_is_impossible_travel` (`is_impossible_travel`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `device_geographic_patterns_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_geographic_patterns`
--

LOCK TABLES `device_geographic_patterns` WRITE;
/*!40000 ALTER TABLE `device_geographic_patterns` DISABLE KEYS */;
INSERT INTO `device_geographic_patterns` VALUES (1,32,'716979793558ec48badd1ed87cd82c4d57bdc26fe6f41d6b5563ed249ed81021','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-04 17:51:10','2025-09-04 17:51:10'),(2,32,'716979793558ec48badd1ed87cd82c4d57bdc26fe6f41d6b5563ed249ed81021','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-04 17:51:56','2025-09-04 17:51:56'),(3,32,'be705492c1f13230429ecf7f1379bedd284cff8f1908a2e1bcfe94659cafa98b','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-04 17:53:42','2025-09-04 17:53:42'),(4,32,'813657359b3edfe9c5f4f4460cc5f97d5e25e68b7882f505f3fae006d6b09e73','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-04 17:57:55','2025-09-04 17:57:55'),(5,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-10 15:06:35','2025-09-10 15:06:35'),(6,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-10 18:14:54','2025-09-10 18:14:54'),(7,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-11 03:57:15','2025-09-11 03:57:15'),(8,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-12 05:29:49','2025-09-12 05:29:49'),(9,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-15 08:31:50','2025-09-15 08:31:50'),(10,32,'c677fed7aa3a04d38346e685aeea69127bdde944cbe28a9c275e04bada02fa9a','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-09-25 10:28:01','2025-09-25 10:28:01'),(11,32,'c677fed7aa3a04d38346e685aeea69127bdde944cbe28a9c275e04bada02fa9a','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-01 14:41:13','2025-10-01 14:41:13'),(12,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-05 17:45:01','2025-10-05 17:45:01'),(13,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-12 15:10:20','2025-10-12 15:10:20'),(14,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-14 15:36:56','2025-10-14 15:36:56'),(15,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-15 09:57:46','2025-10-15 09:57:46'),(16,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-15 10:56:27','2025-10-15 10:56:27'),(17,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-15 11:13:18','2025-10-15 11:13:18'),(18,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-15 14:21:26','2025-10-15 14:21:26'),(19,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-16 12:19:21','2025-10-16 12:19:21'),(20,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-17 07:54:30','2025-10-17 07:54:30'),(24,32,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-21 14:01:08','2025-10-21 14:01:08'),(26,32,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-21 14:26:30','2025-10-21 14:26:30'),(27,32,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-21 14:29:25','2025-10-21 14:29:25'),(28,43,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-21 14:34:03','2025-10-21 14:34:03'),(29,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-22 03:38:51','2025-10-22 03:38:51'),(30,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-24 08:53:53','2025-10-24 08:53:53'),(31,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-10-24 09:03:52','2025-10-24 09:03:52'),(32,32,'4848bf4f4b8383a7610bea0212a2f46cd959e226ac907780f62a240a86d123bc','127.0.0.1','LOCAL','Local','Local Machine',NULL,NULL,'Asia/Manila','Local',0,0,0,NULL,NULL,NULL,0,'2025-11-13 12:19:53','2025-11-13 12:19:53');
/*!40000 ALTER TABLE `device_geographic_patterns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_risk_assessments`
--

DROP TABLE IF EXISTS `device_risk_assessments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_risk_assessments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `assessment_type` enum('login','periodic','triggered') NOT NULL,
  `risk_factors` json DEFAULT NULL,
  `risk_score` decimal(5,2) NOT NULL,
  `risk_level` enum('LOW','MEDIUM','HIGH','CRITICAL') NOT NULL,
  `action_taken` enum('none','challenge','block','alert') DEFAULT 'none',
  `assessment_details` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_device_fingerprint` (`device_fingerprint`),
  KEY `idx_risk_level` (`risk_level`),
  KEY `idx_assessment_type` (`assessment_type`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `device_risk_assessments_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_risk_assessments`
--

LOCK TABLES `device_risk_assessments` WRITE;
/*!40000 ALTER TABLE `device_risk_assessments` DISABLE KEYS */;
INSERT INTO `device_risk_assessments` VALUES (1,32,'716979793558ec48badd1ed87cd82c4d57bdc26fe6f41d6b5563ed249ed81021','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"2UsKfxZQqYfYWbJcVv9rZgnZbIP9VdWAk5ACE4hd\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-04 17:44:26','2025-09-04 17:44:26'),(2,32,'716979793558ec48badd1ed87cd82c4d57bdc26fe6f41d6b5563ed249ed81021','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"2UsKfxZQqYfYWbJcVv9rZgnZbIP9VdWAk5ACE4hd\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-04 17:51:10','2025-09-04 17:51:10'),(3,32,'716979793558ec48badd1ed87cd82c4d57bdc26fe6f41d6b5563ed249ed81021','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"2UsKfxZQqYfYWbJcVv9rZgnZbIP9VdWAk5ACE4hd\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-04 17:51:56','2025-09-04 17:51:56'),(4,32,'be705492c1f13230429ecf7f1379bedd284cff8f1908a2e1bcfe94659cafa98b','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Iphone X\", \"session_data\": {\"session_id\": \"Tf1fFh9YefnrZUB5uGqLZfoKxFIx5njNHXsAtoEG\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-04 17:53:42','2025-09-04 17:53:42'),(5,32,'813657359b3edfe9c5f4f4460cc5f97d5e25e68b7882f505f3fae006d6b09e73','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"45KL8pwT3RbMuQxIlJpn02qI40ydCIGHOjcd8bXV\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-04 17:57:55','2025-09-04 17:57:55'),(6,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"m69w3yDLWag5nEdZeXe9FYmBzj3oMDolv3oFT9oU\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-10 15:06:35','2025-09-10 15:06:35'),(7,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','login','{\"new_device\": true, \"unusual_hour\": 2}',40.00,'MEDIUM','challenge','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"OuBddpK2NaMP7CYedFWCYzckJt7WX3cPQojaFKen\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-10 18:14:54','2025-09-10 18:14:54'),(8,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"40QQDOINtSRkQks7JARbetFsjpBQkxN5gyzCJeoP\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-11 03:57:15','2025-09-11 03:57:15'),(9,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"DSpDl6nBVRqwKnqIqe6vzk0FoQcdZjqE8civeFHe\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-12 05:29:49','2025-09-12 05:29:49'),(10,32,'ba65e808a2206ed04631b90923b0f839f738702c86048181cb5bba387bcafbfc','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"OBDl7tNv2R3Grrt1WooSVsidISJLftQY2PfdkPlM\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-15 08:31:50','2025-09-15 08:31:50'),(11,32,'c677fed7aa3a04d38346e685aeea69127bdde944cbe28a9c275e04bada02fa9a','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"4xcWz3X6NEvNbrePd9uWI4rDd1V982FKNeNVUG5E\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-09-25 10:28:01','2025-09-25 10:28:01'),(12,32,'c677fed7aa3a04d38346e685aeea69127bdde944cbe28a9c275e04bada02fa9a','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"gwAbLOfEdJoYnEqadGa9XsqzLI6dLc8lnHdKAS2M\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-01 14:41:13','2025-10-01 14:41:13'),(13,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"X2hZdpNLG6Yo9vIvY2tw6LI7A21d7o0lRNIOoA7T\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-05 17:45:01','2025-10-05 17:45:01'),(14,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"TLu99xKl6aTfp09mJQ2f73hTGp19EDPghweRM1nv\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-12 15:10:20','2025-10-12 15:10:20'),(15,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"HZmoRJyQPMP58R42OAcJv0vM1zBLTb3gL21Qr9bE\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-14 15:36:56','2025-10-14 15:36:56'),(16,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"5mOyplYcxOAapM2lVkp5fLZkxdvNAfXvA0Koa7iZ\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-15 09:57:46','2025-10-15 09:57:46'),(17,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"uAicYEegK9JJrZ2noWOd6Vu5SEUiXundVzPwDGir\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-15 10:56:27','2025-10-15 10:56:27'),(18,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"zlzraV7ociofyd4rKgLWFLLIVzf189VABfbmyVuO\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-15 11:13:18','2025-10-15 11:13:18'),(19,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"0XX3BprEWV007ZduCmdCwymqbMzoPIwi1g0xBLQs\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-15 14:21:26','2025-10-15 14:21:26'),(20,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"zesE9jni816yMtAymug9NdSqEcfZw0Cwbf6dwmMp\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-16 12:19:21','2025-10-16 12:19:21'),(21,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"H7bcKeo2iA2czVoz24WCQhBsnlvAmURFLViFE4kE\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-17 07:54:30','2025-10-17 07:54:30'),(25,32,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"6M1wMOL3PM8GC7Kp9NaXC57nVrxep5NEPrVHRH3g\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-21 14:01:08','2025-10-21 14:01:08'),(27,32,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"Qd3dkxVAn7Xp93vpQYv5il3wEARuEj6ta63Bo3t1\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-21 14:26:30','2025-10-21 14:26:30'),(28,32,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"UXceV1rqryGGplHkILFvN5eYoWPIlFE9vsJO0yM6\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-21 14:29:24','2025-10-21 14:29:24'),(29,43,'0855afbc617a1503bf105cdc4403db81605a5c1067a8be27ab241bc73055b78b','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"B1MQe9HhHxOYYBri2Jh6VuDaMV22vq5GZNlVqBxK\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-21 14:34:03','2025-10-21 14:34:03'),(30,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"ghBxFWlXYIQG9RwBApgAdSnK96oVanG5GW8g01iN\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-22 03:38:50','2025-10-22 03:38:50'),(31,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"UP2zIepjBhP781ywVAq4pMd7OL0iFvzhxSdJCmwy\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-24 08:53:53','2025-10-24 08:53:53'),(32,32,'14676e0089654bc7082a80027874e1b4031f3abf06667dc6c223b1dc6c2f1ca4','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"baboLRFhfExr4Z0lSVky5ognXhc52ufAYoYE85I9\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-10-24 09:03:52','2025-10-24 09:03:52'),(33,32,'4848bf4f4b8383a7610bea0212a2f46cd959e226ac907780f62a240a86d123bc','127.0.0.1','login','{\"new_device\": true}',30.00,'LOW','alert','{\"geo_data\": {\"isp\": \"Local\", \"city\": \"Local Machine\", \"is_tor\": false, \"is_vpn\": false, \"region\": \"Local\", \"is_proxy\": false, \"latitude\": null, \"timezone\": \"Asia/Manila\", \"longitude\": null, \"country_code\": \"LOCAL\"}, \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36\", \"session_data\": {\"session_id\": \"uXdpxTJac0U3KgQGY1UfGJzYwe8Nw8N3y6JE8lFH\", \"timezone_offset\": null, \"screen_resolution\": null}}','2025-11-13 12:19:53','2025-11-13 12:19:53');
/*!40000 ALTER TABLE `device_risk_assessments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_verification_logs`
--

DROP TABLE IF EXISTS `device_verification_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_verification_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `verification_token` varchar(255) DEFAULT NULL,
  `action` enum('verification_sent','verification_clicked','verification_approved','verification_denied','device_trusted') NOT NULL,
  `status` enum('pending','success','failed','expired') DEFAULT 'pending',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_device_fingerprint` (`device_fingerprint`),
  KEY `idx_verification_token` (`verification_token`),
  KEY `idx_action` (`action`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `device_verification_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_verification_logs`
--

LOCK TABLES `device_verification_logs` WRITE;
/*!40000 ALTER TABLE `device_verification_logs` DISABLE KEYS */;
INSERT INTO `device_verification_logs` VALUES (1,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','p0niABnM9cvd8JwltvZTqX83bAD1SzbnmfzlSigeqz4QPm6yypUNEV21u6QYfeaE','verification_sent','pending','{\"browser\": \"Chrome\", \"platform\": \"Windows\", \"ip_address\": \"127.0.0.1\"}','2025-09-04 16:29:45'),(2,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe',NULL,NULL,'p0niABnM9cvd8JwltvZTqX83bAD1SzbnmfzlSigeqz4QPm6yypUNEV21u6QYfeaE','verification_approved','success','{\"approved_at\": \"2025-09-04T16:30:01.151233Z\"}','2025-09-04 16:30:01'),(3,32,'9584c692c5fc096d50d0f1068fc8972466835f1c26a2d727c66def9b064e1361','127.0.0.1','Iphone','aN5BUEW6G3cuppk2J9sKoCB8NxvT5NCUejkzDF3Gygx58jZeciDfKIBnnKk2PAPR','verification_sent','pending','{\"browser\": \"Unknown\", \"platform\": \"Unknown\", \"ip_address\": \"127.0.0.1\"}','2025-09-04 16:31:00'),(4,32,'9584c692c5fc096d50d0f1068fc8972466835f1c26a2d727c66def9b064e1361',NULL,NULL,'aN5BUEW6G3cuppk2J9sKoCB8NxvT5NCUejkzDF3Gygx58jZeciDfKIBnnKk2PAPR','verification_approved','success','{\"approved_at\": \"2025-09-04T16:31:53.608659Z\"}','2025-09-04 16:31:53'),(5,32,'9a3cd7563bbd6f436100690acd824448784d908de57826ac5b0079801d0aeb96','127.0.0.1','Iphone X',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Unknown\\\",\\\"platform\\\":\\\"Unknown\\\"}\"','2025-09-04 16:57:46'),(6,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-09-04 18:39:09'),(7,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-09-10 12:11:46'),(8,32,'a975df26be938d036dcaf4a06f48b4f3f7af747db12490bef612f39c88321ee4','127.0.0.1','Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X) AppleWebKit/603.1.30 (KHTML, like Gecko) Version/17.5 Mobile/15A5370a Safari/602.1',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Safari\\\",\\\"platform\\\":\\\"iOS\\\"}\"','2025-09-11 01:08:23'),(9,32,'92bd2bc977df571370fe4e429dbc304e096ef9313257f3e07c1fa35c13186bb7','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-09-17 11:24:09'),(10,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-09-24 09:13:29'),(11,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-10-04 12:23:30'),(12,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-10-21 13:50:39'),(15,43,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-10-21 14:32:27'),(16,32,'afbca1ed37b91756475201148b53b588acc5244e9c369509430f57d36e82e8bd','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36',NULL,'device_trusted','success','\"{\\\"trusted_after_2fa\\\":true,\\\"browser\\\":\\\"Chrome\\\",\\\"platform\\\":\\\"Windows\\\"}\"','2025-11-08 13:45:31');
/*!40000 ALTER TABLE `device_verification_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_verification_tokens`
--

DROP TABLE IF EXISTS `device_verification_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `device_verification_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `expires_at` timestamp NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_device_fingerprint` (`device_fingerprint`),
  KEY `idx_expires_at` (`expires_at`),
  KEY `idx_used_at` (`used_at`),
  CONSTRAINT `device_verification_tokens_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_verification_tokens`
--

LOCK TABLES `device_verification_tokens` WRITE;
/*!40000 ALTER TABLE `device_verification_tokens` DISABLE KEYS */;
INSERT INTO `device_verification_tokens` VALUES (1,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','p0niABnM9cvd8JwltvZTqX83bAD1SzbnmfzlSigeqz4QPm6yypUNEV21u6QYfeaE','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 17:29:45','2025-09-04 16:30:01','2025-09-04 16:29:45'),(2,32,'9584c692c5fc096d50d0f1068fc8972466835f1c26a2d727c66def9b064e1361','aN5BUEW6G3cuppk2J9sKoCB8NxvT5NCUejkzDF3Gygx58jZeciDfKIBnnKk2PAPR','127.0.0.1','Iphone','2025-09-04 17:31:00','2025-09-04 16:31:53','2025-09-04 16:31:00');
/*!40000 ALTER TABLE `device_verification_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dimeducationlevel`
--

DROP TABLE IF EXISTS `dimeducationlevel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dimeducationlevel` (
  `level_id` int NOT NULL AUTO_INCREMENT,
  `education_level` varchar(100) NOT NULL,
  PRIMARY KEY (`level_id`),
  UNIQUE KEY `education_level` (`education_level`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dimeducationlevel`
--

LOCK TABLES `dimeducationlevel` WRITE;
/*!40000 ALTER TABLE `dimeducationlevel` DISABLE KEYS */;
INSERT INTO `dimeducationlevel` VALUES (1,'Advance');
/*!40000 ALTER TABLE `dimeducationlevel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dimprogramtype`
--

DROP TABLE IF EXISTS `dimprogramtype`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dimprogramtype` (
  `type_id` int NOT NULL AUTO_INCREMENT,
  `program_type` varchar(200) NOT NULL,
  PRIMARY KEY (`type_id`),
  UNIQUE KEY `program_type` (`program_type`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dimprogramtype`
--

LOCK TABLES `dimprogramtype` WRITE;
/*!40000 ALTER TABLE `dimprogramtype` DISABLE KEYS */;
INSERT INTO `dimprogramtype` VALUES (3,'Bachelor'),(5,'Certificate'),(4,'Diploma'),(1,'Doctoral'),(2,'Masters');
/*!40000 ALTER TABLE `dimprogramtype` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dimsemester`
--

DROP TABLE IF EXISTS `dimsemester`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dimsemester` (
  `semester_id` int NOT NULL AUTO_INCREMENT,
  `semester_type` varchar(100) NOT NULL,
  PRIMARY KEY (`semester_id`),
  UNIQUE KEY `semester_type` (`semester_type`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dimsemester`
--

LOCK TABLES `dimsemester` WRITE;
/*!40000 ALTER TABLE `dimsemester` DISABLE KEYS */;
INSERT INTO `dimsemester` VALUES (3,'1st'),(4,'2nd'),(5,'3rd'),(6,'Summer');
/*!40000 ALTER TABLE `dimsemester` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_notifications`
--

DROP TABLE IF EXISTS `email_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `campus_location` varchar(255) NOT NULL,
  `email_subject` varchar(255) NOT NULL,
  `email_body` text NOT NULL,
  `sent_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('SUCCESS','FAILED') DEFAULT 'SUCCESS',
  PRIMARY KEY (`notification_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `email_notifications_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_notifications`
--

LOCK TABLES `email_notifications` WRITE;
/*!40000 ALTER TABLE `email_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `email_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollment`
--

DROP TABLE IF EXISTS `enrollment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollment` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `ImportedFileId` int NOT NULL,
  `ProgramId` int NOT NULL,
  `EnrollmentCount` int DEFAULT NULL,
  `EnrollmentPercentage` decimal(5,2) DEFAULT NULL,
  `CreatedBy` int DEFAULT NULL,
  `CreatedOn` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `enrollment_ibfk_1` (`ImportedFileId`),
  KEY `enrollment_ibfk_2` (`ProgramId`),
  KEY `enrollment_ibfk_3` (`CreatedBy`),
  CONSTRAINT `enrollment_ibfk_1` FOREIGN KEY (`ImportedFileId`) REFERENCES `imported_file` (`Id`),
  CONSTRAINT `enrollment_ibfk_2` FOREIGN KEY (`ProgramId`) REFERENCES `programs` (`Id`),
  CONSTRAINT `enrollment_ibfk_3` FOREIGN KEY (`CreatedBy`) REFERENCES `admin` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=583 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollment`
--

LOCK TABLES `enrollment` WRITE;
/*!40000 ALTER TABLE `enrollment` DISABLE KEYS */;
INSERT INTO `enrollment` VALUES (401,80,58,194,28.49,32,'2025-09-12 19:43:50'),(402,80,56,185,27.17,32,'2025-09-12 19:43:50'),(403,80,59,195,28.63,32,'2025-09-12 19:43:50'),(404,80,60,107,15.71,32,'2025-09-12 19:43:50'),(405,81,63,169,9.79,32,'2025-09-12 19:54:08'),(406,81,58,173,10.02,32,'2025-09-12 19:54:08'),(407,81,64,356,20.61,32,'2025-09-12 19:54:08'),(408,81,65,173,10.02,32,'2025-09-12 19:54:08'),(409,81,66,176,10.19,32,'2025-09-12 19:54:08'),(410,81,61,187,10.83,32,'2025-09-12 19:54:08'),(411,81,59,152,8.80,32,'2025-09-12 19:54:08'),(412,81,67,175,10.13,32,'2025-09-12 19:54:08'),(413,81,68,83,4.81,32,'2025-09-12 19:54:08'),(414,81,69,83,4.81,32,'2025-09-12 19:54:08'),(415,82,62,34,7.04,32,'2025-09-12 19:58:29'),(416,82,61,179,37.06,32,'2025-09-12 19:58:29'),(417,82,59,151,31.26,32,'2025-09-12 19:58:29'),(418,82,60,119,24.64,32,'2025-09-12 19:58:29'),(419,83,63,359,54.07,32,'2025-09-12 20:28:56'),(420,83,70,305,45.93,32,'2025-09-12 20:28:56'),(421,84,71,166,34.95,32,'2025-09-12 20:32:56'),(422,84,72,189,39.79,32,'2025-09-12 20:32:56'),(423,84,61,120,25.26,32,'2025-09-12 20:32:56'),(424,85,63,153,19.82,32,'2025-09-12 21:06:09'),(425,85,73,402,52.07,32,'2025-09-12 21:06:09'),(426,85,70,217,28.11,32,'2025-09-12 21:06:09'),(427,86,63,68,2.41,32,'2025-09-12 21:06:21'),(428,86,73,213,7.56,32,'2025-09-12 21:06:21'),(429,86,62,54,1.92,32,'2025-09-12 21:06:21'),(430,86,58,152,5.39,32,'2025-09-12 21:06:21'),(431,86,74,335,11.89,32,'2025-09-12 21:06:21'),(432,86,75,152,5.39,32,'2025-09-12 21:06:21'),(433,86,76,16,0.57,32,'2025-09-12 21:06:21'),(434,86,70,203,7.20,32,'2025-09-12 21:06:21'),(435,86,77,222,7.88,32,'2025-09-12 21:06:21'),(436,86,78,203,7.20,32,'2025-09-12 21:06:21'),(437,86,79,229,8.13,32,'2025-09-12 21:06:21'),(438,86,61,209,7.42,32,'2025-09-12 21:06:21'),(439,86,80,8,0.28,32,'2025-09-12 21:06:21'),(440,86,81,201,7.13,32,'2025-09-12 21:06:21'),(441,86,82,5,0.18,32,'2025-09-12 21:06:21'),(442,86,60,161,5.71,32,'2025-09-12 21:06:21'),(443,86,83,73,2.59,32,'2025-09-12 21:06:21'),(444,86,68,32,1.14,32,'2025-09-12 21:06:21'),(445,86,84,81,2.87,32,'2025-09-12 21:06:21'),(446,86,69,85,3.02,32,'2025-09-12 21:06:21'),(447,86,85,68,2.41,32,'2025-09-12 21:06:21'),(448,86,86,48,1.70,32,'2025-09-12 21:06:21'),(449,87,87,3,0.19,32,'2025-09-12 21:06:34'),(450,87,58,203,12.57,32,'2025-09-12 21:06:34'),(451,87,64,403,24.95,32,'2025-09-12 21:06:34'),(452,87,78,168,10.40,32,'2025-09-12 21:06:34'),(453,87,57,157,9.72,32,'2025-09-12 21:06:34'),(454,87,56,193,11.95,32,'2025-09-12 21:06:34'),(455,87,59,178,11.02,32,'2025-09-12 21:06:34'),(456,87,84,118,7.31,32,'2025-09-12 21:06:34'),(457,87,88,98,6.07,32,'2025-09-12 21:06:34'),(458,87,86,94,5.82,32,'2025-09-12 21:06:34'),(459,88,87,36,2.04,32,'2025-09-12 21:07:08'),(460,88,63,191,10.81,32,'2025-09-12 21:07:08'),(461,88,58,172,9.73,32,'2025-09-12 21:07:08'),(462,88,89,6,0.34,32,'2025-09-12 21:07:08'),(463,88,64,400,22.64,32,'2025-09-12 21:07:08'),(464,88,72,161,9.11,32,'2025-09-12 21:07:08'),(465,88,66,308,17.43,32,'2025-09-12 21:07:08'),(466,88,61,194,10.98,32,'2025-09-12 21:07:08'),(467,88,90,148,8.38,32,'2025-09-12 21:07:08'),(468,88,91,22,1.25,32,'2025-09-12 21:07:08'),(469,88,69,76,4.30,32,'2025-09-12 21:07:08'),(470,88,85,53,3.00,32,'2025-09-12 21:07:08'),(471,89,63,218,20.13,32,'2025-09-13 00:13:29'),(472,89,62,52,4.80,32,'2025-09-13 00:13:29'),(473,89,74,206,19.02,32,'2025-09-13 00:13:29'),(474,89,72,200,18.47,32,'2025-09-13 00:13:29'),(475,89,92,207,19.11,32,'2025-09-13 00:13:29'),(476,89,69,103,9.51,32,'2025-09-13 00:13:29'),(477,89,86,97,8.96,32,'2025-09-13 00:13:29'),(478,90,65,162,14.88,32,'2025-09-13 00:13:42'),(479,90,79,335,30.76,32,'2025-09-13 00:13:42'),(480,90,61,278,25.53,32,'2025-09-13 00:13:42'),(481,90,81,286,26.26,32,'2025-09-13 00:13:42'),(482,90,85,28,2.57,32,'2025-09-13 00:13:42'),(483,91,62,46,7.58,32,'2025-09-13 00:13:55'),(484,91,72,561,92.42,32,'2025-09-13 00:13:55'),(485,92,93,2,0.12,32,'2025-09-13 00:14:08'),(486,92,94,116,6.75,32,'2025-09-13 00:14:08'),(487,92,95,111,6.46,32,'2025-09-13 00:14:08'),(488,92,62,33,1.92,32,'2025-09-13 00:14:08'),(489,92,89,3,0.17,32,'2025-09-13 00:14:08'),(490,92,64,325,18.92,32,'2025-09-13 00:14:08'),(491,92,70,346,20.14,32,'2025-09-13 00:14:08'),(492,92,72,286,16.65,32,'2025-09-13 00:14:08'),(493,92,61,334,19.44,32,'2025-09-13 00:14:08'),(494,92,96,33,1.92,32,'2025-09-13 00:14:08'),(495,92,97,29,1.69,32,'2025-09-13 00:14:08'),(496,92,86,100,5.82,32,'2025-09-13 00:14:08'),(497,93,63,148,13.69,32,'2025-09-13 00:14:25'),(498,93,64,203,18.78,32,'2025-09-13 00:14:25'),(499,93,70,190,17.58,32,'2025-09-13 00:14:25'),(500,93,61,182,16.84,32,'2025-09-13 00:14:25'),(501,93,81,185,17.11,32,'2025-09-13 00:14:25'),(502,93,59,173,16.00,32,'2025-09-13 00:14:25'),(503,94,98,195,31.91,32,'2025-09-13 00:14:43'),(504,94,99,66,10.80,32,'2025-09-13 00:14:43'),(505,94,100,81,13.26,32,'2025-09-13 00:14:43'),(506,94,72,126,20.62,32,'2025-09-13 00:14:43'),(507,94,60,81,13.26,32,'2025-09-13 00:14:43'),(508,94,101,62,10.15,32,'2025-09-13 00:14:43'),(509,95,58,153,8.80,32,'2025-09-13 00:14:58'),(510,95,102,429,24.68,32,'2025-09-13 00:14:58'),(511,95,72,293,16.86,32,'2025-09-13 00:14:58'),(512,95,79,353,20.31,32,'2025-09-13 00:14:58'),(513,95,61,222,12.77,32,'2025-09-13 00:14:58'),(514,95,103,137,7.88,32,'2025-09-13 00:14:58'),(515,95,59,151,8.69,32,'2025-09-13 00:14:58'),(516,96,58,117,8.39,32,'2025-09-13 00:15:12'),(517,96,64,210,15.05,32,'2025-09-13 00:15:12'),(518,96,70,437,31.33,32,'2025-09-13 00:15:12'),(519,96,72,194,13.91,32,'2025-09-13 00:15:12'),(520,96,61,161,11.54,32,'2025-09-13 00:15:12'),(521,96,59,181,12.97,32,'2025-09-13 00:15:12'),(522,96,60,95,6.81,32,'2025-09-13 00:15:12'),(523,97,58,152,5.52,32,'2025-09-13 00:15:42'),(524,97,65,232,8.43,32,'2025-09-13 00:15:42'),(525,97,72,803,29.17,32,'2025-09-13 00:15:42'),(526,97,79,442,16.06,32,'2025-09-13 00:15:42'),(527,97,61,374,13.59,32,'2025-09-13 00:15:42'),(528,97,59,327,11.88,32,'2025-09-13 00:15:42'),(529,97,60,286,10.39,32,'2025-09-13 00:15:42'),(530,97,85,137,4.98,32,'2025-09-13 00:15:42'),(531,98,58,194,28.49,32,'2025-09-15 16:32:35'),(532,98,56,185,27.17,32,'2025-09-15 16:32:35'),(533,98,59,195,28.63,32,'2025-09-15 16:32:35'),(534,98,60,107,15.71,32,'2025-09-15 16:32:35'),(539,144,58,194,11.06,32,'2025-10-15 22:24:29'),(540,144,64,194,11.06,32,'2025-10-15 22:24:29'),(541,144,70,202,11.52,32,'2025-10-15 22:24:29'),(542,144,57,133,7.58,32,'2025-10-15 22:24:29'),(543,144,61,182,10.38,32,'2025-10-15 22:24:29'),(544,144,56,174,9.92,32,'2025-10-15 22:24:29'),(545,144,105,167,9.52,32,'2025-10-15 22:24:29'),(546,144,59,180,10.26,32,'2025-10-15 22:24:29'),(547,144,60,163,9.29,32,'2025-10-15 22:24:29'),(548,144,69,88,5.02,32,'2025-10-15 22:24:29'),(549,144,85,77,4.39,32,'2025-10-15 22:24:29'),(579,148,58,194,28.49,43,'2025-10-21 22:55:58'),(580,148,56,185,27.17,43,'2025-10-21 22:55:58'),(581,148,59,195,28.63,43,'2025-10-21 22:55:58'),(582,148,60,107,15.71,43,'2025-10-21 22:55:58');
/*!40000 ALTER TABLE `enrollment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollment_analysis`
--

DROP TABLE IF EXISTS `enrollment_analysis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollment_analysis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `program_id` int DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `school_year_id` int DEFAULT NULL,
  `semester_id` int DEFAULT NULL,
  `analysis_type` enum('trend','forecast','anomaly','benchmark','correlation') NOT NULL,
  `metric_name` varchar(100) NOT NULL,
  `current_value` decimal(12,2) DEFAULT NULL,
  `predicted_value` decimal(12,2) DEFAULT NULL,
  `confidence_score` decimal(5,2) DEFAULT NULL,
  `trend_direction` enum('increasing','decreasing','stable') DEFAULT 'stable',
  `growth_rate` decimal(8,4) DEFAULT NULL,
  `analysis_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_program_year` (`program_id`,`school_year_id`),
  KEY `idx_analysis_type` (`analysis_type`),
  KEY `idx_analysis_date` (`analysis_date`),
  KEY `campus_id` (`campus_id`),
  KEY `school_year_id` (`school_year_id`),
  CONSTRAINT `enrollment_analysis_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `enrollment_analysis_ibfk_2` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE CASCADE,
  CONSTRAINT `enrollment_analysis_ibfk_3` FOREIGN KEY (`school_year_id`) REFERENCES `school_years` (`school_year_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollment_analysis`
--

LOCK TABLES `enrollment_analysis` WRITE;
/*!40000 ALTER TABLE `enrollment_analysis` DISABLE KEYS */;
/*!40000 ALTER TABLE `enrollment_analysis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollment_benchmarks`
--

DROP TABLE IF EXISTS `enrollment_benchmarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollment_benchmarks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `program_id` int DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `school_year_id` int DEFAULT NULL,
  `semester_id` int DEFAULT NULL,
  `benchmark_type` enum('program_avg','campus_avg','university_avg','historical_avg','peer_institutions') NOT NULL,
  `benchmark_name` varchar(100) NOT NULL,
  `benchmark_value` decimal(12,2) NOT NULL,
  `actual_value` decimal(12,2) NOT NULL,
  `variance_absolute` decimal(12,2) DEFAULT NULL,
  `variance_percentage` decimal(8,4) DEFAULT NULL,
  `performance_level` enum('above_benchmark','at_benchmark','below_benchmark') DEFAULT NULL,
  `calculation_date` date NOT NULL,
  `data_points_count` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_program_benchmark` (`program_id`,`benchmark_type`),
  KEY `idx_campus_benchmark` (`campus_id`,`benchmark_type`),
  KEY `idx_calculation_date` (`calculation_date`),
  KEY `idx_performance_level` (`performance_level`),
  KEY `school_year_id` (`school_year_id`),
  CONSTRAINT `enrollment_benchmarks_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `enrollment_benchmarks_ibfk_2` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE CASCADE,
  CONSTRAINT `enrollment_benchmarks_ibfk_3` FOREIGN KEY (`school_year_id`) REFERENCES `school_years` (`school_year_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollment_benchmarks`
--

LOCK TABLES `enrollment_benchmarks` WRITE;
/*!40000 ALTER TABLE `enrollment_benchmarks` DISABLE KEYS */;
/*!40000 ALTER TABLE `enrollment_benchmarks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollment_forecasts`
--

DROP TABLE IF EXISTS `enrollment_forecasts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollment_forecasts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `program_id` int DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `forecast_period` varchar(20) NOT NULL,
  `forecast_type` enum('linear_regression','moving_average','seasonal','exponential_smoothing','ml_model') NOT NULL,
  `predicted_enrollment` int NOT NULL,
  `confidence_interval_low` int DEFAULT NULL,
  `confidence_interval_high` int DEFAULT NULL,
  `prediction_confidence` decimal(5,2) DEFAULT NULL,
  `model_accuracy` decimal(5,2) DEFAULT NULL,
  `trend_strength` decimal(8,4) DEFAULT NULL,
  `seasonal_factor` decimal(8,4) DEFAULT NULL,
  `base_data_points` int DEFAULT NULL,
  `model_parameters` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `forecast_date` date NOT NULL,
  `model_version` varchar(50) DEFAULT '1.0',
  PRIMARY KEY (`id`),
  KEY `idx_program_period` (`program_id`,`forecast_period`),
  KEY `idx_forecast_type` (`forecast_type`),
  KEY `idx_forecast_date` (`forecast_date`),
  KEY `idx_confidence` (`prediction_confidence`),
  KEY `campus_id` (`campus_id`),
  CONSTRAINT `enrollment_forecasts_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `enrollment_forecasts_ibfk_2` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollment_forecasts`
--

LOCK TABLES `enrollment_forecasts` WRITE;
/*!40000 ALTER TABLE `enrollment_forecasts` DISABLE KEYS */;
/*!40000 ALTER TABLE `enrollment_forecasts` ENABLE KEYS */;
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
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `feedback` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned DEFAULT NULL COMMENT '1-5 rating scale',
  `category` enum('bug_report','feature_request','general_feedback','complaint','suggestion') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general_feedback',
  `status` enum('pending','reviewed','resolved','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `admin_id` bigint unsigned DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_category` (`category`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_email` (`email`),
  KEY `idx_status_created` (`status`,`created_at`),
  KEY `idx_category_status` (`category`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

LOCK TABLES `feedback` WRITE;
/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
INSERT INTO `feedback` VALUES (1,'codejira','codejiraofficial@gmail.com','Bug','The feedback is still bugged',2,'bug_report','pending','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',NULL,NULL,NULL,'2025-10-15 10:56:01','2025-10-15 10:56:01'),(2,'codejira','codejiraofficial@gmail.com','Bug','Are the bugs fixed yet?',1,'bug_report','reviewed','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','Asap',32,NULL,'2025-10-15 11:12:51','2025-10-15 11:27:07'),(3,'Anonymous','codejiraofficial@gmail.com','Great Service','A great system, a bit more improvements but overall amazing job!',5,'general_feedback','pending','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',NULL,NULL,NULL,'2025-10-15 12:27:19','2025-10-15 12:27:19'),(4,'Anonymous','codejiraofficial@gmail.com','Great Service','Great great great service',5,'general_feedback','pending','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',NULL,NULL,NULL,'2025-10-15 12:42:10','2025-10-15 12:42:10'),(5,'Anonymous','codejiraofficial@gmail.com','Chatbot','Please add a chatbot',5,'feature_request','pending','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',NULL,NULL,NULL,'2025-10-15 12:48:14','2025-10-15 12:48:14');
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gender`
--

DROP TABLE IF EXISTS `gender`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gender` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `ImportedFileId` int NOT NULL,
  `ProgramId` int NOT NULL,
  `MaleCount` int DEFAULT '0',
  `MalePercentage` decimal(5,2) DEFAULT '0.00',
  `FemaleCount` int DEFAULT '0',
  `FemalePercentage` decimal(5,2) DEFAULT '0.00',
  `GrandTotal` int DEFAULT '0',
  `GrandPercentage` decimal(5,2) DEFAULT '0.00',
  `CreatedBy` int DEFAULT '1',
  `CreatedOn` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `idx_imported_file` (`ImportedFileId`),
  KEY `idx_program` (`ProgramId`),
  CONSTRAINT `gender_ibfk_1` FOREIGN KEY (`ImportedFileId`) REFERENCES `imported_file` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `gender_ibfk_2` FOREIGN KEY (`ProgramId`) REFERENCES `programs` (`Id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gender`
--

LOCK TABLES `gender` WRITE;
/*!40000 ALTER TABLE `gender` DISABLE KEYS */;
INSERT INTO `gender` VALUES (5,118,58,102,44.54,127,55.46,0,0.00,32,'2025-10-01 14:49:04'),(6,118,56,121,85.21,21,14.79,0,0.00,32,'2025-10-01 14:49:04'),(7,118,59,23,35.94,41,64.06,0,0.00,32,'2025-10-01 14:49:04'),(8,118,60,130,83.33,26,16.67,0,0.00,32,'2025-10-01 14:49:04'),(9,120,58,194,28.49,0,0.00,0,0.00,32,'2025-10-01 15:35:47'),(10,120,56,185,27.17,0,0.00,0,0.00,32,'2025-10-01 15:35:47'),(11,120,59,195,28.63,0,0.00,0,0.00,32,'2025-10-01 15:35:47'),(12,120,60,107,15.71,0,0.00,0,0.00,32,'2025-10-01 15:35:47'),(13,123,58,102,44.54,127,55.46,0,0.00,32,'2025-10-01 15:50:51'),(14,123,56,121,85.21,21,14.79,0,0.00,32,'2025-10-01 15:50:51'),(15,123,59,23,35.94,41,64.06,0,0.00,32,'2025-10-01 15:50:51'),(16,123,60,130,83.33,26,16.67,0,0.00,32,'2025-10-01 15:50:51'),(17,131,58,102,44.54,127,55.46,229,100.00,32,'2025-10-04 12:51:25'),(18,131,56,121,85.21,21,14.79,142,100.00,32,'2025-10-04 12:51:25'),(19,131,59,23,35.94,41,64.06,64,100.00,32,'2025-10-04 12:51:25'),(20,131,60,130,83.33,26,16.67,156,100.00,32,'2025-10-04 12:51:25'),(21,132,58,102,44.54,127,55.46,229,100.00,32,'2025-10-05 17:46:07'),(22,132,56,121,85.21,21,14.79,142,100.00,32,'2025-10-05 17:46:07'),(23,132,59,23,35.94,41,64.06,64,100.00,32,'2025-10-05 17:46:07'),(24,132,60,130,83.33,26,16.67,156,100.00,32,'2025-10-05 17:46:07');
/*!40000 ALTER TABLE `gender` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `graduate`
--

DROP TABLE IF EXISTS `graduate`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `graduate` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `ImportedFileId` int NOT NULL,
  `ProgramId` int NOT NULL,
  `GraduateCount` int DEFAULT '0',
  `GraduatePercentage` decimal(5,2) DEFAULT '0.00',
  `CreatedBy` int DEFAULT '1',
  `CreatedOn` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `idx_imported_file` (`ImportedFileId`),
  KEY `idx_program` (`ProgramId`),
  CONSTRAINT `graduate_ibfk_1` FOREIGN KEY (`ImportedFileId`) REFERENCES `imported_file` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `graduate_ibfk_2` FOREIGN KEY (`ProgramId`) REFERENCES `programs` (`Id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=204 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `graduate`
--

LOCK TABLES `graduate` WRITE;
/*!40000 ALTER TABLE `graduate` DISABLE KEYS */;
INSERT INTO `graduate` VALUES (138,128,58,194,28.49,32,'2025-10-01 15:56:52'),(139,128,56,185,27.17,32,'2025-10-01 15:56:52'),(140,128,59,195,28.63,32,'2025-10-01 15:56:52'),(141,128,60,107,15.71,32,'2025-10-01 15:56:52'),(142,133,58,19,0.00,32,'2025-10-12 15:12:21'),(143,133,64,51,0.00,32,'2025-10-12 15:12:21'),(144,133,70,49,0.00,32,'2025-10-12 15:12:21'),(145,133,57,0,0.00,32,'2025-10-12 15:12:21'),(146,133,61,37,0.00,32,'2025-10-12 15:12:21'),(147,133,56,19,0.00,32,'2025-10-12 15:12:21'),(148,133,81,41,0.00,32,'2025-10-12 15:12:21'),(149,133,59,42,0.00,32,'2025-10-12 15:12:21'),(150,133,60,42,0.00,32,'2025-10-12 15:12:21'),(151,133,69,27,0.00,32,'2025-10-12 15:12:21'),(152,133,85,28,0.00,32,'2025-10-12 15:12:21'),(153,134,58,48,0.00,32,'2025-10-12 15:13:53'),(154,134,64,45,0.00,32,'2025-10-12 15:13:53'),(155,134,70,44,0.00,32,'2025-10-12 15:13:53'),(156,134,57,26,0.00,32,'2025-10-12 15:13:53'),(157,134,61,39,0.00,32,'2025-10-12 15:13:53'),(158,134,56,0,0.00,32,'2025-10-12 15:13:53'),(159,134,81,42,0.00,32,'2025-10-12 15:13:53'),(160,134,59,42,0.00,32,'2025-10-12 15:13:53'),(161,134,60,28,0.00,32,'2025-10-12 15:13:53'),(162,134,69,16,0.00,32,'2025-10-12 15:13:53'),(163,134,85,12,0.00,32,'2025-10-12 15:13:53'),(164,135,58,27,0.00,32,'2025-10-12 16:19:47'),(165,135,64,42,0.00,32,'2025-10-12 16:19:47'),(166,135,70,58,0.00,32,'2025-10-12 16:19:47'),(167,135,57,21,0.00,32,'2025-10-12 16:19:47'),(168,135,61,47,0.00,32,'2025-10-12 16:19:47'),(169,135,56,25,0.00,32,'2025-10-12 16:19:47'),(170,135,81,41,0.00,32,'2025-10-12 16:19:47'),(171,135,59,36,0.00,32,'2025-10-12 16:19:47'),(172,135,60,40,0.00,32,'2025-10-12 16:19:47'),(173,135,88,21,0.00,32,'2025-10-12 16:19:47'),(174,135,69,1,0.00,32,'2025-10-12 16:19:47'),(175,135,85,11,0.00,32,'2025-10-12 16:19:47'),(176,136,63,164,21.11,32,'2025-10-12 16:20:02'),(177,136,72,191,24.58,32,'2025-10-12 16:20:02'),(178,136,61,190,24.45,32,'2025-10-12 16:20:02'),(179,136,88,110,14.16,32,'2025-10-12 16:20:02'),(180,136,85,122,15.70,32,'2025-10-12 16:20:02'),(181,137,58,1,0.00,32,'2025-10-12 16:20:19'),(182,137,64,0,0.00,32,'2025-10-12 16:20:19'),(183,137,70,45,0.00,32,'2025-10-12 16:20:19'),(184,137,57,2,0.00,32,'2025-10-12 16:20:19'),(185,137,61,0,0.00,32,'2025-10-12 16:20:19'),(186,137,56,0,0.00,32,'2025-10-12 16:20:19'),(187,137,81,0,0.00,32,'2025-10-12 16:20:19'),(188,137,59,0,0.00,32,'2025-10-12 16:20:19'),(189,137,60,0,0.00,32,'2025-10-12 16:20:19'),(190,137,69,36,0.00,32,'2025-10-12 16:20:19'),(191,137,85,28,0.00,32,'2025-10-12 16:20:19'),(192,137,64,0,0.00,32,'2025-10-12 16:20:19'),(193,138,58,40,0.00,32,'2025-10-12 16:20:34'),(194,138,64,42,0.00,32,'2025-10-12 16:20:34'),(195,138,70,45,0.00,32,'2025-10-12 16:20:34'),(196,138,57,34,0.00,32,'2025-10-12 16:20:34'),(197,138,61,69,0.00,32,'2025-10-12 16:20:34'),(198,138,56,31,0.00,32,'2025-10-12 16:20:34'),(199,138,81,51,0.00,32,'2025-10-12 16:20:34'),(200,138,59,37,0.00,32,'2025-10-12 16:20:34'),(201,138,60,44,0.00,32,'2025-10-12 16:20:34'),(202,138,69,11,0.00,32,'2025-10-12 16:20:34'),(203,138,85,0,0.00,32,'2025-10-12 16:20:34');
/*!40000 ALTER TABLE `graduate` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `high_risk_devices`
--

DROP TABLE IF EXISTS `high_risk_devices`;
/*!50001 DROP VIEW IF EXISTS `high_risk_devices`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `high_risk_devices` AS SELECT 
 1 AS `id`,
 1 AS `admin_id`,
 1 AS `device_fingerprint`,
 1 AS `device_name`,
 1 AS `browser`,
 1 AS `platform`,
 1 AS `ip_address`,
 1 AS `user_agent`,
 1 AS `is_trusted`,
 1 AS `verification_token`,
 1 AS `verified_at`,
 1 AS `last_used_at`,
 1 AS `created_at`,
 1 AS `updated_at`,
 1 AS `expires_at`,
 1 AS `trust_score`,
 1 AS `risk_level`,
 1 AS `last_risk_assessment`,
 1 AS `device_reputation`,
 1 AS `security_violations`,
 1 AS `login_frequency_score`,
 1 AS `geographic_consistency_score`,
 1 AS `behavioral_score`,
 1 AS `first_name`,
 1 AS `last_name`,
 1 AS `email`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `imported_file`
--

DROP TABLE IF EXISTS `imported_file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `imported_file` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `UploadFileId` int DEFAULT NULL,
  `TemplateId` int DEFAULT NULL,
  `SchoolYearId` int DEFAULT NULL,
  `CampusId` int DEFAULT NULL,
  `SemesterId` int DEFAULT NULL,
  `isShow` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`Id`),
  KEY `TemplateId` (`TemplateId`),
  KEY `SchoolYearId` (`SchoolYearId`),
  KEY `CampusId` (`CampusId`),
  KEY `SemesterId` (`SemesterId`),
  KEY `UploadFileId` (`UploadFileId`),
  CONSTRAINT `imported_file_ibfk_1` FOREIGN KEY (`TemplateId`) REFERENCES `template` (`Id`),
  CONSTRAINT `imported_file_ibfk_2` FOREIGN KEY (`SchoolYearId`) REFERENCES `school_years` (`school_year_id`),
  CONSTRAINT `imported_file_ibfk_3` FOREIGN KEY (`CampusId`) REFERENCES `campuses` (`campus_id`),
  CONSTRAINT `imported_file_ibfk_4` FOREIGN KEY (`SemesterId`) REFERENCES `dimsemester` (`semester_id`),
  CONSTRAINT `imported_file_ibfk_5` FOREIGN KEY (`UploadFileId`) REFERENCES `upload_file_new` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=149 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `imported_file`
--

LOCK TABLES `imported_file` WRITE;
/*!40000 ALTER TABLE `imported_file` DISABLE KEYS */;
INSERT INTO `imported_file` VALUES (80,88,1,23,25,3,1),(81,89,1,23,26,3,1),(82,90,1,23,24,3,1),(83,91,1,23,27,3,1),(84,92,1,23,28,3,1),(85,93,1,23,29,3,1),(86,94,1,23,30,3,1),(87,95,1,23,31,3,1),(88,96,1,23,32,3,1),(89,97,1,23,33,3,1),(90,98,1,23,34,3,1),(91,99,1,23,35,3,1),(92,100,1,23,23,3,1),(93,101,1,23,36,3,1),(94,102,1,23,37,3,1),(95,103,1,23,38,3,1),(96,104,1,23,39,3,1),(97,105,1,23,41,3,1),(98,106,1,27,25,4,1),(120,128,3,19,25,3,1),(128,136,2,25,25,3,1),(131,139,3,19,25,5,1),(132,140,3,20,41,4,1),(133,141,2,27,22,4,1),(134,142,2,29,22,3,1),(135,143,2,30,22,3,1),(136,144,2,23,43,3,1),(137,145,2,23,22,3,1),(138,146,2,28,22,3,1),(144,152,1,23,22,5,1),(148,156,1,23,25,6,1);
/*!40000 ALTER TABLE `imported_file` ENABLE KEYS */;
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
  `attempts` tinyint unsigned NOT NULL,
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
-- Temporary view structure for view `latest_performance_indicators`
--

DROP TABLE IF EXISTS `latest_performance_indicators`;
/*!50001 DROP VIEW IF EXISTS `latest_performance_indicators`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `latest_performance_indicators` AS SELECT 
 1 AS `id`,
 1 AS `program_id`,
 1 AS `campus_id`,
 1 AS `school_year_id`,
 1 AS `semester_id`,
 1 AS `indicator_type`,
 1 AS `severity`,
 1 AS `metric_category`,
 1 AS `title`,
 1 AS `description`,
 1 AS `recommendation`,
 1 AS `threshold_value`,
 1 AS `actual_value`,
 1 AS `deviation_percentage`,
 1 AS `created_at`,
 1 AS `resolved_at`,
 1 AS `status`,
 1 AS `program_name`,
 1 AS `campus_name`,
 1 AS `school_year`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offices`
--

DROP TABLE IF EXISTS `offices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offices` (
  `office_id` int NOT NULL AUTO_INCREMENT,
  `office_name` varchar(100) NOT NULL,
  PRIMARY KEY (`office_id`),
  UNIQUE KEY `office_name` (`office_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offices`
--

LOCK TABLES `offices` WRITE;
/*!40000 ALTER TABLE `offices` DISABLE KEYS */;
/*!40000 ALTER TABLE `offices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `performance_indicators`
--

DROP TABLE IF EXISTS `performance_indicators`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `performance_indicators` (
  `id` int NOT NULL AUTO_INCREMENT,
  `program_id` int DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `school_year_id` int DEFAULT NULL,
  `semester_id` int DEFAULT NULL,
  `indicator_type` enum('red_flag','blue_flag','yellow_flag') NOT NULL,
  `severity` enum('low','medium','high','critical') DEFAULT 'medium',
  `metric_category` enum('enrollment','performance','stability','growth','risk') NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text,
  `recommendation` text,
  `threshold_value` decimal(12,2) DEFAULT NULL,
  `actual_value` decimal(12,2) DEFAULT NULL,
  `deviation_percentage` decimal(8,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','monitoring','resolved','archived') DEFAULT 'active',
  PRIMARY KEY (`id`),
  KEY `idx_program_campus` (`program_id`,`campus_id`),
  KEY `idx_indicator_type` (`indicator_type`),
  KEY `idx_status` (`status`),
  KEY `idx_severity` (`severity`),
  KEY `idx_created_date` (`created_at`),
  KEY `campus_id` (`campus_id`),
  KEY `school_year_id` (`school_year_id`),
  CONSTRAINT `performance_indicators_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `performance_indicators_ibfk_2` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE CASCADE,
  CONSTRAINT `performance_indicators_ibfk_3` FOREIGN KEY (`school_year_id`) REFERENCES `school_years` (`school_year_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `performance_indicators`
--

LOCK TABLES `performance_indicators` WRITE;
/*!40000 ALTER TABLE `performance_indicators` DISABLE KEYS */;
/*!40000 ALTER TABLE `performance_indicators` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `label` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'File_View','File View','2025-08-12 05:13:35','2025-08-12 05:13:35'),(2,'File_Edit','File Edit','2025-08-12 05:13:35','2025-08-12 05:13:35'),(3,'File_Delete','File Delete','2025-08-12 05:13:35','2025-08-12 05:13:35'),(4,'File_Approval','File Approval','2025-08-12 05:13:35','2025-08-12 05:13:35'),(5,'File_Upload','File Upload','2025-08-12 05:13:35','2025-08-12 05:13:35'),(6,'File_Validate','File Validate','2025-08-12 05:13:35','2025-08-12 05:13:35'),(7,'RolesAccess','Roles Access','2025-08-12 05:13:35','2025-08-12 05:13:35'),(8,'UserAccess','User Access','2025-08-12 05:13:35','2025-08-12 05:13:35'),(9,'AddCampus','Add Campus','2025-08-12 05:13:35','2025-08-12 05:13:35'),(10,'Campus_Manage','Campus Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(11,'SchoolYear_Manage','School Year Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(12,'Semester_Manage','Semester Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(13,'Program_Manage','Program Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(14,'Template_Manage','Template Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(15,'AuditLog_View','Audit Log View','2025-08-12 05:13:35','2025-08-12 05:13:35'),(16,'User_Manage','User Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(17,'Role_Manage','Role Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(18,'Permission_Manage','Permission Management','2025-08-12 05:13:35','2025-08-12 05:13:35'),(19,'Analytics_Access','Analytics Access','2025-08-12 07:07:48','2025-08-12 07:07:48');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pictures`
--

DROP TABLE IF EXISTS `pictures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pictures` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `category_site` varchar(100) DEFAULT NULL,
  `admin_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `pictures_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pictures`
--

LOCK TABLES `pictures` WRITE;
/*!40000 ALTER TABLE `pictures` DISABLE KEYS */;
/*!40000 ALTER TABLE `pictures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_tags`
--

DROP TABLE IF EXISTS `post_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_tags` (
  `post_tag_id` int NOT NULL AUTO_INCREMENT,
  `post_id` int NOT NULL,
  `tag_id` int NOT NULL,
  PRIMARY KEY (`post_tag_id`),
  UNIQUE KEY `post_id` (`post_id`,`tag_id`),
  KEY `tag_id` (`tag_id`),
  CONSTRAINT `post_tags_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `bulletin_posts` (`post_id`) ON DELETE CASCADE,
  CONSTRAINT `post_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`tag_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_tags`
--

LOCK TABLES `post_tags` WRITE;
/*!40000 ALTER TABLE `post_tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `post_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_matching_patterns`
--

DROP TABLE IF EXISTS `program_matching_patterns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `program_matching_patterns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `input_pattern` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'The input program name pattern',
  `matched_program_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'The program ID it successfully matched to',
  `matched_program_name` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'The actual program name it matched to',
  `matching_strategy` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Which strategy was successful',
  `success_count` int NOT NULL DEFAULT '1' COMMENT 'How many times this pattern worked',
  `failure_count` int NOT NULL DEFAULT '0' COMMENT 'How many times it failed',
  `confidence_score` double(8,2) NOT NULL DEFAULT '1.00' COMMENT 'Calculated confidence (0-1)',
  `metadata` json DEFAULT NULL COMMENT 'Additional matching data',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_matching_patterns_input_pattern_index` (`input_pattern`),
  KEY `program_matching_patterns_matched_program_id_index` (`matched_program_id`),
  KEY `program_matching_patterns_confidence_score_index` (`confidence_score`),
  KEY `program_matching_patterns_success_count_index` (`success_count`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_matching_patterns`
--

LOCK TABLES `program_matching_patterns` WRITE;
/*!40000 ALTER TABLE `program_matching_patterns` DISABLE KEYS */;
INSERT INTO `program_matching_patterns` VALUES (12,'Bachelor of Science in Information Technology','21','Bachelor of Science in Information Technology','exact_match',3,0,86.00,NULL,'2025-09-10 13:42:34','2025-09-10 13:53:40'),(13,'Bachelor of Secondary Education - major in English','41','Bachelor of Secondary Education - major in English','exact_match',3,0,86.00,NULL,'2025-09-10 13:42:34','2025-09-10 13:53:40'),(14,'Bachelor of Public Administration - major in Public Financial Management','53','Bachelor of Public Administration - major in Public Financial Management','exact_match',2,0,84.00,NULL,'2025-09-10 13:43:23','2025-09-10 13:53:40'),(36,'Bachelor of Elementary Education','46','Bachelor of Elementary Education','exact_match',2,0,84.00,NULL,'2025-09-10 13:54:48','2025-09-10 13:56:34'),(37,'Bachelor of Science in Business Administration - major in Marketing Management','37','Bachelor of Science in Business Administration - major in Marketing Management','exact_match',2,0,84.00,NULL,'2025-09-10 13:54:48','2025-09-10 13:56:34'),(39,'Bachelor of Public Administration','54','Bachelor of Public Administration','exact_match',1,0,82.00,NULL,'2025-09-10 13:56:34','2025-09-10 13:56:34'),(40,'Bachelor of Science in Accountancy','58','Bachelor of Science in Accountancy','exact_match',14,0,99.00,NULL,'2025-09-12 11:43:50','2025-10-21 14:55:58'),(41,'Bachelor of Science in Mechanical Engineering','56','Bachelor of Science in Mechanical Engineering','exact_match',8,0,96.00,NULL,'2025-09-12 11:43:50','2025-10-21 14:55:58'),(42,'Bachelor of Secondary Education - major in English','59','Bachelor of Secondary Education - major in English','exact_match',15,0,99.00,NULL,'2025-09-12 11:43:50','2025-10-21 14:55:58'),(43,'Bachelor of Secondary Education - major in Mathematics','60','Bachelor of Secondary Education - major in Mathematics','exact_match',13,0,99.00,NULL,'2025-09-12 11:43:50','2025-10-21 14:55:58'),(44,'Bachelor of Elementary Education','63','Bachelor of Elementary Education','exact_match',7,0,94.00,NULL,'2025-09-12 11:54:08','2025-09-12 16:14:25'),(45,'Bachelor of Science in Business Administration - major in Human Resource Management','64','Bachelor of Science in Business Administration - major in Human Resource Management','exact_match',9,0,98.00,NULL,'2025-09-12 11:54:08','2025-10-17 09:53:04'),(46,'Bachelor of Science in Computer Engineering','65','Bachelor of Science in Computer Engineering','exact_match',3,0,86.00,NULL,'2025-09-12 11:54:08','2025-09-12 16:15:42'),(47,'Bachelor of Science in Information Technology','61','Bachelor of Science in Information Technology','exact_match',15,0,99.00,NULL,'2025-09-12 11:54:08','2025-10-17 09:53:04'),(48,'Bachelor of Secondary Education - major in Social Studies','67','Bachelor of Secondary Education - major in Social Studies','exact_match',1,0,82.00,NULL,'2025-09-12 11:54:08','2025-09-12 11:54:08'),(49,'Diploma in Computer Engineering Technology','68','Diploma in Computer Engineering Technology','exact_match',2,0,84.00,NULL,'2025-09-12 11:54:08','2025-09-12 13:06:21'),(50,'Diploma in Information Communication Technology','69','Diploma in Information Communication Technology','exact_match',6,0,92.00,NULL,'2025-09-12 11:54:08','2025-10-17 09:52:39'),(51,'Bachelor of Public Administration - major in Public Financial Management','62','Bachelor of Public Administration - major in Public Financial Management','exact_match',6,0,92.00,NULL,'2025-09-12 11:58:29','2025-09-24 11:26:47'),(52,'Bachelor of Science in Business Administration - major in Marketing Management','70','Bachelor of Science in Business Administration - major in Marketing Management','exact_match',9,0,98.00,NULL,'2025-09-12 12:28:56','2025-10-17 09:53:04'),(53,'Bachelor in Business Technology and Livelihood Education - major in Home Economics','71','Bachelor in Business Technology and Livelihood Education - major in Home Economics','exact_match',1,0,82.00,NULL,'2025-09-12 12:32:56','2025-09-12 12:32:56'),(54,'Bachelor of Science in Entrepreneurship','72','Bachelor of Science in Entrepreneurship','exact_match',9,0,98.00,NULL,'2025-09-12 12:32:56','2025-09-12 16:15:42'),(55,'Bachelor of Public Administration','73','Bachelor of Public Administration','exact_match',2,0,84.00,NULL,'2025-09-12 13:06:09','2025-09-12 13:06:21'),(56,'Bachelor of Science in Agri - Business Management and Entrepreneurship','74','Bachelor of Science in Agri-Business Management and Entrepreneurship','dynamic_similarity',2,0,84.00,NULL,'2025-09-12 13:06:21','2025-09-12 16:13:29'),(57,'Bachelor of Science in Architecture','75','Bachelor of Science in Architecture','exact_match',1,0,82.00,NULL,'2025-09-12 13:06:21','2025-09-12 13:06:21'),(58,'Bachelor of Science in Biology','76','Bachelor of Science in Biology','exact_match',1,0,82.00,NULL,'2025-09-12 13:06:21','2025-09-12 13:06:21'),(59,'Bachelor of Science in Hospitality Management','79','Bachelor of Science in Hospitality Management','exact_match',4,0,88.00,NULL,'2025-09-12 13:06:21','2025-09-12 16:15:42'),(60,'Bachelor of Science in Nutrition and Dietetics','80','Bachelor of Science in Nutrition and Dietetics','exact_match',1,0,82.00,NULL,'2025-09-12 13:06:21','2025-09-12 13:06:21'),(61,'Bachelor of Science in Office Administration','81','Bachelor of Science in Office Administration','exact_match',4,0,88.00,NULL,'2025-09-12 13:06:21','2025-10-17 09:53:04'),(62,'Bachelor of Science in Office Administration - Corporate Transcription','82','Bachelor of Science in Office Administration - Corporate Transcription','exact_match',1,0,82.00,NULL,'2025-09-12 13:06:21','2025-09-12 13:06:21'),(63,'Diploma in Electrical Engineering Technology','84','Diploma in Electrical Engineering Technology','exact_match',2,0,84.00,NULL,'2025-09-12 13:06:21','2025-09-12 13:06:34'),(64,'Diploma in Office Management Technology - with specialization in Legal Office Management','85','Diploma in Office Management Technology - with specialization in Legal Office Management','exact_match',6,0,92.00,NULL,'2025-09-12 13:06:21','2025-10-17 09:53:04'),(65,'Post Baccalaureate in Teacher Education','87','Post Baccalaureate in Teacher Education','exact_match',2,0,84.00,NULL,'2025-09-12 13:06:34','2025-09-12 13:07:08'),(66,'Diploma in Information Technology','88','Diploma in Information Technology','exact_match',3,0,86.00,NULL,'2025-09-12 13:06:34','2025-10-17 09:53:04'),(67,'Bachelor of Science in Management Accounting','90','Bachelor of Science in Management Accounting','exact_match',1,0,82.00,NULL,'2025-09-12 13:07:08','2025-09-12 13:07:08'),(68,'Bachelor in Business Teacher Education - major in Business Technology and Livelihood Education','93','Bachelor in Business Teacher Education - major in Business Technology and Livelihood Education','exact_match',1,0,82.00,NULL,'2025-09-12 16:14:08','2025-09-12 16:14:08'),(69,'Bachelor of Business Technology and Livelihood Education - major in Information and Communication Technology','95','Bachelor of Business Technology and Livelihood Education - major in Information and Communication Technology','exact_match',1,0,82.00,NULL,'2025-09-12 16:14:08','2025-09-12 16:14:08'),(70,'Bachelor of Science in Cooperatives','98','Bachelor of Science in Cooperatives','exact_match',1,0,82.00,NULL,'2025-09-12 16:14:43','2025-09-12 16:14:43'),(71,'Bachelor of Science in Cooperatives - Cooperative Education and Community Development','99','Bachelor of Science in Cooperatives - Cooperative Education and Community Development','exact_match',1,0,82.00,NULL,'2025-09-12 16:14:43','2025-09-12 16:14:43'),(72,'Bachelor of Science in Cooperatives - Cooperative Social Enterprise Management','100','Bachelor of Science in Cooperatives - Cooperative Social Enterprise Management','exact_match',1,0,82.00,NULL,'2025-09-12 16:14:43','2025-09-12 16:14:43'),(73,'Associate in Tourism Management','101','Associate in Tourism Management','exact_match',1,0,82.00,NULL,'2025-09-12 16:14:43','2025-09-12 16:14:43'),(74,'Bachelor of Science in Office Administration - major in Legal Office Administration','105','Bachelor of Science in Office Administration - major in Legal Transcription','dynamic_similarity',1,0,82.00,NULL,'2025-10-17 09:53:04','2025-10-17 09:53:04');
/*!40000 ALTER TABLE `program_matching_patterns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `programs`
--

DROP TABLE IF EXISTS `programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `programs` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `Description` text,
  `CreatedBy` int DEFAULT NULL,
  `CreatedOn` datetime DEFAULT CURRENT_TIMESTAMP,
  `UpdatedBy` int DEFAULT NULL,
  `UpdatedOn` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `IsActive` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`Id`),
  KEY `CreatedBy` (`CreatedBy`),
  KEY `UpdatedBy` (`UpdatedBy`),
  CONSTRAINT `programs_ibfk_1` FOREIGN KEY (`CreatedBy`) REFERENCES `admin` (`admin_id`),
  CONSTRAINT `programs_ibfk_2` FOREIGN KEY (`UpdatedBy`) REFERENCES `admin` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=163 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `programs`
--

LOCK TABLES `programs` WRITE;
/*!40000 ALTER TABLE `programs` DISABLE KEYS */;
INSERT INTO `programs` VALUES (55,'Bachelor of Science in Electronics and Communications Engineering',NULL,32,'2025-09-12 19:05:37',NULL,'2025-09-12 19:05:37',1),(56,'Bachelor of Science in Mechanical Engineering',NULL,32,'2025-09-12 19:06:06',NULL,'2025-09-12 19:06:06',1),(57,'Bachelor of Science in Electronics Engineering',NULL,32,'2025-09-12 19:06:12',NULL,'2025-09-12 19:06:12',1),(58,'Bachelor of Science in Accountancy',NULL,32,'2025-09-12 19:42:17',NULL,'2025-09-12 19:42:17',1),(59,'Bachelor of Secondary Education - major in English',NULL,32,'2025-09-12 19:42:36',NULL,'2025-09-12 19:42:36',1),(60,'Bachelor of Secondary Education - major in Mathematics',NULL,32,'2025-09-12 19:42:50',NULL,'2025-09-12 19:42:50',1),(61,'Bachelor of Science in Information Technology',NULL,32,'2025-09-12 19:45:41',NULL,'2025-09-12 19:45:41',1),(62,'Bachelor of Public Administration - major in Public Financial Management',NULL,32,'2025-09-12 19:45:51',NULL,'2025-09-12 19:45:51',1),(63,'Bachelor of Elementary Education',NULL,32,'2025-09-12 19:51:23',NULL,'2025-09-12 19:51:23',1),(64,'Bachelor of Science in Business Administration - major in Human Resource Management',NULL,32,'2025-09-12 19:51:39',NULL,'2025-09-12 19:51:39',1),(65,'Bachelor of Science in Computer Engineering',NULL,32,'2025-09-12 19:51:49',NULL,'2025-09-12 19:51:49',1),(66,'Bachelor of Science in Industrial Engineering',NULL,32,'2025-09-12 19:51:57',NULL,'2025-09-12 19:51:57',1),(67,'Bachelor of Secondary Education - major in Social Studies',NULL,32,'2025-09-12 19:52:20',NULL,'2025-09-12 19:52:20',1),(68,'Diploma in Computer Engineering Technology',NULL,32,'2025-09-12 19:52:26',NULL,'2025-09-12 19:52:26',1),(69,'Diploma in Information Communication Technology',NULL,32,'2025-09-12 19:52:33',NULL,'2025-09-12 19:52:33',1),(70,'Bachelor of Science in Business Administration - major in Marketing Management',NULL,32,'2025-09-12 20:28:35',NULL,'2025-09-12 20:28:35',1),(71,'Bachelor in Business Technology and Livelihood Education - major in Home Economics',NULL,32,'2025-09-12 20:32:21',NULL,'2025-09-12 20:32:21',1),(72,'Bachelor of Science in Entrepreneurship',NULL,32,'2025-09-12 20:32:28',NULL,'2025-09-12 20:32:28',1),(73,'Bachelor of Public Administration',NULL,32,'2025-09-12 20:50:59',NULL,'2025-09-12 20:50:59',1),(74,'Bachelor of Science in Agri-Business Management and Entrepreneurship',NULL,32,'2025-09-12 20:56:03',NULL,'2025-09-12 20:56:03',1),(75,'Bachelor of Science in Architecture',NULL,32,'2025-09-12 20:56:12',NULL,'2025-09-12 20:56:12',1),(76,'Bachelor of Science in Biology',NULL,32,'2025-09-12 20:56:20',NULL,'2025-09-12 20:56:20',1),(77,'Bachelor of Science in Civil Engineering',NULL,32,'2025-09-12 20:56:35',NULL,'2025-09-12 20:56:35',1),(78,'Bachelor of Science in Electrical Engineering',NULL,32,'2025-09-12 20:56:44',NULL,'2025-09-12 20:56:44',1),(79,'Bachelor of Science in Hospitality Management',NULL,32,'2025-09-12 20:56:56',NULL,'2025-09-12 20:56:56',1),(80,'Bachelor of Science in Nutrition and Dietetics',NULL,32,'2025-09-12 20:57:11',NULL,'2025-09-12 20:57:11',1),(81,'Bachelor of Science in Office Administration',NULL,32,'2025-09-12 20:57:20',NULL,'2025-09-12 20:57:20',1),(82,'Bachelor of Science in Office Administration - Corporate Transcription',NULL,32,'2025-09-12 20:57:28',NULL,'2025-09-12 20:57:28',1),(83,'Diploma in Civil Engineering Technology',NULL,32,'2025-09-12 20:57:44',NULL,'2025-09-12 20:57:44',1),(84,'Diploma in Electrical Engineering Technology',NULL,32,'2025-09-12 20:57:58',NULL,'2025-09-12 20:57:58',1),(85,'Diploma in Office Management Technology - with specialization in Legal Office Management',NULL,32,'2025-09-12 20:58:13',NULL,'2025-09-12 20:58:13',1),(86,'Diploma in Office Management Technology - with specialization in Medical Office Management',NULL,32,'2025-09-12 20:58:20',NULL,'2025-09-12 20:58:20',1),(87,'Post Baccalaureate in Teacher Education',NULL,32,'2025-09-12 21:01:25',NULL,'2025-09-12 21:01:25',1),(88,'Diploma in Information Technology',NULL,32,'2025-09-12 21:02:26',NULL,'2025-09-12 21:02:26',1),(89,'Bachelor of Science in Business Administration - major in Human Resource Development Management',NULL,32,'2025-09-12 21:04:47',NULL,'2025-09-12 21:04:47',1),(90,'Bachelor of Science in Management Accounting',NULL,32,'2025-09-12 21:05:23',NULL,'2025-09-12 21:05:23',1),(91,'Diploma in Electronics Engineering Technology',NULL,32,'2025-09-12 21:05:31',NULL,'2025-09-12 21:05:31',1),(92,'Bachelor of Science in Office Administration - major in Corporate Transcription',NULL,32,'2025-09-12 21:09:42',NULL,'2025-09-12 21:09:42',1),(93,'Bachelor in Business Teacher Education - major in Business Technology and Livelihood Education',NULL,32,'2025-09-12 21:16:42',NULL,'2025-09-12 21:16:42',1),(94,'Bachelor of Business Technology and Livelihood Education - major in Home Economics',NULL,32,'2025-09-12 21:16:52',NULL,'2025-09-12 21:16:52',1),(95,'Bachelor of Business Technology and Livelihood Education - major in Information and Communication Technology',NULL,32,'2025-09-12 21:17:00',NULL,'2025-09-12 21:17:00',1),(96,'Bachelor of Technology and Livelihood Educations - major in Home Economics',NULL,32,'2025-09-12 21:17:48',NULL,'2025-09-12 21:17:48',1),(97,'Bachelor of Technology and Livelihood Educations - major in Information and Communication Technology',NULL,32,'2025-09-12 21:18:10',NULL,'2025-09-12 21:18:10',1),(98,'Bachelor of Science in Cooperatives',NULL,32,'2025-09-12 21:22:25',NULL,'2025-09-12 21:22:25',1),(99,'Bachelor of Science in Cooperatives - Cooperative Education and Community Development',NULL,32,'2025-09-12 21:22:30',NULL,'2025-09-12 21:22:30',1),(100,'Bachelor of Science in Cooperatives - Cooperative Social Enterprise Management',NULL,32,'2025-09-12 21:22:37',NULL,'2025-09-12 21:22:37',1),(101,'Associate in Tourism Management',NULL,32,'2025-09-12 21:22:53',NULL,'2025-09-12 21:22:53',1),(102,'Bachelor of Science in Business Administration - major in Financial Management',NULL,32,'2025-09-12 21:24:02',NULL,'2025-09-12 21:24:02',1),(103,'Bachelor of Science in Psychology',NULL,32,'2025-09-12 21:24:21',NULL,'2025-09-12 21:24:21',1),(104,'Bachelor of Secondary Education - major in Filipino',NULL,32,'2025-09-12 22:17:14',NULL,'2025-09-12 22:17:14',1),(105,'Bachelor of Science in Office Administration - major in Legal Transcription',NULL,32,'2025-09-12 22:24:42',NULL,'2025-09-12 22:24:42',1),(106,'Doctor of Philosophy in Psychology',NULL,32,'2025-09-12 23:58:22',NULL,'2025-09-12 23:58:22',1),(107,'Master in Applied Statistics',NULL,32,'2025-09-12 23:58:29',NULL,'2025-09-12 23:58:29',1),(108,'Master in Communication',NULL,32,'2025-09-12 23:59:21',NULL,'2025-09-12 23:59:21',1),(109,'Master in Information Technology',NULL,32,'2025-09-12 23:59:28',NULL,'2025-09-12 23:59:28',1),(110,'Master in Psychology',NULL,32,'2025-09-12 23:59:54',NULL,'2025-09-12 23:59:54',1),(111,'Master ng Artes sa Filipino',NULL,32,'2025-09-13 00:00:02',NULL,'2025-09-13 00:00:02',1),(112,'Master of Arts in Economics',NULL,32,'2025-09-13 00:00:09',NULL,'2025-09-13 00:00:09',1),(113,'Master of Arts in Psychology',NULL,32,'2025-09-13 00:00:16',NULL,'2025-09-13 00:00:16',1),(114,'Master of Science in Civil Engineering',NULL,32,'2025-09-13 00:00:23',NULL,'2025-09-13 00:00:23',1),(115,'Master of Science in Computer Engineering',NULL,32,'2025-09-13 00:00:32',NULL,'2025-09-13 00:00:32',1),(116,'Master of Science in Economics',NULL,32,'2025-09-13 00:00:40',NULL,'2025-09-13 00:00:40',1),(117,'Master of Science in Electronics Engineering',NULL,32,'2025-09-13 00:00:50',NULL,'2025-09-13 00:00:50',1),(118,'Master of Science in Engineering',NULL,32,'2025-09-13 00:01:00',NULL,'2025-09-13 00:01:00',1),(119,'Master of Science in Industrial Engineering',NULL,32,'2025-09-13 00:01:10',NULL,'2025-09-13 00:01:10',1),(120,'Master of Science in Industrial Engineering and Management',NULL,32,'2025-09-13 00:01:17',NULL,'2025-09-13 00:01:17',1),(121,'Master of Science in Information Technology',NULL,32,'2025-09-13 00:01:27',NULL,'2025-09-13 00:01:27',1),(122,'Doctor in Business Administration',NULL,32,'2025-09-13 00:01:35',NULL,'2025-09-13 00:01:35',1),(123,'Master in Business Administration',NULL,32,'2025-09-13 00:01:42',NULL,'2025-09-13 00:01:42',1),(124,'Doctor in Education Management',NULL,32,'2025-09-13 00:01:50',NULL,'2025-09-13 00:01:50',1),(125,'Master in Business Education',NULL,32,'2025-09-13 00:01:57',NULL,'2025-09-13 00:01:57',1),(126,'Master in Education Management',NULL,32,'2025-09-13 00:02:05',NULL,'2025-09-13 00:02:05',1),(127,'Master in Library and Information Science',NULL,32,'2025-09-13 00:02:12',NULL,'2025-09-13 00:02:12',1),(128,'Master in Physical Education and Sports',NULL,32,'2025-09-13 00:02:24',NULL,'2025-09-13 00:02:24',1),(129,'Master of Arts in Education - Major in Teaching in Challenged Areas',NULL,32,'2025-09-13 00:02:32',NULL,'2025-09-13 00:02:32',1),(130,'Master of Arts in English Language Teaching',NULL,32,'2025-09-13 00:02:39',NULL,'2025-09-13 00:02:39',1),(131,'Master of Science in Mathematics Education',NULL,32,'2025-09-13 00:02:49',NULL,'2025-09-13 00:02:49',1),(132,'Doctor in Public Administration',NULL,32,'2025-09-13 00:02:56',NULL,'2025-09-13 00:02:56',1),(133,'Master in Public Administration',NULL,32,'2025-09-13 00:03:05',NULL,'2025-09-13 00:03:05',1),(134,'Doctor in Engineering Management',NULL,32,'2025-09-13 00:03:31',NULL,'2025-09-13 00:03:31',1),(135,'Master of Science in Construction Management',NULL,32,'2025-09-13 00:04:10',NULL,'2025-09-13 00:04:10',1),(136,'Post Baccalaureate Diploma in Information Technology',NULL,32,'2025-09-13 00:04:25',NULL,'2025-09-13 00:04:25',1),(137,'Bachelor in Broadcast Communication',NULL,32,'2025-09-13 00:04:33',NULL,'2025-09-13 00:04:33',1),(138,'Bachelor of Arts in Broadcast Communication',NULL,32,'2025-09-13 00:04:39',NULL,'2025-09-13 00:04:39',1),(139,'Bachelor of Arts in Broadcasting',NULL,32,'2025-09-13 00:04:45',NULL,'2025-09-13 00:04:45',1),(140,'Bachelor of Science in Tourism Management',NULL,32,'2025-09-13 00:05:18',NULL,'2025-09-13 00:05:18',1),(141,'Bachelor in Banking and Finance',NULL,32,'2025-09-13 00:06:47',NULL,'2025-09-13 00:06:47',1),(142,'Bachelor of Science in Environmental Planning',NULL,32,'2025-09-13 00:07:11',NULL,'2025-09-13 00:07:11',1),(143,'Bachelor of Science in Interior Design',NULL,32,'2025-09-13 00:07:18',NULL,'2025-09-13 00:07:18',1),(144,'Bachelor of Arts in English',NULL,32,'2025-09-13 00:07:26',NULL,'2025-09-13 00:07:26',1),(145,'Bachelor of Arts in English Language Studies',NULL,32,'2025-09-13 00:07:33',NULL,'2025-09-13 00:07:33',1),(146,'Bachelor of Arts in Literary and Cultural Studies',NULL,32,'2025-09-13 00:07:40',NULL,'2025-09-13 00:07:40',1),(147,'Bachelor of Arts in Philosophy',NULL,32,'2025-09-13 00:07:47',NULL,'2025-09-13 00:07:47',1),(148,'Bachelor of Performing Arts',NULL,32,'2025-09-13 00:07:57',NULL,'2025-09-13 00:07:57',1),(149,'Batsilyer ng Artes sa Filipinolohiya',NULL,32,'2025-09-13 00:08:04',NULL,'2025-09-13 00:08:04',1),(150,'Bachelor of Science in Business Administration  - Major in Human Resource Development Management',NULL,32,'2025-09-13 00:08:10',NULL,'2025-09-13 00:08:10',1),(151,'Bachelor of Science in Business Administration  - Minor in Service Management',NULL,32,'2025-09-13 00:08:18',NULL,'2025-09-13 00:08:18',1),(152,'Bachelor of Science in Business Administration  - Major in Human Resource Management',NULL,32,'2025-09-13 00:08:28',NULL,'2025-09-13 00:08:28',1),(153,'Bachelor of Science in Office Administration - Major in Medical Transcription',NULL,32,'2025-09-13 00:10:00',NULL,'2025-09-13 00:10:00',1),(154,'Bachelor in Advertising and Public Relations',NULL,32,'2025-09-13 00:10:08',NULL,'2025-09-13 00:10:08',1),(155,'Bachelor in Communication Research',NULL,32,'2025-09-13 00:10:15',NULL,'2025-09-13 00:10:15',1),(156,'Bachelor of Arts in Communication Research',NULL,32,'2025-09-13 00:10:31',NULL,'2025-09-13 00:10:31',1),(157,'Bachelor of Arts in Journalism',NULL,32,'2025-09-13 00:11:13',NULL,'2025-09-13 00:11:13',1),(158,'Bachelor of Science in Computer Science',NULL,32,'2025-09-13 00:11:25',NULL,'2025-09-13 00:11:25',1),(159,'Bachelor  in Business Teacher Education - Major in Business Technology and Livelihood Education',NULL,32,'2025-09-13 00:11:51',NULL,'2025-09-13 00:11:51',1),(160,'Bachelor in Library and Information Science',NULL,32,'2025-09-13 00:11:59',NULL,'2025-09-13 00:11:59',1),(161,'Bachelor of Business Technology and Livelihood Education - Major in Industrial Arts',NULL,32,'2025-09-13 00:12:15',NULL,'2025-09-13 00:12:15',1),(162,'Bachelor in Mechatronics',NULL,43,'2025-10-21 22:52:22',NULL,'2025-10-21 22:52:22',1);
/*!40000 ALTER TABLE `programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registrations`
--

DROP TABLE IF EXISTS `registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registrations` (
  `registration_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int NOT NULL,
  `office_id` int NOT NULL,
  `campus_title_id` int NOT NULL,
  `isActive` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`registration_id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  KEY `office_id` (`office_id`),
  KEY `campus_title_id` (`campus_title_id`),
  CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE,
  CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`office_id`) REFERENCES `offices` (`office_id`) ON DELETE CASCADE,
  CONSTRAINT `registrations_ibfk_3` FOREIGN KEY (`campus_title_id`) REFERENCES `campuses_title` (`campus_title_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registrations`
--

LOCK TABLES `registrations` WRITE;
/*!40000 ALTER TABLE `registrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `revoked_tokens`
--

DROP TABLE IF EXISTS `revoked_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `revoked_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `token_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'JWT ID (jti claim)',
  `token_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Hashed token for additional security',
  `user_id` bigint unsigned DEFAULT NULL COMMENT 'User/Admin ID who owned the token',
  `user_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Type: admin or user',
  `revoked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the token was revoked',
  `expires_at` timestamp NOT NULL COMMENT 'Original token expiration time',
  `revoked_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Who revoked the token (admin ID or system)',
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Reason for revocation',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `revoked_tokens_token_id_unique` (`token_id`),
  KEY `revoked_tokens_token_id_expires_at_index` (`token_id`,`expires_at`),
  KEY `revoked_tokens_user_id_user_type_index` (`user_id`,`user_type`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores revoked JWT tokens for security';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `revoked_tokens`
--

LOCK TABLES `revoked_tokens` WRITE;
/*!40000 ALTER TABLE `revoked_tokens` DISABLE KEYS */;
INSERT INTO `revoked_tokens` VALUES (1,'c7f0e7c5-28fe-42e3-a38f-a7396e2b733d','bef0f9c2003cfc5020dd9ab7a5e8fe960f38279202a14ed217d578fff7b54c95',32,'admin','2025-10-24 09:03:23','2025-10-24 01:53:59','admin_32','User logout','2025-10-24 09:03:23','2025-10-24 09:03:23');
/*!40000 ALTER TABLE `revoked_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_type` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `role_type` (`role_type`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'SuperAdmin','2025-03-31 22:33:51','2025-03-31 18:21:00',NULL,'active'),(2,'Admin','2025-03-31 22:33:51','2025-04-07 15:26:06',NULL,'active'),(3,'HR','2025-03-31 22:33:51','2025-03-31 22:33:51',NULL,'active'),(4,'Registrar','2025-03-31 22:33:51','2025-08-12 05:36:16',NULL,'inactive');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `school_years`
--

DROP TABLE IF EXISTS `school_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `school_years` (
  `school_year_id` int NOT NULL AUTO_INCREMENT,
  `school_year` varchar(20) NOT NULL,
  PRIMARY KEY (`school_year_id`),
  UNIQUE KEY `school_year` (`school_year`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_years`
--

LOCK TABLES `school_years` WRITE;
/*!40000 ALTER TABLE `school_years` DISABLE KEYS */;
INSERT INTO `school_years` VALUES (32,'2013-2014'),(19,'2014-2015'),(20,'2015-2016'),(21,'2016-2017'),(22,'2017-2018'),(25,'2018-2019'),(26,'2019-2020'),(24,'2020-2021'),(23,'2021-2022'),(27,'2022-2023'),(28,'2023-2024'),(29,'2024-2025'),(30,'2025-2026');
/*!40000 ALTER TABLE `school_years` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `security_events`
--

DROP TABLE IF EXISTS `security_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `security_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `device_fingerprint` varchar(255) DEFAULT NULL,
  `event_type` enum('login_attempt','failed_login','suspicious_activity','password_change','device_added','device_removed','security_violation','anomaly_detected','trust_score_changed','risk_assessment_updated','backup_code_used','device_verified','location_change','impossible_travel_detected') NOT NULL,
  `severity` enum('INFO','LOW','MEDIUM','HIGH','CRITICAL') NOT NULL,
  `source_ip` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `event_data` json DEFAULT NULL,
  `detection_method` varchar(100) DEFAULT NULL,
  `false_positive` tinyint(1) DEFAULT '0',
  `investigated` tinyint(1) DEFAULT '0',
  `resolved` tinyint(1) DEFAULT '0',
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_severity` (`severity`),
  KEY `idx_source_ip` (`source_ip`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_investigated` (`investigated`),
  KEY `idx_resolved` (`resolved`),
  CONSTRAINT `security_events_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `security_events`
--

LOCK TABLES `security_events` WRITE;
/*!40000 ALTER TABLE `security_events` DISABLE KEYS */;
INSERT INTO `security_events` VALUES (1,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-04T17:51:10.443926Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-04 17:51:10','2025-09-04 17:51:10'),(2,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-04T17:51:56.896717Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-04 17:51:56','2025-09-04 17:51:56'),(3,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','{\"change\": 17.03, \"new_score\": 67.03, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-04 17:51:56','2025-09-04 17:51:56'),(4,32,'9a3cd7563bbd6f436100690acd824448784d908de57826ac5b0079801d0aeb96','login_attempt','INFO','127.0.0.1','Iphone X','{\"success\": true, \"timestamp\": \"2025-09-04T17:53:42.455053Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-04 17:53:42','2025-09-04 17:53:42'),(5,32,'9a3cd7563bbd6f436100690acd824448784d908de57826ac5b0079801d0aeb96','trust_score_changed','LOW','127.0.0.1','Iphone X','{\"change\": 12.020000000000003, \"new_score\": 62.02, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-04 17:53:42','2025-09-04 17:53:42'),(6,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-04T17:57:55.455024Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',1,1,1,NULL,'2025-09-04 17:57:55','2025-09-04 18:36:17'),(7,32,'745ea492e6fbdf50f35ba5a061f3764349bf2e3abfdb4b3c43480140f4176cbe','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','{\"change\": 17.03, \"new_score\": 67.03, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-04 17:57:55','2025-09-04 17:57:55'),(8,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-10T15:06:35.907350Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-10 15:06:35','2025-09-10 15:06:35'),(9,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"change\": 12.060000000000002, \"new_score\": 62.06, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-10 15:06:35','2025-09-10 15:06:35'),(10,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-10T18:14:54.279278Z\", \"risk_level\": \"MEDIUM\", \"risk_score\": 40, \"risk_factors\": {\"new_device\": true, \"unusual_hour\": 2}}','authentication_system',0,0,0,NULL,'2025-09-10 18:14:54','2025-09-10 18:14:54'),(11,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"change\": 12.130000000000004, \"new_score\": 62.13, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-10 18:14:54','2025-09-10 18:14:54'),(12,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-11T03:57:15.305122Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-11 03:57:15','2025-09-11 03:57:15'),(13,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"change\": 12.329999999999998, \"new_score\": 62.33, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-11 03:57:15','2025-09-11 03:57:15'),(14,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-12T05:29:49.086099Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-12 05:29:49','2025-09-12 05:29:49'),(15,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"change\": 12.86, \"new_score\": 62.86, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-12 05:29:49','2025-09-12 05:29:49'),(16,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-15T08:31:50.409050Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-15 08:31:50','2025-09-15 08:31:50'),(17,32,'6e45350083ff8004d1da1ac4f975821b8b3075313d565406921ef028309f010d','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"change\": 14.420000000000002, \"new_score\": 64.42, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-15 08:31:50','2025-09-15 08:31:50'),(18,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-09-25T10:28:01.155699Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-09-25 10:28:01','2025-09-25 10:28:01'),(19,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"change\": 12.53, \"new_score\": 62.53, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-09-25 10:28:01','2025-09-25 10:28:01'),(20,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-01T14:41:13.187707Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-01 14:41:13','2025-10-01 14:41:13'),(21,32,'38057389169f316cea6689e74ffc5ddc9668ae1da6d0cc4fbae38fc645efe6af','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','{\"change\": 15.61, \"new_score\": 65.61, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-01 14:41:13','2025-10-01 14:41:13'),(22,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-05T17:45:01.992648Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-05 17:45:01','2025-10-05 17:45:01'),(23,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 12.61, \"new_score\": 62.61, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-05 17:45:02','2025-10-05 17:45:02'),(24,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-12T15:10:20.251761Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-12 15:10:20','2025-10-12 15:10:20'),(25,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 16.060000000000002, \"new_score\": 66.06, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-12 15:10:20','2025-10-12 15:10:20'),(26,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-14T15:36:56.333223Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-14 15:36:56','2025-10-14 15:36:56'),(27,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 17.069999999999993, \"new_score\": 67.07, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-14 15:36:56','2025-10-14 15:36:56'),(28,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-15T09:57:46.089395Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-15 09:57:46','2025-10-15 09:57:46'),(29,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 17.450000000000003, \"new_score\": 67.45, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-15 09:57:46','2025-10-15 09:57:46'),(30,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-15T10:56:27.874337Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-15 10:56:27','2025-10-15 10:56:27'),(31,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 17.47, \"new_score\": 67.47, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-15 10:56:27','2025-10-15 10:56:27'),(32,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-15T11:13:18.712446Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-15 11:13:18','2025-10-15 11:13:18'),(33,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 17.480000000000004, \"new_score\": 67.48, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-15 11:13:18','2025-10-15 11:13:18'),(34,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-15T14:21:26.574773Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-15 14:21:26','2025-10-15 14:21:26'),(35,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 17.540000000000006, \"new_score\": 67.54, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-15 14:21:26','2025-10-15 14:21:26'),(36,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-16T12:19:21.952272Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-16 12:19:21','2025-10-16 12:19:21'),(37,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 18, \"new_score\": 68, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-16 12:19:21','2025-10-16 12:19:21'),(38,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-17T07:54:30.199888Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-17 07:54:30','2025-10-17 07:54:30'),(39,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 18.409999999999997, \"new_score\": 68.41, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-17 07:54:30','2025-10-17 07:54:30'),(46,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-21T14:01:08.577581Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-21 14:01:08','2025-10-21 14:01:08'),(47,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 12, \"new_score\": 62, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-21 14:01:08','2025-10-21 14:01:08'),(50,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-21T14:26:30.036799Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-21 14:26:30','2025-10-21 14:26:30'),(51,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 12.009999999999998, \"new_score\": 62.01, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-21 14:26:30','2025-10-21 14:26:30'),(52,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-21T14:29:25.009921Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-21 14:29:25','2025-10-21 14:29:25'),(53,32,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 12.009999999999998, \"new_score\": 62.01, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-21 14:29:25','2025-10-21 14:29:25'),(54,43,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-21T14:34:03.038612Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-21 14:34:03','2025-10-21 14:34:03'),(55,43,'37dda4098c1422f2e1417b8b47fdad62c384d70ce2394ee5e500fb2359a5ad25','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 12, \"new_score\": 62, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-21 14:34:03','2025-10-21 14:34:03'),(56,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-22T03:38:51.011549Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-22 03:38:51','2025-10-22 03:38:51'),(57,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','MEDIUM','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 20.819999999999993, \"new_score\": 70.82, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-22 03:38:51','2025-10-22 03:38:51'),(58,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-24T08:53:53.309084Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-24 08:53:53','2025-10-24 08:53:53'),(59,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','MEDIUM','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 21.930000000000007, \"new_score\": 71.93, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-24 08:53:53','2025-10-24 08:53:53'),(60,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-10-24T09:03:52.886801Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-10-24 09:03:52','2025-10-24 09:03:52'),(61,32,'9b7525a4171c55c6fe70d13bc81b9a9061841e68981523423f7b75979f717463','trust_score_changed','MEDIUM','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','{\"change\": 21.930000000000007, \"new_score\": 71.93, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-10-24 09:03:52','2025-10-24 09:03:52'),(62,32,'afbca1ed37b91756475201148b53b588acc5244e9c369509430f57d36e82e8bd','login_attempt','INFO','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','{\"success\": true, \"timestamp\": \"2025-11-13T12:19:53.400019Z\", \"risk_level\": \"LOW\", \"risk_score\": 30, \"risk_factors\": {\"new_device\": true}}','authentication_system',0,0,0,NULL,'2025-11-13 12:19:53','2025-11-13 12:19:53'),(63,32,'afbca1ed37b91756475201148b53b588acc5244e9c369509430f57d36e82e8bd','trust_score_changed','LOW','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','{\"change\": 14.47, \"new_score\": 64.47, \"old_score\": \"50.00\"}','progressive_trust_system',0,0,0,NULL,'2025-11-13 12:19:53','2025-11-13 12:19:53');
/*!40000 ALTER TABLE `security_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `session_logs`
--

DROP TABLE IF EXISTS `session_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `session_logs` (
  `session_id` varchar(255) NOT NULL,
  `admin_id` int NOT NULL,
  `login_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `logout_time` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`session_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `session_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `session_logs`
--

LOCK TABLES `session_logs` WRITE;
/*!40000 ALTER TABLE `session_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `session_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `sessions` VALUES ('5TF7YOgyRl2K4KHHw1ih81vr7mwRRHemtnQWHope',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YToxMDp7czo2OiJfdG9rZW4iO3M6NDA6Ilo4NlM0Q0g0TExpN2RGbTFNWHdGM0VtR1JPZUlkS3VKVWRDdmRadGwiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQwOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZW1haWwtbm90aWZpY2F0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozMjtzOjg6ImFkbWluX2lkIjtpOjMyO3M6NToiZW1haWwiO3M6MTk6ImpiaWxvZzAyMUBnbWFpbC5jb20iO3M6MTY6ImFkbWluX2ZpcnN0X25hbWUiO3M6NjoiSm9zaHVhIjtzOjEwOiJhZG1pbl9yb2xlIjtzOjEwOiJTdXBlckFkbWluIjtzOjk6Imp3dF90b2tlbiI7czo0Njk6ImV5SjBlWEFpT2lKS1YxUWlMQ0poYkdjaU9pSklVekkxTmlKOS5leUpwYzNNaU9pSm9kSFJ3T2k4dmJHOWpZV3hvYjNOMElpd2lZWFZrSWpvaWFIUjBjRG92TDJ4dlkyRnNhRzl6ZENJc0ltbGhkQ0k2TVRjMk16QXpOak01Tnl3aVpYaHdJam94TnpZek1ETTVPVGszTENKdVltWWlPakUzTmpNd016WXpPVGNzSW1wMGFTSTZJamxtTlRSbVptUTJMVE13Wm1RdE5ETmlOQzFoWkdOaExUTTJaamd6TjJRM1pXTmhOaUlzSW5OMVlpSTZNeklzSW5WelpYSmZkSGx3WlNJNkltRmtiV2x1SWl3aWMyTnZjR1VpT2xzaWNtVmhaQ0lzSW5keWFYUmxJaXdpWVdSdGFXNGlMQ0p0WVc1aFoyVmZkWE5sY25NaVhTd2laVzFoYVd3aU9pSnFZbWxzYjJjd01qRkFaMjFoYVd3dVkyOXRJaXdpY205c1pTSTZJbE4xY0dWeVFXUnRhVzRpTENKcGNDSTZJakV5Tnk0d0xqQXVNU0o5LkQ0dDhnMnZLVFk2Qlh5RTF1V05XRG1RckhxUmN5WGN1eEw0bDB4bkJ4WG8iO3M6MTI6Imp3dF90b2tlbl9pZCI7czozNjoiOWY1NGZmZDYtMzBmZC00M2I0LWFkY2EtMzZmODM3ZDdlY2E2Ijt9',1763042031);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `statistical_analysis_cache`
--

DROP TABLE IF EXISTS `statistical_analysis_cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `statistical_analysis_cache` (
  `id` int NOT NULL AUTO_INCREMENT,
  `program_id` int DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `school_year_id` int DEFAULT NULL,
  `analysis_scope` enum('program','campus','university','historical') NOT NULL,
  `stat_type` enum('descriptive','correlation','regression','distribution') NOT NULL,
  `metric_name` varchar(100) NOT NULL,
  `sample_size` int DEFAULT NULL,
  `mean_value` decimal(12,4) DEFAULT NULL,
  `median_value` decimal(12,4) DEFAULT NULL,
  `mode_value` decimal(12,4) DEFAULT NULL,
  `std_deviation` decimal(12,4) DEFAULT NULL,
  `variance_value` decimal(12,4) DEFAULT NULL,
  `skewness` decimal(8,4) DEFAULT NULL,
  `kurtosis` decimal(8,4) DEFAULT NULL,
  `min_value` decimal(12,2) DEFAULT NULL,
  `max_value` decimal(12,2) DEFAULT NULL,
  `quartile_1` decimal(12,4) DEFAULT NULL,
  `quartile_3` decimal(12,4) DEFAULT NULL,
  `coefficient_variation` decimal(8,4) DEFAULT NULL,
  `outliers_count` int DEFAULT '0',
  `distribution_type` varchar(50) DEFAULT NULL,
  `correlation_coefficient` decimal(6,4) DEFAULT NULL,
  `r_squared` decimal(6,4) DEFAULT NULL,
  `p_value` decimal(10,8) DEFAULT NULL,
  `calculation_date` date NOT NULL,
  `data_period_start` date DEFAULT NULL,
  `data_period_end` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_program_stat` (`program_id`,`stat_type`),
  KEY `idx_campus_stat` (`campus_id`,`stat_type`),
  KEY `idx_calculation_date` (`calculation_date`),
  KEY `idx_analysis_scope` (`analysis_scope`),
  KEY `school_year_id` (`school_year_id`),
  CONSTRAINT `statistical_analysis_cache_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`Id`) ON DELETE CASCADE,
  CONSTRAINT `statistical_analysis_cache_ibfk_2` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE CASCADE,
  CONSTRAINT `statistical_analysis_cache_ibfk_3` FOREIGN KEY (`school_year_id`) REFERENCES `school_years` (`school_year_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `statistical_analysis_cache`
--

LOCK TABLES `statistical_analysis_cache` WRITE;
/*!40000 ALTER TABLE `statistical_analysis_cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `statistical_analysis_cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `statistical_summary`
--

DROP TABLE IF EXISTS `statistical_summary`;
/*!50001 DROP VIEW IF EXISTS `statistical_summary`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `statistical_summary` AS SELECT 
 1 AS `id`,
 1 AS `program_id`,
 1 AS `campus_id`,
 1 AS `school_year_id`,
 1 AS `analysis_scope`,
 1 AS `stat_type`,
 1 AS `metric_name`,
 1 AS `sample_size`,
 1 AS `mean_value`,
 1 AS `median_value`,
 1 AS `mode_value`,
 1 AS `std_deviation`,
 1 AS `variance_value`,
 1 AS `skewness`,
 1 AS `kurtosis`,
 1 AS `min_value`,
 1 AS `max_value`,
 1 AS `quartile_1`,
 1 AS `quartile_3`,
 1 AS `coefficient_variation`,
 1 AS `outliers_count`,
 1 AS `distribution_type`,
 1 AS `correlation_coefficient`,
 1 AS `r_squared`,
 1 AS `p_value`,
 1 AS `calculation_date`,
 1 AS `data_period_start`,
 1 AS `data_period_end`,
 1 AS `created_at`,
 1 AS `updated_at`,
 1 AS `program_name`,
 1 AS `campus_name`,
 1 AS `school_year`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `tag_id` int NOT NULL AUTO_INCREMENT,
  `tag_name` varchar(100) NOT NULL,
  PRIMARY KEY (`tag_id`),
  UNIQUE KEY `tag_name` (`tag_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `task_id` int NOT NULL AUTO_INCREMENT,
  `task_name` varchar(255) NOT NULL,
  `assigned_to_admin` int DEFAULT NULL,
  `assigned_to_user` int DEFAULT NULL,
  PRIMARY KEY (`task_id`),
  KEY `assigned_to_admin` (`assigned_to_admin`),
  KEY `assigned_to_user` (`assigned_to_user`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to_admin`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE,
  CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_to_user`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `template`
--

DROP TABLE IF EXISTS `template`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `template` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `Description` text,
  `CreatedBy` int DEFAULT NULL,
  `CreatedOn` datetime DEFAULT CURRENT_TIMESTAMP,
  `UpdatedBy` int DEFAULT NULL,
  `UpdatedOn` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `IsActive` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`Id`),
  KEY `CreatedBy` (`CreatedBy`),
  KEY `UpdatedBy` (`UpdatedBy`),
  CONSTRAINT `template_ibfk_1` FOREIGN KEY (`CreatedBy`) REFERENCES `admin` (`admin_id`),
  CONSTRAINT `template_ibfk_2` FOREIGN KEY (`UpdatedBy`) REFERENCES `admin` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `template`
--

LOCK TABLES `template` WRITE;
/*!40000 ALTER TABLE `template` DISABLE KEYS */;
INSERT INTO `template` VALUES (1,'Enrollment','For Enrollment Type Data',26,'2025-08-02 07:46:46',26,'2025-09-10 17:23:18',1),(2,'Graduate','For Graduation Data Type',26,'2025-08-02 18:42:12',26,'2025-09-25 18:59:07',1),(3,'Gender','For Gender Data Type',26,'2025-10-01 22:42:44',NULL,'2025-10-01 22:42:44',1);
/*!40000 ALTER TABLE `template` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `two_factor_codes`
--

DROP TABLE IF EXISTS `two_factor_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `two_factor_codes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `code` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_id` (`admin_id`),
  KEY `idx_code` (`code`),
  KEY `idx_expires_at` (`expires_at`),
  CONSTRAINT `two_factor_codes_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=112 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `two_factor_codes`
--

LOCK TABLES `two_factor_codes` WRITE;
/*!40000 ALTER TABLE `two_factor_codes` DISABLE KEYS */;
INSERT INTO `two_factor_codes` VALUES (1,32,'522126','2025-08-05 01:51:37','2025-08-05 01:42:40','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 01:41:37','2025-08-05 01:42:40'),(2,32,'215112','2025-08-05 01:52:52','2025-08-05 01:43:10','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 01:42:52','2025-08-05 01:43:10'),(3,32,'544375','2025-08-05 01:58:06','2025-08-05 01:48:23','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 01:48:06','2025-08-05 01:48:23'),(4,32,'401320','2025-08-05 01:58:41','2025-08-05 01:49:06','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 01:48:41','2025-08-05 01:49:06'),(5,32,'486582','2025-08-05 02:06:44','2025-08-05 01:57:26','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 01:56:44','2025-08-05 01:57:26'),(9,32,'269595','2025-08-05 02:12:35','2025-08-05 02:03:11','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 02:02:35','2025-08-05 02:03:11'),(10,32,'858834','2025-08-05 13:23:08','2025-08-05 13:14:14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 13:13:08','2025-08-05 13:14:14'),(11,32,'376003','2025-08-05 15:36:01','2025-08-05 15:26:23','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 15:26:01','2025-08-05 15:26:23'),(12,32,'619862','2025-08-05 18:59:54','2025-08-05 18:50:43','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 18:49:54','2025-08-05 18:50:43'),(13,32,'949745','2025-08-05 20:08:00','2025-08-05 19:58:36','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 19:58:00','2025-08-05 19:58:36'),(14,32,'936672','2025-08-05 21:26:34','2025-08-05 21:17:01','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36','2025-08-05 21:16:34','2025-08-05 21:17:01'),(15,32,'919188','2025-08-08 04:23:54','2025-08-08 04:14:24','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-08 04:13:54','2025-08-08 04:14:24'),(17,32,'395840','2025-08-08 07:01:56','2025-08-08 06:52:13','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-08 06:51:56','2025-08-08 06:52:13'),(18,32,'836749','2025-08-08 15:54:16',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-08 15:49:16','2025-08-08 15:49:16'),(19,32,'358919','2025-08-10 04:26:39','2025-08-10 04:22:15','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-10 04:21:39','2025-08-10 04:22:15'),(20,32,'281740','2025-08-12 04:58:57','2025-08-12 04:54:59','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-12 04:53:57','2025-08-12 04:54:59'),(22,32,'389329','2025-08-12 05:31:41','2025-08-12 05:26:57','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-12 05:26:41','2025-08-12 05:26:57'),(23,32,'488376','2025-08-12 06:28:35','2025-08-12 06:23:51','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-12 06:23:35','2025-08-12 06:23:51'),(28,33,'236542','2025-08-12 15:10:47','2025-08-12 15:06:13','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-12 15:05:47','2025-08-12 15:06:13'),(29,33,'771900','2025-08-25 04:51:18',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-25 04:45:18','2025-08-25 04:45:18'),(30,32,'593354','2025-08-25 05:03:32','2025-08-25 04:57:51','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-25 04:57:32','2025-08-25 04:57:51'),(32,32,'889283','2025-08-25 06:38:43','2025-08-25 06:33:01','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-25 06:32:43','2025-08-25 06:33:01'),(33,32,'258154','2025-08-25 16:05:18','2025-08-25 15:59:38','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-25 15:59:18','2025-08-25 15:59:38'),(35,32,'627915','2025-08-25 16:07:27','2025-08-25 16:01:42','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-25 16:01:27','2025-08-25 16:01:42'),(36,32,'535419','2025-08-26 12:06:37',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-26 12:00:37','2025-08-26 12:00:37'),(37,32,'603947','2025-08-26 12:15:43',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-26 12:09:43','2025-08-26 12:09:43'),(38,32,'922724','2025-08-26 12:21:54',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-26 12:15:54','2025-08-26 12:15:54'),(39,32,'196260','2025-08-26 12:29:15','2025-08-26 12:23:38','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-26 12:23:15','2025-08-26 12:23:38'),(40,32,'618100','2025-08-26 13:54:03','2025-08-26 13:48:17','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-26 13:48:03','2025-08-26 13:48:17'),(41,32,'287035','2025-08-26 16:36:27','2025-08-26 16:30:58','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-26 16:30:27','2025-08-26 16:30:58'),(42,32,'138946','2025-08-27 01:27:23','2025-08-27 01:21:59','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-27 01:21:23','2025-08-27 01:21:59'),(43,32,'370129','2025-08-27 01:55:29','2025-08-27 01:49:49','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-27 01:49:29','2025-08-27 01:49:49'),(44,32,'195230','2025-08-27 03:37:50','2025-08-27 03:32:11','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-27 03:31:50','2025-08-27 03:32:11'),(45,32,'758850','2025-08-27 12:57:32','2025-08-27 12:52:01','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-27 12:51:32','2025-08-27 12:52:01'),(46,32,'188233','2025-08-27 14:09:56','2025-08-27 14:05:33','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-27 14:03:56','2025-08-27 14:05:33'),(47,32,'109885','2025-08-27 15:25:24','2025-08-27 15:19:43','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-08-27 15:19:24','2025-08-27 15:19:43'),(48,32,'419294','2025-09-04 14:19:58','2025-09-04 14:14:18','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 14:13:58','2025-09-04 14:14:18'),(49,32,'871564','2025-09-04 14:20:43','2025-09-04 14:15:00','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-04 14:14:43','2025-09-04 14:15:00'),(50,32,'310547','2025-09-04 14:22:41','2025-09-04 14:17:02','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-04 14:16:41','2025-09-04 14:17:02'),(51,32,'333414','2025-09-04 14:26:01','2025-09-04 14:20:14','127.0.0.1','Iphone','2025-09-04 14:20:01','2025-09-04 14:20:14'),(52,32,'820590','2025-09-04 14:28:52','2025-09-04 14:23:10','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 14:22:52','2025-09-04 14:23:10'),(53,32,'632537','2025-09-04 14:45:14','2025-09-04 14:39:31','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 14:39:14','2025-09-04 14:39:31'),(54,32,'971695','2025-09-04 14:45:56','2025-09-04 14:40:18','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-04 14:39:56','2025-09-04 14:40:18'),(55,32,'922538','2025-09-04 14:47:17','2025-09-04 14:41:33','127.0.0.1','Iphone','2025-09-04 14:41:17','2025-09-04 14:41:33'),(56,32,'614888','2025-09-04 16:32:52','2025-09-04 16:27:07','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 16:26:52','2025-09-04 16:27:07'),(57,32,'295580','2025-09-04 16:35:33','2025-09-04 16:29:45','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 16:29:33','2025-09-04 16:29:45'),(58,32,'128209','2025-09-04 16:36:14','2025-09-04 16:30:29','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 16:30:14','2025-09-04 16:30:29'),(59,32,'151679','2025-09-04 16:36:44','2025-09-04 16:31:00','127.0.0.1','Iphone','2025-09-04 16:30:44','2025-09-04 16:31:00'),(60,32,'996255','2025-09-04 16:39:43','2025-09-04 16:33:57','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 16:33:43','2025-09-04 16:33:57'),(61,32,'371524','2025-09-04 16:40:31','2025-09-04 16:34:55','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 16:34:31','2025-09-04 16:34:55'),(62,32,'351169','2025-09-04 16:56:10','2025-09-04 16:50:25','127.0.0.1','Iphone X','2025-09-04 16:50:10','2025-09-04 16:50:25'),(63,32,'583721','2025-09-04 16:57:42','2025-09-04 16:52:01','127.0.0.1','Iphone X','2025-09-04 16:51:42','2025-09-04 16:52:01'),(64,32,'304594','2025-09-04 17:03:28','2025-09-04 16:57:46','127.0.0.1','Iphone X','2025-09-04 16:57:28','2025-09-04 16:57:46'),(65,32,'849831','2025-09-04 17:47:56','2025-09-04 17:42:12','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 17:41:56','2025-09-04 17:42:12'),(66,32,'555405','2025-09-04 17:50:10','2025-09-04 17:44:26','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 17:44:10','2025-09-04 17:44:26'),(67,32,'342298','2025-09-04 17:56:56','2025-09-04 17:51:10','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 17:50:56','2025-09-04 17:51:10'),(68,32,'377649','2025-09-04 17:57:45','2025-09-04 17:51:56','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 17:51:45','2025-09-04 17:51:56'),(69,32,'215838','2025-09-04 17:58:25','2025-09-04 17:53:42','127.0.0.1','Iphone X','2025-09-04 17:52:25','2025-09-04 17:53:42'),(70,32,'227305','2025-09-04 18:44:55','2025-09-04 18:39:09','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','2025-09-04 18:38:55','2025-09-04 18:39:09'),(71,32,'839393','2025-09-10 12:17:23','2025-09-10 12:11:46','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-10 12:11:23','2025-09-10 12:11:46'),(72,32,'880737','2025-09-10 14:52:07',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-10 14:46:07','2025-09-10 14:46:07'),(73,32,'647359','2025-09-10 14:59:39',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-10 14:53:39','2025-09-10 14:53:39'),(74,32,'624909','2025-09-10 15:12:17','2025-09-10 15:06:35','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-10 15:06:17','2025-09-10 15:06:35'),(75,32,'860578','2025-09-10 18:19:47','2025-09-10 18:14:54','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-10 18:13:47','2025-09-10 18:14:54'),(76,32,'490159','2025-09-11 01:14:01','2025-09-11 01:08:23','127.0.0.1','Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X) AppleWebKit/603.1.30 (KHTML, like Gecko) Version/17.5 Mobile/15A5370a Safari/602.1','2025-09-11 01:08:01','2025-09-11 01:08:23'),(77,32,'253273','2025-09-11 04:02:31','2025-09-11 03:57:14','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-11 03:56:31','2025-09-11 03:57:14'),(78,32,'653112','2025-09-12 05:35:25','2025-09-12 05:29:48','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-12 05:29:25','2025-09-12 05:29:48'),(79,32,'665328','2025-09-15 08:37:13','2025-09-15 08:31:50','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-15 08:31:13','2025-09-15 08:31:50'),(80,32,'219995','2025-09-17 11:29:04','2025-09-17 11:24:09','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-17 11:23:04','2025-09-17 11:24:09'),(81,32,'812802','2025-09-24 09:16:00','2025-09-24 09:13:29','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-24 09:10:00','2025-09-24 09:13:29'),(82,32,'673388','2025-09-25 10:33:13','2025-09-25 10:28:00','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-09-25 10:27:13','2025-09-25 10:28:00'),(83,32,'127128','2025-10-01 14:46:47','2025-10-01 14:41:12','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36','2025-10-01 14:40:47','2025-10-01 14:41:12'),(84,32,'268061','2025-10-04 12:27:10','2025-10-04 12:23:29','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-04 12:21:10','2025-10-04 12:23:29'),(85,32,'562789','2025-10-05 17:50:43','2025-10-05 17:45:01','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-05 17:44:43','2025-10-05 17:45:01'),(86,32,'159537','2025-10-12 15:16:01','2025-10-12 15:10:19','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-12 15:10:01','2025-10-12 15:10:19'),(87,32,'200546','2025-10-14 15:42:13','2025-10-14 15:36:55','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-14 15:36:13','2025-10-14 15:36:55'),(88,32,'262523','2025-10-15 10:01:47','2025-10-15 09:57:45','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-15 09:55:47','2025-10-15 09:57:45'),(89,32,'116999','2025-10-15 11:02:12','2025-10-15 10:56:27','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-15 10:56:12','2025-10-15 10:56:27'),(90,32,'649988','2025-10-15 11:19:02','2025-10-15 11:13:18','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-15 11:13:02','2025-10-15 11:13:18'),(91,32,'245536','2025-10-15 14:27:02','2025-10-15 14:21:26','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-15 14:21:02','2025-10-15 14:21:26'),(92,32,'690094','2025-10-16 12:25:03','2025-10-16 12:19:21','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-16 12:19:03','2025-10-16 12:19:21'),(93,32,'688923','2025-10-17 07:59:42','2025-10-17 07:54:30','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-17 07:53:42','2025-10-17 07:54:30'),(94,32,'474320','2025-10-21 13:56:12','2025-10-21 13:50:38','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-21 13:50:12','2025-10-21 13:50:38'),(99,32,'175934','2025-10-21 14:06:50','2025-10-21 14:01:08','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-21 14:00:50','2025-10-21 14:01:08'),(102,32,'409546','2025-10-21 14:32:06','2025-10-21 14:26:29','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-21 14:26:06','2025-10-21 14:26:29'),(103,32,'336414','2025-10-21 14:35:08','2025-10-21 14:29:24','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-21 14:29:08','2025-10-21 14:29:24'),(104,43,'871029','2025-10-21 14:38:05','2025-10-21 14:32:26','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-21 14:32:05','2025-10-21 14:32:26'),(105,43,'513813','2025-10-21 14:39:46','2025-10-21 14:34:02','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-21 14:33:46','2025-10-21 14:34:02'),(107,32,'669131','2025-10-22 03:42:48','2025-10-22 03:38:50','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-22 03:36:48','2025-10-22 03:38:50'),(108,32,'143849','2025-10-24 08:59:25','2025-10-24 08:53:53','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-24 08:53:25','2025-10-24 08:53:53'),(109,32,'494325','2025-10-24 09:09:39','2025-10-24 09:03:52','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36','2025-10-24 09:03:39','2025-10-24 09:03:52'),(110,32,'970353','2025-11-08 13:50:58','2025-11-08 13:45:31','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','2025-11-08 13:44:58','2025-11-08 13:45:31'),(111,32,'512652','2025-11-13 12:25:35','2025-11-13 12:19:53','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','2025-11-13 12:19:35','2025-11-13 12:19:53');
/*!40000 ALTER TABLE `two_factor_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `upload_file`
--

DROP TABLE IF EXISTS `upload_file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `upload_file` (
  `upload_id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_size_kb` int NOT NULL,
  `file_type` enum('document','xml','excel','csv','other') NOT NULL,
  `upload_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `approved` tinyint(1) NOT NULL DEFAULT '0',
  `data_type` enum('enrollment','graduation','gender') DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `school_year_id` int DEFAULT NULL,
  `semester_id` int DEFAULT NULL,
  `education_level_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`upload_id`),
  KEY `admin_id` (`admin_id`),
  KEY `fk_campus` (`campus_id`),
  KEY `fk_school_year` (`school_year_id`),
  KEY `fk_semester` (`semester_id`),
  KEY `fk_education_level` (`education_level_id`),
  KEY `fk_program` (`program_id`),
  CONSTRAINT `fk_campus` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`),
  CONSTRAINT `fk_education_level` FOREIGN KEY (`education_level_id`) REFERENCES `dimeducationlevel` (`level_id`),
  CONSTRAINT `fk_program` FOREIGN KEY (`program_id`) REFERENCES `dimprogramtype` (`type_id`),
  CONSTRAINT `fk_semester` FOREIGN KEY (`semester_id`) REFERENCES `dimsemester` (`semester_id`),
  CONSTRAINT `upload_file_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE,
  CONSTRAINT `upload_file_chk_1` CHECK ((`file_size_kb` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=107 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `upload_file`
--

LOCK TABLES `upload_file` WRITE;
/*!40000 ALTER TABLE `upload_file` DISABLE KEYS */;
/*!40000 ALTER TABLE `upload_file` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `upload_file_backup`
--

DROP TABLE IF EXISTS `upload_file_backup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `upload_file_backup` (
  `upload_id` int NOT NULL DEFAULT '0',
  `admin_id` int NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_size_kb` int NOT NULL,
  `file_type` enum('document','xml','excel','csv','other') NOT NULL,
  `upload_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `approved` tinyint(1) NOT NULL DEFAULT '0',
  `data_type` enum('enrollment','graduation','gender') DEFAULT NULL,
  `campus_id` int DEFAULT NULL,
  `school_year_id` int DEFAULT NULL,
  `semester_id` int DEFAULT NULL,
  `education_level_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `upload_file_backup`
--

LOCK TABLES `upload_file_backup` WRITE;
/*!40000 ALTER TABLE `upload_file_backup` DISABLE KEYS */;
INSERT INTO `upload_file_backup` VALUES (80,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 10:05:17',0,'enrollment',5,8,1,1,1,'uploads/pending/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-16 18:05:17','2025-07-06 06:34:44'),(81,2,'Graduation-mid and year end.xlsx',20,'excel','2025-06-16 10:09:59',0,'graduation',5,8,1,1,1,'uploads/pending/Graduation-mid and year end.xlsx','2025-06-16 18:09:59','2025-07-06 06:34:44'),(82,2,'Graduation-mid and year end.xlsx',20,'excel','2025-06-16 10:20:32',1,'graduation',5,8,1,1,1,'private/uploads/Graduation-mid and year end.xlsx','2025-06-16 18:20:32','2025-07-06 06:40:25'),(83,2,'Graduation-mid and year end.xlsx',20,'excel','2025-06-16 10:22:00',1,'graduation',5,10,1,1,1,'private/uploads/Graduation-mid and year end.xlsx','2025-06-16 18:22:00','2025-07-06 06:40:25'),(85,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 10:24:06',1,'enrollment',5,8,1,1,1,'private/uploads/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-16 18:24:06','2025-07-06 06:40:25'),(86,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 10:31:17',1,'enrollment',6,8,1,1,1,'private/uploads/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-16 18:31:17','2025-07-06 06:40:25'),(87,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 13:43:56',1,'enrollment',6,8,1,1,3,'private/uploads/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-16 21:43:56','2025-07-06 06:40:25'),(88,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 13:47:32',0,'enrollment',5,10,2,1,1,'uploads/pending/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-16 21:47:32','2025-07-06 06:34:44'),(97,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 22:53:10',0,'enrollment',6,12,1,1,3,'uploads/pending/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 06:53:10','2025-07-06 06:34:44'),(98,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 22:54:19',0,'enrollment',6,12,1,1,3,'uploads/pending/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 06:54:19','2025-07-06 06:34:44'),(99,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 22:56:46',0,'enrollment',6,13,1,NULL,NULL,'uploads/pending/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 06:56:46','2025-07-06 06:34:44'),(100,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 22:58:18',0,'enrollment',6,13,1,NULL,NULL,'uploads/pending/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 06:58:18','2025-07-06 06:34:44'),(101,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 22:58:50',1,'enrollment',6,13,1,NULL,NULL,'private/uploads/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 06:58:50','2025-07-06 06:40:25'),(102,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 22:59:07',1,'enrollment',6,13,1,NULL,NULL,'private/uploads/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 06:59:07','2025-07-06 06:40:25'),(103,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 23:06:52',1,'enrollment',6,8,1,NULL,NULL,'private/uploads/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 07:06:52','2025-07-06 06:40:25'),(104,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 23:07:55',0,'enrollment',15,16,1,NULL,NULL,'uploads/pending/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 07:07:55','2025-07-06 06:34:44'),(105,2,'Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx',13,'excel','2025-06-16 23:09:14',1,'enrollment',6,15,1,NULL,NULL,'private/uploads/Enrollment-StaMesaADVANCEEDUCTaguigSanJuan.xlsx','2025-06-17 07:09:14','2025-07-06 06:40:25'),(106,2,'Enrollment-Taguig.xlsx',8,'excel','2025-07-19 22:41:26',1,'enrollment',6,11,1,1,1,NULL,'2025-07-20 06:41:26','2025-07-20 06:44:22');
/*!40000 ALTER TABLE `upload_file_backup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `upload_file_new`
--

DROP TABLE IF EXISTS `upload_file_new`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `upload_file_new` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Filename` varchar(255) NOT NULL,
  `Filesize` int NOT NULL,
  `FileType` varchar(255) DEFAULT NULL,
  `CreatedBy` int DEFAULT NULL,
  `CreatedOn` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  KEY `CreatedBy` (`CreatedBy`),
  CONSTRAINT `upload_file_new_ibfk_1` FOREIGN KEY (`CreatedBy`) REFERENCES `admin` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=157 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `upload_file_new`
--

LOCK TABLES `upload_file_new` WRITE;
/*!40000 ALTER TABLE `upload_file_new` DISABLE KEYS */;
INSERT INTO `upload_file_new` VALUES (88,'AlfonsoCaviteTestDemo-2021-2022.xlsx',8132,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 19:43:47'),(89,'BinanLagunaTestDemo-2021-2022.xlsx',8406,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 19:54:08'),(90,'BansudOrientalMindoroTestDemo-2021-2022.xlsx',8436,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 19:58:28'),(91,'CabiaoNuevaEcijaTestDemo-2021-2022.xlsx',8039,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 20:28:56'),(92,'CalauanLagunaTestDemo2021-2022.xlsx',8111,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 20:32:56'),(93,'GeneralLunaQuezonTestDemo-2021-2022.xlsx',8025,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 21:06:09'),(94,'LopezQuezonTestDemo2021-2022.xlsx',8945,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 21:06:21'),(95,'MaragondonCaviteTestDemo-2021-2022.xlsx',8574,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 21:06:34'),(96,'MarivelesBataanTestDemo-2021-2022.xlsx',8724,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-12 21:07:08'),(97,'MulanayQuezonTestDemo-2021-2022.xlsx',8501,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:13:26'),(98,'ParanaqueTestDemo-2021-2022.xlsx',8203,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:13:42'),(99,'Pulilan,BulacanTestDemo-2021-2022.xlsx',8006,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:13:55'),(100,'Quezon CityTestDemo-2021-2022.xlsx',11320,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:14:08'),(101,'Ragay, Camarines SurTestDemo-2021-2022.xlsx',8407,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:14:25'),(102,'SablayanOccidentalMindoroTestDemo-2021-2022.xlsx',8251,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:14:43'),(103,'SanJuanCityTestDemo2021-2022.xlsx',11083,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:14:58'),(104,'SanPedroLaguanTestDemo-2021-2022.xlsx',8309,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:15:12'),(105,'StaMariaBulacanTestDemo2021-2022.xlsx',8352,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-13 00:15:42'),(106,'AlfonsoCaviteTestDemo-2021-2022.xlsx',8132,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-09-15 16:32:32'),(128,'AlfonsoCaviteTestDemo-2021-2022.xlsx',8132,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-01 23:35:47'),(136,'AlfonsoCaviteTestDemo-2021-2022 (1).xlsx',8148,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-01 23:56:51'),(139,'AlfonsoCaviteTestDemo-2021-2022-GenderwithGT.xlsx',8364,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-04 20:51:24'),(140,'AlfonsoCaviteTestDemo-2021-2022-GenderwithGT.xlsx',8364,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-06 01:46:02'),(141,'_Taguig Graduation 2022.xlsx',9351,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-12 23:12:16'),(142,'Taguig Graduation 2024.xlsx',9365,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-12 23:13:53'),(143,'Taguig Graduation 2025.xlsx',9398,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-13 00:19:47'),(144,'Graduation 2021.xlsx',9246,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-13 00:20:02'),(145,'Taguig Graduation 2021.xlsx',9396,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-13 00:20:19'),(146,'Taguig Graduation 2023.xlsx',9369,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-13 00:20:34'),(152,'TaguigCityTestDemo2021-2022.xlsx',8453,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',32,'2025-10-15 22:24:28'),(156,'AlfonsoCaviteTestDemo-2021-2022.xlsx',8132,'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',43,'2025-10-21 22:55:51');
/*!40000 ALTER TABLE `upload_file_new` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_permissions`
--

DROP TABLE IF EXISTS `user_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_permissions` (
  `permission_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `permission_access` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`permission_id`),
  UNIQUE KEY `unique_role_permission` (`role_id`,`permission_access`),
  KEY `role_id` (`role_id`),
  KEY `fk_permission_access` (`permission_access`),
  CONSTRAINT `fk_permission_access` FOREIGN KEY (`permission_access`) REFERENCES `permissions` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_permissions`
--

LOCK TABLES `user_permissions` WRITE;
/*!40000 ALTER TABLE `user_permissions` DISABLE KEYS */;
INSERT INTO `user_permissions` VALUES (1,1,'File_View','2025-04-07 23:58:28','2025-04-07 23:58:28',NULL),(4,1,'File_Edit','2025-04-07 23:58:28','2025-04-07 23:58:28',NULL),(7,1,'File_Delete','2025-04-07 23:58:28','2025-04-08 01:54:14',NULL),(10,1,'File_Approval','2025-04-07 23:58:28','2025-04-07 23:58:28',NULL),(13,1,'File_Upload','2025-04-07 23:58:28','2025-04-07 23:58:28',NULL),(16,1,'RolesAccess','2025-04-07 23:58:28','2025-04-07 23:58:28',NULL),(18,1,'UserAccess','2025-04-07 23:58:28','2025-04-07 23:58:28',NULL),(19,1,'AddCampus','2025-05-26 01:55:26','2025-05-26 01:55:42',NULL),(39,1,'Campus_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(40,1,'SchoolYear_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(41,1,'Semester_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(42,1,'Program_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(43,1,'Template_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(45,1,'File_Validate','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(47,1,'AuditLog_View','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(48,1,'User_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(49,1,'Role_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(50,1,'Permission_Manage','2025-08-12 04:04:49','2025-08-12 04:04:49',NULL),(58,2,'File_View','2025-08-12 06:21:28','2025-08-12 06:21:28',NULL),(59,2,'File_Edit','2025-08-12 06:21:28','2025-08-12 06:21:28',NULL),(60,2,'File_Delete','2025-08-12 06:21:28','2025-08-12 06:21:28',NULL),(61,2,'File_Approval','2025-08-12 06:21:28','2025-08-12 06:21:28',NULL),(62,2,'File_Upload','2025-08-12 06:21:28','2025-08-12 06:21:28',NULL),(63,2,'File_Validate','2025-08-12 06:21:28','2025-08-12 06:21:28',NULL),(64,2,'RolesAccess','2025-08-12 06:21:28','2025-08-12 06:21:28',NULL),(65,4,'File_View','2025-08-12 06:21:35','2025-08-12 06:21:35',NULL),(66,4,'File_Edit','2025-08-12 06:21:35','2025-08-12 06:21:35',NULL),(67,4,'File_Delete','2025-08-12 06:21:35','2025-08-12 06:21:35',NULL),(68,4,'File_Approval','2025-08-12 06:21:35','2025-08-12 06:21:35',NULL),(69,4,'File_Upload','2025-08-12 06:21:35','2025-08-12 06:21:35',NULL),(70,4,'Permission_Manage','2025-08-12 06:21:35','2025-08-12 06:21:35',NULL),(81,3,'Campus_Manage','2025-08-12 08:04:40','2025-08-12 08:04:40',NULL),(82,3,'SchoolYear_Manage','2025-08-12 08:04:40','2025-08-12 08:04:40',NULL),(83,3,'AuditLog_View','2025-08-12 08:04:40','2025-08-12 08:04:40',NULL),(84,3,'User_Manage','2025-08-12 08:04:40','2025-08-12 08:04:40',NULL),(85,3,'Permission_Manage','2025-08-12 08:04:40','2025-08-12 08:04:40',NULL);
/*!40000 ALTER TABLE `user_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `admin_id` int DEFAULT NULL,
  `role_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `admin_id` (`admin_id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_ibfk_3` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_chk_1` CHECK ((((`user_id` is not null) and (`admin_id` is null)) or ((`admin_id` is not null) and (`user_id` is null))))
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (24,NULL,26,1,'2025-05-31 23:55:36'),(29,NULL,32,1,'2025-06-16 20:25:48'),(30,NULL,33,1,'2025-08-05 21:52:02'),(42,NULL,43,1,'2025-10-21 14:31:16');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'jbilog021@gmail.com','0000','Doe','John','2025-04-07 21:38:37','2025-04-07 21:38:59'),(9,'jjbilog60@gmail.com','$2y$12$08LJifbxSgYWbS4lx8aqheEmY3SuKaP1lj0D4ajUE8SbU.DVCaS5a','Pain','Me','2025-05-18 18:45:55','2025-05-18 18:45:55'),(11,'desune201210@gmail.com','$2y$12$A5csePJbW1FiM.ICR1.swuksK6nxlFMt3DJbw.TBSKHVnDXENyuqm','Ridgerator','Ref','2025-05-18 22:21:13','2025-05-18 22:21:13'),(16,'tryagain@example.com','$2y$12$ni5tj2XX64hIrt1dmZ5ypex1X6MgJcOvdVRNlVAgCDMxM1j8YDAyK','Luffy','John','2025-05-25 18:24:33','2025-05-25 18:24:33'),(17,'tryout@example.com','$2y$12$q5t5Nsk.KMISwVTHH88dSuB.Hz3a2vtDPJTyA0Dzne7N9sZ43Ou/q','Luffy','John','2025-05-25 19:26:38','2025-05-25 19:26:38'),(18,'gwynethannemalanum69@gmail.com','$2y$12$yWLZzWPhPafP4SS0cpjLyOuphlWxwfm.vPaW2F4b35UrNu0H0E3ui','Malanum','Gwyneth','2025-05-31 23:55:36','2025-05-31 23:55:36');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `year_levels`
--

DROP TABLE IF EXISTS `year_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `year_levels` (
  `year_level_id` int NOT NULL AUTO_INCREMENT,
  `year_level` varchar(20) NOT NULL,
  PRIMARY KEY (`year_level_id`),
  UNIQUE KEY `year_level` (`year_level`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `year_levels`
--

LOCK TABLES `year_levels` WRITE;
/*!40000 ALTER TABLE `year_levels` DISABLE KEYS */;
INSERT INTO `year_levels` VALUES (1,'1st Year'),(2,'2nd Year'),(6,'N/A');
/*!40000 ALTER TABLE `year_levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Final view structure for view `current_enrollment_forecasts`
--

/*!50001 DROP VIEW IF EXISTS `current_enrollment_forecasts`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `current_enrollment_forecasts` AS select `ef`.`id` AS `id`,`ef`.`program_id` AS `program_id`,`ef`.`campus_id` AS `campus_id`,`ef`.`forecast_period` AS `forecast_period`,`ef`.`forecast_type` AS `forecast_type`,`ef`.`predicted_enrollment` AS `predicted_enrollment`,`ef`.`confidence_interval_low` AS `confidence_interval_low`,`ef`.`confidence_interval_high` AS `confidence_interval_high`,`ef`.`prediction_confidence` AS `prediction_confidence`,`ef`.`model_accuracy` AS `model_accuracy`,`ef`.`trend_strength` AS `trend_strength`,`ef`.`seasonal_factor` AS `seasonal_factor`,`ef`.`base_data_points` AS `base_data_points`,`ef`.`model_parameters` AS `model_parameters`,`ef`.`created_at` AS `created_at`,`ef`.`forecast_date` AS `forecast_date`,`ef`.`model_version` AS `model_version`,`p`.`Name` AS `program_name`,`c`.`campus_name` AS `campus_name` from ((`enrollment_forecasts` `ef` join `programs` `p` on((`ef`.`program_id` = `p`.`Id`))) join `campuses` `c` on((`ef`.`campus_id` = `c`.`campus_id`))) where (`ef`.`forecast_date` >= curdate()) order by `ef`.`prediction_confidence` desc,`ef`.`forecast_date` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `device_activity_summary`
--

/*!50001 DROP VIEW IF EXISTS `device_activity_summary`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `device_activity_summary` AS select `atd`.`admin_id` AS `admin_id`,`atd`.`device_fingerprint` AS `device_fingerprint`,`atd`.`device_name` AS `device_name`,`atd`.`trust_score` AS `trust_score`,`atd`.`risk_level` AS `risk_level`,`atd`.`last_used_at` AS `last_used_at`,count(`dvl`.`id`) AS `total_activities`,count((case when (`dvl`.`created_at` >= (now() - interval 7 day)) then 1 end)) AS `activities_last_7_days`,count((case when (`dvl`.`created_at` >= (now() - interval 30 day)) then 1 end)) AS `activities_last_30_days` from (`admin_trusted_devices` `atd` left join `device_verification_logs` `dvl` on(((`atd`.`admin_id` = `dvl`.`admin_id`) and (`atd`.`device_fingerprint` = `dvl`.`device_fingerprint`)))) group by `atd`.`id`,`atd`.`admin_id`,`atd`.`device_fingerprint`,`atd`.`device_name`,`atd`.`trust_score`,`atd`.`risk_level`,`atd`.`last_used_at` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `high_risk_devices`
--

/*!50001 DROP VIEW IF EXISTS `high_risk_devices`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `high_risk_devices` AS select `atd`.`id` AS `id`,`atd`.`admin_id` AS `admin_id`,`atd`.`device_fingerprint` AS `device_fingerprint`,`atd`.`device_name` AS `device_name`,`atd`.`browser` AS `browser`,`atd`.`platform` AS `platform`,`atd`.`ip_address` AS `ip_address`,`atd`.`user_agent` AS `user_agent`,`atd`.`is_trusted` AS `is_trusted`,`atd`.`verification_token` AS `verification_token`,`atd`.`verified_at` AS `verified_at`,`atd`.`last_used_at` AS `last_used_at`,`atd`.`created_at` AS `created_at`,`atd`.`updated_at` AS `updated_at`,`atd`.`expires_at` AS `expires_at`,`atd`.`trust_score` AS `trust_score`,`atd`.`risk_level` AS `risk_level`,`atd`.`last_risk_assessment` AS `last_risk_assessment`,`atd`.`device_reputation` AS `device_reputation`,`atd`.`security_violations` AS `security_violations`,`atd`.`login_frequency_score` AS `login_frequency_score`,`atd`.`geographic_consistency_score` AS `geographic_consistency_score`,`atd`.`behavioral_score` AS `behavioral_score`,`a`.`first_name` AS `first_name`,`a`.`last_name` AS `last_name`,`a`.`email` AS `email` from (`admin_trusted_devices` `atd` join `admin` `a` on((`atd`.`admin_id` = `a`.`admin_id`))) where ((`atd`.`risk_level` in ('HIGH','CRITICAL')) or (`atd`.`trust_score` < 30) or (`atd`.`security_violations` > 3)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `latest_performance_indicators`
--

/*!50001 DROP VIEW IF EXISTS `latest_performance_indicators`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `latest_performance_indicators` AS select `pi`.`id` AS `id`,`pi`.`program_id` AS `program_id`,`pi`.`campus_id` AS `campus_id`,`pi`.`school_year_id` AS `school_year_id`,`pi`.`semester_id` AS `semester_id`,`pi`.`indicator_type` AS `indicator_type`,`pi`.`severity` AS `severity`,`pi`.`metric_category` AS `metric_category`,`pi`.`title` AS `title`,`pi`.`description` AS `description`,`pi`.`recommendation` AS `recommendation`,`pi`.`threshold_value` AS `threshold_value`,`pi`.`actual_value` AS `actual_value`,`pi`.`deviation_percentage` AS `deviation_percentage`,`pi`.`created_at` AS `created_at`,`pi`.`resolved_at` AS `resolved_at`,`pi`.`status` AS `status`,`p`.`Name` AS `program_name`,`c`.`campus_name` AS `campus_name`,`sy`.`school_year` AS `school_year` from (((`performance_indicators` `pi` join `programs` `p` on((`pi`.`program_id` = `p`.`Id`))) join `campuses` `c` on((`pi`.`campus_id` = `c`.`campus_id`))) left join `school_years` `sy` on((`pi`.`school_year_id` = `sy`.`school_year_id`))) where (`pi`.`status` = 'active') order by `pi`.`created_at` desc */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `statistical_summary`
--

/*!50001 DROP VIEW IF EXISTS `statistical_summary`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `statistical_summary` AS select `sac`.`id` AS `id`,`sac`.`program_id` AS `program_id`,`sac`.`campus_id` AS `campus_id`,`sac`.`school_year_id` AS `school_year_id`,`sac`.`analysis_scope` AS `analysis_scope`,`sac`.`stat_type` AS `stat_type`,`sac`.`metric_name` AS `metric_name`,`sac`.`sample_size` AS `sample_size`,`sac`.`mean_value` AS `mean_value`,`sac`.`median_value` AS `median_value`,`sac`.`mode_value` AS `mode_value`,`sac`.`std_deviation` AS `std_deviation`,`sac`.`variance_value` AS `variance_value`,`sac`.`skewness` AS `skewness`,`sac`.`kurtosis` AS `kurtosis`,`sac`.`min_value` AS `min_value`,`sac`.`max_value` AS `max_value`,`sac`.`quartile_1` AS `quartile_1`,`sac`.`quartile_3` AS `quartile_3`,`sac`.`coefficient_variation` AS `coefficient_variation`,`sac`.`outliers_count` AS `outliers_count`,`sac`.`distribution_type` AS `distribution_type`,`sac`.`correlation_coefficient` AS `correlation_coefficient`,`sac`.`r_squared` AS `r_squared`,`sac`.`p_value` AS `p_value`,`sac`.`calculation_date` AS `calculation_date`,`sac`.`data_period_start` AS `data_period_start`,`sac`.`data_period_end` AS `data_period_end`,`sac`.`created_at` AS `created_at`,`sac`.`updated_at` AS `updated_at`,`p`.`Name` AS `program_name`,`c`.`campus_name` AS `campus_name`,`sy`.`school_year` AS `school_year` from (((`statistical_analysis_cache` `sac` join `programs` `p` on((`sac`.`program_id` = `p`.`Id`))) join `campuses` `c` on((`sac`.`campus_id` = `c`.`campus_id`))) left join `school_years` `sy` on((`sac`.`school_year_id` = `sy`.`school_year_id`))) where (`sac`.`calculation_date` >= (curdate() - interval 1 year)) order by `sac`.`calculation_date` desc */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-14 10:16:47
