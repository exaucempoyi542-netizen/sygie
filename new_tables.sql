-- --------------------------------------------------------
-- Hôte:                         127.0.0.1
-- Version du serveur:           8.0.30 - MySQL Community Server - GPL
-- SE du serveur:                Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Listage de la structure de la base pour dbsygie

-- Listage de la structure de table dbsygie. ipp
CREATE TABLE IF NOT EXISTS `ipp` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lib` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `pswrd` varchar(255) DEFAULT NULL,
  `sous_prov` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table dbsygie. paiement_edbase
CREATE TABLE IF NOT EXISTS `paiement_edbase` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ecole` varchar(255) DEFAULT NULL,
  `agent` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `nbr` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table dbsygie. paiement_humanite
CREATE TABLE IF NOT EXISTS `paiement_humanite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ecole` varchar(255) DEFAULT NULL,
  `agent` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `nbr` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table dbsygie. paiement_primaire
CREATE TABLE IF NOT EXISTS `paiement_primaire` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ecole` varchar(255) DEFAULT NULL,
  `agent` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `nbr` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Les données exportées n'étaient pas sélectionnées.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
