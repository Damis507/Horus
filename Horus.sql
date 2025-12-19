-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 19 déc. 2025 à 15:37
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Base de données : `horus`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE IF NOT EXISTS `article` (
  `id` int NOT NULL AUTO_INCREMENT,
  `slug` varchar(250) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `content` varchar(500) DEFAULT NULL,
  `description` varchar(500) NOT NULL,
  `images` varchar(250) NOT NULL,
  `video` varchar(255) DEFAULT NULL,
  `prix` int NOT NULL,
  `idCategorie` int NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`id`, `slug`, `nom`, `content`, `description`, `images`, `video`, `prix`, `idCategorie`, `type`) VALUES
(1, 'cinematic_luts_pack', 'Cinematic LUTs Pack', 'Pack de 25 LUTs cinématographiques professionnels', 'Ce pack contient 25 LUTs cinématographiques conçus pour donner à vos vidéos un rendu professionnel digne des grandes productions. Inclut des looks Orange & Teal, Film Noir, Vintage et bien plus. Compatible DaVinci Resolve 17+.', 'staticfiles/medias/articles/cinematic_luts.webp', 'staticfiles/medias/articles/videos/cinematic_luts.mp4', 29, 1, 'lut'),
(2, 'smooth_transitions_resolve', 'Smooth Transitions Pack', 'Plus de 50 transitions fluides et modernes', 'Collection de 50+ transitions fluides incluant des zooms, spins, glitches et wipes. Parfait pour vos montages dynamiques YouTube ou réseaux sociaux. Drag & drop facile, aucun plugin requis.', 'staticfiles/medias/articles/smooth_transitions.webp', NULL, 39, 1, 'transition'),
(3, 'titles_minimal_resolve', 'Minimal Titles Collection', 'Pack de 30 titres minimalistes et élégants', 'Collection de 30 titres animés au design épuré et moderne. Idéal pour vlogs, documentaires et contenus corporate. Textes et couleurs entièrement personnalisables.', 'staticfiles/medias/articles/minimal_titles.webp', NULL, 25, 1, 'title'),
(4, 'color_grading_pack', 'Pro Color Grading Pack', 'Kit complet de correction colorimétrique', 'Kit professionnel contenant 40 PowerGrades, des nodes préréglés et un guide PDF. Transformez vos rushs en images cinématographiques en quelques clics.', 'staticfiles/medias/articles/color_grading.webp', NULL, 49, 1, 'lut'),
(5, 'logo_reveal_pack', 'Logo Reveal Collection', 'Pack de 15 animations de révélation de logo', 'Collection premium de 15 animations de logo incluant des styles glitch, particules, liquide et minimaliste. Compatible After Effects CC 2020+.', 'staticfiles/medias/articles/logo_reveal.webp', NULL, 35, 2, 'logo'),
(6, 'social_media_kit_ae', 'Social Media Kit', 'Kit complet pour réseaux sociaux', 'Plus de 100 templates optimisés pour Instagram, TikTok, YouTube et Facebook. Stories, posts, thumbnails et intros inclus.', 'staticfiles/medias/articles/social_media_kit.webp', NULL, 59, 2, 'motion-graphic,title'),
(7, 'motion_graphics_pack', 'Motion Graphics Elements', 'Pack de 200+ éléments motion design', 'Bibliothèque de 200+ éléments animés : formes, lignes, icônes, backgrounds et overlays. Alpha channel inclus.', 'staticfiles/medias/articles/motion_graphics.webp', NULL, 45, 2, 'motion-graphic'),
(8, 'cinematic_trailer', 'Cinematic Trailer Kit', 'Kit pour créer des bandes-annonces épiques', 'Créez des trailers dignes d Hollywood avec ce kit complet : textes animés, transitions, effets de particules et presets audio-réactifs.', 'staticfiles/medias/articles/cinematic_trailer.webp', NULL, 55, 2, 'transition,title,motion-graphic'),
(9, 'transitions_premiere', 'Transitions Pack Premiere', 'Pack de 60 transitions pour Premiere Pro', 'Collection de 60 transitions modernes avec presets MOGRT. Installation facile via le panneau Essential Graphics. Compatible Premiere Pro CC 2019+.', 'staticfiles/medias/articles/transitions_premiere.webp', NULL, 35, 3, 'transition'),
(10, 'titles_pack_premiere', 'Modern Titles Premiere', 'Pack de 40 titres animés MOGRT', 'Collection de 40 titres animés au format MOGRT. Entièrement personnalisables dans le panneau Essential Graphics sans ouvrir After Effects.', 'staticfiles/medias/articles/titles_premiere.webp', NULL, 29, 3, 'title'),
(11, 'youtube_pack_premiere', 'YouTube Creator Pack', 'Kit complet pour créateurs YouTube', 'Intros, outros, subscribe animations, lower thirds et transitions. Tout pour donner un look pro à votre chaîne YouTube.', 'staticfiles/medias/articles/youtube_premiere.webp', NULL, 49, 3, 'transition,title,logo'),
(12, 'transitions_fcp', 'Transitions Pack FCP', 'Pack de 50 transitions pour Final Cut Pro', 'Collection de 50 transitions optimisées pour Final Cut Pro X. Glisser-déposer simple, paramètres ajustables dans l inspecteur.', 'staticfiles/medias/articles/transitions_fcp.webp', NULL, 35, 4, 'transition'),
(13, 'titles_fcp', 'Cinematic Titles FCP', 'Pack de 25 titres cinématographiques', 'Collection de 25 titres avec animations élégantes. Optimisés pour Final Cut Pro X 10.4+. Polices gratuites incluses.', 'staticfiles/medias/articles/titles_fcp.webp', NULL, 29, 4, 'title'),
(14, 'luts_fcp', 'Film LUTs Pack FCP', 'Pack de 30 LUTs cinématographiques', 'Collection de 30 LUTs pour un rendu film authentique. Installation en un clic, compatible avec l outil de correction colorimétrique natif.', 'staticfiles/medias/articles/luts_fcp.webp', NULL, 25, 4, 'lut'),
(15, 'starter_bundle', 'Starter Bundle', 'Pack débutant multi-logiciels', 'Le bundle parfait pour débuter : 20 LUTs, 30 transitions et 15 titres. Disponible pour DaVinci Resolve, After Effects et Premiere Pro.', 'staticfiles/medias/articles/starter_bundle.webp', NULL, 69, 5, 'lut,transition,title'),
(16, 'pro_bundle', 'Pro Creator Bundle', 'Pack professionnel complet', 'Bundle premium incluant nos meilleurs packs. Plus de 400 éléments pour une valeur exceptionnelle. Mises à jour gratuites incluses.', 'staticfiles/medias/articles/pro_bundle.webp', NULL, 149, 5, 'lut,transition,title,motion-graphic'),
(17, 'ultimate_pack', 'Ultimate Creator Pack', 'Le pack ultime tout-en-un', 'Notre offre la plus complète : templates pour tous les logiciels. Plus de 600 éléments, mises à jour à vie et support prioritaire.', 'staticfiles/medias/articles/ultimate_pack.webp', NULL, 199, 5, 'lut,transition,title,motion-graphic,logo'),
(19, 'test', 'test', 'loljljljl', 'hjfdsiocphvfdiop', 'staticfiles/medias/articles/693f3f5684f0b_testr.jpg', 'staticfiles/medias/videos/693f3f5685394_ubarda vid compress.mp4', 70, 1, 'transition,title,motion-graphic');

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id`, `nom`) VALUES
(1, 'DaVinci Resolve'),
(2, 'After Effects'),
(3, 'Premiere Pro'),
(4, 'Final Cut Pro'),
(5, 'Bundles');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero_commande` varchar(50) NOT NULL,
  `id_utilisateur` int NOT NULL,
  `date_commande` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_ht` decimal(10,2) NOT NULL,
  `total_ttc` decimal(10,2) NOT NULL,
  `statut` varchar(50) DEFAULT 'validée',
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_commande` (`numero_commande`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id`, `numero_commande`, `id_utilisateur`, `date_commande`, `total_ht`, `total_ttc`, `statut`) VALUES
(1, 'HOR-20251218-C7A966', 7, '2025-12-18 10:49:32', 39.00, 46.80, 'validée');

-- --------------------------------------------------------

--
-- Structure de la table `commande_detail`
--

DROP TABLE IF EXISTS `commande_detail`;
CREATE TABLE IF NOT EXISTS `commande_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_commande` int NOT NULL,
  `id_article` int NOT NULL,
  `quantite` int NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_commande` (`id_commande`),
  KEY `id_article` (`id_article`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `commande_detail`
--

INSERT INTO `commande_detail` (`id`, `id_commande`, `id_article`, `quantite`, `prix_unitaire`) VALUES
(1, 1, 2, 1, 39.00);

-- --------------------------------------------------------

--
-- Structure de la table `note`
--

DROP TABLE IF EXISTS `note`;
CREATE TABLE IF NOT EXISTS `note` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `id_article` int NOT NULL,
  `note` int NOT NULL,
  `date_note` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_note` (`id_utilisateur`,`id_article`),
  KEY `id_article` (`id_article`)
) ;

--
-- Déchargement des données de la table `note`
--

INSERT INTO `note` (`id`, `id_utilisateur`, `id_article`, `note`, `date_note`) VALUES
(1, 7, 2, 4, '2025-12-18 10:49:50');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `power` varchar(6) NOT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_token_expire` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `name`, `email`, `password`, `power`, `reset_token`, `reset_token_expire`) VALUES
(3, 'demo', 'demo@demo.fr', 'demo', 'user', NULL, NULL),
(4, 'admin', 'admin@admin.fr', '$2y$10$gI/RIk2sbYM3sI4eiJB.Yu1JaSAQpbVnPaT0uEznbMwkUrBiOqqGO', 'admin', NULL, NULL),

-- --------------------------------------------------------

--
-- Structure de la table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `id_article` int NOT NULL,
  `date_ajout` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`id_utilisateur`,`id_article`),
  KEY `id_article` (`id_article`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;