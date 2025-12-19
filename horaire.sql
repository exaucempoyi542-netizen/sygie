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


-- Listage de la structure de table dbsygie. horaire
CREATE TABLE IF NOT EXISTS `horaire` (
  `id` int NOT NULL AUTO_INCREMENT,
  `classe` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `jour` varchar(255) DEFAULT NULL,
  `un_cours` varchar(255) DEFAULT NULL,
  `un_hdeb` varchar(255) DEFAULT NULL,
  `un_hfin` varchar(255) DEFAULT NULL,
  `deux_cours` varchar(255) DEFAULT NULL,
  `deux_hdeb` varchar(255) DEFAULT NULL,
  `deux_hfin` varchar(255) DEFAULT NULL,
  `trois_cours` varchar(255) DEFAULT NULL,
  `trois_hdeb` varchar(255) DEFAULT NULL,
  `trois_hfin` varchar(255) DEFAULT NULL,
  `quatre_cours` varchar(255) DEFAULT NULL,
  `quatre_hdeb` varchar(255) DEFAULT NULL,
  `quatre_hfin` varchar(255) DEFAULT NULL,
  `cinq_cours` varchar(255) DEFAULT NULL,
  `cinq_hdeb` varchar(255) DEFAULT NULL,
  `cinq_hfin` varchar(255) DEFAULT NULL,
  `six_cours` varchar(255) DEFAULT NULL,
  `six_hdeb` varchar(255) DEFAULT NULL,
  `six_hfin` varchar(255) DEFAULT NULL,
  `ecole` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Les données exportées n'étaient pas sélectionnées.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
