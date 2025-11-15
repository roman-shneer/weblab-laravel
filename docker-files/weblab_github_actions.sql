-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: weblab
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.34-MariaDB-1:10.4.34+maria~ubu2004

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
-- Table structure for table `____settings`
--
USE `weblab_test`;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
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
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (8,'0001_01_01_000000_create_users_table',1),(9,'0001_01_01_000001_create_cache_table',1),(10,'0001_01_01_000002_create_jobs_table',1),(11,'2025_04_24_125745_create_tasks_table',1),(12,'2025_11_11_121329_create_permission_tables',2),(13,'2025_11_11_122103_create_role_user_table',3),(14,'2025_11_11_122655_create_role_user_table',4),(15,'2025_11_11_134723_create_prints_table',5),(16,'2025_11_14_131837_create_settings_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'edit users','web','2025-11-11 12:40:40','2025-11-11 12:40:40');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prints`
--

DROP TABLE IF EXISTS `prints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `prints` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `parents` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prints`
--

LOCK TABLES `prints` WRITE;
/*!40000 ALTER TABLE `prints` DISABLE KEYS */;
INSERT INTO `prints` VALUES (1,'test2','','2025-11-05','1/6917319baacb2.png','2',1,0),(2,'test','','2025-11-05','1/6917319c47d3b.png','0',1,0),(3,'test2','','2025-11-05','1/6917319c4b25d.png','4',1,0),(4,'test','','2025-11-05','1/69174128a0a20.png','1',1,0),(5,'test2','','2025-11-05','1/6917319c56c58.jpeg','6',1,0),(6,'test','','2025-11-05','1/6917319c5ac82.png','1',1,0),(7,'test2','','2025-11-05','1/691740bda331d.png','8',1,0),(8,'test','','2025-11-05','1/6917319c626c5.png','1',1,0),(9,'cccc','','2025-11-15','1/69188026cc963.png','0',1,0),(10,'cxxxxx','','2025-11-15','1/691880b216703.png','9',1,0),(11,'ssss','','2025-11-15','1/691880f6548ea.png','10',1,0),(12,'eeeee','','2025-11-15','1/691882eaed54b.png','11',1,0),(13,'hjhjhjh','','2025-11-15','1/69188324eb038.png','12',1,0),(18,'ssss','','2025-11-15','1/6918896e3feef.png','13',1,0),(19,'xxx','','2025-11-15','1/691889ca3f466.png','18',1,0),(20,'zzxzz','','2025-11-15','1/691889dd196cf.png','19',1,0),(21,'lpplpl','','2025-11-15','1/691889f128ccf.png','20',1,0),(22,'hhhhh','','2025-11-15','1/69188a3c9bbab.png','21',1,0),(23,'kjlhkhkj','','2025-11-15','1/69188a48ae6ac.png','22',1,0),(24,'kkkk','','2025-11-15','1/69188a5f4eaec.png','23',1,0),(25,'kkk','','2025-11-15','1/69188a8286ab9.png','19',1,0),(26,'sss','','2025-11-15','1/69188a923c512.png','25',1,0),(27,'kkk','','2025-11-15','1/69188aa71ebb7.png','26',1,0),(28,'kk','','2025-11-15','1/69188ab750266.png','27',1,0),(29,'jjj','','2025-11-15','1/69188ac3a368b.png','22',1,0),(30,'kk','','2025-11-15','1/69188ad6e789d.png','21',1,0),(31,'jj','','2025-11-15','1/69188ae73bc43.png','30',1,0);
/*!40000 ALTER TABLE `prints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,2);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `role_user_role_id_foreign` (`role_id`),
  KEY `role_user_user_id_foreign` (`user_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES (5,2,1,NULL,NULL),(6,2,1,NULL,NULL),(7,2,1,NULL,NULL),(8,2,1,NULL,NULL),(9,2,1,NULL,NULL);
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (2,'admin','web','2025-11-11 12:40:11','2025-11-11 12:40:11');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('nBc8edYu5zc9ZHpoNLQuiHnBTU3GJmO93p6QWR4n',1,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiMGZrZ2k4TDBDaGE5YVBldjJkNVdsQzBxQmhZNzNuVHEwQmNUaGhVSiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjIzOiJodHRwOi8vbG9jYWxob3N0L3ByaW50cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzYzMjExNjY3O319',1763216865),('omKTQt1xYAKB0VfxkaDEmEHdYk7VVM3Wt4kbWxAT',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoicGVUbVpzT0ZmMlZqeURaQTBUUFE5UWVER0JJSnFVNExwM3hEYlhwZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1763211634);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT, 
  `setting_key` varchar(255) NOT NULL,
  `setting_value` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,3,'user_quota','10'),(2,1,'user_quota','1');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `exp_number` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `status` int(255) NOT NULL,
  `source` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=457 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
INSERT INTO `tasks` VALUES (18,1,'CM','Cordyceps Militaris',1,'C20 dry 4.02',1,'2025-03-07 11:00:00','2025-05-17 14:02:35'),(19,2,'CM','Cordyceps Militaris',1,'C20 dry 4.02',1,'2025-03-07 11:02:00','2025-05-17 14:02:35'),(20,8,'BO','Blue Oysten',1,'BO8.1',1,'2025-03-07 11:08:00','2025-05-17 14:02:35'),(21,9,'BO','Blue Oysten',1,'BO8.1',1,'2025-03-07 11:08:00','2025-05-17 14:02:35'),(22,13,'CM','Cordyceps Militaris\nCx1501 liquid',1,'Cx1501 liquid',1,'2025-03-07 11:09:00','2025-05-17 14:02:35'),(23,20,'SM','Shimagy from shop yagur',1,'shop',1,'2025-03-10 11:11:00','2025-05-17 14:02:35'),(24,24,'LM','Lione Mage liquid big box',1,'0',1,'2025-03-10 11:12:00','2025-05-17 14:02:35'),(25,7,'SH','Shakti dry but dead',1,'SH22.07',1,'2025-03-10 11:14:00','2025-05-17 14:02:35'),(26,26,'SH','Shakti dry',1,'SH22.07',1,'2025-03-10 11:14:00','2025-05-17 14:02:35'),(27,27,'SM','Shimagy liquid',1,'20',1,'2025-03-10 11:15:00','2025-05-17 14:02:35'),(28,28,'SM','Shimagy dry',1,'20',1,'2025-03-14 11:15:00','2025-05-17 14:02:35'),(29,31,'SM','Shimagy dry',1,'20',1,'2025-03-14 11:15:00','2025-05-17 14:02:35'),(30,32,'SM','Shimagy dry',1,'20',1,'2025-03-14 11:15:00','2025-05-17 14:02:35'),(32,37,'SM','Shimagy dry from box',1,'shop',1,'2025-03-14 11:17:00','2025-05-17 14:02:35'),(33,39,'CM','Cordyceps Militaris',1,'C20 402',1,'2025-03-14 11:19:00','2025-05-17 14:02:35'),(34,40,'CM','Cordyceps Militaris',1,'C20 402',1,'2025-03-14 11:19:00','2025-05-17 14:02:35'),(35,41,'CM','Cordyceps Militaris liquid',1,'C20',1,'2025-03-14 11:40:00','2025-05-17 14:02:35'),(36,42,'CM','Cordyceps Militaris liquid',1,'C20',1,'2025-03-14 11:40:00','2025-05-17 14:02:35'),(38,34,'CM','Cordyceps Militaris dry',1,'CM402',1,'2025-03-14 11:42:00','2025-05-17 14:02:35'),(39,44,'CM','Cordyceps Militaris liquid',1,'Cx middle',1,'2025-03-14 11:44:00','2025-05-17 14:02:35'),(40,46,'CM','Cordyceps Militaris liquid',1,'Cb middle',1,'2025-03-14 11:45:00','2025-05-17 14:02:35'),(41,48,'SH','Shakti dry',1,'SH227',1,'2025-03-14 11:46:00','2025-05-17 14:02:35'),(42,49,'CM','Cordyceps Militaris soup:(Glucosa 1ml, Cornflor 1ts, MgS0.5ts, UreaNitro0.5ts)\n+dry 43,45',1,'C20,43.45',1,'2025-03-14 11:47:00','2025-05-17 14:02:35'),(43,50,'CM','Cordyceps Militaris soup:(Glucosa 1ml, Cornflor 1ts, MgS0.5ts, UreaNitro0.5ts)\n+dry 43',1,'C20,43',1,'2025-03-14 11:50:00','2025-05-17 14:02:35'),(44,51,'CM','Cordyceps Militaris soup:(Glucosa 1ml, Cornflor 1ts, MgS0.5ts, UreaNitro0.5ts)',1,'C20',1,'2025-03-27 11:52:00','2025-05-17 14:02:35'),(45,52,'CM','Cordyceps Militaris soup:(Glucosa 1ml, Cornflor 1ts, MgS0.5ts, UreaNitro0.5ts)',1,'C20 middle liquid',1,'2025-05-15 11:55:00','2025-05-17 14:02:35'),(46,53,'SM','Shimagy PFTek , soup:(Glucosa 1ml, Cornflor 1ts, MgS0.5ts, UreaNitro0.5ts)',1,'shop',1,'2025-04-02 11:56:00','2025-05-17 14:02:35'),(47,23,'HB','HillyBilly dry',1,'19',1,'2025-04-02 12:00:00','2025-05-17 14:02:35'),(48,4,'HB','HillyBilly dry',1,'19',1,'2025-04-02 12:00:00','2025-05-17 14:02:35'),(49,22,'HB','HillyBilly dry',1,'19',1,'2025-04-02 12:00:00','2025-05-17 14:02:35'),(50,18,'HB','HillyBilly dry',1,'19',1,'2025-04-02 12:00:00','2025-05-17 14:02:35'),(51,54,'HB','HillyBilly dry',1,'19',1,'2025-04-02 12:00:00','2025-05-17 14:02:35'),(52,55,'HB','HillyBilly dry',1,'19',1,'2025-04-02 12:00:00','2025-05-17 14:02:35'),(53,25,'HB','HillyBilly dry',1,'19',1,'2025-04-02 12:00:00','2025-05-17 14:02:35'),(55,56,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(56,57,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(57,30,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(58,38,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(59,29,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(60,59,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(61,61,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(62,62,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(63,12,'SH','Shakti liquid 227',1,'SH227',1,'2025-04-07 12:05:00','2025-05-17 14:02:35'),(64,17,'CM','Cordyceps Militaris',1,'51',1,'2025-04-11 12:08:00','2025-05-17 14:02:35'),(65,50,'CM','Not remember, but exp. terminated',3,'C20,43',1,'2025-04-11 09:00:00','2025-05-17 14:02:35'),(66,50,'CM','Cordyceps Militaris terminated',4,'C20,43',1,'2025-04-11 11:00:00','2025-05-17 14:02:35'),(67,50,'SM','Shimagy',1,'35,36,38',1,'2025-04-11 12:15:00','2025-05-17 14:02:35'),(68,63,'SH','Shakti',1,'7',1,'2025-05-06 12:17:00','2025-05-17 14:02:35'),(69,7,'SH','Shakti',1,'7',1,'2025-05-06 12:17:00','2025-05-17 14:02:35'),(70,64,'SH','Shakti',1,'7',1,'2025-05-06 12:17:00','2025-05-17 14:02:35'),(71,65,'SH','Shakti',1,'7',1,'2025-05-06 12:17:00','2025-05-17 14:02:35'),(74,7,'SH','',2,'7',1,'2025-05-12 11:08:00','2025-05-17 14:02:35'),(75,7,'SH','',4,'7',1,'2025-05-13 11:09:00','2025-05-17 14:02:35'),(76,7,'SH','',4,'7',1,'2025-05-13 11:55:00','2025-05-17 14:02:35'),(77,7,'SH','',4,'7',1,'2025-05-13 11:55:00','2025-05-17 14:02:35'),(78,7,'SH','Shakti\nThis is long text\nThis is long text',4,'7',1,'2025-05-13 11:55:00','2025-05-17 14:02:35'),(79,7,'SH','Shakti\nThis is long text\nThis is long text\nthis is long text',4,'7',1,'2025-05-13 11:56:00','2025-05-17 14:02:35'),(80,7,'HW','Hawai',1,'E',1,'2025-05-14 13:12:00','2025-05-17 14:02:35'),(81,66,'HW','Hawai',1,'e',1,'2025-05-14 13:14:00','2025-05-17 14:02:35'),(82,45,'HW','Hawai',1,'e',1,'2025-05-14 13:14:00','2025-05-17 14:02:35'),(83,12,'SH','Infected',6,'SH227',1,'2025-05-13 13:14:00','2025-05-17 14:02:35'),(84,12,'BU','Burma',1,'E',1,'2025-05-14 13:15:00','2025-05-17 14:02:35'),(85,67,'BU','Burma',1,'E',1,'2025-05-14 13:15:00','2025-05-17 14:02:35'),(86,68,'BU','Burma',1,'E',1,'2025-05-14 13:15:00','2025-05-17 14:02:35'),(87,56,'SH','Infected',6,'SH227',1,'2025-05-13 13:16:00','2025-05-17 14:02:35'),(88,56,'TPL','Tapalpa spores',1,'E',1,'2025-05-14 13:16:00','2025-05-17 14:02:35'),(89,69,'TPL','Tapalpa spores',1,'E',1,'2025-05-14 13:17:00','2025-05-17 14:02:35'),(90,70,'TPL','Tapalpa spores',1,'E',1,'2025-05-14 13:17:00','2025-05-17 14:02:35'),(91,71,'TPL','Tapalpa spores',1,'E',1,'2025-05-14 13:17:00','2025-05-17 14:02:35'),(92,72,'TPL','Tapalpa spores',1,'E',1,'2025-05-14 13:17:00','2025-05-17 14:02:35'),(93,1,'what ever','test test',1,'test',2,'2025-05-14 18:22:00','2025-05-14 18:22:00'),(94,63,'SH','Used for inoculation',6,'7',1,'2025-05-18 10:58:00','2025-05-18 10:58:00'),(95,73,'SH','Shakti',1,'63',1,'2025-05-14 11:03:00','2025-05-14 11:03:00'),(96,74,'SH','Shakti',1,'63',1,'2025-05-14 11:04:00','2025-05-14 11:04:00'),(97,75,'CM','Cordyceps Militaries liquid, beer',1,'C middle',1,'2025-05-18 19:38:00','2025-05-18 19:38:00'),(98,76,'CM','Cordyceps Militaries liquid, liquid culture, beer+rice',1,'C middle',1,'2025-05-18 19:39:00','2025-05-18 19:39:00'),(99,35,'BUR','Burma spores',1,'E',1,'2025-05-19 12:11:00','2025-05-19 12:11:00'),(100,36,'BUR','Burma spores',1,'E',1,'2025-05-19 12:12:00','2025-05-19 12:12:00'),(101,38,'SH','Infected',6,'SH227',1,'2025-05-17 12:13:00','2025-05-17 12:13:00'),(102,38,'BUR','Burma',1,'E',1,'2025-05-19 12:13:00','2025-05-19 12:13:00'),(103,58,'BUR','Burma',1,'E',1,'2025-05-19 12:14:00','2025-05-19 12:14:00'),(104,77,'BUR','Burma',1,'E',1,'2025-05-19 12:15:00','2025-05-19 12:15:00'),(105,13,'CM','No effect',3,'Cx1501 liquid',1,'2025-05-22 07:55:00','2025-05-22 07:55:00'),(106,13,'CM','Infected',4,'Cx1501 liquid',1,'2025-05-22 07:55:00','2025-05-22 07:55:00'),(107,57,'SH','No effect',3,'SH227',1,'2025-05-22 07:56:00','2025-05-22 07:56:00'),(108,62,'SH','No effect',3,'SH227',1,'2025-05-22 07:57:00','2025-05-22 07:57:00'),(109,29,'SH','No effect',3,'SH227',1,'2025-05-22 07:57:00','2025-05-22 07:57:00'),(110,25,'HB','No effect',3,'19',1,'2025-05-22 07:58:00','2025-05-22 07:58:00'),(111,1,'CM','No effect',3,'C20 dry 4.02',1,'2025-05-22 07:58:00','2025-05-22 07:58:00'),(112,30,'SH','Blue inf',2,'SH227',1,'2025-05-22 07:59:00','2025-05-22 07:59:00'),(113,23,'HB','No effect',3,'19',1,'2025-05-22 08:00:00','2025-05-22 08:00:00'),(114,25,'HB','',6,'19',1,'2025-05-22 08:11:00','2025-05-22 08:11:00'),(115,57,'SH','',6,'SH227',1,'2025-05-22 08:11:00','2025-05-22 08:11:00'),(116,23,'HB','',6,'19',1,'2025-05-22 08:12:00','2025-05-22 08:12:00'),(117,62,'SH','',6,'SH227',1,'2025-05-22 08:12:00','2025-05-22 08:12:00'),(118,1,'CM','',6,'C20 dry 4.02',1,'2025-05-22 08:12:00','2025-05-22 08:12:00'),(119,30,'SH','',6,'SH227',1,'2025-05-22 08:13:00','2025-05-22 08:13:00'),(120,29,'SH','',6,'SH227',1,'2025-05-22 08:13:00','2025-05-22 08:13:00'),(121,75,'CM','Infected',2,'C middle',1,'2025-05-23 14:25:00','2025-05-23 14:25:00'),(122,75,'CM','',6,'C middle',1,'2025-05-23 14:41:00','2025-05-23 14:41:00'),(123,75,'TPL','Tapalpa dry',1,'71',1,'2025-05-28 08:38:00','2025-05-28 05:44:12'),(124,71,'TPL','Moved to 75',6,'E',1,'2025-05-28 08:39:00','2025-05-28 08:39:00'),(125,49,'CM','',3,'C20,43.45',1,'2025-05-30 09:26:00','2025-05-30 09:26:00'),(126,49,'TPL','Tapalpa dry',1,'69',1,'2025-05-30 09:26:00','2025-05-30 09:26:00'),(127,78,'TPL','Tapalpa dry',1,'72',1,'2025-05-30 09:27:00','2025-05-30 09:27:00'),(128,69,'TPL','Fishied good',6,'E',1,'2025-05-30 09:28:00','2025-05-30 09:28:00'),(129,72,'TPL','Finished good',6,'E',1,'2025-05-30 09:28:00','2025-05-30 09:28:00'),(130,57,'TPL','Tapalpa dry',1,'56',1,'2025-05-30 09:29:00','2025-05-30 09:29:00'),(131,25,'TPL','Tapalpa dry',1,'56',1,'2025-05-30 09:30:00','2025-05-30 09:30:00'),(132,30,'LM','Lions Mane dry',1,'LM dry',1,'2025-06-05 20:16:00','2025-06-05 20:16:00'),(133,62,'LM','Lions Mane dry',1,'LM dry',1,'2025-06-05 20:17:00','2025-06-05 20:17:00'),(134,29,'LM','Lions Mane dry',1,'LM',1,'2025-06-05 20:17:00','2025-06-05 20:17:00'),(135,71,'LM','Lions Mane dry',1,'LM dry',1,'2025-06-05 20:18:00','2025-06-05 20:18:00'),(136,1,'LM','Lions Mane dry',1,'Lm',1,'2025-06-05 20:19:00','2025-06-05 20:19:00'),(137,23,'BUR','Burma spores',1,'E',1,'2025-06-06 16:33:00','2025-06-06 16:33:00'),(138,79,'BUR','Burma spores',1,'E',1,'2025-06-06 16:33:00','2025-06-06 16:33:00'),(139,70,'TPL','Infected',2,'E',1,'2025-06-08 07:35:00','2025-06-08 07:35:00'),(140,80,'TPL','Tapalpa dry',1,'57',1,'2025-06-09 20:37:00','2025-06-09 20:37:00'),(141,57,'TPL','Moved to 80',6,'56',1,'2025-06-09 20:38:00','2025-06-09 20:38:00'),(142,81,'TPL','Tapalpa dry',1,'56',1,'2025-06-09 20:38:00','2025-06-09 20:38:00'),(143,56,'TPL','Moved to 81',6,'E',1,'2025-06-09 20:39:00','2025-06-09 20:39:00'),(144,74,'SH','',2,'63',1,'2025-06-15 20:22:00','2025-06-15 20:22:00'),(145,74,'BUR','Burma dry',1,'77',1,'2025-06-15 20:22:00','2025-06-15 20:22:00'),(146,77,'BUR','Inoculated 74',6,'E',1,'2025-06-15 20:23:00','2025-06-15 20:23:00'),(147,25,'TPL','Large box from small 25',1,'56',1,'2025-06-15 20:24:00','2025-06-15 20:24:00'),(148,71,'LM','Worms',2,'LM dry',1,'2025-06-21 11:51:00','2025-06-21 11:51:00'),(149,71,'LM','',4,'LM dry',1,'2025-06-21 11:51:00','2025-06-21 11:51:00'),(150,79,'BUR','',2,'E',1,'2025-06-21 11:52:00','2025-06-21 11:52:00'),(151,79,'BUR','',4,'E',1,'2025-06-21 11:52:00','2025-06-21 11:52:00'),(152,74,'SH','',2,'63',1,'2025-06-22 11:45:00','2025-06-22 11:45:00'),(153,74,'SH','',4,'63',1,'2025-06-22 11:45:00','2025-06-22 11:45:00'),(154,82,'BUR','Burma',1,'77',1,'2025-06-23 11:36:00','2025-06-23 11:36:00'),(155,83,'BUR','Burma',1,'36',1,'2025-06-23 11:37:00','2025-06-23 11:37:00'),(156,36,'BUR','',6,'E',1,'2025-06-23 11:37:00','2025-06-23 11:37:00'),(157,84,'BUR','Burma',1,'68',1,'2025-06-25 16:46:00','2025-06-25 16:46:00'),(158,57,'BUR','Burma',1,'68',1,'2025-06-25 19:17:00','2025-06-25 19:17:00'),(159,85,'BUR','Burma',1,'68',1,'2025-06-25 19:17:00','2025-06-25 19:17:00'),(160,65,'SH','',2,'7',1,'2025-06-27 17:41:00','2025-06-27 17:41:00'),(161,65,'SH','',6,'7',1,'2025-06-27 17:41:00','2025-06-27 17:41:00'),(162,80,'TPL','',2,'57',1,'2025-06-27 17:41:00','2025-06-27 17:41:00'),(163,80,'TPL','',6,'57',1,'2025-06-27 17:41:00','2025-06-27 17:41:00'),(164,30,'LM','',2,'LM dry',1,'2025-06-27 18:39:00','2025-06-27 18:39:00'),(165,30,'LM','',4,'LM dry',1,'2025-06-27 18:39:00','2025-06-27 18:39:00'),(166,36,'CM','Cordyceps Militaries',1,'51',1,'2025-06-27 18:41:00','2025-06-27 18:41:00'),(167,86,'CM','Cordyceps Militaries',1,'76',1,'2025-06-27 18:43:00','2025-06-27 18:43:00'),(168,82,'BUR','Detected infection',5,'77',1,'2025-06-29 09:36:00','2025-06-29 09:36:00'),(169,25,'TPL','Detected infection',5,'56',1,'2025-06-29 09:36:00','2025-06-29 09:36:00'),(170,46,'CM','',6,'Cb middle',1,'2025-07-03 10:38:00','2025-07-03 10:38:00'),(171,41,'CM','',6,'C20',1,'2025-07-03 10:38:00','2025-07-03 10:38:00'),(172,87,'CM','Cordyceps Militaries',1,'46,41',1,'2025-07-03 10:39:00','2025-07-03 10:39:00'),(173,84,'BUR','Infected',4,'68',1,'2025-07-07 14:46:00','2025-07-07 14:46:00'),(174,56,'TPL','',4,'E',1,'2025-07-08 08:38:00','2025-07-08 08:38:00'),(175,77,'BUR','',4,'E',1,'2025-07-08 08:38:00','2025-07-08 08:38:00'),(176,25,'TPL','',2,'56',1,'2025-07-08 10:29:00','2025-07-08 10:29:00'),(177,80,'TPL','',2,'25',1,'2025-07-08 10:30:00','2025-07-08 10:30:00'),(178,86,'CM','',2,'76',1,'2025-07-10 12:44:00','2025-07-10 12:44:00'),(179,86,'CM','',4,'76',1,'2025-07-10 12:44:00','2025-07-10 12:44:00'),(180,36,'CM','',2,'51',1,'2025-07-10 12:46:00','2025-07-10 12:46:00'),(181,36,'CM','',4,'51',1,'2025-07-10 12:46:00','2025-07-10 12:46:00'),(182,51,'CM','',4,'C20',1,'2025-07-10 12:51:00','2025-07-10 12:51:00'),(183,76,'CM','',4,'C middle',1,'2025-07-10 12:52:00','2025-07-10 12:52:00'),(184,69,'TPL','',4,'E',1,'2025-07-10 12:58:00','2025-07-10 12:58:00'),(185,72,'LM','Lions Mane',1,'Dry cut',1,'2025-07-10 13:14:00','2025-07-10 13:14:00'),(186,63,'LM','Lions Mane',1,'Dry cut',1,'2025-07-10 13:14:00','2025-07-10 13:14:00'),(187,88,'LM','Lions Mane',1,'Dry cut',1,'2025-07-10 13:16:00','2025-07-10 13:16:00'),(188,89,'Lm','Lions Mane',1,'Dry cut',1,'2025-07-10 13:17:00','2025-07-10 13:17:00'),(189,54,'HB','',3,'19',1,'2025-07-14 09:29:00','2025-07-14 09:29:00'),(190,54,'HB','',6,'19',1,'2025-07-14 09:29:00','2025-07-14 09:29:00'),(191,72,'LM','',2,'Dry cut',1,'2025-07-14 09:29:00','2025-07-14 09:29:00'),(192,72,'LM','',6,'Dry cut',1,'2025-07-14 09:30:00','2025-07-14 09:30:00'),(193,12,'BU','',3,'E',1,'2025-07-14 09:33:00','2025-07-14 09:33:00'),(194,12,'BU','',6,'E',1,'2025-07-14 09:33:00','2025-07-14 09:33:00'),(195,63,'LM','',2,'Dry cut',1,'2025-07-17 06:29:00','2025-07-17 06:29:00'),(196,63,'LM','',4,'Dry cut',1,'2025-07-17 06:30:00','2025-07-17 06:30:00'),(197,58,'BUR','',3,'E',1,'2025-07-18 10:34:00','2025-07-18 10:34:00'),(198,58,'BUR','',6,'E',1,'2025-07-18 10:34:00','2025-07-18 10:34:00'),(199,83,'BUR','Infection terminared',5,'36',1,'2025-07-24 14:41:00','2025-07-24 14:41:00'),(200,67,'BU','',3,'E',1,'2025-07-25 11:42:00','2025-07-25 11:42:00'),(201,67,'BU','',4,'E',1,'2025-07-25 11:42:00','2025-07-25 11:42:00'),(202,67,'BU','',6,'E',1,'2025-07-25 11:42:00','2025-07-25 11:42:00'),(203,26,'SH','',4,'SH22.07',1,'2025-07-25 11:43:00','2025-07-25 11:43:00'),(204,81,'TPL','',1,'56',1,'2025-07-25 11:45:00','2025-08-13 16:28:45'),(205,18,'HB','',4,'19',1,'2025-07-25 11:46:00','2025-07-25 11:46:00'),(206,66,'HW','',3,'e',1,'2025-07-25 11:46:00','2025-07-25 11:46:00'),(207,66,'HW','',4,'e',1,'2025-07-25 11:46:00','2025-07-25 11:46:00'),(208,45,'HW','',3,'e',1,'2025-07-25 11:47:00','2025-07-25 11:47:00'),(209,90,'CM','Inoculated from small dry from freeze',1,'C20 402 dry',1,'2025-08-01 17:36:00','2025-08-07 04:04:36'),(210,67,'SH','Shakti dry rice',1,'64',1,'2025-08-01 17:37:00','2025-08-01 17:37:00'),(211,18,'SH','Shakti dry on rice',1,'64',1,'2025-08-01 17:38:00','2025-08-01 17:38:00'),(212,66,'CM','Cordyceps on rise from liquid',1,'C big',1,'2025-08-01 17:39:00','2025-08-01 17:39:00'),(213,45,'CM','Cordyceps from liquid',1,'CM C10 liquid big',1,'2025-08-01 17:40:00','2025-08-01 17:40:00'),(214,73,'BO','Blue oyster',1,'Liquid culture',1,'2025-08-03 16:18:00','2025-08-03 16:18:00'),(215,18,'SH','',2,'64',1,'2025-08-06 09:57:00','2025-08-06 09:57:00'),(216,18,'SH','',4,'64',1,'2025-08-06 09:58:00','2025-08-06 09:58:00'),(217,65,'SH','Мухи',4,'7',1,'2025-08-08 19:36:00','2025-08-08 19:36:00'),(218,59,'SH','',3,'SH227',1,'2025-08-11 09:34:00','2025-08-11 09:34:00'),(219,59,'SH','',6,'SH227',1,'2025-08-11 09:34:00','2025-08-11 09:34:00'),(220,44,'CM','',6,'Cx middle',1,'2025-08-11 09:40:00','2025-08-11 09:40:00'),(221,66,'CM','',6,'C big',1,'2025-08-11 09:40:00','2025-08-11 09:40:00'),(222,45,'CM','',6,'CM C10 liquid big',1,'2025-08-11 09:41:00','2025-08-11 09:41:00'),(223,7,'HW','',6,'E',1,'2025-08-11 09:41:00','2025-08-11 09:41:00'),(224,62,'LM','',6,'LM dry',1,'2025-08-11 09:42:00','2025-08-11 09:42:00'),(225,29,'LM','',6,'LM',1,'2025-08-11 09:42:00','2025-08-11 09:42:00'),(226,38,'BUR','',6,'E',1,'2025-08-11 09:42:00','2025-08-11 09:42:00'),(227,73,'BO','',3,'Liquid culture',1,'2025-08-12 10:26:00','2025-08-12 10:26:00'),(228,73,'BO','',6,'Liquid culture',1,'2025-08-12 10:26:00','2025-08-12 10:26:00'),(229,89,'Lm','',4,'Dry cut',1,'2025-08-16 13:12:00','2025-08-16 13:12:00'),(230,88,'LM','',4,'Dry cut',1,'2025-08-16 13:12:00','2025-08-16 13:12:00'),(231,91,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:06:00','2025-08-22 10:06:00'),(232,92,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:07:00','2025-08-22 10:07:00'),(233,22,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:09:00','2025-08-22 10:09:00'),(234,44,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:10:00','2025-08-22 10:10:00'),(235,62,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:10:00','2025-08-22 10:10:00'),(236,93,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:11:00','2025-08-22 10:11:00'),(237,94,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:11:00','2025-08-22 10:11:00'),(238,95,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:11:00','2025-08-22 10:11:00'),(239,96,'TPL','Tapalpa',1,'Liquid E',1,'2025-08-22 10:11:00','2025-08-22 10:11:00'),(240,38,'BUR','Burma from dry',1,'Bu15.7',1,'2025-08-27 07:39:00','2025-08-27 07:39:00'),(241,97,'BU','Burma',1,'Bu15.7',1,'2025-08-27 07:41:00','2025-08-27 07:41:00'),(242,98,'BU','Burma',1,'Bu15.7',1,'2025-08-27 07:41:00','2025-08-27 07:41:00'),(243,93,'TPL','',2,'Liquid E',1,'2025-08-27 07:44:00','2025-08-27 07:44:00'),(244,93,'TPL','',6,'Liquid E',1,'2025-08-27 07:44:00','2025-08-27 07:44:00'),(245,44,'TPL','Worms',2,'Liquid E',1,'2025-08-29 14:05:00','2025-08-29 14:05:00'),(246,44,'TPL','',4,'Liquid E',1,'2025-08-29 14:05:00','2025-08-29 14:05:00'),(247,62,'TPL','Worms',2,'Liquid E',1,'2025-08-29 14:06:00','2025-08-29 14:06:00'),(248,62,'TPL','',4,'Liquid E',1,'2025-08-29 14:06:00','2025-08-29 14:06:00'),(249,94,'TPL','Mold',2,'Liquid E',1,'2025-08-29 14:12:00','2025-08-29 14:12:00'),(250,94,'TPL','',4,'Liquid E',1,'2025-08-29 14:13:00','2025-08-29 14:13:00'),(251,95,'TPL','Mold',2,'Liquid E',1,'2025-08-29 14:14:00','2025-08-29 14:14:00'),(252,95,'TPL','',4,'Liquid E',1,'2025-08-29 14:14:00','2025-08-29 14:14:00'),(253,96,'TPL','Mold',2,'Liquid E',1,'2025-08-29 14:14:00','2025-08-29 14:14:00'),(254,96,'TPL','',4,'Liquid E',1,'2025-08-29 14:14:00','2025-08-29 14:14:00'),(255,83,'BUR','',2,'36',1,'2025-08-29 14:51:00','2025-08-29 14:51:00'),(256,83,'BUR','',4,'36',1,'2025-08-29 14:51:00','2025-08-29 14:51:00'),(257,91,'TPL','',2,'Liquid E',1,'2025-09-02 15:46:00','2025-09-02 15:46:00'),(258,91,'TPL','',4,'Liquid E',1,'2025-09-02 15:46:00','2025-09-02 15:46:00'),(259,99,'TPL','Tapalpa',1,'91',1,'2025-09-02 15:47:00','2025-09-02 15:47:00'),(260,100,'TPL','Tapalpa',1,'91',1,'2025-09-02 15:47:00','2025-09-02 15:47:00'),(261,101,'TPL','Tapalpa',1,'91',1,'2025-09-02 15:47:00','2025-09-02 15:47:00'),(262,102,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(263,103,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(264,104,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(265,105,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(266,106,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(267,107,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(268,108,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(269,109,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(270,110,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(271,111,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(272,112,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(273,113,'HW','Hawaii',1,'Liquid E',1,'2025-09-02 15:51:00','2025-09-02 15:51:00'),(274,67,'SH','',3,'64',1,'2025-09-04 10:09:00','2025-09-04 10:09:00'),(275,67,'SH','',6,'64',1,'2025-09-04 10:09:00','2025-09-04 10:09:00'),(276,97,'BU','',3,'Bu15.7',1,'2025-09-05 14:10:00','2025-09-05 14:10:00'),(277,97,'TPL','Tapalpa',1,'100',1,'2025-09-05 14:11:00','2025-09-05 14:11:00'),(278,22,'TPL','',3,'Liquid E',1,'2025-09-05 14:11:00','2025-09-05 14:11:00'),(279,22,'TPL','Tapalpa',1,'100',1,'2025-09-05 14:11:00','2025-09-05 14:11:00'),(280,100,'TPL','',2,'91',1,'2025-09-05 14:12:00','2025-09-05 14:12:00'),(281,100,'TPL','',4,'91',1,'2025-09-05 14:12:00','2025-09-05 14:12:00'),(282,99,'TPL','',2,'91',1,'2025-09-05 14:12:00','2025-09-05 14:12:00'),(283,99,'TPL','',4,'91',1,'2025-09-05 14:13:00','2025-09-05 14:13:00'),(284,98,'BU','',3,'Bu15.7',1,'2025-09-05 14:13:00','2025-09-05 14:13:00'),(285,98,'TPL','Tapalpa',1,'99',1,'2025-09-05 14:13:00','2025-09-05 14:13:00'),(286,38,'BUR','',3,'Bu15.7',1,'2025-09-05 14:14:00','2025-09-05 14:14:00'),(287,38,'TPL','Tapalpa',1,'99',1,'2025-09-05 14:14:00','2025-09-05 14:14:00'),(288,38,'Tpl','Tapalpa',1,'99',1,'2025-09-05 14:14:00','2025-09-05 14:14:00'),(289,114,'Bu','Burna',1,'37',1,'2025-09-06 13:55:00','2025-09-06 13:55:00'),(290,115,'Bu','Burna',1,'37',1,'2025-09-06 13:55:00','2025-09-06 13:55:00'),(291,116,'Bu','Burna',1,'37',1,'2025-09-06 13:55:00','2025-09-06 13:55:00'),(292,117,'Bu','Burna',1,'37',1,'2025-09-06 13:55:00','2025-09-06 13:55:00'),(293,118,'Bu','Burna',1,'37',1,'2025-09-06 13:55:00','2025-09-06 13:55:00'),(294,119,'Bu','Burma',1,'37',1,'2025-09-06 13:56:00','2025-09-06 13:56:00'),(295,57,'BUR','Free',1,'68',1,'2025-09-06 13:57:00','2025-09-06 13:57:00'),(296,57,'BUR','',6,'68',1,'2025-09-06 13:57:00','2025-09-06 13:57:00'),(297,110,'HW','',2,'Liquid E',1,'2025-09-07 16:49:00','2025-09-07 16:49:00'),(298,110,'HW','',6,'Liquid E',1,'2025-09-07 16:50:00','2025-09-07 16:50:00'),(299,103,'HW','',6,'Liquid E',1,'2025-09-07 16:50:00','2025-09-07 16:50:00'),(300,108,'HW','',6,'Liquid E',1,'2025-09-07 16:50:00','2025-09-07 16:50:00'),(301,102,'HW','',6,'Liquid E',1,'2025-09-07 16:50:00','2025-09-07 16:50:00'),(302,104,'HW','',6,'Liquid E',1,'2025-09-07 16:51:00','2025-09-07 16:51:00'),(303,104,'HW','',6,'Liquid E',1,'2025-09-07 16:51:00','2025-09-07 16:51:00'),(304,112,'HW','',6,'Liquid E',1,'2025-09-07 16:51:00','2025-09-07 16:51:00'),(305,109,'HW','',6,'Liquid E',1,'2025-09-07 16:52:00','2025-09-07 16:52:00'),(306,105,'HW','',6,'Liquid E',1,'2025-09-07 16:52:00','2025-09-07 16:52:00'),(307,113,'HW','',6,'Liquid E',1,'2025-09-07 16:52:00','2025-09-07 16:52:00'),(308,107,'HW','',6,'Liquid E',1,'2025-09-07 16:52:00','2025-09-07 16:52:00'),(309,106,'HW','',6,'Liquid E',1,'2025-09-07 16:53:00','2025-09-07 16:53:00'),(310,93,'BU','Burma',1,'Liquid E',1,'2025-09-07 16:56:00','2025-09-07 16:56:00'),(311,67,'BU','Burma',1,'Liquid E',1,'2025-09-07 16:56:00','2025-09-07 16:56:00'),(312,111,'HW','',4,'Liquid E',1,'2025-09-09 07:57:00','2025-09-09 07:57:00'),(313,75,'TPL','',2,'71',1,'2025-09-10 07:34:00','2025-09-10 07:34:00'),(314,75,'TPL','',4,'71',1,'2025-09-10 07:34:00','2025-09-10 07:34:00'),(315,101,'TPL','Finish',6,'91',1,'2025-09-12 11:18:00','2025-09-12 11:18:00'),(316,107,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:19:00','2025-09-12 11:19:00'),(317,105,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:19:00','2025-09-12 11:19:00'),(318,112,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:20:00','2025-09-12 11:20:00'),(319,104,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:21:00','2025-09-12 11:21:00'),(320,108,'Tpl','Tapalpa',1,'101',1,'2025-09-12 11:21:00','2025-09-12 11:21:00'),(321,57,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:22:00','2025-09-12 11:22:00'),(322,109,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:22:00','2025-09-12 11:22:00'),(323,110,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:23:00','2025-09-12 11:23:00'),(324,106,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:23:00','2025-09-12 11:23:00'),(325,102,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:24:00','2025-09-12 11:24:00'),(326,8,'TPL','Tapalpa',1,'101',1,'2025-09-12 11:25:00','2025-09-12 11:25:00'),(327,9,'Tpl','Tapalpa',1,'101',1,'2025-09-12 11:25:00','2025-09-12 11:25:00'),(328,12,'Tpl','Tapalpa',1,'101',1,'2025-09-12 11:26:00','2025-09-12 11:26:00'),(329,58,'Cm','Cordyceps',1,'CL',1,'2025-09-12 11:26:00','2025-10-10 09:24:33'),(330,120,'Tpl','Tapalpa',1,'101',1,'2025-09-12 11:27:00','2025-09-12 11:27:00'),(331,121,'Tpl','Tapalpa',1,'101',1,'2025-09-12 11:28:00','2025-09-12 11:28:00'),(332,103,'BU','Burma',1,'Liquid E',1,'2025-09-14 10:34:00','2025-09-14 10:34:00'),(333,72,'Bu','Burma',1,'Liquid e',1,'2025-09-14 10:34:00','2025-09-14 10:34:00'),(334,122,'BU','Burma',1,'114',1,'2025-09-17 09:03:00','2025-09-17 09:03:00'),(335,114,'Bu','Finish',6,'37',1,'2025-09-17 09:04:00','2025-09-17 09:04:00'),(336,123,'BU','Burma',1,'123',1,'2025-09-17 09:04:00','2025-09-17 09:04:00'),(337,119,'Bu','Finish',6,'37',1,'2025-09-17 09:05:00','2025-09-17 09:05:00'),(338,113,'Bu','Burma',1,'119',1,'2025-09-17 09:10:00','2025-09-17 09:10:00'),(339,124,'Bu','Burma',1,'119',1,'2025-09-17 09:11:00','2025-09-17 09:11:00'),(340,125,'Bu','Burma',1,'119',1,'2025-09-17 09:11:00','2025-09-17 09:11:00'),(341,54,'Cm','Cordyceps',1,'C1b',1,'2025-09-19 12:13:00','2025-09-19 12:13:00'),(342,101,'Cm','Cordyceps',1,'C1b',1,'2025-09-19 12:14:00','2025-09-19 09:14:58'),(343,114,'Cm','Cordyceps',1,'C1c',1,'2025-09-19 12:15:00','2025-09-19 12:15:00'),(344,119,'Cm','Cordyceps',1,'C1c',1,'2025-09-19 12:15:00','2025-09-19 12:15:00'),(345,126,'BU','Burma',1,'117',1,'2025-09-20 18:21:00','2025-09-20 18:21:00'),(346,81,'BU','Burma',1,'116',1,'2025-09-20 18:25:00','2025-09-20 18:25:00'),(347,117,'Bu','Finish',6,'37',1,'2025-09-20 18:26:00','2025-09-20 18:26:00'),(348,116,'Bu','Finish',6,'37',1,'2025-09-20 18:26:00','2025-09-20 18:26:00'),(349,92,'TPL','Tapalpa',1,'9',1,'2025-09-25 14:50:00','2025-09-25 14:50:00'),(350,9,'Tpl','',6,'101',1,'2025-09-25 14:51:00','2025-09-25 14:51:00'),(351,127,'TPL','Tapalpa',1,'8',1,'2025-09-25 14:52:00','2025-09-25 14:52:00'),(352,8,'TPL','',6,'101',1,'2025-09-25 14:52:00','2025-09-25 14:52:00'),(353,102,'TPL','',6,'101',1,'2025-09-25 14:53:00','2025-09-25 14:53:00'),(354,128,'Tpl','Tapalpa',1,'102',1,'2025-09-25 14:54:00','2025-09-25 14:54:00'),(355,129,'TPL','Tapalpa',1,'112',1,'2025-09-25 14:55:00','2025-09-25 14:55:00'),(356,38,'BUR','',6,'Bu15.7',1,'2025-09-25 15:11:00','2025-09-25 15:11:00'),(357,98,'BU','',6,'Bu15.7',1,'2025-09-25 15:12:00','2025-09-25 15:12:00'),(358,121,'Tpl','',6,'101',1,'2025-09-29 09:04:00','2025-09-29 09:04:00'),(359,121,'Tpl','Tapalpa',1,'107',1,'2025-09-29 09:04:00','2025-09-29 09:04:00'),(360,107,'TPL','',6,'101',1,'2025-09-29 09:09:00','2025-09-29 09:09:00'),(361,111,'Cm','',1,'C1c',1,'2025-09-29 09:12:00','2025-09-29 09:12:00'),(362,38,'CM','Cordyceps',1,'CA',1,'2025-09-29 09:22:00','2025-09-29 09:22:00'),(363,98,'CM','Cordyceps',1,'CA',1,'2025-09-29 09:22:00','2025-09-29 09:22:00'),(364,1,'Cm','Cordyceps',1,'Cb',1,'2025-09-29 09:24:00','2025-09-29 09:24:00'),(365,102,'Cm','Cordyceps',1,'Cc',1,'2025-09-29 09:26:00','2025-09-29 09:26:00'),(366,87,'CM','',6,'46,41',1,'2025-10-01 10:59:00','2025-10-01 10:59:00'),(367,125,'Bu','',6,'119',1,'2025-10-01 11:00:00','2025-10-01 11:00:00'),(368,130,'TPL','Tapalpa',1,'57',1,'2025-10-02 11:54:00','2025-10-02 11:54:00'),(369,131,'TPL','Tapalpa',1,'58',1,'2025-10-02 11:54:00','2025-10-02 11:54:00'),(370,132,'Tpl','Tapalpa',1,'106',1,'2025-10-03 11:29:00','2025-10-03 11:29:00'),(371,106,'TPL','Finish good',6,'101',1,'2025-10-03 11:30:00','2025-10-03 11:30:00'),(372,133,'Tpl','Tapalpa',1,'104',1,'2025-10-03 11:31:00','2025-10-03 11:31:00'),(373,104,'TPL','Good finish',6,'101',1,'2025-10-03 11:31:00','2025-10-03 11:31:00'),(374,110,'TPL','',6,'101',1,'2025-10-05 10:47:00','2025-10-05 10:47:00'),(375,134,'TPL','Tapalpa',1,'110',1,'2025-10-05 10:47:00','2025-10-05 10:47:00'),(376,108,'Tpl','Good finish',6,'101',1,'2025-10-05 10:48:00','2025-10-05 10:48:00'),(377,135,'Tpl','Tapalpa',1,'108',1,'2025-10-05 10:49:00','2025-10-05 10:49:00'),(378,42,'CM','Finish good',6,'C20',1,'2025-10-08 12:50:00','2025-10-08 12:50:00'),(379,104,'CM','Cordyceps',1,'42',1,'2025-10-08 12:51:00','2025-10-08 12:51:00'),(380,108,'CM','Cordyceps',1,'42',1,'2025-10-08 12:51:00','2025-10-08 12:51:00'),(381,2,'CM','',6,'C20 dry 4.02',1,'2025-10-08 12:54:00','2025-10-08 12:54:00'),(382,34,'CM','',6,'CM402',1,'2025-10-08 12:54:00','2025-10-08 12:54:00'),(383,107,'CM','Cordyceps',1,'CC',1,'2025-10-10 12:20:00','2025-10-10 12:20:00'),(384,2,'CM','Cordyceps',1,'C1B',1,'2025-10-10 12:21:00','2025-10-10 12:21:00'),(385,125,'CM','Cordyceps',1,'C1B',1,'2025-10-10 12:22:00','2025-10-10 12:22:00'),(386,57,'CM','Cordyceps',1,'C1B',1,'2025-10-10 12:22:00','2025-10-10 12:22:00'),(387,114,'Cm','Cordyceps',1,'C1B',1,'2025-10-10 12:23:00','2025-10-10 12:23:00'),(388,116,'Cm','Cordyceps',1,'CL',1,'2025-10-10 12:24:00','2025-10-10 12:24:00'),(389,42,'CM','Cordyceps',1,'CL',1,'2025-10-10 12:25:00','2025-10-10 12:25:00'),(390,117,'CM','Cordyceps',1,'CD',1,'2025-10-10 12:26:00','2025-10-10 12:26:00'),(391,84,'CM','Cordyceps',1,'CD',1,'2025-10-10 12:26:00','2025-10-10 12:26:00'),(392,101,'CM','Cordyceps',1,'CD',1,'2025-10-10 12:26:00','2025-10-10 12:26:00'),(393,119,'CM','Cordyceps',1,'CD',1,'2025-10-10 12:26:00','2025-10-10 12:26:00'),(394,17,'CM','',4,'51',1,'2025-10-11 13:44:00','2025-10-11 13:44:00'),(395,34,'CM','',1,'CD',1,'2025-10-14 13:39:00','2025-10-14 13:39:00'),(396,132,'Tpl','',2,'106',1,'2025-10-15 07:22:00','2025-10-15 07:22:00'),(397,132,'Tpl','',6,'106',1,'2025-10-16 09:17:00','2025-10-16 09:17:00'),(398,135,'Tpl','',6,'108',1,'2025-10-16 09:17:00','2025-10-16 09:17:00'),(399,133,'Tpl','',6,'104',1,'2025-10-16 09:18:00','2025-10-16 09:18:00'),(400,101,'CM','',6,'CD',1,'2025-10-16 09:18:00','2025-10-16 09:18:00'),(401,114,'Cm','',6,'C1B',1,'2025-10-16 09:18:00','2025-10-16 09:18:00'),(402,116,'Cm','',6,'CL',1,'2025-10-16 09:19:00','2025-10-16 09:19:00'),(403,54,'Cm','',6,'C1b',1,'2025-10-16 09:19:00','2025-10-16 09:19:00'),(404,114,'Cm','Cordyceps',1,'CD',1,'2025-10-17 09:30:00','2025-10-17 09:30:00'),(405,124,'Bu','Good finish',6,'119',1,'2025-10-17 09:32:00','2025-10-17 09:32:00'),(406,116,'BU','Burma',1,'124',1,'2025-10-17 09:32:00','2025-10-17 09:32:00'),(407,133,'BU','Burma',1,'124',1,'2025-10-17 09:33:00','2025-10-17 09:33:00'),(408,12,'Tpl','Good finish',6,'101',1,'2025-10-17 09:33:00','2025-10-17 09:33:00'),(409,136,'TPL','Tapalpa',1,'12',1,'2025-10-17 09:35:00','2025-10-17 09:35:00'),(410,120,'Tpl','',6,'101',1,'2025-10-18 12:37:00','2025-10-18 12:37:00'),(411,132,'Tpl','Tapalpa',1,'120',1,'2025-10-18 12:37:00','2025-10-18 12:37:00'),(412,97,'TPL','',4,'100',1,'2025-10-18 13:19:00','2025-10-18 13:19:00'),(413,103,'BU','',4,'Liquid E',1,'2025-10-18 13:20:00','2025-10-18 13:20:00'),(414,67,'BU','',4,'Liquid E',1,'2025-10-18 13:20:00','2025-10-18 13:20:00'),(415,34,'CM','',4,'CD',1,'2025-10-20 07:06:00','2025-10-20 07:06:00'),(416,117,'CM','',4,'CD',1,'2025-10-20 07:06:00','2025-10-20 07:06:00'),(417,134,'TPL','',4,'110',1,'2025-10-20 08:42:00','2025-10-20 08:42:00'),(418,8,'TPL','',4,'101',1,'2025-10-21 07:27:00','2025-10-21 07:27:00'),(419,110,'TPL','',4,'101',1,'2025-10-21 07:28:00','2025-10-21 07:28:00'),(420,125,'CM','',4,'C1B',1,'2025-10-21 07:28:00','2025-10-21 07:28:00'),(421,42,'CM','',4,'CL',1,'2025-10-21 07:29:00','2025-10-21 07:29:00'),(422,58,'Cm','',4,'CL',1,'2025-10-21 07:29:00','2025-10-21 07:29:00'),(423,107,'CM','',4,'CC',1,'2025-10-21 16:24:00','2025-10-21 16:24:00'),(424,98,'CM','Cordyceps military',1,'CL',1,'2025-10-22 08:44:00','2025-10-22 05:45:15'),(425,38,'CM','Cordyceps military',1,'CL',1,'2025-10-22 08:45:00','2025-10-22 08:45:00'),(426,93,'TPL','Tapalpa',1,'93',1,'2025-10-22 09:05:00','2025-10-22 09:05:00'),(427,93,'TPL','',1,'131',1,'2025-10-22 09:05:00','2025-10-22 09:05:00'),(428,137,'TPL','Tapalpa',1,'131',1,'2025-10-22 09:06:00','2025-10-22 09:06:00'),(429,138,'TPL','Tapalpa',1,'131',1,'2025-10-22 09:06:00','2025-10-22 09:06:00'),(430,139,'TPL','Tapalpa',1,'131',1,'2025-10-22 09:06:00','2025-10-22 09:06:00'),(431,54,'Cm','',4,'C1b',1,'2025-10-22 09:10:00','2025-10-22 09:10:00'),(432,54,'Cm','',6,'C1b',1,'2025-10-22 09:12:00','2025-10-22 09:12:00'),(433,134,'CM','Cordyceps military',1,'104',1,'2025-10-23 09:43:00','2025-10-23 09:43:00'),(434,41,'CM','Cordyceps military',1,'104',1,'2025-10-23 09:43:00','2025-10-23 09:43:00'),(435,46,'CM','Cordyceps military',1,'104',1,'2025-10-23 09:43:00','2025-10-23 09:43:00'),(436,104,'CM','',6,'42',1,'2025-10-23 09:44:00','2025-10-23 09:44:00'),(437,136,'TPL','',6,'12',1,'2025-10-23 09:52:00','2025-10-23 09:52:00'),(438,132,'Tpl','',6,'120',1,'2025-10-23 09:53:00','2025-10-23 09:53:00'),(439,54,'Cm','Cordyceps military',1,'Cl-dry1-infected',1,'2025-10-26 08:56:00','2025-10-26 08:56:00'),(440,102,'Cm','Cordyceps',1,'Cl-dry1-infected',1,'2025-10-26 08:57:00','2025-10-26 08:57:00'),(441,140,'CM','Cordyceps military',1,'Cl-dry1-infected',1,'2025-10-26 08:58:00','2025-10-26 08:58:00'),(442,141,'CM','Cordyceps military',1,'Cl-dry1-infected',1,'2025-10-26 08:58:00','2025-10-26 08:58:00'),(443,142,'CM','Cordyceps',1,'CL',1,'2025-10-26 09:05:00','2025-10-26 09:05:00'),(444,143,'CM','Cordyceps',1,'CL',1,'2025-10-26 09:05:00','2025-10-26 09:05:00'),(445,144,'CM','Cordyceps',1,'CL',1,'2025-10-26 09:05:00','2025-10-26 09:05:00'),(446,145,'CM','Cordyceps',1,'CL',1,'2025-10-26 09:05:00','2025-10-26 09:05:00'),(447,146,'CM','Cordyceps',1,'CL',1,'2025-10-26 09:05:00','2025-10-26 09:05:00'),(448,112,'CM','Cordyceps military',1,'CB',1,'2025-10-26 09:09:00','2025-10-26 09:09:00'),(449,125,'CM','Cordyceps military',1,'CB',1,'2025-10-26 09:09:00','2025-10-26 09:09:00'),(450,58,'Cm','Cordyceps military',1,'CB',1,'2025-10-26 09:10:00','2025-10-26 09:10:00'),(451,104,'CM','Cordyceps military',1,'Dry cm',1,'2025-10-28 07:33:00','2025-10-28 07:33:00'),(452,108,'CM','Cordyceps military',1,'Dry cm',1,'2025-10-28 07:33:00','2025-10-28 07:33:00'),(453,114,'CM','Cordyceps military',1,'Dry cm',1,'2025-10-28 07:33:00','2025-10-28 07:33:00'),(454,147,'CM','Cordyceps military',1,'Dry CM',1,'2025-10-28 07:35:00','2025-10-28 07:35:00'),(455,148,'CM','Cordyceps military',1,'Dry CM',1,'2025-10-28 07:35:00','2025-10-28 07:35:00'),(456,149,'CM','Cordyceps military',1,'Dry CM',1,'2025-10-28 07:35:00','2025-10-28 07:35:00');
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (3,'test','test@gmail.com',NULL,'$2y$12$VAyrL5aBfeKUjiEjlOtilOCBdhYUvr.s2KwNFVDc53w6u43cGbOXe',NULL,'2025-11-11 14:37:33','2025-11-11 14:37:33');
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

-- Dump completed on 2025-11-15 16:33:23
