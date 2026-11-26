-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 25 nov. 2026 à 11:49
-- Version du serveur : 9.1.0
-- Version de PHP : 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bibliotheques`
--

-- --------------------------------------------------------

--
-- Structure de la table `employes`
--

DROP TABLE IF EXISTS `employes`;
CREATE TABLE IF NOT EXISTS `employes` (
  `id_employe` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `num_telephone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `heure_debut` time DEFAULT NULL,
  `heure_fin` time DEFAULT NULL,
  `jours_travail` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_employe`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `employes`
--

INSERT INTO `employes` (`id_employe`, `nom`, `prenom`, `num_telephone`, `adresse`, `heure_debut`, `heure_fin`, `jours_travail`) VALUES
(7, 'RAKOTONDASOA', '   Vola', '0356585212', 'Anosiala', '17:00:00', '00:00:00', 'Vendredi-Dimanche'),
(6, 'Ranaivo', 'Philipp', '0361245678', 'Lot III T 127 bis', '13:00:00', '21:00:00', 'Lundi - Jeudi');

-- --------------------------------------------------------

--
-- Structure de la table `emprunts`
--

DROP TABLE IF EXISTS `emprunts`;
CREATE TABLE IF NOT EXISTS `emprunts` (
  `id_emprunt` int NOT NULL AUTO_INCREMENT,
  `id_livre` int NOT NULL,
  `id_membre` int NOT NULL,
  `id_employe` int NOT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour_prevue` date NOT NULL,
  `date_retour_effective` date DEFAULT NULL,
  PRIMARY KEY (`id_emprunt`),
  KEY `fk_emprunt_livre` (`id_livre`),
  KEY `fk_emprunt_membre` (`id_membre`),
  KEY `fk_emprunt_employe` (`id_employe`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `emprunts`
--

INSERT INTO `emprunts` (`id_emprunt`, `id_livre`, `id_membre`, `id_employe`, `date_emprunt`, `date_retour_prevue`, `date_retour_effective`) VALUES
(11, 8, 3, 7, '2026-11-25', '2026-11-30', '2026-12-01');

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

DROP TABLE IF EXISTS `livres`;
CREATE TABLE IF NOT EXISTS `livres` (
  `id_livre` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `auteur` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `editeur` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_ajout` date DEFAULT (curdate()),
  `etat` enum('disponible','emprunte','perdu') COLLATE utf8mb4_general_ci DEFAULT 'disponible',
  `id_employe` int DEFAULT NULL,
  PRIMARY KEY (`id_livre`),
  KEY `fk_livres_employes` (`id_employe`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id_livre`, `titre`, `auteur`, `editeur`, `date_ajout`, `etat`, `id_employe`) VALUES
(1, 'L’Étranger  ', 'Albert Camus    ', 'Gallimard  ', '2026-01-10', 'disponible', 1),
(2, ' Le Petit Prince', 'Antoine de Saint-Exupéry', 'Gallimard', '2026-01-12', 'disponible', 1),
(3, '1984', 'George Orwell', 'Secker & Warburg', '2026-01-15', 'disponible', 1),
(4, 'Les Misérables', 'Victor Hugo', 'A. Lacroix', '2026-01-20', 'disponible', 1),
(5, ' L’Alchimiste', 'Paulo Coelho', 'HarperCollins', '2026-02-01', 'disponible', 1),
(6, 'Vazo fitia', 'Jean-Joseph Rabearivelo', 'Éditions Dounia', '2026-02-05', 'disponible', 1),
(7, 'Fondation', 'Isaac Asimov', 'Gnome Press', '2026-02-10', 'disponible', 1),
(8, 'Le Comte de Monte-Cristo', 'Alexandre Dumas', 'Pétion', '2026-02-14', 'emprunte', 1),
(9, 'Solo Leveling - Tome 1', 'Chugong', 'KBooks', '2026-02-20', 'disponible', 1),
(10, 'Dr. Stone - Tome 1', 'Riichiro Inagaki', 'Glénat', '2026-03-01', 'disponible', 1),
(11, '86: Eighty-Six - Volume 1', 'Asato Asato', 'ASCII Media Works', '2026-03-05', 'disponible', 1),
(14, ' Dune', 'Frank Herbert', 'Chilton Books', '2026-03-20', 'disponible', 1),
(20, 'Farming Life', 'Mash Burndead', 'Lans', '2026-10-10', 'disponible', 6),
(18, 'Sikajin\'ny Dadabe', 'Rajaonarivelo', 'Mixte', '2026-10-03', 'disponible', 3),
(19, 'Horimiya', 'Masashi Kishimoto', 'Yoasobi', '2026-10-03', 'disponible', 5);

-- --------------------------------------------------------

--
-- Structure de la table `membres`
--

DROP TABLE IF EXISTS `membres`;
CREATE TABLE IF NOT EXISTS `membres` (
  `id_membre` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `num_telephone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_ajout` date DEFAULT (curdate()),
  PRIMARY KEY (`id_membre`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `membres`
--

INSERT INTO `membres` (`id_membre`, `nom`, `prenom`, `num_telephone`, `adresse`, `date_ajout`) VALUES
(1, 'Randria', 'Aina', '0340011223', 'Itaosy Cité', '2026-01-15'),
(2, 'Razafindrakoto', 'Koloina', '0321122334', 'Sabotsy Namehana', '2026-02-10'),
(3, 'Rajaonarivelo', 'Faly', '0332233445', 'Ambohimanarina', '2026-03-01');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
