-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : mer. 12 nov. 2025 à 19:42
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `todo_app`
--

-- --------------------------------------------------------

--
-- Structure de la table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_done` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deadline` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tasks`
--

INSERT INTO `tasks` (`id`, `title`, `description`, `is_done`, `created_at`, `deadline`) VALUES
(16, 'Noël', 'Trouver les cadeaux de Noël', 0, '2025-11-10 10:15:19', '2025-12-20 12:00:00'),
(17, 'DB', 'Forcer LDL à me donner cours encore', 0, '2025-11-10 10:16:21', '2025-11-23 12:00:00'),
(14, 'Cadeau Mad', 'Calendier de l\'avent HP ou KIKO ?', 0, '2025-11-10 10:13:25', '2025-11-22 12:00:00'),
(15, 'Cadeau Rosy', 'Payer cadeu  Rosy', 0, '2025-11-10 10:14:30', '2025-11-21 12:00:00'),
(20, 'Todo', 'Inverse l\'ordre d\'affichage', 0, '2025-11-10 10:19:53', '2025-11-20 12:00:00'),
(18, 'Todo', 'Mettre de la couleur en fonction de l\'urgence de la tâche', 0, '2025-11-10 10:17:32', '2025-11-16 12:00:00'),
(13, 'Formulaire Axel', 'Remplir le formulaire de one.com', 0, '2025-11-10 10:11:32', '2025-11-15 12:59:00'),
(19, 'Todo', 'Faire en sorte de pouvoir mettre plusieurs lignes (css)', 0, '2025-11-10 10:19:00', '2025-11-13 12:00:00');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;