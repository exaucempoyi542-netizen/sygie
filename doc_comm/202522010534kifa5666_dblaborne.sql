-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : sam. 11 jan. 2025 à 06:25
-- Version du serveur : 10.6.20-MariaDB
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `kifa5666_dblaborne`
--

-- --------------------------------------------------------

--
-- Structure de la table `accueil`
--

CREATE TABLE `accueil` (
  `id` int(11) NOT NULL,
  `premier` varchar(255) DEFAULT NULL,
  `deuxieme` varchar(255) DEFAULT NULL,
  `troisieme` varchar(255) DEFAULT NULL,
  `apropos` varchar(255) DEFAULT NULL,
  `mission` varchar(255) DEFAULT NULL,
  `objectif` varchar(255) DEFAULT NULL,
  `vision` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `accueil`
--

INSERT INTO `accueil` (`id`, `premier`, `deuxieme`, `troisieme`, `apropos`, `mission`, `objectif`, `vision`) VALUES
(1, '202402050953IMG-20240304-WA0112.jpg', '202402050953IMG-20240304-WA0115.jpg', '202402050953IMG-20240304-WA0102.jpg', 'Complexe scolaire laborne muanda est une école bilingue qui dispose une formation de qualité à vos enfants ', 'Couvrir l\'étendue du pays ', 'Éduqué sans concurrence ', 'Promouvoir l\'enseignant ');

-- --------------------------------------------------------

--
-- Structure de la table `administratif`
--

CREATE TABLE `administratif` (
  `matricule` varchar(255) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `post` varchar(255) DEFAULT NULL,
  `prenom` varchar(255) DEFAULT NULL,
  `sexe` varchar(255) DEFAULT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `datnais` varchar(255) DEFAULT NULL,
  `statut` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `administratif`
--

INSERT INTO `administratif` (`matricule`, `nom`, `post`, `prenom`, `sexe`, `lieu`, `datnais`, `statut`) VALUES
('KIK411329', 'KIKAPA', 'FUNINA', 'FAUSTIN', 'M', 'KINS', '2024-04-28', 'valide'),
('Kik75154', 'Kikapa ', 'Funina ', 'Faus', 'F', 'Kinshasa', '1992-05-02', 'en attente'),
('kik895795', 'kikapa', 'funina', 'faustin', 'M', 'kinshas', '2024-04-30', 'valide'),
('Kim667153', 'Kimbuisi', 'kalamalu', 'elie', 'M', 'kinshasa', '2024-03-03', 'valide'),
('Mus17838', 'Musuamba ', 'Kabasele', 'CHANTAL', 'F', 'Kananga', '1997-05-17', 'valide'),
('Mus50630', 'Musuamba ', 'Kabasele', 'CHANTAL', 'F', 'Kananga', '1997-05-17', 'en attente'),
('Mus862435', 'Musuamba ', 'Kabasele', 'CHANTAL', 'F', 'Kananga', '1997-05-17', 'en attente'),
('Mut303885', 'Muteba', 'Malemba', 'Kerene', 'M', 'Kinshasa', '1990-05-02', 'en attente');

-- --------------------------------------------------------

--
-- Structure de la table `annee`
--

CREATE TABLE `annee` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `annee`
--

INSERT INTO `annee` (`id`, `lib`) VALUES
(1, '2023-2024'),
(2, '2024-2025');

-- --------------------------------------------------------

--
-- Structure de la table `caisse`
--

CREATE TABLE `caisse` (
  `ref` varchar(255) NOT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `users` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `mois` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `caisse`
--

INSERT INTO `caisse` (`ref`, `motif`, `type`, `montant`, `devise`, `dat`, `users`, `annee`, `mois`) VALUES
('BC0220050925', 'paiement_frais', 'entré', '600', 'USD', '2024-05-02', 'Mus17838', '2023-2024', '05'),
('BC0221050944', 'paiement_salaire', 'sortie', '300', 'USD', '2024-05-02', 'Mus17838', '2023-2024', '05'),
('BC0303040752', 'paiement_frais', 'entrÃ©', '4000', 'USD', '2024-04-03', 'admin', '2024-2025', '04'),
('BC0304040712', 'paiement_salaire', 'sortie', '45', 'USD', '2024-04-03', 'admin', '2024-2025', '04'),
('BC0304040722', 'Retrait', 'sortie', '100', 'USD', '2024-04-03', 'admin', '2024-2025', '04'),
('BC0317040705', 'Retrait', 'sortie', '48', 'USD', '2024-04-03', 'admin', '2024-2025', '04'),
('BC0336040704', 'paiement_frais', 'entrÃ©', '400', 'USD', '2024-04-03', 'admin', '2024-2025', '04'),
('BC0342040717', 'Site web', 'sortie', '7', 'USD', '2024-04-03', 'admin', '2024-2025', '04'),
('BC2729040140', 'Site web', 'sortie', '10', 'USD', '2024-04-27', 'admin', '2024-2025', '04'),
('FRAIS2714040121', 'paiement_frais', 'entrÃ©', '10', 'USD', '2024-04-27', 'admin', '2024-2025', '04'),
('FRAIS2737041247', 'paiement_frais', 'entrÃ©', '20', 'USD', '2024-04-27', 'admin', '2024-2025', '04'),
('SAL0316041249', 'paiement_salaire', 'sortie', '70', 'USD', '2024-04-03', 'admin', '2024-2025', '04'),
('SAL0317041231', 'paiement_salaire', 'sortie', '279', 'USD', '2024-04-03', 'admin', '2024-2025', '04');

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `lib`) VALUES
(3, 'normal'),
(4, 'prise en charge'),
(5, 'Affiliation');

-- --------------------------------------------------------

--
-- Structure de la table `communique`
--

CREATE TABLE `communique` (
  `id` int(255) NOT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `fichier` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `classe` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `users` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `communique_eleve`
--

CREATE TABLE `communique_eleve` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `fichier` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `classe` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `users` varchar(255) DEFAULT NULL,
  `statut` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `communique_eleve`
--

INSERT INTO `communique_eleve` (`id`, `titre`, `description`, `fichier`, `cycle`, `classe`, `section`, `annee`, `dat`, `users`, `statut`) VALUES
(1, 'webview', 'communiquÃ©', '202431030729COMMUNIQUE DE PRESSE NÂ°14 BUFORDI 2024.pdf', 'maternelle', '1', 'aucune', '2024-2025', '2024-03-31', 'admin', 'valide');

-- --------------------------------------------------------

--
-- Structure de la table `connexion`
--

CREATE TABLE `connexion` (
  `id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `pswrd` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `connexion`
--

INSERT INTO `connexion` (`id`, `username`, `pswrd`, `type`) VALUES
(8, 'kim298104', '1234', 'client'),
(9, 'Kim978526', '1234', 'users'),
(10, 'Kim89660', '1234', 'users'),
(11, '263542', '1234', 'membre'),
(12, '201529', '1234', 'eleve'),
(13, '208512', '1234', 'eleve'),
(14, '246943', '1234', 'eleve'),
(15, '184360', '1234', 'eleve'),
(16, '108323', '1234', 'eleve'),
(17, 'kim929276', '1234', 'administratif'),
(18, 'kim761940', '1234', 'enseignant'),
(19, 'kim246571', '1234', 'eleve'),
(20, 'Kim978701', '1234', 'eleve'),
(21, 'kim3543', '1234', 'enseignant'),
(22, 'kim556939', '1234', 'administratif'),
(23, 'Kim567456', '1234', 'eleve'),
(24, 'Kim344545', '1234', 'enseignant'),
(25, 'Kim667153', '1234', 'administratif'),
(26, 'adm79779', '1234', 'eleve'),
(27, 'adm288288', '1234', 'eleve'),
(28, 'Joh216842', '1234', 'eleve'),
(29, 'kim408181', '1234', 'eleve'),
(30, 'kim252878', '1234', 'eleve'),
(31, 'kim222772', '1234', 'eleve'),
(32, 'kim498346', '1234', 'eleve'),
(33, 'kim36962', '1234', 'eleve'),
(34, 'kim239250', '1234', 'eleve'),
(35, 'kim922362', '1234', 'eleve'),
(36, 'kim883965', '1234', 'eleve'),
(37, 'kim126693', '1234', 'eleve'),
(38, 'kim37347', '1234', 'enseignant'),
(39, 'kim309842', '1234', 'enseignant'),
(40, 'kim933195', '1234', 'enseignant'),
(41, 'KIK663905', '1234', 'eleve'),
(42, 'KIK88799', '1234', 'eleve'),
(43, 'KIK246312', '1234', 'enseignant'),
(44, 'KIK411329', '1234', 'administratif'),
(45, 'kik895795', '1234', 'administratif'),
(46, 'pri708917', '1234', 'eleve'),
(47, 'pri702784', '1234', 'eleve'),
(48, 'Kik75154', '1234', 'administratif'),
(49, 'MUS561121', '1234', 'eleve'),
(50, 'MUS45965', '1234', 'eleve'),
(51, 'MUS29543', '1234', 'eleve'),
(52, 'Mus50630', '1234', 'administratif'),
(53, 'Mus862435', '1234', 'administratif'),
(54, 'Mus17838', '1234', 'administratif'),
(55, 'Pr?53894', '1234', 'eleve'),
(56, 'Mut303885', '1234', 'administratif'),
(57, 'Dit525236', '1234', 'eleve'),
(58, 'Ngo848209', '1234', 'eleve'),
(59, 'Ngo563728', '1234', 'eleve'),
(60, 'Pan947226', '1234', 'eleve'),
(61, 'Pan308270', '1234', 'eleve'),
(62, 'Mab115971', '1234', 'eleve');

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--

CREATE TABLE `cours` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `classe` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `cours`
--

INSERT INTO `cours` (`id`, `lib`, `cycle`, `classe`, `section`, `annee`) VALUES
(1, 'Produit Alimentaire', 'maternelle', '1', 'aucune', '2024-2025'),
(3, 'Alphabet', 'maternelle', '1', 'aucune', '2024-2025'),
(4, 'MÃ©decin gÃ©nÃ©ral', 'maternelle', '5', 'aucune', '2024-2025'),
(5, 'Frais acadÃ©mique ', 'maternelle', 'tous', 'aucune', '2024-2025');

-- --------------------------------------------------------

--
-- Structure de la table `cycle_edbase`
--

CREATE TABLE `cycle_edbase` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `cycle_edbase`
--

INSERT INTO `cycle_edbase` (`id`, `lib`, `description`, `logo`) VALUES
(1, 'education de base', '7 et 8eme', '202403050807IMG-20240304-WA0111.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `cycle_humanite`
--

CREATE TABLE `cycle_humanite` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `cycle_humanite`
--

INSERT INTO `cycle_humanite` (`id`, `lib`, `description`, `logo`) VALUES
(1, 'humanite', '1ere en 4eme', '202403050851IMG-20240304-WA0080.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `cycle_maternelle`
--

CREATE TABLE `cycle_maternelle` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `cycle_maternelle`
--

INSERT INTO `cycle_maternelle` (`id`, `lib`, `description`, `logo`) VALUES
(1, 'Maternelle', 'Crèche, 1en 3eme', '202403050809IMG-20240304-WA0108.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `cycle_primaire`
--

CREATE TABLE `cycle_primaire` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `cycle_primaire`
--

INSERT INTO `cycle_primaire` (`id`, `lib`, `description`, `logo`) VALUES
(1, 'Primaire', '1ere en 6eme', '202403050838IMG-20240304-WA0110.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `dat`
--

CREATE TABLE `dat` (
  `dat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `dat`
--

INSERT INTO `dat` (`dat`) VALUES
('2023-08-03'),
('2023-08-04'),
('2023-08-05'),
('2023-08-06'),
('2023-08-07'),
('2023-08-08'),
('2023-08-09'),
('2023-08-10'),
('2023-08-11'),
('2023-08-12'),
('2023-08-13'),
('2023-08-14'),
('2023-08-15'),
('2023-08-16'),
('2023-08-17'),
('2023-08-18'),
('2023-08-19'),
('2023-08-20'),
('2023-08-21'),
('2023-08-22'),
('2023-08-23'),
('2023-08-24'),
('2023-08-25'),
('2023-08-26'),
('2023-08-27'),
('2023-08-28'),
('2023-08-29'),
('2023-08-30'),
('2023-08-31'),
('2023-09-01'),
('2023-09-02'),
('2023-09-03'),
('2023-09-04'),
('2023-09-05'),
('2023-09-06'),
('2023-09-07'),
('2023-09-08'),
('2023-09-09'),
('2023-09-10'),
('2023-09-11'),
('2023-09-12'),
('2023-09-13'),
('2023-09-14'),
('2023-09-15'),
('2023-09-16'),
('2023-09-17'),
('2023-09-18'),
('2023-09-19'),
('2023-09-20'),
('2023-09-21'),
('2023-09-22'),
('2023-09-23'),
('2023-09-24'),
('2023-09-25'),
('2023-09-26'),
('2023-09-27'),
('2023-09-28'),
('2023-09-29'),
('2023-09-30'),
('2023-10-01'),
('2023-10-02'),
('2023-10-03'),
('2023-10-04'),
('2023-10-05'),
('2023-10-06'),
('2023-10-07'),
('2023-10-08'),
('2023-10-09'),
('2023-10-10'),
('2023-10-11'),
('2023-10-12'),
('2023-10-13'),
('2023-10-14'),
('2023-10-15'),
('2023-10-16'),
('2023-10-17'),
('2023-10-18'),
('2023-10-19'),
('2023-10-20'),
('2023-10-21'),
('2023-10-22'),
('2023-10-23'),
('2023-10-24'),
('2023-10-25'),
('2023-10-26'),
('2023-10-27'),
('2023-10-28'),
('2023-10-29'),
('2023-10-30'),
('2023-10-31'),
('2023-11-01'),
('2023-11-02'),
('2023-11-03'),
('2023-11-04'),
('2023-11-05'),
('2023-11-06'),
('2023-11-07'),
('2023-11-08'),
('2023-11-09'),
('2023-11-10'),
('2023-11-11'),
('2023-11-12'),
('2023-11-13'),
('2023-11-14'),
('2023-11-15'),
('2023-11-16'),
('2023-11-17'),
('2023-11-18'),
('2023-11-19'),
('2023-11-20'),
('2023-11-21'),
('2023-11-22'),
('2023-11-23'),
('2023-11-24'),
('2023-11-25'),
('2023-11-26'),
('2023-11-27'),
('2023-11-28'),
('2023-11-29'),
('2023-11-30'),
('2023-12-01'),
('2023-12-02'),
('2023-12-03'),
('2023-12-04'),
('2023-12-05'),
('2023-12-06'),
('2023-12-07'),
('2023-12-08'),
('2023-12-09'),
('2023-12-10'),
('2023-12-11'),
('2023-12-12'),
('2023-12-13'),
('2023-12-14'),
('2023-12-15'),
('2023-12-16'),
('2023-12-17'),
('2023-12-18'),
('2023-12-19'),
('2023-12-20'),
('2023-12-21'),
('2023-12-22'),
('2023-12-23'),
('2023-12-24'),
('2023-12-25'),
('2023-12-26'),
('2023-12-27'),
('2023-12-28'),
('2023-12-29'),
('2023-12-30'),
('2023-12-31'),
('2024-01-01'),
('2024-01-02'),
('2024-01-03'),
('2024-01-04'),
('2024-01-05'),
('2024-01-06'),
('2024-01-07'),
('2024-01-08'),
('2024-01-09'),
('2024-01-10'),
('2024-01-11'),
('2024-01-12'),
('2024-01-13'),
('2024-01-14'),
('2024-01-15'),
('2024-01-16'),
('2024-01-17'),
('2024-01-18'),
('2024-01-19'),
('2024-01-20'),
('2024-01-21'),
('2024-01-22'),
('2024-01-23'),
('2024-01-24'),
('2024-01-25'),
('2024-01-26'),
('2024-01-27'),
('2024-01-28'),
('2024-01-29'),
('2024-01-30'),
('2024-01-31'),
('2024-02-01'),
('2024-02-02'),
('2024-02-03'),
('2024-02-04'),
('2024-02-05'),
('2024-02-06'),
('2024-02-07'),
('2024-02-08'),
('2024-02-09'),
('2024-02-10'),
('2024-02-11'),
('2024-02-12'),
('2024-02-13'),
('2024-02-14'),
('2024-02-15'),
('2024-02-16'),
('2024-02-17'),
('2024-02-18'),
('2024-02-19'),
('2024-02-20'),
('2024-02-21'),
('2024-02-22'),
('2024-02-23'),
('2024-02-24'),
('2024-02-25'),
('2024-02-26'),
('2024-02-27'),
('2024-02-28'),
('2024-02-29'),
('2024-03-01'),
('2024-03-02'),
('2024-03-03'),
('2024-03-04'),
('2024-03-05'),
('2024-03-06'),
('2024-03-07'),
('2024-03-08'),
('2024-03-09'),
('2024-03-10'),
('2024-03-11'),
('2024-03-12'),
('2024-03-13'),
('2024-03-14'),
('2024-03-15'),
('2024-03-16'),
('2024-03-17'),
('2024-03-18'),
('2024-03-19'),
('2024-03-20'),
('2024-03-21'),
('2024-03-22'),
('2024-03-23'),
('2024-03-24'),
('2024-03-25'),
('2024-03-26'),
('2024-03-27'),
('2024-03-28'),
('2024-03-29'),
('2024-03-30'),
('2024-03-31'),
('2024-04-01'),
('2024-04-02'),
('2024-04-03'),
('2024-04-04'),
('2024-04-05'),
('2024-04-06'),
('2024-04-07'),
('2024-04-08'),
('2024-04-09'),
('2024-04-10'),
('2024-04-11'),
('2024-04-12'),
('2024-04-13'),
('2024-04-14'),
('2024-04-15'),
('2024-04-16'),
('2024-04-17'),
('2024-04-18'),
('2024-04-19'),
('2024-04-20'),
('2024-04-21'),
('2024-04-22'),
('2024-04-23'),
('2024-04-24'),
('2024-04-25'),
('2024-04-26'),
('2024-04-27'),
('2024-04-28'),
('2024-04-29'),
('2024-04-30'),
('2024-05-01'),
('2024-05-02'),
('2024-05-03'),
('2024-05-04'),
('2024-05-05'),
('2024-05-06'),
('2024-05-07'),
('2024-05-08'),
('2024-05-09'),
('2024-05-10'),
('2024-05-11'),
('2024-05-12'),
('2024-05-13'),
('2024-05-14'),
('2024-05-15'),
('2024-05-16'),
('2024-05-17'),
('2024-05-18'),
('2024-05-19'),
('2024-05-20'),
('2024-05-21'),
('2024-05-22'),
('2024-05-23'),
('2024-05-24'),
('2024-05-25'),
('2024-05-26'),
('2024-05-27'),
('2024-05-28'),
('2024-05-29'),
('2024-05-30'),
('2024-05-31'),
('2024-06-01'),
('2024-06-02'),
('2024-06-03'),
('2024-06-04'),
('2024-06-05'),
('2024-06-06'),
('2024-06-07'),
('2024-06-08'),
('2024-06-09'),
('2024-06-10'),
('2024-06-11'),
('2024-06-12'),
('2024-06-13'),
('2024-06-14'),
('2024-06-15'),
('2024-06-16'),
('2024-06-17'),
('2024-06-18'),
('2024-06-19'),
('2024-06-20'),
('2024-06-21'),
('2024-06-22'),
('2024-06-23'),
('2024-06-24'),
('2024-06-25'),
('2024-06-26'),
('2024-06-27'),
('2024-06-28'),
('2024-06-29'),
('2024-06-30'),
('2024-07-01'),
('2024-07-02'),
('2024-07-03'),
('2024-07-04'),
('2024-07-05'),
('2024-07-06'),
('2024-07-07'),
('2024-07-08'),
('2024-07-09'),
('2024-07-10'),
('2024-07-11'),
('2024-07-12'),
('2024-07-13'),
('2024-07-14'),
('2024-07-15'),
('2024-07-16'),
('2024-07-17'),
('2024-07-18'),
('2024-07-19'),
('2024-07-20'),
('2024-07-21'),
('2024-07-22'),
('2024-07-23'),
('2024-07-24'),
('2024-07-25'),
('2024-07-26'),
('2024-07-27'),
('2024-07-28'),
('2024-07-29'),
('2024-07-30'),
('2024-07-31'),
('2024-08-01'),
('2024-08-02'),
('2024-08-03'),
('2024-08-04'),
('2024-08-05'),
('2024-08-06'),
('2024-08-07'),
('2024-08-08'),
('2024-08-09'),
('2024-08-10'),
('2024-08-11'),
('2024-08-12'),
('2024-08-13'),
('2024-08-14'),
('2024-08-15'),
('2024-08-16'),
('2024-08-17'),
('2024-08-18'),
('2024-08-19'),
('2024-08-20'),
('2024-08-21'),
('2024-08-22'),
('2024-08-23'),
('2024-08-24'),
('2024-08-25'),
('2024-08-26'),
('2024-08-27'),
('2024-08-28'),
('2024-08-29'),
('2024-08-30'),
('2024-08-31'),
('2024-09-01'),
('2024-09-02'),
('2024-09-03'),
('2024-09-04'),
('2024-09-05'),
('2024-09-06'),
('2024-09-07'),
('2024-09-08'),
('2024-09-09'),
('2024-09-10'),
('2024-09-11'),
('2024-09-12'),
('2024-09-13'),
('2024-09-14'),
('2024-09-15'),
('2024-09-16'),
('2024-09-17'),
('2024-09-18'),
('2024-09-19'),
('2024-09-20'),
('2024-09-21'),
('2024-09-22'),
('2024-09-23'),
('2024-09-24'),
('2024-09-25'),
('2024-09-26'),
('2024-09-27'),
('2024-09-28'),
('2024-09-29'),
('2024-09-30'),
('2024-10-01'),
('2024-10-02'),
('2024-10-03'),
('2024-10-04'),
('2024-10-05'),
('2024-10-06'),
('2024-10-07'),
('2024-10-08'),
('2024-10-09'),
('2024-10-10'),
('2024-10-11'),
('2024-10-12'),
('2024-10-13'),
('2024-10-14'),
('2024-10-15'),
('2024-10-16'),
('2024-10-17'),
('2024-10-18'),
('2024-10-19'),
('2024-10-20'),
('2024-10-21'),
('2024-10-22'),
('2024-10-23'),
('2024-10-24'),
('2024-10-25'),
('2024-10-26'),
('2024-10-27'),
('2024-10-28'),
('2024-10-29'),
('2024-10-30'),
('2024-10-31'),
('2024-11-01'),
('2024-11-02'),
('2024-11-03'),
('2024-11-04'),
('2024-11-05'),
('2024-11-06'),
('2024-11-07'),
('2024-11-08'),
('2024-11-09'),
('2024-11-10'),
('2024-11-11'),
('2024-11-12'),
('2024-11-13'),
('2024-11-14'),
('2024-11-15'),
('2024-11-16'),
('2024-11-17'),
('2024-11-18'),
('2024-11-19'),
('2024-11-20'),
('2024-11-21'),
('2024-11-22'),
('2024-11-23'),
('2024-11-24'),
('2024-11-25'),
('2024-11-26'),
('2024-11-27'),
('2024-11-28'),
('2024-11-29'),
('2024-11-30'),
('2024-12-01'),
('2024-12-02'),
('2024-12-03'),
('2024-12-04'),
('2024-12-05'),
('2024-12-06'),
('2024-12-07'),
('2024-12-08'),
('2024-12-09'),
('2024-12-10'),
('2024-12-11'),
('2024-12-12'),
('2024-12-13'),
('2024-12-14'),
('2024-12-15'),
('2024-12-16'),
('2024-12-17'),
('2024-12-18'),
('2024-12-19'),
('2024-12-20'),
('2024-12-21'),
('2024-12-22'),
('2024-12-23'),
('2024-12-24'),
('2024-12-25'),
('2024-12-26'),
('2024-12-27'),
('2024-12-28'),
('2024-12-29'),
('2024-12-30'),
('2024-12-31'),
('2025-01-01'),
('2025-01-02'),
('2025-01-03'),
('2025-01-04'),
('2025-01-05'),
('2025-01-06'),
('2025-01-07'),
('2025-01-08'),
('2025-01-09'),
('2025-01-10'),
('2025-01-11');

-- --------------------------------------------------------

--
-- Structure de la table `denomination`
--

CREATE TABLE `denomination` (
  `id` int(11) NOT NULL,
  `creation` varchar(255) DEFAULT NULL,
  `siege` varchar(255) DEFAULT NULL,
  `duree` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `denomination`
--

INSERT INTO `denomination` (`id`, `creation`, `siege`, `duree`, `devise`) VALUES
(1, 'JE SUIS avec ', 'JE tur', 'ZJJDEjuuy', 'JE SUIS AVEC LA ');

-- --------------------------------------------------------

--
-- Structure de la table `ecole`
--

CREATE TABLE `ecole` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `tel` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `logo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `ecole`
--

INSERT INTO `ecole` (`id`, `nom`, `devise`, `adresse`, `tel`, `email`, `logo`) VALUES
(1, 'CS B Laborne Muanda', 'L\'excellence est notre cible', 'Av Orveleau 507, Q océan muanda', '+243 896 480 582', 'Contact@csblabornemuanda.org', '202402050953IMG-20240305-WA0055_1.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `eleve`
--

CREATE TABLE `eleve` (
  `matricule` varchar(255) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `post` varchar(255) DEFAULT NULL,
  `prenom` varchar(255) DEFAULT NULL,
  `sexe` varchar(255) DEFAULT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `datnais` varchar(255) DEFAULT NULL,
  `categorie` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `classe` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `statut` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `eleve`
--

INSERT INTO `eleve` (`matricule`, `nom`, `post`, `prenom`, `sexe`, `lieu`, `datnais`, `categorie`, `cycle`, `classe`, `section`, `dat`, `statut`, `annee`) VALUES
('adm288288', 'admin', 'admin', 'admin', 'M', 'kinshasa', '2024-03-10', 'normal', 'maternelle', '1', 'aucune', '2024-03-31', 'valide', '2024-2025'),
('Dit525236', 'Ditu', 'Siku', 'Arnold', 'M', 'Muanda', '2024-05-27', 'normal', 'maternelle', '1', 'aucune', '2024-05-27', 'valide', '2023-2024'),
('Joh216842', 'Johnny', 'admin', 'Paul', 'M', 'kinshasa', '2024-03-03', 'normal', 'maternelle', '1', 'aucune', '2024-03-31', 'valide', '2024-2025'),
('KIK663905', 'KIKAPA', 'KUSAKISA', 'FAURIA', 'M', 'KINSHASA', '1111-11-11', 'normal', 'maternelle', '1', 'aucune', '2024-04-27', 'valide', '2024-2025'),
('KIK88799', 'KIKAPA', 'FUNINA', 'KERENE', 'M', 'KINSHASA', '2024-04-27', 'normal', 'primaire', '1', 'aucune', '2024-04-27', 'valide', '2024-2025'),
('kim126693', 'kimbuisi', 'kalamalu', 'elisson', 'M', 'kinshasa', '2024-04-01', 'normal', 'humanitÃ©', '1', 'Scientifique', '2024-04-03', 'valide', '2024-2025'),
('kim222772', 'kimbuisi', 'kalamalu', 'elie', 'M', 'kinshasa', '2024-03-16', 'prise en charge', 'maternelle', '1', 'aucune', '2024-03-31', 'valide', '2024-2025'),
('kim239250', 'kimbuisi', 'kalamalu', 'elisson', 'M', 'kinshasa', '2024-04-06', 'normal', 'primaire', '1', 'aucune', '2024-04-02', 'valide', '2024-2025'),
('kim36962', 'kimbuisi', 'kalamalu', 'elisson', 'M', 'kinshasa', '2024-04-05', 'normal', 'humanitÃ©', '1', 'Scientifique', '2024-04-02', 'valide', '2024-2025'),
('kim498346', 'kimbuisi', 'kalamalu', 'elie', 'M', 'kinshasa', '2024-04-05', 'normal', 'Ã©ducation de base', '7', 'aucune', '2024-04-02', 'valide', '2024-2025'),
('Kim567456', 'Nom', 'PostNom', 'Prenom', 'M', 'kinshasa', '2024-03-10', 'Affiliation', 'maternelle', '1', 'aucune', '2024-03-24', 'valide', '2024-2025'),
('kim883965', 'kimbuisi', 'kalamalu', 'elie', 'M', 'kinshasa', '2024-04-03', 'normal', 'maternelle', '3', 'aucune', '2024-04-02', 'valide', '2024-2025'),
('kim922362', 'kimbuisi', 'kalamalu', 'elie', 'M', 'kinshasa', '2024-04-11', 'normal', 'maternelle', '2', 'aucune', '2024-04-02', 'valide', '2024-2025'),
('Mab115971', 'Mabiala', 'Mabiala', 'Joseph', 'M', 'Kananga', '2024-05-27', 'normal', 'humanité', '3', 'Scientifique', '2024-05-27', 'valide', '2023-2024'),
('MUS29543', 'Taty', 'Luzolo', 'Esther', 'F', 'Muanda', '2024-05-17', 'normal', 'maternelle', '1', 'aucune', '2024-05-02', 'en attente', '2023-2024'),
('MUS45965', 'MUSUAMBA', 'KABASELE', 'CHANTAL', 'F', 'Kananga', '2024-05-17', 'normal', 'maternelle', '1', 'aucune', '2024-05-02', 'en attente', '2023-2024'),
('MUS561121', 'MUSUAMBA', 'KABASELE', 'CHANTAL', 'F', 'Kananga', '2024-05-17', 'normal', 'maternelle', '1', 'aucune', '2024-05-02', 'en attente', '2023-2024'),
('Ngo563728', 'Ngoma', 'Muaka', 'Divine', 'F', 'Muanda', '2024-05-27', 'normal', 'primaire', '3', 'aucune', '2024-05-27', 'valide', '2023-2024'),
('Ngo848209', 'Ngoma', 'Muaka', 'Divine', 'F', 'Muanda', '2024-05-27', 'normal', 'primaire', '3', 'aucune', '2024-05-27', 'valide', '2023-2024'),
('Pan308270', 'Panzu', 'Mbaba', 'Merdi', 'M', 'Muanda', '2024-05-27', 'normal', 'éducation de base', '7', 'aucune', '2024-05-27', 'valide', '2023-2024'),
('Pan947226', 'Panzu', 'Mbaba', 'Merdi', 'M', 'Muanda', '2024-05-27', 'normal', 'éducation de base', '7', 'aucune', '2024-05-27', 'valide', '2023-2024'),
('Pr?53894', 'Prééminence', 'Bokele', 'Nkumu', 'M', 'Muanda', '2022-10-12', 'normal', 'maternelle', '1', 'aucune', '2024-05-02', 'valide', '2023-2024'),
('pri702784', 'primaire2', 'kii', 'kkk', 'M', 'KIN', '1111-11-11', 'normal', 'primaire', '2', 'aucune', '2024-05-01', 'en attente', '2023-2024'),
('pri708917', 'primaire', 'kikapa', 'faustin', 'M', 'KINSHASA', '2024-05-01', 'normal', 'primaire', '1', 'aucune', '2024-05-01', 'en attente', '2023-2024');

-- --------------------------------------------------------

--
-- Structure de la table `encours`
--

CREATE TABLE `encours` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `encours`
--

INSERT INTO `encours` (`id`, `lib`) VALUES
(1, '2023-2024');

-- --------------------------------------------------------

--
-- Structure de la table `enseignant`
--

CREATE TABLE `enseignant` (
  `matricule` varchar(255) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `post` varchar(255) DEFAULT NULL,
  `prenom` varchar(255) DEFAULT NULL,
  `sexe` varchar(255) DEFAULT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `datnais` varchar(255) DEFAULT NULL,
  `statut` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `enseignant`
--

INSERT INTO `enseignant` (`matricule`, `nom`, `post`, `prenom`, `sexe`, `lieu`, `datnais`, `statut`) VALUES
('KIK246312', 'KIKAPA', 'FUNINA', 'FAUSTIN', 'M', 'KINSHASA', '2024-04-27', 'valide'),
('Kim344545', 'Kimbuisi', 'kalamalu', 'elie', 'M', 'kinshasa', '2024-03-03', 'valide'),
('kim933195', 'kimbuisi', 'kalamalu', 'elisson', 'M', 'kinshasa', '2024-04-01', 'valide');

-- --------------------------------------------------------

--
-- Structure de la table `examen`
--

CREATE TABLE `examen` (
  `id` int(11) NOT NULL,
  `cours` varchar(255) DEFAULT NULL,
  `contenu` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `ponderation` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `enseignant` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `formation`
--

CREATE TABLE `formation` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `debut` varchar(255) DEFAULT NULL,
  `fin` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `formation`
--

INSERT INTO `formation` (`id`, `lib`, `description`, `montant`, `devise`, `debut`, `fin`, `logo`) VALUES
(5, 'MÃ©decin gÃ©nÃ©ral', 'ouicuy', '40', 'USD', '2024-04-05', '2024-04-04', '202404040656automate.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `frais`
--

CREATE TABLE `frais` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `categorie` varchar(255) DEFAULT NULL,
  `premiere` varchar(255) DEFAULT NULL,
  `deuxieme` varchar(255) DEFAULT NULL,
  `troisieme` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `classe` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `frais`
--

INSERT INTO `frais` (`id`, `lib`, `categorie`, `premiere`, `deuxieme`, `troisieme`, `devise`, `annee`, `cycle`, `classe`, `section`) VALUES
(16, 'Frais scolaire', 'normal', '120', '150', '200', 'USD', '2024-2025', 'maternelle', '1', 'aucune'),
(17, 'Frais scolaire', 'Affiliation', '100', '120', '152', 'USD', '2024-2025', 'maternelle', '1', 'aucune'),
(18, 'Frais scolaire', 'Affiliation', '500', '500', '150', 'USD', '2024-2025', 'primaire', '1', 'aucune'),
(20, 'Frais scolaire', 'prise en charge', '150', '200', '250', 'USD', '2024-2025', 'maternelle', 'toutes les classes', 'aucune'),
(21, 'Frais scolaire', 'prise en charge', '150', '555', '505', 'USD', '2024-2025', 'maternelle', 'toutes les classes', 'aucune'),
(22, 'Frais scolaire', 'normal', '100', '100', '100', 'USD', '2024-2025', 'Ã©ducation de base', '1', 'aucune'),
(23, 'Frais scolaire', 'normal', '150', '125', '200', 'USD', '2024-2025', 'humanitÃ©', 'toutes les classes', 'Scientifique'),
(24, 'Frais scolaire', 'normal', '120', '120', '120', 'USD', '2024-2025', 'maternelle', '2', 'aucune'),
(25, 'Frais scolaire', 'normal', '120', '150', '200', 'USD', '2024-2025', 'maternelle', '3', 'aucune'),
(26, 'Frais scolaire', 'normal', '110', '110', '80', 'USD', '2024-2025', 'primaire', 'toutes les classes', 'aucune'),
(27, 'Frais scolaire', 'normal', '100', '100', '120', 'USD', '2023-2024', 'primaire', 'toutes les classes', 'aucune'),
(28, 'Frais scolaire', 'normal', '100', '100', '120', 'USD', '2023-2024', 'maternelle', 'toutes les classes', 'aucune'),
(29, 'Frais scolaire', 'normal', '100', '100', '120', 'USD', '2023-2024', 'Ã©ducation de base', 'toutes les classes', 'aucune'),
(30, 'Frais scolaire', 'normal', '100', '100', '120', 'USD', '2023-2024', 'humanitÃ©', 'toutes les classes', 'Scientifique'),
(31, 'Frais scolaire', 'normal', '174', '100', '65', 'USD', '2023-2024', 'maternelle', '3', 'aucune'),
(32, 'Frais scolaire', 'normal', '174', '100', '65', 'USD', '2023-2024', 'maternelle', '1', 'aucune');

-- --------------------------------------------------------

--
-- Structure de la table `image`
--

CREATE TABLE `image` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `fichier` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `image`
--

INSERT INTO `image` (`id`, `lib`, `fichier`) VALUES
(2, 'reduit', '202403040135Affiche Convention - rÃ©duit.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `interro`
--

CREATE TABLE `interro` (
  `id` int(11) NOT NULL,
  `cours` varchar(255) DEFAULT NULL,
  `contenu` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `ponderation` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `enseignant` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `motif`
--

CREATE TABLE `motif` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `motif`
--

INSERT INTO `motif` (`id`, `lib`) VALUES
(1, 'salaire'),
(2, 'transport'),
(3, 'dÃ©compte final '),
(4, 'versement  hors Ã©cole ');

-- --------------------------------------------------------

--
-- Structure de la table `motif_entre`
--

CREATE TABLE `motif_entre` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `motif_entre`
--

INSERT INTO `motif_entre` (`id`, `lib`) VALUES
(6, 'paiement_frais'),
(7, 'Alphabet');

-- --------------------------------------------------------

--
-- Structure de la table `motif_sortie`
--

CREATE TABLE `motif_sortie` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `motif_sortie`
--

INSERT INTO `motif_sortie` (`id`, `lib`) VALUES
(5, 'Transport'),
(6, 'Achat craie'),
(7, 'Avance sur salaire');

-- --------------------------------------------------------

--
-- Structure de la table `objet`
--

CREATE TABLE `objet` (
  `id` int(11) NOT NULL,
  `objet` varchar(255) DEFAULT NULL,
  `strategie` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `objet`
--

INSERT INTO `objet` (`id`, `objet`, `strategie`) VALUES
(1, 'JE SUIS AVEC TOI uuuuuuuuuuuuu', 'PAR CE QUE NOUS SOMMESnnnnnnnnnn');

-- --------------------------------------------------------

--
-- Structure de la table `organe`
--

CREATE TABLE `organe` (
  `id` int(11) NOT NULL,
  `organe` varchar(255) DEFAULT NULL,
  `mandat` varchar(255) DEFAULT NULL,
  `perte` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `organe`
--

INSERT INTO `organe` (`id`, `organe`, `mandat`, `perte`) VALUES
(1, 'AVEC MOI JE SUIS BIEN,,,,,,,,,,,,,,,,nnnnn', '5 ANSnnnnnnnnnn', '6MOIS');

-- --------------------------------------------------------

--
-- Structure de la table `paie`
--

CREATE TABLE `paie` (
  `id` int(11) NOT NULL,
  `matricule` varchar(255) NOT NULL,
  `brut` varchar(255) DEFAULT NULL,
  `dimes` varchar(255) DEFAULT NULL,
  `frais_scol` varchar(255) DEFAULT NULL,
  `cnss` varchar(255) DEFAULT NULL,
  `dgi` varchar(255) DEFAULT NULL,
  `avc` varchar(255) DEFAULT NULL,
  `kiosq` varchar(255) DEFAULT NULL,
  `bnb` varchar(255) DEFAULT NULL,
  `social` varchar(255) DEFAULT NULL,
  `autres` varchar(255) DEFAULT NULL,
  `prime` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `mois` varchar(255) DEFAULT NULL,
  `solde` varchar(255) DEFAULT NULL,
  `pret` varchar(255) DEFAULT NULL,
  `users` varchar(255) DEFAULT NULL,
  `ref` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Déchargement des données de la table `paie`
--

INSERT INTO `paie` (`id`, `matricule`, `brut`, `dimes`, `frais_scol`, `cnss`, `dgi`, `avc`, `kiosq`, `bnb`, `social`, `autres`, `prime`, `devise`, `annee`, `type`, `dat`, `mois`, `solde`, `pret`, `users`, `ref`) VALUES
(6, 'Kim667153', '1200', '7', '5', '8', '4', '10', '4', '7', '1', '0', '200', 'USD', '2024-2025', 'administratif', '2024-04-02', 'FÃ©vrier', '1520', '34', 'admin', 'SAL0230040100'),
(7, 'kim933195', '180', '5', '2', '1', '7', '6', '8', '2', '10', '0', '70', 'USD', '2024-2025', 'enseignant', '2024-04-03', 'Avril', '70', '0', 'admin', 'SAL0316041249'),
(8, 'kim933195', '180', '5', '2', '1', '7', '6', '8', '2', '10', '0', '70', 'USD', '2024-2025', 'enseignant', '2024-04-03', 'Mai', '279', '0', 'admin', 'SAL0317041231');

-- --------------------------------------------------------

--
-- Structure de la table `paiement_salaire`
--

CREATE TABLE `paiement_salaire` (
  `ref` varchar(255) NOT NULL,
  `matricule` varchar(255) NOT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `dimes` varchar(255) DEFAULT NULL,
  `frais_scol` varchar(255) DEFAULT NULL,
  `cnss` varchar(255) DEFAULT NULL,
  `dgi` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `mois` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `solde` varchar(255) DEFAULT NULL,
  `pret` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `paiement_salaire`
--

INSERT INTO `paiement_salaire` (`ref`, `matricule`, `montant`, `dimes`, `frais_scol`, `cnss`, `dgi`, `devise`, `annee`, `type`, `mois`, `dat`, `solde`, `pret`) VALUES
('1', 'Kim667153', '1200', '7', '5', '8', '4', 'USD', '2024-2025', 'administratif', 'Janvier', '2024-03-31', '1166', '10'),
('3', 'Kim667153', '1200', '7', '5', '8', '4', 'USD', '2024-2025', 'administratif', 'FÃ©vrier', '2024-03-31', '1166', '10');

-- --------------------------------------------------------

--
-- Structure de la table `photo`
--

CREATE TABLE `photo` (
  `matricule` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `photo`
--

INSERT INTO `photo` (`matricule`, `logo`) VALUES
('184360', '202422030338auto.jpg'),
('kim126693', '202403041149auto.jpg'),
('kim3543', '202422030351automate.jpg'),
('kim556939', '202422030319IMG-20220808-WA0025.jpg'),
('Kim978701', '202422030130auto.jpg'),
('Mus17838', '202402050859Snapchat-694368085.jpg'),
('Mut303885', '202402050938IMG_20240315_190317.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `presence`
--

CREATE TABLE `presence` (
  `id` int(11) NOT NULL,
  `matricule` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `statut` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `classe` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `presence`
--

INSERT INTO `presence` (`id`, `matricule`, `dat`, `statut`, `cycle`, `classe`, `section`, `annee`) VALUES
(28, 'Kim567456', '2024-03-27', 'PrÃ©sent', 'maternelle', '1', 'aucune', '2024-2025');

-- --------------------------------------------------------

--
-- Structure de la table `pret`
--

CREATE TABLE `pret` (
  `ref` varchar(255) NOT NULL,
  `matricule` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `users` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `pret`
--

INSERT INTO `pret` (`ref`, `matricule`, `montant`, `devise`, `dat`, `annee`, `users`) VALUES
('PRET3138031124', 'Kim667153', '12', 'USD', '2024-03-31', '2024-2025', 'admin'),
('PRET3138031140', 'Kim667153', '12', 'USD', '2024-03-31', '2024-2025', 'admin'),
('SAL3111031053', 'Kim667153', '10', 'USD', '2024-03-31', '2024-2025', 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `recu`
--

CREATE TABLE `recu` (
  `ref` varchar(255) NOT NULL,
  `matricule` varchar(255) DEFAULT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `tranche` varchar(255) DEFAULT NULL,
  `montantpercu` varchar(255) DEFAULT NULL,
  `rest` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `users` varchar(255) DEFAULT NULL,
  `cycle` varchar(255) DEFAULT NULL,
  `classe` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `recu`
--

INSERT INTO `recu` (`ref`, `matricule`, `nom`, `annee`, `dat`, `lib`, `tranche`, `montantpercu`, `rest`, `devise`, `users`, `cycle`, `classe`) VALUES
('FRAIS0205040234', 'adm288288', 'admin admin', '2024-2025', '2024-04-02', 'Frais scolaire premiere tranche', 'premiere', '40', '80', 'USD', 'admin', 'maternelle', '1'),
('FRAIS0254040115', 'adm288288', 'admin admin', '2024-2025', '2024-04-02', 'Frais scolaire deuxieme tranche', 'deuxieme', '62', '88', 'USD', 'admin', 'maternelle', '1'),
('FRAIS2714040121', 'KIK88799', 'KIKAPA FUNINA', '2024-2025', '2024-04-27', 'Frais scolaire premiere tranche', 'premiere', '10', '100', 'USD', 'admin', 'primaire', '1'),
('FRAIS2737041247', 'KIK663905', 'KIKAPA KUSAKISA', '2024-2025', '2024-04-27', 'Frais scolaire premiere tranche', 'premiere', '20', '100', 'USD', 'admin', 'maternelle', '1');

-- --------------------------------------------------------

--
-- Structure de la table `releve`
--

CREATE TABLE `releve` (
  `id` int(11) NOT NULL,
  `frais` varchar(255) DEFAULT NULL,
  `tranche` varchar(255) DEFAULT NULL,
  `eleve` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `dat` varchar(255) DEFAULT NULL,
  `users` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `ref` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `releve`
--

INSERT INTO `releve` (`id`, `frais`, `tranche`, `eleve`, `montant`, `devise`, `dat`, `users`, `annee`, `ref`) VALUES
(29, '3', NULL, '108323', '25', 'USD', '2024-03-22', 'admin', '2024-2025', 'FRAIS2219030831'),
(30, '2', NULL, '108323', '125', 'USD', '2024-03-22', 'admin', '2024-2025', 'FRAIS2219030851'),
(32, '3', NULL, '108323', '40', 'USD', '2024-03-22', 'admin', '2024-2025', 'FRAIS2245031148'),
(33, '3', NULL, '108323', '40', 'USD', '2024-03-22', 'admin', '2024-2025', 'FRAIS2258030801'),
(34, '2', NULL, '108323', '67', 'USD', '2024-03-22', 'admin', '2024-2025', 'FRAIS2202030908'),
(35, '3', NULL, '108323', '10', 'USD', '2024-03-23', 'admin', '2024-2025', 'FRAIS2320031045'),
(36, '3', NULL, 'Kim567456', '40', 'USD', '2024-03-27', 'admin', '2024-2025', 'FRAIS2713030544'),
(52, '16', 'deuxieme', 'adm288288', '62', 'USD', '2024-04-02', 'admin', '2024-2025', 'FRAIS0254040115'),
(53, '16', 'premiere', 'adm288288', '40', 'USD', '2024-04-02', 'admin', '2024-2025', 'FRAIS0205040234'),
(55, '16', 'premiere', 'KIK663905', '20', 'USD', '2024-04-27', 'admin', '2024-2025', 'FRAIS2737041247'),
(56, '26', 'premiere', 'KIK88799', '10', 'USD', '2024-04-27', 'admin', '2024-2025', 'FRAIS2714040121');

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

CREATE TABLE `role` (
  `matricule` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`matricule`, `role`) VALUES
('KIK411329', 'administrateur'),
('kim556939', 'prefet'),
('Kim667153', 'administrateur'),
('kim929276', 'caisse'),
('Mus17838', 'administrateur'),
('Mus50630', 'administrateur'),
('Mus862435', 'administrateur');

-- --------------------------------------------------------

--
-- Structure de la table `salaire`
--

CREATE TABLE `salaire` (
  `matricule` varchar(255) NOT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `dimes` varchar(255) DEFAULT NULL,
  `frais_scol` varchar(255) DEFAULT NULL,
  `cnss` varchar(255) DEFAULT NULL,
  `dgi` varchar(255) DEFAULT NULL,
  `avc` varchar(255) DEFAULT NULL,
  `kiosq` varchar(255) DEFAULT NULL,
  `bnb` varchar(255) DEFAULT NULL,
  `social` varchar(255) DEFAULT NULL,
  `autres` varchar(255) DEFAULT NULL,
  `prime` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `annee` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `salaire`
--

INSERT INTO `salaire` (`matricule`, `montant`, `dimes`, `frais_scol`, `cnss`, `dgi`, `avc`, `kiosq`, `bnb`, `social`, `autres`, `prime`, `devise`, `annee`, `type`) VALUES
('KIK246312', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'USD', '2024-2025', 'enseignant'),
('Kim344545', '200', '7', '17', '5', '7', '5', '2', '5', '2', '1', '50', 'USD', '2024-2025', 'enseignant'),
('Kim667153', '1200', '7', '5', '8', '4', '10', '4', '7', '1', '0', '200', 'USD', '2024-2025', 'administratif'),
('kim933195', '180', '5', '2', '1', '7', '6', '8', '2', '10', '0', '70', 'USD', '2024-2025', 'enseignant');

-- --------------------------------------------------------

--
-- Structure de la table `section`
--

CREATE TABLE `section` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `section`
--

INSERT INTO `section` (`id`, `lib`) VALUES
(1, 'Scientifique'),
(2, 'LittÃ©raire'),
(3, 'Achat craie');

-- --------------------------------------------------------

--
-- Structure de la table `section_organise`
--

CREATE TABLE `section_organise` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `section_organise`
--

INSERT INTO `section_organise` (`id`, `lib`, `description`, `logo`) VALUES
(1, 'Maternelle', '1ere en 3eme Maternelle', '202428040600mat2.jpg'),
(2, 'DE 1ere en 4eme', '', '202429040814IMG-20230920-WA0048.jpg'),
(3, 'DE 1ere en 4eme', '', '202429040858IMG-20230916-WA0092.jpg'),
(4, 'Scientifique', '5', '202429040818IMG-20230926-WA0074.jpg'),
(5, 'Scientifique', '1 en 4eme', '202403050841IMG-20240304-WA0087.jpg'),
(6, 'LittÃ©raire', '1 en 4eme', '202403050818IMG-20240304-WA0117.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `service`
--

CREATE TABLE `service` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `montant` varchar(255) DEFAULT NULL,
  `devise` varchar(255) DEFAULT NULL,
  `datdeb` varchar(255) DEFAULT NULL,
  `datfin` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `branche` varchar(255) DEFAULT NULL,
  `categorie` varchar(255) DEFAULT NULL,
  `periode` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `service`
--

INSERT INTO `service` (`id`, `lib`, `description`, `montant`, `devise`, `datdeb`, `datfin`, `logo`, `branche`, `categorie`, `periode`) VALUES
(1, 'Site web', 'nom de domaine <br> mails pro', '40', 'USD', '2024-04-03', '2024-08-03', '202403041057auto.jpg', NULL, NULL, NULL),
(2, 'Riz', 'wqdw', '40', 'CDF', '2024-04-04', '2024-05-11', NULL, 'Alphabet', 'Riz', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `taux`
--

CREATE TABLE `taux` (
  `id` int(11) NOT NULL,
  `montant` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `taux`
--

INSERT INTO `taux` (`id`, `montant`) VALUES
(1, '2800');

-- --------------------------------------------------------

--
-- Structure de la table `video`
--

CREATE TABLE `video` (
  `id` int(11) NOT NULL,
  `lib` varchar(255) DEFAULT NULL,
  `fichier` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `video`
--

INSERT INTO `video` (`id`, `lib`, `fichier`) VALUES
(1, 'video', '2024030401282023-01-28 20-57-21.mkv'),
(3, 'esefbvsdfgsrfvgsfv', '2024030402050b6cdbd1499f4a29873e0cd1e28c6d41 - Copie (2).mp4'),
(4, 'vzrefvszf', '2024030402162c9f9f83f21f4f1c96a74055bb3ed773.mp4'),
(5, 'rethedtrgtdrhgsfzfdazfdsfqdfcsce', '202403040257525a7168834b73edd739d6e35f57736c.mp4');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `accueil`
--
ALTER TABLE `accueil`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `administratif`
--
ALTER TABLE `administratif`
  ADD PRIMARY KEY (`matricule`);

--
-- Index pour la table `annee`
--
ALTER TABLE `annee`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `caisse`
--
ALTER TABLE `caisse`
  ADD PRIMARY KEY (`ref`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `communique`
--
ALTER TABLE `communique`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `communique_eleve`
--
ALTER TABLE `communique_eleve`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cycle_edbase`
--
ALTER TABLE `cycle_edbase`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cycle_humanite`
--
ALTER TABLE `cycle_humanite`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cycle_maternelle`
--
ALTER TABLE `cycle_maternelle`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cycle_primaire`
--
ALTER TABLE `cycle_primaire`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `dat`
--
ALTER TABLE `dat`
  ADD PRIMARY KEY (`dat`);

--
-- Index pour la table `denomination`
--
ALTER TABLE `denomination`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `ecole`
--
ALTER TABLE `ecole`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `eleve`
--
ALTER TABLE `eleve`
  ADD PRIMARY KEY (`matricule`);

--
-- Index pour la table `encours`
--
ALTER TABLE `encours`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `enseignant`
--
ALTER TABLE `enseignant`
  ADD PRIMARY KEY (`matricule`);

--
-- Index pour la table `examen`
--
ALTER TABLE `examen`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `formation`
--
ALTER TABLE `formation`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `frais`
--
ALTER TABLE `frais`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `image`
--
ALTER TABLE `image`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `interro`
--
ALTER TABLE `interro`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `motif`
--
ALTER TABLE `motif`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `motif_entre`
--
ALTER TABLE `motif_entre`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `motif_sortie`
--
ALTER TABLE `motif_sortie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `objet`
--
ALTER TABLE `objet`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `organe`
--
ALTER TABLE `organe`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paie`
--
ALTER TABLE `paie`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paiement_salaire`
--
ALTER TABLE `paiement_salaire`
  ADD PRIMARY KEY (`ref`);

--
-- Index pour la table `photo`
--
ALTER TABLE `photo`
  ADD PRIMARY KEY (`matricule`);

--
-- Index pour la table `presence`
--
ALTER TABLE `presence`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `pret`
--
ALTER TABLE `pret`
  ADD PRIMARY KEY (`ref`);

--
-- Index pour la table `recu`
--
ALTER TABLE `recu`
  ADD PRIMARY KEY (`ref`);

--
-- Index pour la table `releve`
--
ALTER TABLE `releve`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`matricule`);

--
-- Index pour la table `salaire`
--
ALTER TABLE `salaire`
  ADD PRIMARY KEY (`matricule`);

--
-- Index pour la table `section`
--
ALTER TABLE `section`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `section_organise`
--
ALTER TABLE `section_organise`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `taux`
--
ALTER TABLE `taux`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `accueil`
--
ALTER TABLE `accueil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `annee`
--
ALTER TABLE `annee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `communique`
--
ALTER TABLE `communique`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `communique_eleve`
--
ALTER TABLE `communique_eleve`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `connexion`
--
ALTER TABLE `connexion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT pour la table `cours`
--
ALTER TABLE `cours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `cycle_edbase`
--
ALTER TABLE `cycle_edbase`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `cycle_humanite`
--
ALTER TABLE `cycle_humanite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `cycle_maternelle`
--
ALTER TABLE `cycle_maternelle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `cycle_primaire`
--
ALTER TABLE `cycle_primaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `denomination`
--
ALTER TABLE `denomination`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `ecole`
--
ALTER TABLE `ecole`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `encours`
--
ALTER TABLE `encours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `examen`
--
ALTER TABLE `examen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `formation`
--
ALTER TABLE `formation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `frais`
--
ALTER TABLE `frais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `image`
--
ALTER TABLE `image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `interro`
--
ALTER TABLE `interro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `motif`
--
ALTER TABLE `motif`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `motif_entre`
--
ALTER TABLE `motif_entre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `motif_sortie`
--
ALTER TABLE `motif_sortie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `objet`
--
ALTER TABLE `objet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `organe`
--
ALTER TABLE `organe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `paie`
--
ALTER TABLE `paie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `presence`
--
ALTER TABLE `presence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `releve`
--
ALTER TABLE `releve`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT pour la table `section`
--
ALTER TABLE `section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `section_organise`
--
ALTER TABLE `section_organise`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `service`
--
ALTER TABLE `service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `taux`
--
ALTER TABLE `taux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `video`
--
ALTER TABLE `video`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
