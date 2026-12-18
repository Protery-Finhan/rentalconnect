-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: localhost    Database: rentalconnect
-- ------------------------------------------------------
-- Server version	8.0.40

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
-- Table structure for table `agent_profiles`
--

DROP TABLE IF EXISTS `agent_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agent_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agent_profiles`
--

LOCK TABLES `agent_profiles` WRITE;
/*!40000 ALTER TABLE `agent_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `agent_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `areas`
--

DROP TABLE IF EXISTS `areas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `areas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ward_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `areas_ward_id_name_unique` (`ward_id`,`name`),
  UNIQUE KEY `areas_code_unique` (`code`),
  CONSTRAINT `areas_ward_id_foreign` FOREIGN KEY (`ward_id`) REFERENCES `wards` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `areas`
--

LOCK TABLES `areas` WRITE;
/*!40000 ALTER TABLE `areas` DISABLE KEYS */;
INSERT INTO `areas` VALUES (1,8,'Mikocheni A',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(2,8,'Mikocheni B',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(3,9,'Msasani Peninsula',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(4,9,'Masaki',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(5,9,'Oysterbay',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(6,4,'Kijitonyama',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(7,4,'Mwenge',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(8,11,'Sinza A',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(9,11,'Sinza B',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(10,11,'Sinza C',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(11,11,'Sinza D',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(12,41,'Manzese',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(13,41,'Urafiki',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(14,5,'Kimara',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(15,5,'Kimara Baruti',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(16,5,'Kimara Temboni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(17,6,'Kunduchi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(18,6,'Mtongani',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(19,6,'Ununio',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(20,1,'Bunju A',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(21,1,'Bunju B',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(22,1,'Bunju Beach',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(23,10,'Mwananyamala',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(24,10,'Kambangwa',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(25,18,'Kariakoo',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(26,18,'Jangwani',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(27,14,'Buguruni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(28,14,'Malapa',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(29,14,'Mnyamani',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(30,29,'Mbagala',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(31,29,'Mbagala Rangi Tatu',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(32,27,'Kigamboni Centre',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(33,27,'Kibada',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35');
/*!40000 ALTER TABLE `areas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
  `expiration` int NOT NULL,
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
-- Table structure for table `districts`
--

DROP TABLE IF EXISTS `districts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `districts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `region_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `districts_region_id_name_unique` (`region_id`,`name`),
  UNIQUE KEY `districts_code_unique` (`code`),
  CONSTRAINT `districts_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=170 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `districts`
--

LOCK TABLES `districts` WRITE;
/*!40000 ALTER TABLE `districts` DISABLE KEYS */;
INSERT INTO `districts` VALUES (1,1,'Arusha City',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(2,1,'Arusha District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(3,1,'Karatu',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(4,1,'Longido',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(5,1,'Meru',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(6,1,'Monduli',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(7,1,'Ngorongoro',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(8,2,'Ilala',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(9,2,'Kinondoni',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(10,2,'Temeke',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(11,2,'Ubungo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(12,2,'Kigamboni',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(13,2,'Dar es Salaam City',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(14,3,'Bahi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(15,3,'Chamwino',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(16,3,'Chemba',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(17,3,'Dodoma City',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(18,3,'Kondoa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(19,3,'Kongwa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(20,3,'Mpwapwa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(21,4,'Bukombe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(22,4,'Chato',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(23,4,'Geita',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(24,4,'Mbogwe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(25,4,'Nyang’hwale',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(26,5,'Iringa Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(27,5,'Iringa District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(28,5,'Kilolo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(29,5,'Mufindi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(30,6,'Biharamulo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(31,6,'Bukoba Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(32,6,'Bukoba District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(33,6,'Karagwe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(34,6,'Kyerwa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(35,6,'Missenyi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(36,6,'Muleba',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(37,6,'Ngara',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(38,7,'Mlele',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(39,7,'Mpanda Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(40,7,'Nsimbo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(41,7,'Tanganyika',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(42,8,'Buhigwe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(43,8,'Kakonko',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(44,8,'Kasulu',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(45,8,'Kibondo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(46,8,'Kigoma Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(47,8,'Kigoma District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(48,8,'Uvinza',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(49,9,'Hai',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(50,9,'Moshi Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(51,9,'Moshi District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(52,9,'Mwanga',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(53,9,'Rombo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(54,9,'Same',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(55,9,'Siha',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(56,10,'Kilwa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(57,10,'Lindi Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(58,10,'Lindi District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(59,10,'Liwale',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(60,10,'Nachingwea',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(61,10,'Ruangwa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(62,11,'Babati',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(63,11,'Babati Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(64,11,'Hanang',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(65,11,'Kiteto',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(66,11,'Mbulu',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(67,11,'Simanjiro',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(68,12,'Bunda',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(69,12,'Butiama',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(70,12,'Musoma Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(71,12,'Musoma District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(72,12,'Rorya',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(73,12,'Serengeti',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(74,12,'Tarime',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(75,13,'Busokelo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(76,13,'Chunya',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(77,13,'Kyela',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(78,13,'Mbarali',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(79,13,'Mbeya City',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(80,13,'Mbeya District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(81,13,'Rungwe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(82,14,'Gairo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(83,14,'Ifakara',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(84,14,'Kilombero',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(85,14,'Kilosa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(86,14,'Morogoro Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(87,14,'Morogoro District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(88,14,'Mvomero',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(89,14,'Ulanga',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(90,15,'Masasi Town',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(91,15,'Masasi District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(92,15,'Mtwara Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(93,15,'Mtwara District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(94,15,'Nanyumbu',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(95,15,'Newala',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(96,15,'Tandahimba',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(97,16,'Buchosa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(98,16,'Ilemela',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(99,16,'Kwimba',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(100,16,'Magu',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(101,16,'Misungwi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(102,16,'Nyamagana',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(103,16,'Sengerema',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(104,16,'Ukerewe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(105,17,'Ludewa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(106,17,'Makambako',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(107,17,'Makete',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(108,17,'Njombe Town',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(109,17,'Njombe District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(110,17,'Wanging’ombe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(111,18,'Bagamoyo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(112,18,'Chalinze',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(113,18,'Kibaha Town',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(114,18,'Kibaha District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(115,18,'Kisarawe',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(116,18,'Mafia',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(117,18,'Mkuranga',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(118,18,'Rufiji',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(119,19,'Kalambo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(120,19,'Nkasi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(121,19,'Sumbawanga Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(122,19,'Sumbawanga District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(123,20,'Madaba',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(124,20,'Mbinga',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(125,20,'Namtumbo',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(126,20,'Nyasa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(127,20,'Songea Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(128,20,'Songea District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(129,20,'Tunduru',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(130,21,'Bariadi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(131,21,'Busega',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(132,21,'Kahama',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(133,21,'Kishapu',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(134,21,'Shinyanga Municipal',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(135,21,'Shinyanga District',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(136,22,'Bariadi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(137,22,'Busega',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(138,22,'Itilima',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(139,22,'Maswa',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(140,22,'Meatu',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(141,23,'Ikungi',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(142,23,'Iramba',NULL,'2026-08-15 20:34:34','2026-08-15 20:34:34'),(143,23,'Manyoni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(144,23,'Mkalama',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(145,23,'Singida Municipal',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(146,23,'Singida District',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(147,24,'Ileje',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(148,24,'Mbozi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(149,24,'Momba',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(150,24,'Songwe',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(151,24,'Tunduma',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(152,25,'Igunga',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(153,25,'Kaliua',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(154,25,'Nzega',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(155,25,'Sikonge',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(156,25,'Tabora Municipal',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(157,25,'Urambo',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(158,25,'Uyui',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(159,26,'Bumbuli',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(160,26,'Handeni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(161,26,'Handeni Town',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(162,26,'Kilindi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(163,26,'Korogwe',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(164,26,'Korogwe Town',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(165,26,'Lushoto',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(166,26,'Mkinga',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(167,26,'Muheza',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(168,26,'Pangani',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(169,26,'Tanga City',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35');
/*!40000 ALTER TABLE `districts` ENABLE KEYS */;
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
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `features`
--

LOCK TABLES `features` WRITE;
/*!40000 ALTER TABLE `features` DISABLE KEYS */;
/*!40000 ALTER TABLE `features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiries`
--

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `inquiries` ENABLE KEYS */;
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
-- Table structure for table `landlord_profiles`
--

DROP TABLE IF EXISTS `landlord_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `landlord_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `landlord_profiles`
--

LOCK TABLES `landlord_profiles` WRITE;
/*!40000 ALTER TABLE `landlord_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `landlord_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_roles_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000001_create_users_table',1),(4,'0001_01_01_000002_create_jobs_table',1),(5,'2026_08_15_110047_create_agent_profiles_table',1),(6,'2026_08_15_110048_create_landlord_profiles_table',1),(7,'2026_08_15_110049_create_districts_table',1),(8,'2026_08_15_110049_create_regions_table',1),(9,'2026_08_15_110050_create_wards_table',1),(10,'2026_08_15_110051_create_areas_table',1),(11,'2026_08_15_110052_create_properties_table',1),(12,'2026_08_15_110052_create_property_images_table',1),(13,'2026_08_15_110053_create_features_table',1),(14,'2026_08_15_110059_create_property_features_table',1),(15,'2026_08_15_110122_create_favorites_table',1),(16,'2026_08_15_110123_create_inquiries_table',1),(17,'2026_08_15_110123_create_messages_table',1),(18,'2026_08_15_110124_create_reviews_table',1),(19,'2026_08_15_110125_create_reports_table',1),(20,'2026_08_15_110126_create_notifications_table',1),(21,'2026_08_15_110126_create_verifications_table',1),(22,'2026_08_15_110130_create_property_views_table',1),(23,'2026_08_15_135744_create_sessions_table',2),(24,'2026_08_15_194853_add_rental_fields_to_properties_table',3),(25,'2026_08_15_195507_add_location_fields_to_rentalconnect_tables',3),(26,'2026_08_15_195722_add_rental_fields_to_properties_table',3),(27,'2026_08_15_214525_add_codes_to_location_tables',4),(28,'2026_08_15_234939_add_fields_to_property_images_table',5),(29,'2026_08_15_235503_add_fields_to_property_images_table',6);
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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `properties` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `area_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `property_type` enum('room','house','apartment','studio','office','shop','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `rent_amount` decimal(12,2) NOT NULL,
  `rent_period` enum('daily','weekly','monthly','yearly') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `bedrooms` int unsigned DEFAULT NULL,
  `bathrooms` int unsigned DEFAULT NULL,
  `size` decimal(10,2) DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('draft','pending','published','rented','rejected','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `properties_property_type_index` (`property_type`),
  KEY `properties_rent_amount_index` (`rent_amount`),
  KEY `properties_status_index` (`status`),
  KEY `properties_user_id_index` (`user_id`),
  KEY `properties_area_id_index` (`area_id`),
  CONSTRAINT `properties_area_id_foreign` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `properties_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `properties`
--

LOCK TABLES `properties` WRITE;
/*!40000 ALTER TABLE `properties` DISABLE KEYS */;
INSERT INTO `properties` VALUES (1,17,12,'Mater Bedroom','Good environment','room',60000.00,'monthly',1,1,28.00,'Machinjioni',-22.0000000,-26.0000000,'pending','2026-08-15 21:52:38','2026-08-15 21:52:38'),(2,17,27,'Master bedroom','Near main road','room',60000.00,'monthly',1,1,100.00,'Machinjioni',NULL,NULL,'pending','2026-08-15 22:33:09','2026-08-15 22:33:09');
/*!40000 ALTER TABLE `properties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `property_features`
--

DROP TABLE IF EXISTS `property_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_features`
--

LOCK TABLES `property_features` WRITE;
/*!40000 ALTER TABLE `property_features` DISABLE KEYS */;
/*!40000 ALTER TABLE `property_features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `property_images`
--

DROP TABLE IF EXISTS `property_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `property_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `property_images_property_id_sort_order_index` (`property_id`,`sort_order`),
  CONSTRAINT `property_images_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_images`
--

LOCK TABLES `property_images` WRITE;
/*!40000 ALTER TABLE `property_images` DISABLE KEYS */;
INSERT INTO `property_images` VALUES (1,1,'properties/1/OzaajkUSArBJZCXkAvhpQLoFGDcL8P55mssqZaJD.jpg',1,0,'2026-08-15 21:52:38','2026-08-15 21:52:38'),(2,2,'properties/2/KCddRWgAFqcYNvZoRSlgiLNtT2A8fXk7IBvEVXdd.jpg',1,0,'2026-08-15 22:33:09','2026-08-15 22:33:09');
/*!40000 ALTER TABLE `property_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `property_views`
--

DROP TABLE IF EXISTS `property_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_views`
--

LOCK TABLES `property_views` WRITE;
/*!40000 ALTER TABLE `property_views` DISABLE KEYS */;
/*!40000 ALTER TABLE `property_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `regions`
--

DROP TABLE IF EXISTS `regions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `regions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `regions_name_unique` (`name`),
  UNIQUE KEY `regions_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `regions`
--

LOCK TABLES `regions` WRITE;
/*!40000 ALTER TABLE `regions` DISABLE KEYS */;
INSERT INTO `regions` VALUES (1,'Arusha','AR','2026-08-15 20:34:34','2026-08-15 20:34:34'),(2,'Dar es Salaam','DSM','2026-08-15 20:34:34','2026-08-15 20:34:34'),(3,'Dodoma','DO','2026-08-15 20:34:34','2026-08-15 20:34:34'),(4,'Geita','GE','2026-08-15 20:34:34','2026-08-15 20:34:34'),(5,'Iringa','IR','2026-08-15 20:34:34','2026-08-15 20:34:34'),(6,'Kagera','KG','2026-08-15 20:34:34','2026-08-15 20:34:34'),(7,'Katavi','KA','2026-08-15 20:34:34','2026-08-15 20:34:34'),(8,'Kigoma','KI','2026-08-15 20:34:34','2026-08-15 20:34:34'),(9,'Kilimanjaro','KJ','2026-08-15 20:34:34','2026-08-15 20:34:34'),(10,'Lindi','LN','2026-08-15 20:34:34','2026-08-15 20:34:34'),(11,'Manyara','MY','2026-08-15 20:34:34','2026-08-15 20:34:34'),(12,'Mara','MR','2026-08-15 20:34:34','2026-08-15 20:34:34'),(13,'Mbeya','MB','2026-08-15 20:34:34','2026-08-15 20:34:34'),(14,'Morogoro','MO','2026-08-15 20:34:34','2026-08-15 20:34:34'),(15,'Mtwara','MT','2026-08-15 20:34:34','2026-08-15 20:34:34'),(16,'Mwanza','MW','2026-08-15 20:34:34','2026-08-15 20:34:34'),(17,'Njombe','NJ','2026-08-15 20:34:34','2026-08-15 20:34:34'),(18,'Pwani','PW','2026-08-15 20:34:34','2026-08-15 20:34:34'),(19,'Rukwa','RK','2026-08-15 20:34:34','2026-08-15 20:34:34'),(20,'Ruvuma','RV','2026-08-15 20:34:34','2026-08-15 20:34:34'),(21,'Shinyanga','SH','2026-08-15 20:34:34','2026-08-15 20:34:34'),(22,'Simiyu','SI','2026-08-15 20:34:34','2026-08-15 20:34:34'),(23,'Singida','SG','2026-08-15 20:34:34','2026-08-15 20:34:34'),(24,'Songwe','SO','2026-08-15 20:34:34','2026-08-15 20:34:34'),(25,'Tabora','TB','2026-08-15 20:34:34','2026-08-15 20:34:34'),(26,'Tanga','TN','2026-08-15 20:34:34','2026-08-15 20:34:34');
/*!40000 ALTER TABLE `regions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','System administrator with full platform management access.','2026-08-15 10:14:41','2026-08-15 10:14:41'),(2,'agent','Rental agent who lists and manages properties on behalf of landlords.','2026-08-15 10:14:41','2026-08-15 10:14:41'),(3,'landlord','Property owner who manages their rental properties.','2026-08-15 10:14:41','2026-08-15 10:14:41'),(4,'tenant','User searching for and renting rooms or houses.','2026-08-15 10:14:41','2026-08-15 10:14:41');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('4o4IH1Wv8B4XOdtzyomOsL01Hf2Vrw2HTWxbVw1o',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.118.1 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2xidkw0UlBGWHBKYTd2RXJHWDhXeEJzMHBTODcxTzVlQlZGT1EyRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786847965),('Qwft25O1JpGIXWBk4CrxpNYWt83qTzErJRQsRTel',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.118.1 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiRUl1YTFpNFJPV3ZGcjlCaFVMZHloRDlTNmpCQ05hem1lT3A5SGZTZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1786879710),('WlGCBqUblpDKrGD2e69UXq3IBVFTHLLlEj3xiZLD',17,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUzFqdjRRTGVrd2RaZmlBcHdDM05WZ3pvV1B0ejREZVo4QXBuTHZFVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZ2VudC9wcm9wZXJ0aWVzL3ZpZXciO3M6NToicm91dGUiO3M6MjE6ImFnZW50LnByb3BlcnRpZXMuc2hvdyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE3O30=',1786847793),('zjuzrZ30qrD1JvpHlQfpUspGGp3wfu4MCS97Albu',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.118.1 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSzZtSmFzNVZ6dmRWMXBKT1JNZUpiZzMwR1ZUQlI0SVEyWVE0Z3RmbiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mb3Jnb3QtcGFzc3dvcmQiO3M6NToicm91dGUiO3M6MTY6InBhc3N3b3JkLnJlcXVlc3QiO319',1786879980);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','suspended','pending','deactivated') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  KEY `users_role_id_index` (`role_id`),
  KEY `users_status_index` (`status`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,4,'Test','Tenant','proteryfiniannditi@gmail.com','0765805430',NULL,NULL,'$2y$12$9qg6/O2AKDqtJGQxXnWMqeWPVswhmJxA46.MV8Pvpi0YrHXNqwXH6',NULL,'active',NULL,'WAveBRjNnYZRk2b38Jr0hAWVEGtyoYpKm84T2tUu99RI8ZhhebdwKyL4afIj','2026-08-15 11:03:23','2026-08-15 11:03:23'),(4,3,'PROTERY','FINHAN','proteryfinhannditi@gmail.com','+255765805430',NULL,NULL,'$2y$12$TzJfsCpB1Dh.q0Uzei9gz.O0p6gX80Bjhzydb6wxAt58.KqWIvNP.',NULL,'pending',NULL,NULL,'2026-08-15 13:54:16','2026-08-15 13:54:16'),(5,4,'Protery','Nditi','meetthebhoat@gmail.com','0765805438',NULL,NULL,'$2y$12$.uthXgsgIFd8h3ne6eqYKesJfUEZfDqrur6sqFsBAsq8kYcGBeGuW',NULL,'active',NULL,NULL,'2026-08-15 14:23:03','2026-08-15 14:23:03'),(6,4,'PROTERY','FINHAN','proteryfinannditi@gmail.com','0765805439',NULL,NULL,'$2y$12$eJneFmX4Q08BLpr//m90T.RkROz/aJ0FG6l6O.JeahePOuw.Y0DWe',NULL,'active',NULL,NULL,'2026-08-15 14:24:20','2026-08-15 14:24:20'),(7,2,'PROTERY','FINHAN','proteryfinianditi@gmail.com','0765805437',NULL,NULL,'$2y$12$0gLWs5k.HESggmt35ZtBxu7BgYyaZ6IKAwj4J7z6yoGKA2RKlccyy',NULL,'pending',NULL,NULL,'2026-08-15 14:25:37','2026-08-15 14:25:37'),(8,4,'Billie','Claire','proteryfinditi@gmail.com','0765805431',NULL,NULL,'$2y$12$KspEKSgbJHj37YhPW2vEfe1QxWF2fjlCEydWImG5FUSSLDreL0txG',NULL,'active',NULL,NULL,'2026-08-15 14:44:45','2026-08-15 14:44:45'),(9,2,'Dalali','Makini','met@gmail.com','0765805435',NULL,NULL,'$2y$12$oC2T/qeFfqpr4R6jOQu3EO/my9.kc4zYp6ydPM3NT6.I5/wwP5a8u',NULL,'pending',NULL,NULL,'2026-08-15 15:41:11','2026-08-15 15:41:11'),(12,4,'John','Doe','mabble@gmail.com','0765805423',NULL,NULL,'$2y$12$zHovh9HnpP1J6fw/Uy71l.fXYXROPDU..9DeRWwozoGEruLGYYM82',NULL,'active',NULL,NULL,'2026-08-15 17:40:31','2026-08-15 17:40:31'),(17,2,'Protery','Charles','thebhoat@gmail.com','0765805411',NULL,NULL,'$2y$12$j9zlasB4OBjpruafKSyMo.u2x3YnCsM2j7V9BfOWg99GBmkZTOBRe',NULL,'pending',NULL,NULL,'2026-08-15 21:47:43','2026-08-15 21:47:43'),(18,2,'Max','Karl','maxkarl@gmail.com','0657147440',NULL,NULL,'$2y$12$AcGC1pmwb7MluI3VsZd4KuYBfFC7rJUsvhn4/lx6s0OmwNNRiSAh.',NULL,'pending',NULL,NULL,'2026-08-16 08:31:39','2026-08-16 08:31:39');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `verifications`
--

DROP TABLE IF EXISTS `verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `verifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `verifications`
--

LOCK TABLES `verifications` WRITE;
/*!40000 ALTER TABLE `verifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wards`
--

DROP TABLE IF EXISTS `wards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wards` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `district_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wards_district_id_name_unique` (`district_id`,`name`),
  UNIQUE KEY `wards_code_unique` (`code`),
  CONSTRAINT `wards_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wards`
--

LOCK TABLES `wards` WRITE;
/*!40000 ALTER TABLE `wards` DISABLE KEYS */;
INSERT INTO `wards` VALUES (1,9,'Bunju',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(2,9,'Goba',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(3,9,'Kigogo',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(4,9,'Kijitonyama',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(5,9,'Kimara',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(6,9,'Kunduchi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(7,9,'Mbezi Juu',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(8,9,'Mikocheni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(9,9,'Msasani',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(10,9,'Mwananyamala',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(11,9,'Sinza',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(12,9,'Tandale',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(13,9,'Ubungo',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(14,8,'Buguruni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(15,8,'Gerezani',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(16,8,'Ilala',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(17,8,'Jangwani',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(18,8,'Kariakoo',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(19,8,'Kisutu',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(20,8,'Kivukoni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(21,8,'Mchafukoge',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(22,8,'Upanga Magharibi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(23,8,'Upanga Mashariki',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(24,10,'Azimio',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(25,10,'Chamazi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(26,10,'Keko',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(27,10,'Kigamboni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(28,10,'Kurasini',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(29,10,'Mbagala',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(30,10,'Mbagala Kuu',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(31,10,'Temeke',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(32,10,'Tandika',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(33,10,'Toangoma',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(34,11,'Goba',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(35,11,'Kibamba',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(36,11,'Kimara',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(37,11,'Kwembe',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(38,11,'Mbezi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(39,11,'Mburahati',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(40,11,'Makuburi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(41,11,'Manzese',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(42,11,'Sinza',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(43,11,'Ubungo',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(44,12,'Kibada',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(45,12,'Kigamboni',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(46,12,'Kimbiji',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(47,12,'Mbagala Kuu',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(48,12,'Somangila',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35'),(49,12,'Tungi',NULL,'2026-08-15 20:34:35','2026-08-15 20:34:35');
/*!40000 ALTER TABLE `wards` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-08-17  1:53:32
