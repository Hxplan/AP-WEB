-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: dealmeida_zikboutik
-- ------------------------------------------------------
-- Server version	8.4.7

CREATE DATABASE IF NOT EXISTS `dealmeida_zikboutik`;
USE `dealmeida_zikboutik`;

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
-- Table structure for table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorie`
--

LOCK TABLES `categorie` WRITE;
/*!40000 ALTER TABLE `categorie` DISABLE KEYS */;
INSERT INTO `categorie` VALUES (1,'Scripts'),(2,'Tools'),(3,'Logiciels');
/*!40000 ALTER TABLE `categorie` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produit`
--

DROP TABLE IF EXISTS `produit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `prix` decimal(6,2) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `idCategorie` int NOT NULL,
  `fichier` varchar(255) DEFAULT NULL,
  `description_longue` text,
  PRIMARY KEY (`id`),
  KEY `idCategorie` (`idCategorie`),
  CONSTRAINT `produit_ibfk_1` FOREIGN KEY (`idCategorie`) REFERENCES `categorie` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produit`
--

LOCK TABLES `produit` WRITE;
/*!40000 ALTER TABLE `produit` DISABLE KEYS */;
INSERT INTO `produit` VALUES (1,NULL,'Script Test Gratuit',0.00,'produit.png',1,NULL,'Ceci est un script de test gratuit pour LaBoutiqueDuCode.'),(2,NULL,'Script Test Payant',10.00,'produit.png',1,NULL,'Ceci est un script de test premium (payant) pour LaBoutiqueDuCode.'),(3,NULL,'Tool Test Gratuit',0.00,'produit.png',2,NULL,'Ceci est un tool de test gratuit.'),(4,NULL,'Tool Test Payant',10.00,'produit.png',2,NULL,'Ceci est un tool de test premium.'),(5,NULL,'Logiciel Test Gratuit',0.00,'produit.png',3,NULL,'Logiciel test gratuit.'),(6,NULL,'Logiciel Test Payant',10.00,'produit.png',3,NULL,'Logiciel test premium.');
/*!40000 ALTER TABLE `produit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilisateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `login` varchar(50) NOT NULL,
  `passe` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `isAdmin` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilisateur`
--

LOCK TABLES `utilisateur` WRITE;
/*!40000 ALTER TABLE `utilisateur` DISABLE KEYS */;
INSERT INTO `utilisateur` VALUES (1,'grandChef','a227047a05306bce6fa7dc6d8f6dea6e9b01c9b0','grandchef@sio.net',1),(2,'petitChef','8b2e4feaeb04dc17e3a750f050917d1c6a9bfae3','petitchef@sio.net',0);
/*!40000 ALTER TABLE `utilisateur` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visite`
--

DROP TABLE IF EXISTS `visite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ip` varchar(45) DEFAULT NULL,
  `page` varchar(255) DEFAULT NULL,
  `date_visite` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visite`
--

LOCK TABLES `visite` WRITE;
/*!40000 ALTER TABLE `visite` DISABLE KEYS */;
INSERT INTO `visite` VALUES (1,'::1','accueil','2026-03-29 15:57:29'),(2,'::1','Produits','2026-03-29 15:58:44'),(3,'::1','accueil','2026-03-29 16:00:12'),(4,'::1','Produits','2026-03-29 16:00:43'),(5,'::1','Contact','2026-03-29 16:02:40'),(6,'::1','Admin','2026-03-29 16:02:53'),(7,'::1','Admin','2026-03-29 16:07:50'),(8,'::1','accueil','2026-03-29 16:07:52'),(9,'::1','accueil','2026-03-29 16:10:16'),(10,'::1','accueil','2026-03-29 16:12:13'),(11,'::1','accueil','2026-03-29 16:14:54'),(12,'::1','Produits','2026-03-29 16:16:10'),(13,'::1','accueil','2026-03-29 16:17:27'),(14,'::1','Admin','2026-03-29 16:17:47'),(15,'::1','Admin','2026-03-29 16:18:13'),(16,'::1','Admin','2026-03-29 16:18:23'),(17,'::1','Admin','2026-03-29 16:18:34'),(18,'::1','Admin','2026-03-29 16:18:49'),(19,'::1','accueil','2026-03-29 16:18:57'),(20,'::1','Produits','2026-03-29 16:18:59'),(21,'::1','accueil','2026-03-29 16:19:58'),(22,'::1','accueil','2026-03-29 16:27:48'),(23,'::1','Produits','2026-03-29 16:27:57'),(24,'::1','Contact','2026-03-29 16:30:20'),(25,'::1','Produits','2026-03-29 16:31:57'),(26,'::1','accueil','2026-03-29 16:35:38'),(27,'::1','Produits','2026-03-29 16:36:03'),(28,'::1','Produits','2026-03-29 16:39:55'),(29,'::1','Produits','2026-03-29 16:39:59'),(30,'::1','Produits','2026-03-29 16:40:03'),(31,'::1','Produits','2026-03-29 16:40:04'),(32,'::1','Produits','2026-03-29 16:40:06'),(33,'::1','accueil','2026-03-29 16:40:09'),(34,'::1','Contact','2026-03-29 16:41:09'),(35,'::1','Contact','2026-03-29 16:41:22'),(36,'::1','accueil','2026-03-29 16:41:34'),(37,'::1','Produits','2026-03-29 16:41:50'),(38,'::1','Produits','2026-03-29 16:41:53'),(39,'::1','Produits','2026-03-29 16:41:54'),(40,'::1','accueil','2026-03-29 16:42:02'),(41,'::1','Admin','2026-03-29 16:42:23'),(42,'::1','Admin','2026-03-29 16:42:27'),(43,'::1','accueil','2026-03-29 16:42:27'),(44,'::1','Admin','2026-03-29 16:42:30'),(45,'::1','accueil','2026-03-29 16:42:33'),(46,'::1','Produits','2026-03-29 16:42:37'),(47,'::1','Admin','2026-03-29 16:43:33'),(48,'::1','Admin','2026-03-29 16:43:41'),(49,'::1','accueil','2026-03-29 16:45:44'),(50,'::1','Produits','2026-03-29 16:45:57'),(51,'::1','Produits','2026-03-29 16:47:07'),(52,'::1','accueil','2026-03-29 16:47:10'),(53,'::1','Produits','2026-03-29 16:47:17'),(54,'::1','Produits','2026-03-29 16:47:19'),(55,'::1','Produits','2026-03-29 16:47:21'),(56,'::1','Produits','2026-03-29 16:47:22'),(57,'::1','Produits','2026-03-29 16:47:27'),(58,'::1','accueil','2026-03-29 16:47:32');
/*!40000 ALTER TABLE `visite` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-03-29 17:09:50
