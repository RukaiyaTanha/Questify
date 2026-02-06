-- MySQL dump 10.13  Distrib 8.0.45, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: quest_manager
-- ------------------------------------------------------
-- Server version	8.0.45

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
-- Temporary view structure for view `leaderboard`
--

DROP TABLE IF EXISTS `leaderboard`;
/*!50001 DROP VIEW IF EXISTS `leaderboard`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `leaderboard` AS SELECT 
 1 AS `username`,
 1 AS `total_score`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `sender_id` int NOT NULL,
  `type` enum('new_quest','attempt','quest_deleted','quest_updated') NOT NULL,
  `quest_id` int DEFAULT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `user_id` (`user_id`),
  KEY `sender_id` (`sender_id`),
  KEY `notifications_ibfk_3` (`quest_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `notifications_ibfk_3` FOREIGN KEY (`quest_id`) REFERENCES `quests` (`quest_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,4,1,'new_quest',5,'Tanha has created a new quest: \'hi\'. Attempt it to earn points!',0,'2026-02-06 15:37:27'),(2,2,1,'new_quest',5,'Tanha has created a new quest: \'hi\'. Attempt it to earn points!',0,'2026-02-06 15:37:27'),(3,3,1,'new_quest',5,'Tanha has created a new quest: \'hi\'. Attempt it to earn points!',1,'2026-02-06 15:37:27'),(4,5,1,'new_quest',5,'Tanha has created a new quest: \'hi\'. Attempt it to earn points!',1,'2026-02-06 15:37:27'),(5,1,3,'attempt',5,'Sanjida has submitted an attempt for your quest: \'hi\'. Review it!',0,'2026-02-06 15:38:57'),(6,1,3,'quest_deleted',NULL,'Sanjida deleted the quest \'Math Challenge\'.',1,'2026-02-06 16:24:27'),(7,4,3,'new_quest',NULL,'Sanjida has created a new quest: \'blo\'. Attempt it to earn points!',0,'2026-02-06 16:58:46'),(8,2,3,'new_quest',NULL,'Sanjida has created a new quest: \'blo\'. Attempt it to earn points!',0,'2026-02-06 16:58:46'),(9,5,3,'new_quest',NULL,'Sanjida has created a new quest: \'blo\'. Attempt it to earn points!',0,'2026-02-06 16:58:46'),(10,1,3,'new_quest',NULL,'Sanjida has created a new quest: \'blo\'. Attempt it to earn points!',1,'2026-02-06 16:58:46'),(11,3,1,'attempt',NULL,'Tanha has submitted an attempt for your quest: \'blo\'. Review it!',0,'2026-02-06 16:59:18'),(12,1,3,'quest_updated',NULL,'Sanjida updated a quest you attempted. Please check the changes.',0,'2026-02-06 17:07:16'),(13,1,3,'quest_updated',NULL,'Sanjida updated a quest you attempted. Please check the changes.',0,'2026-02-06 17:07:18'),(14,1,3,'quest_updated',NULL,'Sanjida updated a quest you attempted. Please check the changes.',0,'2026-02-06 17:07:19'),(15,1,3,'quest_updated',NULL,'Sanjida updated a quest you attempted. Please check the changes.',0,'2026-02-06 17:09:52'),(16,1,3,'quest_deleted',NULL,'Sanjida deleted the quest \'blo\'.',0,'2026-02-06 17:12:26'),(17,4,1,'new_quest',NULL,'Tanha has created a new quest: \'jdsf\'. Attempt it to earn points!',0,'2026-02-06 17:13:12'),(18,2,1,'new_quest',NULL,'Tanha has created a new quest: \'jdsf\'. Attempt it to earn points!',0,'2026-02-06 17:13:12'),(19,3,1,'new_quest',NULL,'Tanha has created a new quest: \'jdsf\'. Attempt it to earn points!',0,'2026-02-06 17:13:12'),(20,5,1,'new_quest',NULL,'Tanha has created a new quest: \'jdsf\'. Attempt it to earn points!',0,'2026-02-06 17:13:12'),(21,1,6,'attempt',5,'Shahos has submitted an attempt for your quest: \'The Clockwork Vault\'. Review it!',0,'2026-02-06 17:46:01'),(22,4,6,'new_quest',NULL,'Shahos has created a new quest: \'sif\'. Attempt it to earn points!',0,'2026-02-06 17:46:14'),(23,2,6,'new_quest',NULL,'Shahos has created a new quest: \'sif\'. Attempt it to earn points!',0,'2026-02-06 17:46:14'),(24,3,6,'new_quest',NULL,'Shahos has created a new quest: \'sif\'. Attempt it to earn points!',0,'2026-02-06 17:46:14'),(25,5,6,'new_quest',NULL,'Shahos has created a new quest: \'sif\'. Attempt it to earn points!',0,'2026-02-06 17:46:14'),(26,1,6,'new_quest',NULL,'Shahos has created a new quest: \'sif\'. Attempt it to earn points!',1,'2026-02-06 17:46:14'),(27,6,1,'attempt',NULL,'Tanha has submitted an attempt for your quest: \'sif\'. Review it!',0,'2026-02-06 17:47:12'),(28,1,6,'quest_deleted',NULL,'Shahos deleted the quest \'sif\'.',0,'2026-02-06 17:48:24');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quest_attempts`
--

DROP TABLE IF EXISTS `quest_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quest_attempts` (
  `attempt_id` int NOT NULL AUTO_INCREMENT,
  `quest_id` int NOT NULL,
  `user_id` int NOT NULL,
  `score` int DEFAULT '0',
  `attempted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `answer` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  PRIMARY KEY (`attempt_id`),
  KEY `quest_id` (`quest_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `quest_attempts_ibfk_1` FOREIGN KEY (`quest_id`) REFERENCES `quests` (`quest_id`),
  CONSTRAINT `quest_attempts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quest_attempts`
--

LOCK TABLES `quest_attempts` WRITE;
/*!40000 ALTER TABLE `quest_attempts` DISABLE KEYS */;
INSERT INTO `quest_attempts` VALUES (1,1,1,0,'2026-02-06 08:56:26','','rejected'),(2,3,3,0,'2026-02-06 09:37:36','','rejected'),(5,5,3,10,'2026-02-06 15:38:57','no','approved'),(7,5,6,0,'2026-02-06 17:46:01','i donot know','rejected');
/*!40000 ALTER TABLE `quest_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quests`
--

DROP TABLE IF EXISTS `quests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quests` (
  `quest_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `difficulty` enum('Easy','Medium','Hard') DEFAULT 'Easy',
  `creator_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`quest_id`),
  KEY `creator_id` (`creator_id`),
  CONSTRAINT `quests_ibfk_1` FOREIGN KEY (`creator_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quests`
--

LOCK TABLES `quests` WRITE;
/*!40000 ALTER TABLE `quests` DISABLE KEYS */;
INSERT INTO `quests` VALUES (1,'Treasure Hunts','Find hidden clues in a virtual map to get the treasure.','Easy',1,'2026-02-06 08:47:23'),(3,'The Archive of Broken Logic','This archive contains records corrupted by flawed reasoning and missing links.\r\nYou must identify inconsistencies, repair logical gaps, and restore the original structure of the information. Success depends on careful comparison and systematic elimination of errors.','Medium',3,'2026-02-06 09:37:19'),(5,'The Clockwork Vault','The Clockwork Vault was built by forgotten engineers who trusted logic more than locks.\r\nTo open its chambers, you must analyze number patterns, align rotating mechanisms, and predict the next moves of the system. Each mistake resets part of the vault, forcing you to rethink your approach. Careful reasoning is the only way forward.','Medium',1,'2026-02-06 15:37:27');
/*!40000 ALTER TABLE `quests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Tanha','ahnattanha562@gmail.com','$2y$10$1TKbfigHiHroQfCzwlvQsu5OWn2ifTJ4yYBMOC8YzQ1V9zZR7kATK','2026-02-06 07:29:56'),(2,'Sanji','sanji562@gmail.com','$2y$10$fjDhUbtoBTLuCF7t/9gUHO9REdr68/jmcgvTsriFXarphTTUUSKs6','2026-02-06 07:32:38'),(3,'Sanjida','sanjida@gmail.com','$2y$10$vnalLAS8Ydmo3Bh94DhHreNriPmmWoKf3V0H8Tq2XsDh.h7wSmPg.','2026-02-06 07:34:05'),(4,'obaydul','obaydul@gmail.com','$2y$10$iLZ5365kDQf0yyWTbScVMOTrVGF062GQi1VGO62/6dlNUtzpFD9jW','2026-02-06 07:34:59'),(5,'Sapuna','sapuna@gmail.com','$2y$10$.neJOoo.AamxmFtcpk8DsuxtwbIsWhfyawSL1TEMevnINV7GSEAhW','2026-02-06 14:08:57'),(6,'Shahos','Shahos@gmail.com','$2y$10$TJSH8PK750xgRuS3sy4VoueCFZVuhUgs79XoKTJ0bJXWdngFVQ8X.','2026-02-06 17:45:24');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Final view structure for view `leaderboard`
--

/*!50001 DROP VIEW IF EXISTS `leaderboard`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `leaderboard` AS select `u`.`username` AS `username`,sum(`qa`.`score`) AS `total_score` from (`quest_attempts` `qa` join `users` `u` on((`qa`.`user_id` = `u`.`user_id`))) group by `qa`.`user_id` order by `total_score` desc */;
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

-- Dump completed on 2026-02-06 23:59:04
