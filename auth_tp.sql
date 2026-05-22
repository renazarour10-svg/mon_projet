-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 22 mai 2026 à 04:29
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `auth_tp`
--

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(180) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_inscription` datetime DEFAULT current_timestamp(),
  `photo_profil` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user',
  `tentatives_connexion` int(11) DEFAULT 0,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `prenom`, `nom`, `email`, `mot_de_passe`, `date_inscription`, `photo_profil`, `role`, `tentatives_connexion`, `reset_token`, `reset_expiration`) VALUES
(1, 'rey', 'zazou', 'reyzazou@email.com', '$2y$10$xzea3FL2okEs4Yyf/ycrBOLP/1vOmaSfzdjEWlaXplb377mfySENC', '2026-05-22 01:06:28', NULL, 'user', 0, NULL, NULL),
(2, 'rey', 'zazou', 'reyzaru@email.com', '$2y$10$32GNh2lb1eRLkfTOOZSaoeqQuBgQjqQGGs3voDEmPyE1fkZse2IuO', '2026-05-22 01:08:18', NULL, 'user', 0, NULL, NULL),
(3, 'carla', 'zarou', 'carlazarou@email.com', '$2y$10$XiOlQhUX.iWZMqPsRias/OwEJeVNAeBnyOI/WpPRXclTtnDapJR9.', '2026-05-22 01:10:49', NULL, 'user', 0, NULL, NULL),
(4, 'rayane', 'zarour', 'rayanezarour@email.com', '$2y$10$jvzN6OgcG5pE5M9hkpPXkujtNcvrzzxPhStNtXpCt6HGWVMfDRcRS', '2026-05-22 01:19:05', NULL, 'user', 0, NULL, NULL),
(5, 'nour', 'amer', 'nouramer@email.com', '$2y$10$M0HoUza6pkWXgVD0snaUr.yQfbPe.3UooZ67S95NX75CIqQ4YP0w.', '2026-05-22 02:02:18', NULL, 'user', 0, NULL, NULL),
(6, 'yasso', 'zazou', 'yassozazaou@email.com', '$2y$10$bnle5wZPavnxQ20roeRPquzEUmg8CILShqg.c2CmVS4UZjSV8rzt2', '2026-05-22 02:13:24', NULL, 'user', 0, NULL, NULL),
(7, 'rey', 'Zr', 'reiiinazarou@email.com', '$2y$10$82JPrIQE.bfkspHTliaa/uGVztBiCdbw/5enJSkEvwN5OF7IClliy', '2026-05-22 03:28:48', '', 'user', 0, NULL, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
