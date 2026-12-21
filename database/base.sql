-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: kraya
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
-- Current Database: `kraya`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `kraya` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `kraya`;

--
-- Table structure for table `client`
--

DROP TABLE IF EXISTS `client`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client` (
  `CLIENT_ID` int NOT NULL AUTO_INCREMENT,
  `NOM` varchar(100) NOT NULL,
  `PRENOM` varchar(100) NOT NULL,
  `TELEPHONE` char(10) NOT NULL,
  `EMAIL` varchar(255) DEFAULT NULL,
  `VILLE` varchar(100) DEFAULT NULL,
  `DATE_PERMIS` date DEFAULT NULL,
  `REF_CARNET` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`CLIENT_ID`),
  UNIQUE KEY `TELEPHONE` (`TELEPHONE`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `entretien`
--

DROP TABLE IF EXISTS `entretien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `entretien` (
  `ENTRETIEN_ID` int NOT NULL AUTO_INCREMENT,
  `REF_CAHIER` varchar(50) DEFAULT NULL,
  `VEHICULE_ID` int NOT NULL,
  `TYPE` varchar(100) NOT NULL,
  `DATE_PREVUE` date NOT NULL,
  `DATE_REALISEE` date DEFAULT NULL,
  `COUT_CENT` int NOT NULL,
  `DETAIL` text,
  PRIMARY KEY (`ENTRETIEN_ID`),
  KEY `VEHICULE_ID` (`VEHICULE_ID`),
  CONSTRAINT `entretien_ibfk_1` FOREIGN KEY (`VEHICULE_ID`) REFERENCES `vehicule` (`VEHICULE_ID`),
  CONSTRAINT `entretien_chk_1` CHECK ((`COUT_CENT` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paiement` (
  `PAIEMENT_ID` int NOT NULL AUTO_INCREMENT,
  `RESERVATION_ID` int NOT NULL,
  `MONTANT_CENT` int NOT NULL,
  `DATE_PAIEMENT` date NOT NULL,
  `MODE` varchar(20) NOT NULL,
  `REF_CAHIER` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`PAIEMENT_ID`),
  KEY `RESERVATION_ID` (`RESERVATION_ID`),
  CONSTRAINT `paiement_ibfk_1` FOREIGN KEY (`RESERVATION_ID`) REFERENCES `reservation` (`RESERVATION_ID`) ON DELETE CASCADE,
  CONSTRAINT `paiement_chk_1` CHECK ((`MONTANT_CENT` > 0)),
  CONSTRAINT `paiement_chk_2` CHECK ((`MODE` in (_utf8mb4'especes',_utf8mb4'carte',_utf8mb4'virement')))
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation` (
  `RESERVATION_ID` int NOT NULL AUTO_INCREMENT,
  `CLIENT_ID` int NOT NULL,
  `VEHICULE_ID` int NOT NULL,
  `DATE_CREATION` date DEFAULT NULL,
  `DATE_DEBUT` date NOT NULL,
  `DATE_FIN` date NOT NULL,
  `PRIX_JOUR_CENT` int NOT NULL,
  `CAUTION_CENT` int NOT NULL DEFAULT '0',
  `STATUT` varchar(20) NOT NULL DEFAULT 'en_attente',
  `REF_CAHIER` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`RESERVATION_ID`),
  UNIQUE KEY `unique_client_date_debut` (`CLIENT_ID`,`DATE_DEBUT`),
  KEY `VEHICULE_ID` (`VEHICULE_ID`),
  CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`CLIENT_ID`) REFERENCES `client` (`CLIENT_ID`),
  CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`VEHICULE_ID`) REFERENCES `vehicule` (`VEHICULE_ID`),
  CONSTRAINT `check_caution` CHECK ((`CAUTION_CENT` between 0 and 500000)),
  CONSTRAINT `check_statut` CHECK ((`STATUT` in (_utf8mb4'en_attente',_utf8mb4'confirmee',_utf8mb4'en_cours',_utf8mb4'terminee',_utf8mb4'annulee'))),
  CONSTRAINT `reservation_chk_1` CHECK ((`DATE_DEBUT` < `DATE_FIN`)),
  CONSTRAINT `reservation_chk_2` CHECK ((`PRIX_JOUR_CENT` between 20000 and 80000))
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vehicule`
--

DROP TABLE IF EXISTS `vehicule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicule` (
  `VEHICULE_ID` int NOT NULL AUTO_INCREMENT,
  `IMMATRICULATION` varchar(20) NOT NULL,
  `MARQUE` varchar(50) NOT NULL,
  `MODELE` varchar(50) NOT NULL,
  `ANNEE` year NOT NULL,
  `CARBURANT` varchar(30) NOT NULL,
  `COULEUR` varchar(30) DEFAULT NULL,
  `PRIX_JOUR_CENT` int NOT NULL,
  `KILOMETRAGE` int NOT NULL,
  PRIMARY KEY (`VEHICULE_ID`),
  UNIQUE KEY `IMMATRICULATION` (`IMMATRICULATION`),
  CONSTRAINT `vehicule_chk_1` CHECK ((`PRIX_JOUR_CENT` between 20000 and 80000))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-21 11:50:29
