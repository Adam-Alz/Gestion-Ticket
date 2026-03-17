/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (aarch64)
--
-- Host: localhost    Database: gestion_tickets
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0+deb12u2

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `mail` (`mail`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'adam','alizou','admin@admin.fr','$2y$10$X1m.IbJgibv.Cqp7TzRuo.sKyOVYYgIglY1tPOsDBVAVZpez64iRK','admin'),
(2,'garmin','speichern','okgarmin@univ-evry.fr','$2y$10$Q1wfzderIg2z6OIpvGvU.OXQF6fqIoIBk/XYQ2J5VLYscC4qqPDTe','user'),
(3,'Adam','Alizou','adam.alizou@univ-evry.fr','$2y$10$tQXokFyWntF/L1sf5ddDC.ncLwdSmASZOV53PiwoWtD9reiOQV/ie','user');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;



--
-- Table structure for table `tickets`
--

DROP TABLE IF EXISTS `tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `technical_context` text DEFAULT NULL,
  `status` enum('Ouvert','En cours','Résolu') DEFAULT 'Ouvert',
  `categorie` enum('Téléphonie','Réseau','Matériel','Autre') NOT NULL,
  `priority` enum('Faible','Moyenne','Haute','Urgente') DEFAULT 'Moyenne',
  `creation_date` timestamp NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL,
  `assigned_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `assigned_id` (`assigned_id`),
  CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`assigned_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tickets`
--

LOCK TABLES `tickets` WRITE;
/*!40000 ALTER TABLE `tickets` DISABLE KEYS */;
INSERT INTO `tickets` VALUES
(5,'Connexion Wi-Fi instable dans le bâtiment IDF','Plusieurs utilisateurs dans les bureaux du bâtiment IDF signalent des déconnexions fréquentes du réseau Wi-Fi \"IDF\". Le problème survient principalement l\'après-midi. Le passage au réseau filaire résout le problème temporairement, mais ce n\'est pas une solution viable pour les ordinateurs portables et les téléphones.','Appareils concernés : Plusieurs modèles (Dell Latitude, MacBook Pro, iPhone 14).\r\nSignal : La force du signal affichée est bonne (4/5 barres), mais la connexion se coupe.','Ouvert','Réseau','Haute','2025-09-09 08:39:07',1,NULL),
(6,'Remplacement d\'écran défectueux au poste 12-B','L\'écran secondaire de l\'utilisateur Jean Dupont au poste 12-B présente une ligne de pixels morts verticale sur toute la hauteur. Cela rend la lecture de documents et de tableurs très difficile et affecte sa productivité. Il a déjà redémarré son poste et vérifié les branchements des câbles sans succès.','Modèle de l\'écran : Dell UltraSharp U2419H\r\nAction déjà tentée : L\'utilisateur a inversé les ports DisplayPort sur sa station d\'accueil. Le problème persiste sur le même écran, ce qui confirme que le problème vient bien du moniteur.','Résolu','Matériel','Moyenne','2025-09-09 08:41:47',1,NULL),
(7,'Erreur d\'accès au module de reporting financier','Depuis ce matin, je ne peux plus accéder au module de reporting financier. Après m\'être connecté à l\'application comptable, je clique sur l\'onglet \"Reporting\" et la page charge indéfiniment avant d\'afficher une erreur \"Accès non autorisé\". Mes collègues du même service n\'ont pas ce problème. J\'ai déjà vidé le cache de mon navigateur.','Plateforme : Windows 10, Navigateur Google Chrome v125\r\nURL concernée : https://compta.interne/reports/financial\r\nMessage d\'erreur exact : \"Error 403: Forbidden - You do not have permission to access this resource.\"\r\nRésultat obtenu : Page d\'erreur 403.','Ouvert','Autre','Urgente','2025-09-09 08:44:37',1,NULL),
(8,'Le transfert d\'appel ne fonctionne pas sur mon téléphone IP','Lorsque je reçois un appel sur mon téléphone de bureau et que j\'essaie de le transférer vers un collègue en utilisant la fonction dédiée, l\'appel est immédiatement coupé au lieu d\'être mis en attente. Le problème est systématique depuis hier.','Modèle du téléphone : Cisco IP Phone 8841\r\nNuméro de poste : 5231\r\nÉtapes pour reproduire :\r\nRecevoir un appel entrant.\r\nAppuyer sur le bouton physique \"Transférer\" sur le téléphone.\r\nComposer le numéro d\'un autre poste (ex: 5232).\r\nL\'appel se termine instantanément.','En cours','Téléphonie','Faible','2025-09-09 08:45:45',1,2),
(9,'Problème de réseau','problème de réseau dans le bâtiment idf',NULL,'Ouvert','Réseau','Moyenne','2025-09-09 11:47:38',3,3);
/*!40000 ALTER TABLE `tickets` ENABLE KEYS */;
UNLOCK TABLES;




--
-- Table structure for table `ticket_images`
--

DROP TABLE IF EXISTS `ticket_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `ticket_id` (`ticket_id`),
  CONSTRAINT `ticket_images_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ticket_images`
--

LOCK TABLES `ticket_images` WRITE;
/*!40000 ALTER TABLE `ticket_images` DISABLE KEYS */;
INSERT INTO `ticket_images` VALUES
(6,9,'uploads/ticket-9-68c013daefcdb1.66944379.png','2025-09-09 11:47:38');
/*!40000 ALTER TABLE `ticket_images` ENABLE KEYS */;
UNLOCK TABLES;



/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;




-- Dump completed on 2026-03-14  9:42:47
