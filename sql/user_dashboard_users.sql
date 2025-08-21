CREATE DATABASE  IF NOT EXISTS `user_dashboard` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `user_dashboard`;
-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: user_dashboard
-- ------------------------------------------------------
-- Server version	8.0.42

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
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT 'default.png',
  `register_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `last_activity` datetime DEFAULT CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT NULL,
  `status` enum('online','offline') DEFAULT 'offline',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (4,'zaky','zaky@gmail.com','$2y$10$mNNZlBrlJcP.Vd3SraluuuB9m7SMsV4bSZaavUfAyq25xjhdE/m6G','1754964631_freezer_gea.jpg','2025-08-12 09:10:31','2025-08-12 09:10:31','2025-08-12 13:46:22','offline'),(5,'farhan','farhan@gmail.com','$2y$10$5xOVb8/Ov81.hxJhzGcjceOFTPcTEQveFO2IWkkOUVC40tnRYPMJi','1754964912_tomori.png','2025-08-12 09:15:12','2025-08-12 09:15:12','2025-08-12 13:44:18','offline'),(6,'evan','evan@gmail.com','$2y$10$.lbrKlEWpgv.LbGzkOknF.yVk1ZaY7FJRywpi.M1XmCaH74.U/rqG','1754965289_samsung_1_tabung.jpg','2025-08-12 09:21:29','2025-08-12 09:21:29','2025-08-12 14:14:44','online'),(7,'wulan','wulan@gmail.com','$2y$10$va5f8vgZw3OMN/Im2q3WjO5v1YttVcq/LLgrB8sKHy3fd4Yv6Uyea','1754966715_1 pintu polytron.jpg','2025-08-12 09:45:15','2025-08-12 09:45:15','2025-08-12 09:45:23','offline'),(8,'gilang','gilang@gmail.com','$2y$10$Poo2qc9ylXyaVHbNbLtEgeS0QKliafyOYZbKDaK1Nh9Cu01uEaS0W','1754967133_madrid.jpg','2025-08-12 09:52:13','2025-08-12 09:52:13','2025-08-12 09:54:49','offline'),(11,'puput','puput@gmail.com','$2y$10$ch7tOEou0AY1XeBa7KSdsua20Mg/H6Sml8H4u9xw6RXaEI6TkDN7K','1754976371_download.png','2025-08-12 12:26:11','2025-08-12 12:26:11','2025-08-12 12:31:22','offline');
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

-- Dump completed on 2025-08-12 14:36:46
