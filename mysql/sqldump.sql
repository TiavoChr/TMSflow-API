-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: tmsflow
-- ------------------------------------------------------
-- Server version	5.7.44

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
-- Table structure for table `camions`
--

DROP TABLE IF EXISTS `camions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `camions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `immatriculation` varchar(50) NOT NULL,
  `capacite` float DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `immatriculation` (`immatriculation`)
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `camions`
--

LOCK TABLES `camions` WRITE;
/*!40000 ALTER TABLE `camions` DISABLE KEYS */;
INSERT INTO `camions` VALUES (1,'TEST-001',1000,'fourgon'),(3,'TEST-68a4ad7aa7537',1000,'fourgon'),(4,'TEST-68a4af175aa72',1000,'fourgon'),(5,'TEST-68a4b08edb7f2',1000,'fourgon'),(6,'TEST-68a4b23f744f3',1200,'fourgon'),(7,'TEST-68a4c4bb5b134',1000,'fourgon'),(8,'EVT-68a4d204da057',500,'test'),(9,'TEST-68a4db2b7f86e',1000,'fourgon'),(10,'POS-TEST',1000,'fourgon'),(13,'POS-68a55abe0da07',1000,'fourgon'),(14,'POS-68a55e0758be9',1000,'fourgon'),(15,'POS-68a55e58c6a85',1000,'fourgon'),(16,'POS-68a55e6853a2c',1000,'fourgon'),(17,'POS-68a55f3da5c26',1000,'fourgon'),(18,'POS-68a55f544d06e',1000,'fourgon'),(19,'POS-68a560fa378fa',1000,'fourgon'),(20,'POS-68a561779afb6',1000,'fourgon'),(21,'IMM-68a564d664fbf',1000,'fourgon'),(22,'IMM-68a5665456e70',1000,'fourgon'),(23,'POS-68a5698617a95',1000,'fourgon'),(24,'IMM-68a569e211cab',1000,'fourgon'),(25,'MODIF-68a56aec5cf01',1000,'fourgon'),(26,'DEL-68a56c8a4b2b3',1000,'fourgon'),(27,'VOY-68a56f8ea078e',1000,'fourgon'),(28,'POSTVOY-68a57193b1c24',1500,'semi'),(29,'PUT-68a572d7dbf9d',1200,'fourgon'),(30,'PUT-68a5740388b4a',1200,'fourgon'),(31,'DEL-68a5761e0b280',1000,'fourgon'),(32,'MODIF-68a59254d68b9',1000,'fourgon'),(33,'MODIF-68a592c97629e',1000,'fourgon'),(34,'MODIF-68a593cbc488e',1000,'fourgon'),(35,'MODIF-68a593e2ead4a',1000,'fourgon'),(36,'MODIF-68a594bc5b40f',1000,'fourgon'),(37,'MODIF-68a595725e542',1000,'fourgon'),(38,'MODIF-68a595fa07f0f',1000,'fourgon'),(39,'MODIF-68a59604cc508',1000,'fourgon'),(40,'MODIF-68a59646f2428',1000,'fourgon'),(41,'MODIF-68a596514d6ce',1000,'fourgon'),(42,'MODIF-68a59676893ae',1000,'fourgon'),(43,'MODIF-68a598b60adda',1000,'fourgon'),(44,'MODIF-68a598f5d2959',1000,'fourgon'),(45,'MODIF-68a5995c2ebb6',1000,'fourgon'),(46,'PUT-68a59ca540a67',1200,'fourgon'),(47,'PUT-68a5a1baa1363',1200,'fourgon'),(48,'PUT-68a5a32836662',1200,'fourgon'),(49,'PUT-68a5a3daa9f0d',1200,'fourgon'),(50,'PUT-68a5a4bb8ebca',1200,'fourgon'),(51,'PUT-68a5a51a80c58',1200,'fourgon'),(52,'C-68a5ad2036607',1200,'semi-remorque'),(53,'GTCAMION-68a5ae40bc68c',900,'fourgon'),(54,'PUT-68a5af1732511',1000,'fourgon'),(55,'PUT-68a5afe4cd00d',1000,'benne');
/*!40000 ALTER TABLE `camions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chauffeurs`
--

DROP TABLE IF EXISTS `chauffeurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chauffeurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `type_permis` varchar(10) DEFAULT NULL,
  `numero_permis` varchar(50) DEFAULT NULL,
  `code_pin` varchar(10) DEFAULT NULL,
  `id_utilisateur` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_utilisateur` (`id_utilisateur`),
  CONSTRAINT `chauffeurs_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chauffeurs`
--

LOCK TABLES `chauffeurs` WRITE;
/*!40000 ALTER TABLE `chauffeurs` DISABLE KEYS */;
INSERT INTO `chauffeurs` VALUES (1,'Chauffeur TEST',NULL,NULL,NULL,NULL,NULL,NULL),(2,'Chauffeur TEST',NULL,NULL,NULL,NULL,NULL,NULL),(3,'Chauffeur TEST',NULL,NULL,NULL,NULL,NULL,NULL),(4,'Chauffeur de Test',NULL,NULL,NULL,NULL,NULL,NULL),(5,'Chauffeur 68a4b2ab4c78d',NULL,'0600000000',NULL,NULL,NULL,NULL),(6,'Chauffeur de Test',NULL,NULL,NULL,NULL,NULL,NULL),(7,'Chauffeur EVT',NULL,NULL,NULL,NULL,NULL,NULL),(8,'Chauffeur 68a4d82534262','Jean','0600000000','B','PERMIS-4692','1234',NULL),(9,'Chauffeur TEST',NULL,NULL,NULL,NULL,NULL,NULL),(10,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(11,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(12,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(13,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(14,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(15,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(16,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(17,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(18,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(19,'Chauffeur POST',NULL,NULL,NULL,NULL,NULL,NULL),(20,'Chauffeur POST',NULL,NULL,NULL,NULL,NULL,NULL),(21,'Chauffeur POS',NULL,NULL,NULL,NULL,NULL,NULL),(22,'Chauffeur POST',NULL,NULL,NULL,NULL,NULL,NULL),(23,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(24,'Chauffeur DELETE',NULL,NULL,NULL,NULL,NULL,NULL),(25,'Chauffeur Voyage',NULL,NULL,NULL,NULL,NULL,NULL),(26,'Chauffeur POST VOY',NULL,NULL,NULL,NULL,NULL,NULL),(27,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(28,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(29,'Chauffeur Delete',NULL,NULL,NULL,NULL,NULL,NULL),(30,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(31,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(32,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(33,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(34,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(35,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(36,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(37,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(38,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(39,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(40,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(41,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(42,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(43,'Chauffeur MODIF',NULL,NULL,NULL,NULL,NULL,NULL),(44,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(45,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(46,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(47,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(48,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(49,'Chauffeur PUT',NULL,NULL,NULL,NULL,NULL,NULL),(50,'Durand','Pierre','0601020304','C','PERM-13159','1234',NULL),(51,'Chauffeur-68a5b2cb6f57a','Jean','0700000000','B','XYZ123','1234',NULL),(52,'Modif','Initial','0707070707','B','PERM001','0000',NULL),(53,'Modif','Initial','0707070707','B','PERM001','0000',NULL),(54,'Modif','Initial','0707070707','B','PERM001','0000',NULL),(55,'Modif','MisAJour','0612345678','B','PERM001','0000',NULL),(56,'TestNom','TestPrenom',NULL,NULL,NULL,'3840',NULL),(57,'TestNom','TestPrenom',NULL,NULL,NULL,'1234',NULL),(58,'TestNom','TestPrenom',NULL,NULL,NULL,'4942',NULL),(59,'TestNom','TestPrenom',NULL,NULL,NULL,'5991',NULL);
/*!40000 ALTER TABLE `chauffeurs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `evenements`
--

DROP TABLE IF EXISTS `evenements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `evenements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_position` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `description` text,
  `type` varchar(50) NOT NULL,
  `date_heure` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_position` (`id_position`),
  CONSTRAINT `evenements_ibfk_1` FOREIGN KEY (`id_position`) REFERENCES `positions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `evenements`
--

LOCK TABLES `evenements` WRITE;
/*!40000 ALTER TABLE `evenements` DISABLE KEYS */;
INSERT INTO `evenements` VALUES (1,2,'LIVRE','Position livrée','Colis livré sans problème','info','2025-08-19 19:35:32');
/*!40000 ALTER TABLE `evenements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `factures`
--

DROP TABLE IF EXISTS `factures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `factures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero` varchar(50) DEFAULT NULL,
  `date_emission` datetime NOT NULL,
  `montant_ht` float NOT NULL,
  `tva` float NOT NULL,
  `total_ttc` float NOT NULL,
  `tiers_facture` varchar(150) DEFAULT NULL,
  `numero_temp` varchar(50) DEFAULT NULL,
  `est_validee` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `factures`
--

LOCK TABLES `factures` WRITE;
/*!40000 ALTER TABLE `factures` DISABLE KEYS */;
INSERT INTO `factures` VALUES (1,NULL,'2025-08-19 17:17:23',250,50,300,'Client Test 68a4b1a3bf0f0',NULL,0),(2,'F-68a4d3b17a47b','2025-08-19 19:42:41',250,50,300,'Client Test 68a4d3b164f55',NULL,0),(3,NULL,'2025-08-20 00:00:00',200,40,240,'Client Tiers 68a5782455898',NULL,0),(4,'','2025-08-20 00:00:00',300,60,360,'Client POST 68a5797960d4e',NULL,0),(5,NULL,'2025-08-20 00:00:00',100,20,120,'Client GETID 68a57ab36e2d5',NULL,0),(6,'','2025-08-20 00:00:00',300,60,360,'Client POST 68a582c016fe5',NULL,0),(7,NULL,'2025-08-20 00:00:00',100,20,120,'Client GETID 68a5839035e46',NULL,0),(8,NULL,'2025-08-20 09:18:01',100,20,120,'ClientX',NULL,1),(9,NULL,'2025-08-20 09:22:20',100,20,120,'ClientX',NULL,1),(10,NULL,'2025-08-20 09:22:43',100,20,120,'ClientX',NULL,1),(11,NULL,'2025-08-20 09:26:20',100,20,120,'ClientX',NULL,1),(12,NULL,'2025-08-20 09:29:22',100,20,120,'ClientX',NULL,1),(13,NULL,'2025-08-20 09:31:38',100,20,120,'ClientX',NULL,1),(14,NULL,'2025-08-20 09:33:05',100,20,120,'ClientX',NULL,1),(15,NULL,'2025-08-20 09:33:42',100,20,120,'ClientX',NULL,1),(16,NULL,'2025-08-20 09:43:18',100,20,120,'ClientX',NULL,1),(17,NULL,'2025-08-20 09:44:22',100,20,120,'ClientX',NULL,1),(18,NULL,'2025-08-20 09:46:04',100,20,120,'ClientX',NULL,1),(19,NULL,'2025-08-20 00:00:00',200,40,240,'Client Valide',NULL,1);
/*!40000 ALTER TABLE `factures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int(11) NOT NULL,
  `date_heure` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `message` text NOT NULL,
  `type` varchar(50) NOT NULL,
  `superadmin` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `id_utilisateur` (`id_utilisateur`),
  CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (1,3,'2025-08-19 18:24:19','Action critique','erreur',1),(2,4,'2025-08-19 18:28:03','Action critique','erreur',1),(3,5,'2025-08-19 18:29:01','Connexion à l\'interface admin','info',0),(4,5,'2025-08-19 18:29:01','Action critique','erreur',1),(5,6,'2025-08-19 18:32:36','Test de log via LogService','info',0),(6,38,'2025-08-20 07:49:25','Log test 68a57e05ef2c0','info',1);
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `positions`
--

DROP TABLE IF EXISTS `positions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `positions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_voyage` int(11) DEFAULT NULL,
  `id_facture` int(11) DEFAULT NULL,
  `adresse` text NOT NULL,
  `adresse2` varchar(255) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `code_postal` varchar(20) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `nom_destinataire` varchar(100) DEFAULT NULL,
  `telephone_destinataire` varchar(30) DEFAULT NULL,
  `mail_destinataire` varchar(100) DEFAULT NULL,
  `expediteur` varchar(150) DEFAULT NULL,
  `poids` float DEFAULT NULL,
  `volume` float DEFAULT NULL,
  `colis` int(11) DEFAULT NULL,
  `date_livraison` datetime DEFAULT NULL,
  `statut` enum('en_attente','livree','echouee') DEFAULT 'en_attente',
  `remarques` text,
  PRIMARY KEY (`id`),
  KEY `id_voyage` (`id_voyage`),
  KEY `id_facture` (`id_facture`),
  CONSTRAINT `positions_ibfk_1` FOREIGN KEY (`id_voyage`) REFERENCES `voyages` (`id`) ON DELETE SET NULL,
  CONSTRAINT `positions_ibfk_2` FOREIGN KEY (`id_facture`) REFERENCES `factures` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `positions`
--

LOCK TABLES `positions` WRITE;
/*!40000 ALTER TABLE `positions` DISABLE KEYS */;
INSERT INTO `positions` VALUES (2,8,NULL,'Adresse test',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Expéditeur',100,2.5,3,'2025-08-19 19:35:32','en_attente',NULL),(3,9,NULL,'42 Rue des Tests','Bâtiment B','42B','75001','livraison','Jean Dupont','0600000000','client@example.com','Expéditeur TEST',250.5,1.2,4,'2025-08-19 20:14:35','en_attente','Livrer avant 17h'),(4,10,NULL,'Adresse test API',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 05:07:10','en_attente',NULL),(5,11,NULL,'Adresse test API',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 05:18:54','en_attente',NULL),(6,14,NULL,'Adresse test 68a55e68564f3',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 05:34:32','en_attente',NULL),(7,15,NULL,'Adresse test 68a55f3daa1b5',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 05:38:05','en_attente',NULL),(8,16,NULL,'Adresse test 68a55f544fafd',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 05:38:28','en_attente',NULL),(9,17,NULL,'Adresse test 68a560fa39af6',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 05:45:30','en_attente',NULL),(10,18,NULL,'Adresse test 68a56177a00be',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 05:47:35','en_attente',NULL),(11,20,NULL,'12 Rue des Tests',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,300.5,1.5,3,'2025-08-20 06:08:20','en_attente',NULL),(12,21,NULL,'Adresse test 68a569861a4b4',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,150,1.1,2,'2025-08-20 06:21:58','en_attente',NULL),(13,22,NULL,'12 Rue des Tests',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,300.5,1.5,3,'2025-08-20 06:23:30','en_attente',NULL),(14,23,NULL,'Adresse modifiée',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,120.5,0.8,4,'2025-08-20 06:27:56','livree',NULL),(16,30,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:16:04','en_attente',NULL),(17,31,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:18:01','en_attente',NULL),(18,NULL,8,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:18:01','en_attente',NULL),(19,32,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:22:19','en_attente',NULL),(20,NULL,9,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:22:20','en_attente',NULL),(21,33,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:22:42','en_attente',NULL),(22,NULL,10,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:22:43','en_attente',NULL),(23,34,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:26:20','en_attente',NULL),(24,NULL,11,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:26:20','en_attente',NULL),(25,35,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:29:22','en_attente',NULL),(26,NULL,12,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:29:22','en_attente',NULL),(27,36,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:31:38','en_attente',NULL),(28,NULL,13,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:31:38','en_attente',NULL),(29,37,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:31:48','en_attente',NULL),(30,38,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:32:54','en_attente',NULL),(31,39,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:33:05','en_attente',NULL),(32,NULL,14,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:33:05','en_attente',NULL),(33,40,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:33:42','en_attente',NULL),(34,NULL,15,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:33:42','en_attente',NULL),(35,NULL,NULL,'Adresse modifiée',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,120.5,0.8,4,'2025-08-20 09:43:18','livree',NULL),(36,NULL,16,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:43:18','en_attente',NULL),(37,42,NULL,'Adresse originale',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,100,0.8,2,'2025-08-20 09:44:21','en_attente',NULL),(38,NULL,17,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:44:22','en_attente',NULL),(39,NULL,NULL,'Adresse modifiée',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,120.5,0.8,4,'2025-08-20 09:46:04','livree',NULL),(40,NULL,18,'Non modifiable',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,1,1,'2025-08-20 09:46:04','en_attente',NULL);
/*!40000 ALTER TABLE `positions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `login` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilisateurs`
--

LOCK TABLES `utilisateurs` WRITE;
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;
INSERT INTO `utilisateurs` VALUES (1,'Testeur',NULL,NULL,'test@example.com','$2y$10$PwTfng7Xwh5NStnSRAes2Oe/K/PkST7Y0pQnnqXKC8T54RpJA344m','exploitant'),(2,'Utilisateur Test',NULL,NULL,'utilisateur.test.68a4b012a1a17@example.com','$2y$10$eEFaixXecTmiNRlJCLcj6.wygJ10HmqEXv62RadlGzVP83AVpqRay','exploitant'),(3,'Logger',NULL,NULL,'logtest_68a4c152dac19@example.com','$2y$10$DcufkRwXuLdwMlpgQyNj1OGwUCNvtvp4x2hY4QSuglIcgTZM2HqjG','admin'),(4,'Logger',NULL,NULL,'logtest_68a4c23361961@example.com','$2y$10$IL7./piBmOFU6V1Jp948ouMcZtk4JnSRikuP2kxDSnQuLU0zDjog.','admin'),(5,'Logger',NULL,NULL,'logtest_68a4c26d6ec9a@example.com','$2y$10$Qh/diOR5BL/qGD6Qs0aWPOiDy4n4XIEPxmphqbalhU9SqLzZbSvie','admin'),(6,'Logger Service',NULL,NULL,'logservice_68a4c34458fbd@example.com','$2y$10$JAr84ROQYClQfj8r2Loc4enCKyoYbGxNLM6aoke1xnTTsITfdC5L.','admin'),(7,'Utilisateur','Test','testuser_6221','utilisateur.test.68a4d6555b182@example.com','$2y$10$Phrg.O.7UIgSL.6v.O.hMuV3BkFO1iDHbd6u0cfFsBWzxk3TuQklm','exploitant'),(8,'Testeur','Unit','testuser_1819','testuser_1819@example.com','$2y$10$pOuJ4PgwRvYnU065bpP5UejvZrLQgiDeMf2G2.FCOoij1TXumzdtm','exploitant'),(9,'Testeur','Unit','testuser_4730','testuser_4730@example.com','$2y$10$Ninl90I.v2N3iRFuEmBx1.0KcZx2WJ6icTej.xASUVNpNuFAIjydu','exploitant'),(10,'Testeur','Unit','testuser_6244','testuser_6244@example.com','$2y$10$b4isdELEVJdxKib/Abbsz.N.579.sRuZKWfo31dR1L5yd8tqopV5u','exploitant'),(11,'Test','User','pos_test_login','pos_test@example.com','$2y$10$bOMX/gDcJkiacANGRI17jOeuuaivHMoIm5izfzXJ4q0uQB41yHKRW','exploitant'),(13,'Test','User','pos_test_68a559ae92dab','pos_test_68a559ae92dab@example.com','$2y$10$6cTPnqXClB3zOIhB8YCpDevfxS0RrNagqqEUTCKUwmxUWWSjpXfx6','exploitant'),(14,'Test','User','pos_test_68a55aa8c54a9','pos_test_68a55aa8c54a9@example.com','$2y$10$gQTZubW9OVwCiBOPwW.3aOGV7CebK8ZgzxlKUdSaWoY4W5KSYRHRK','exploitant'),(15,'Test','User','pos_test_68a55abdeb257','pos_test_68a55abdeb257@example.com','$2y$10$TiydQ2BuUdrbV6tQoTDe/O3Td7RN1T4gQmn3.aiaOaD.4F30eGD1W','exploitant'),(16,'Test','User','pos_test_68a55e073f01f','pos_test_68a55e073f01f@example.com','$2y$10$PCjs/MSwWgd0hOpL4n0ExuQWcTIb5fxHR9sw/rR2P9RKwjLLWVJUm','exploitant'),(17,'Test','User','pos_test_68a55e58b185b','pos_test_68a55e58b185b@example.com','$2y$10$A14fK3/5lyCeWikRUwaC/uLJN5.x0mxrTLbSOyyMCw/rqVvMUZNEC','exploitant'),(18,'Test','User','pos_test_68a55e6839ea9','pos_test_68a55e6839ea9@example.com','$2y$10$ozXIR74.YbwPZk4qk8qkLe4rqnC/pgRHFh9.StcA7MJEQuTQS7aT.','exploitant'),(19,'Test','User','pos_test_68a55f3d8e3a3','pos_test_68a55f3d8e3a3@example.com','$2y$10$cB5/Or1JQELQVNJtyUIgZ.9OmzDDeurz5ij.MgfGxK19T3Gp6Vi8G','exploitant'),(20,'Test','User','pos_test_68a55f54335a1','pos_test_68a55f54335a1@example.com','$2y$10$sAQNgdkElYEmakSauPkVJ.JP3bre2wx4Oz2ui2nzluYIPEZr3fhGe','exploitant'),(21,'Test','User','pos_test_68a560fa20782','pos_test_68a560fa20782@example.com','$2y$10$lH4iDTifZAE.8HmRjvedeO99wX7/NduhLhNS9g89ya7/ouyEWSj0K','exploitant'),(22,'Test','User','pos_test_68a561778463d','pos_test_68a561778463d@example.com','$2y$10$LulQiGIHDHyXbQifX5rgOu8XlGY/vt7krTH0hEtDL98E/ylKG04I2','exploitant'),(23,'Posteur','Secure','poster_68a564d64a665','poster_68a564d64a665@example.com','$2y$10$JMli5RlVW/Y.Tp3Y3yW8quf7pGvb5dJVywZrMLEREpce5aFDkQNum','exploitant'),(24,'Posteur','Secure','poster_68a56654409d7','poster_68a56654409d7@example.com','$2y$10$5dZoGF1u1CEd8FzPZThzyOqylWqejeIZxll.9my0eUEdqVL/wuDuu','exploitant'),(25,'Test','User','pos_test_68a56985f3afd','pos_test_68a56985f3afd@example.com','$2y$10$P1ZiiADW2NC2NqvftBKuP.MtVrgV4DdoYLt9CQljvFFZHwrvdCv/.','exploitant'),(26,'Posteur','Secure','poster_68a569e1e60b6','poster_68a569e1e60b6@example.com','$2y$10$07P12oVx.N6tT9Oxmee5J.vglB3Sk4m3s59oI/Ra3x8.EPSrkEhpm','exploitant'),(27,'Modif','Test','modif_68a56aec47e02','modif_68a56aec47e02@example.com','$2y$10$gVa9DtnYWofstkn0wP5IDuK071KGjEOKLUjSlDRFMFovOOQmJtVFq','exploitant'),(28,'Admin','Delete','admin_68a56c8a359d6','admin_68a56c8a359d6@example.com','$2y$10$euXw9IBuAx826pKllOWvXeDgGOdC6BbubM9pGcfLVqyBuI1/Usz4u','admin'),(29,'Voyager','Test','voyageur_68a56f8e8917b','voyageur_68a56f8e8917b@example.com','$2y$10$SqThf7.qHKbBsiL7MmD9LOWLk2lpYIAcf8wsQon0yoTYvbn5Fp37G','exploitant'),(30,'Posteur','Voyage','poster_voyage_68a571939b87d','poster_voyage_68a571939b87d@example.com','$2y$10$cpuEvkn45Pu8A0fWkvGpcObcaJhNLhcizoP0v7V7MlMCaQHSmK8ym','exploitant'),(31,'Update','Voyage','update_voyage_68a572d7c1853','update_voyage_68a572d7c1853@example.com','$2y$10$brku.a9zSxlEyhF/243nCOSZr5y1hg1ug8vQPDrggSscifK4unow2','exploitant'),(32,'Update','Voyage','update_voyage_68a5740370c74','update_voyage_68a5740370c74@example.com','$2y$10$myeU.KrMm7Zb8a2OVk1jBeJ.NJGroCI.ebMUAH506c5VFX06juaH6','exploitant'),(33,'Admin','DelVoyage','admin_delvoy_68a5761de82c7','admin_delvoy_68a5761de82c7@example.com','$2y$10$osFMUSPufzUGE2w0UsGgxO6SjVajDMCMQkoIn7kIW83GMk7NNWQ0.','admin'),(34,'Facture','User','facture_user_68a578243fe15','facture_user_68a578243fe15@example.com','$2y$10$2mwJrfeIe584bPTXS8s6feXhhCDw.wXGzDfsIdLaleB1C0MQmT8Lm','exploitant'),(35,'Facture','Posteur','facture_post_68a579794c681','facture_post_68a579794c681@example.com','$2y$10$MT7oagjABufNUNdVX7goD.WgU7ZbEETORcEK8qUPzin3GdcU47R0q','exploitant'),(36,'Facture','Lecteur','get_fact_68a57ab3540fc','get_fact_68a57ab3540fc@example.com','$2y$10$4DdCRchMUE0C1aJ4xzY9HuLgoQAy/mJiP5qj9xAVGZ8nHyKq9dUFa','exploitant'),(37,'Admin','User','admin_user_68a57c86d77fd','admin_user_68a57c86d77fd@example.com','$2y$10$ujA9M5iqLiTndmRZ9a0rK.v0pso5j7EIDeRH5U9CBLKdOpvDy8B4a','admin'),(38,'Super','Log','superlog_68a57e05d7fc2','superlog_68a57e05d7fc2@example.com','$2y$10$E6tcAbN4qTnSh928KaPLN.Ly9C0HcfhKL5HZV9.0aHCAo6Nsk0F1K','superadmin'),(39,'Facture','Posteur','facture_post_68a582bff17cf','facture_post_68a582bff17cf@example.com','$2y$10$cKI2Tc7NtzhofxnKHpbVeu9NBjaDsKA4yw3oc5psi1vNZdgf3RFYG','exploitant'),(40,'Facture','Lecteur','get_fact_68a583901f8b6','get_fact_68a583901f8b6@example.com','$2y$10$qv0rhGdQLNtAgtzuSmQgoOBqas.SoElXcr5DwFv3pafhpqwE8YZXq','exploitant'),(41,'Modif','Test','modif_68a59254b95de','modif_68a59254b95de@example.com','$2y$10$IpRUzTej6WPxRSzCWyF53ubeGfpBSJ1xMenl0QJWCMyYjo8zOdkIi','exploitant'),(42,'Modif','Test','modif_68a592c95fd2d','modif_68a592c95fd2d@example.com','$2y$10$lic6Ty36sH13RcS0reWO1.mPWKXZQVO1/nRZIX.Fr0aoBIeO7S/.S','exploitant'),(43,'Modif','Test','modif_68a593cba6f69','modif_68a593cba6f69@example.com','$2y$10$w7bGJoTwv4IpCYRi2vP7P.aoGxL36QsjeywgQO5G2SutiSfFzwEZG','exploitant'),(44,'Modif','Test','modif_68a593e2d262b','modif_68a593e2d262b@example.com','$2y$10$7hHNJEA1cvkFuJH7KEeS8OxCoOsBCfhRUGXgR/iCXg7EqoHGOHPLq','exploitant'),(45,'Modif','Test','modif_68a594bc43e16','modif_68a594bc43e16@example.com','$2y$10$Othfaudj9Mn85SO2GkimM.8ZranvyjHz5JDPvuFEkzwWMDCJb46yW','exploitant'),(46,'Modif','Test','modif_68a59572471c8','modif_68a59572471c8@example.com','$2y$10$hDn5Iy3IC38J4cqhG/b7jOiyCACUI4jjRRiY0G2F4KQkaYWuGWOK2','exploitant'),(47,'Modif','Test','modif_68a595f9e2e79','modif_68a595f9e2e79@example.com','$2y$10$cLFF0a.YrvguopEU05QI6O4MwSoRuAdwUFAtYj3dm8M0hU/Vxcm/y','exploitant'),(48,'Modif','Test','modif_68a59604ac5a0','modif_68a59604ac5a0@example.com','$2y$10$uqg9hI0ONhR3P0/4d0JVX.T/jyVRVKGludMQqDNV.6Sx5EpHyXibO','exploitant'),(49,'Modif','Test','modif_68a59646d6b6e','modif_68a59646d6b6e@example.com','$2y$10$L3TeBktQ5mWSP3ezarzAiuOGlE/IPlLPQIMIdcKq2eW1r/AIyrNaq','exploitant'),(50,'Modif','Test','modif_68a59651372af','modif_68a59651372af@example.com','$2y$10$opuDjxkyeUXM87DIU8DVGugKWiEEPewViE8B4JMNNM2WwqzOBzWby','exploitant'),(51,'Modif','Test','modif_68a59676725b5','modif_68a59676725b5@example.com','$2y$10$odw.ogxOTLlPw/mO9LgEBeYRSottspip/SU1z.InNAdZUoqkVDfdS','exploitant'),(52,'Modif','Test','modif_68a598b5e8170','modif_68a598b5e8170@example.com','$2y$10$UyL/DQ7vAQaIitKhkL2A7OyPGZc3ab2776DA/NvGXo2h3yF7F0Wr6','exploitant'),(53,'Modif','Test','modif_68a598f5b9c7b','modif_68a598f5b9c7b@example.com','$2y$10$pa5cbySQqlar8pbAHkkqoOZjCWbhqc3Gsmv/qMKkVa0I0TyyeQhGi','exploitant'),(54,'Modif','Test','modif_68a5995c17a59','modif_68a5995c17a59@example.com','$2y$10$jJab0/3yJOTcpbWYXRAYrOfhk9nQP04J8JZYHh.Fmma3.nFutzQRK','exploitant'),(55,'Update','Voyage','update_voyage_68a59ca529eab','update_voyage_68a59ca529eab@example.com','$2y$10$sQvAIqUc3FwBNSK3sh.aMu4d4Qzgom7F/L7TMTZ1LFT8kaN05cMQ6','exploitant'),(56,'Update','Voyage','update_voyage_68a5a1ba84b19','update_voyage_68a5a1ba84b19@example.com','$2y$10$x68v2hwLAVcrwFwbgsJQeetzhSJvSEoCNSRHb192RielSa5gwuD8u','exploitant'),(57,'Test','Edit','facture_edit_68a5a31c02b11','facture_edit_68a5a31c02b11@example.com','$2y$10$xtu6W22wJx8kRwgpqpcf7uJfoMXuTrOAKUVsOOeAhFU/uTDhBVD9e','exploitant'),(58,'Update','Voyage','update_voyage_68a5a3281894b','update_voyage_68a5a3281894b@example.com','$2y$10$Y1ImCPJljhsvFEPU7YdRCen9SfHpPjoidQufA4zdj8IBImfvYTs8O','exploitant'),(59,'Update','Voyage','update_voyage_68a5a3da92103','update_voyage_68a5a3da92103@example.com','$2y$10$XvysuHjwaO2H38SzHxdhneMm2CQVpzcYFxn80b4vKYandse0QAFu.','exploitant'),(60,'Update','Voyage','update_voyage_68a5a4bb78850','update_voyage_68a5a4bb78850@example.com','$2y$10$10Cr2ls1zmqr4f7EuDE1Fu5cZ1cBhvhRhzdfg9F4KzsRcXNPUPZGG','exploitant'),(61,'Update','Voyage','update_voyage_68a5a51a6b3bd','update_voyage_68a5a51a6b3bd@example.com','$2y$10$wfscnZ.jAmYkM.F0uRsytuqrNDM2jAB4XNTajpOos6hTV7qvYSAD6','exploitant'),(62,'Admin','Test','admin_68a5a89a2d2e0','admin_68a5a89a2d2e0@example.com','$2y$10$QNMuSmbMC7UaEM6EMyrhiuUmCHNtOw1O/4LIw3.BEYhBlRV3iU5E.','admin'),(63,'Utilisateur','Test','test_user_1123','testuser9005@example.com','$2y$10$yQBIbrH9S./90pLXQHQLE.NhC0BpuR7poraWojKAxak7wK7wmDfcK','exploitant'),(64,'Admin','Test','admin_68a5aa024e870','admin_68a5aa024e870@example.com','$2y$10$kVc9NA8v.u13fIZfjlwVxezJX9WlSemR6Xpy/DeKOqpVjQORMLRxy','admin'),(65,'Utilisateur','Test','test_user_7511','testuser2923@example.com','$2y$10$jnsEfGTY0Ly9PNq.Lgw.CeVjR9BlV6f1V9b5gVEKTeWwHVy/rGy7O','exploitant'),(66,'Admin','Del','admin_68a5aaf5d6dd7','admin_68a5aaf5d6dd7@example.com','$2y$10$/23qiI81ClMltBc7n5ShFejoCu0UsRW67XMUgJDwbkHhLN1NF4zE6','admin'),(68,'Admin','Camion','admin_68a5abf131de8','admin_68a5abf131de8@example.com','$2y$10$YI2DBHPc37J6WuBdOvvNFOGuC6.WS3pKWmLV58COBV4aaOuMR42l.','admin'),(69,'Admin','Camion','admin_68a5ad201adac','admin_68a5ad201adac@example.com','$2y$10$yG48EmmubcB0AfhmIFuAQe/KIVFdQ10FGjXLCS9.Rl2g0TQwXSNM6','admin'),(70,'Admin','List','admin_68a5ae40a3a56','admin_68a5ae40a3a56@example.com','$2y$10$tytai1qsTTFp/76//Y5hTuqb1eR1BBgyLUoaGYQZLcfgojfC/ahnq','admin'),(71,'Admin','Camion','admin_68a5af1719870','admin_68a5af1719870@example.com','$2y$10$F2reOFo9UHK8kdt3a5KDd.d1W5vlRJL0nSa3ipIW8AnOHPMKwKxsu','admin'),(72,'Admin','Camion','admin_68a5afe4b60a1','admin_68a5afe4b60a1@example.com','$2y$10$vKJCvyrrEX/K3/b7VSspN.ac/.R6iFfVCGrSdJpom3/dPiP4wGDtS','admin'),(73,'Admin','DelCamion','admin_68a5b10ae9d9e','admin_68a5b10ae9d9e@example.com','$2y$10$1rwjevD/CSojtHKAmagELeFIkQFpMhfsrAnD3Y9CUayxwFAiaVKIe','admin'),(74,'Admin','Chauffeur','admin_68a5b2167cf65','admin_68a5b2167cf65@example.com','$2y$10$PnJBn6UNaxXjRQMO/aa31ei8N7mM0m37ywyhnwFRPQOAiVUlf3GwC','admin'),(75,'Admin','ListChauffeur','admin_68a5b2cb54d5c','admin_68a5b2cb54d5c@example.com','$2y$10$xp5quvu.j0CB7ZvsXdxdL.cxhUDQiZeUwaPL7kT1Yer/GH.SIGtY.','admin'),(76,'Admin','PutChauffeur','admin_68a5b3835d6f0','admin_68a5b3835d6f0@example.com','$2y$10$ReqfiFORz1y1c/hoVzeU3elBQmW/FtX.B8WoIJamZnFNVU7u9cDwW','admin'),(77,'Admin','PutChauffeur','admin_68a5b3fe58c2c','admin_68a5b3fe58c2c@example.com','$2y$10$7NnXVqvHItznbzWHj1vDSOrfZ0WnlxlbhtMrzvbAXZEnEGqFbdFaC','admin'),(78,'Admin','PutChauffeur','admin_68a5b42bdb7bc','admin_68a5b42bdb7bc@example.com','$2y$10$QJ9GLmp1jiFxdOOiyRKHnecoziv0lItdwzn9ImFsap0o8nkej8kWG','admin'),(79,'Admin','PutChauffeur','admin_68a5b50703776','admin_68a5b50703776@example.com','$2y$10$2EN9EBF75f7fyZPP5uQVBOvboccjMX3mza3M96aI1tg8nB4Xix4nC','admin'),(80,'Admin','DelChauffeur','admin_68a5b5fd67126','admin_68a5b5fd67126@example.com','$2y$10$XUhQTLm8TK.pqUlxyP4.Du441huAaFws3pbMxkXj1NMGeice/EJKm','admin'),(81,'Profil','Test','me_user_68a5bc39cce0a','me_user_68a5bc39cce0a@example.com','$2y$10$I61KbeD3Ya3WZkcjh6.qGeC4OqzX/uPZnVi6LXDZ9uNpm7xBDNfUC','exploitant'),(82,'Demo','Test','demo_user','demo@example.com','$2y$10$MkCjVUm2baaNnY0p78X9vufnCwiDGHsd1iLgPFkTE.vNdsJJn3/Sm','admin');
/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `voyages`
--

DROP TABLE IF EXISTS `voyages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `voyages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero` varchar(50) DEFAULT NULL,
  `date` date NOT NULL,
  `id_camion` int(11) DEFAULT NULL,
  `id_chauffeur` int(11) DEFAULT NULL,
  `statut` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_camion` (`id_camion`),
  KEY `id_chauffeur` (`id_chauffeur`),
  CONSTRAINT `voyages_ibfk_1` FOREIGN KEY (`id_camion`) REFERENCES `camions` (`id`),
  CONSTRAINT `voyages_ibfk_2` FOREIGN KEY (`id_chauffeur`) REFERENCES `chauffeurs` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `voyages`
--

LOCK TABLES `voyages` WRITE;
/*!40000 ALTER TABLE `voyages` DISABLE KEYS */;
INSERT INTO `voyages` VALUES (2,NULL,'2025-08-19',1,1,'planifiee'),(3,NULL,'2025-08-19',1,1,'planifiee'),(4,NULL,'2025-08-19',3,2,'planifiee'),(5,NULL,'2025-08-19',4,3,'planifiee'),(6,NULL,'2025-08-19',5,4,'planifiee'),(7,'V-68a4c4bb71ad5','2025-08-19',7,6,'planifiee'),(8,'V-EVT-68a4d204de80e','2025-08-19',8,7,'planifiee'),(9,'TEST-68a4db2b832f4','2025-08-19',9,9,'planifiee'),(10,'POS-VOYAGE-68a557fed7ed1','2025-08-20',10,10,'planifiee'),(11,'VOYAGE-68a55abe0f8be','2025-08-20',13,11,'planifiee'),(12,'VOYAGE-68a55e075c3b5','2025-08-20',14,12,'planifiee'),(13,'VOYAGE-68a55e58c7f3d','2025-08-20',15,13,'planifiee'),(14,'VOYAGE-68a55e68556dc','2025-08-20',16,14,'planifiee'),(15,'VOYAGE-68a55f3da89a8','2025-08-20',17,15,'planifiee'),(16,'VOYAGE-68a55f544ecb1','2025-08-20',18,16,'planifiee'),(17,'VOYAGE-68a560fa38fa3','2025-08-20',19,17,'planifiee'),(18,'VOYAGE-68a561779e1f7','2025-08-20',20,18,'planifiee'),(19,'POST-68a564d66660c','2025-08-20',21,19,'planifiee'),(20,'POST-68a56654583fb','2025-08-20',22,20,'planifiee'),(21,'VOYAGE-68a5698619847','2025-08-20',23,21,'planifiee'),(22,'POST-68a569e21450c','2025-08-20',24,22,'planifiee'),(23,'MODIF-68a56aec5deb9','2025-08-20',25,23,'planifiee'),(24,'DEL-68a56c8a4c67d','2025-08-20',26,24,'planifiee'),(25,'VOYAGE-68a56f8ea1f52','2025-08-20',27,25,'planifiee'),(26,'POSTVOYAGE-68a57193b446a','2025-08-20',28,26,'planifiee'),(27,'PUTVOYAGE-68a572d7dd391','2025-08-20',29,27,'planifiee'),(28,'PUTVOYAGE-68a574038a0dd-MOD','2025-08-20',30,28,'en_cours'),(30,'MODIF-68a59254da7af','2025-08-20',32,30,'planifiee'),(31,'MODIF-68a592c97762b','2025-08-20',33,31,'planifiee'),(32,'MODIF-68a593cbc61cb','2025-08-20',34,32,'planifiee'),(33,'MODIF-68a593e2ec29a','2025-08-20',35,33,'planifiee'),(34,'MODIF-68a594bc5c6ec','2025-08-20',36,34,'planifiee'),(35,'MODIF-68a5957260636','2025-08-20',37,35,'planifiee'),(36,'MODIF-68a595fa0933b','2025-08-20',38,36,'planifiee'),(37,'MODIF-68a59604cf329','2025-08-20',39,37,'planifiee'),(38,'MODIF-68a59646f3599','2025-08-20',40,38,'planifiee'),(39,'MODIF-68a596514e694','2025-08-20',41,39,'planifiee'),(40,'MODIF-68a596768b34b','2025-08-20',42,40,'planifiee'),(41,'MODIF-68a598b60c3b3','2025-08-20',43,41,'planifiee'),(42,'MODIF-68a598f5d3fc6','2025-08-20',44,42,'planifiee'),(43,'MODIF-68a5995c2fb7a','2025-08-20',45,43,'planifiee'),(44,'PUTVOYAGE-68a59ca5422ad-MOD','2025-08-20',46,44,'en_cours'),(45,'PUTVOYAGE-68a5a1baa291e','2025-08-20',47,45,'planifiee'),(46,'PUTVOYAGE-68a5a32838a1d','2025-08-20',48,46,'planifiee'),(47,'PUTVOYAGE-68a5a3daab200','2025-08-20',49,47,'planifiee'),(48,'PUTVOYAGE-68a5a51a81bda-MOD','2025-08-20',51,49,'en_cours');
/*!40000 ALTER TABLE `voyages` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-22  9:41:21
