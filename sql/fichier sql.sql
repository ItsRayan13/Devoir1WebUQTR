-- =========================================================
-- TP2 – INF1001 – Script de création de la base de données
-- Base : tp2_activites (MySQL 8 / MariaDB 10+)
-- =========================================================

-- Le script est encodé en UTF-8 : on l'indique au serveur (accents).
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS tp2_activites;
CREATE DATABASE tp2_activites CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp2_activites;

-- Une seule table : les activités
CREATE TABLE activite (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titre       VARCHAR(100) NOT NULL,
    categorie   VARCHAR(50)  NOT NULL,
    date_heure  DATETIME     NOT NULL,
    lieu        VARCHAR(100) NOT NULL,
    image       VARCHAR(255) NOT NULL DEFAULT 'defaut.jpg',
    description TEXT         NOT NULL,
    places      INT          NOT NULL DEFAULT 0
);

-- Données de départ (à remplacer par les activités de votre Travail 1)
INSERT INTO activite (titre, categorie, date_heure, lieu, image, description, places) VALUES
('Introduction à l''IA générative', 'Conférence', '2026-12-03 13:30:00', 'Pavillon Ringuet, local 1012', 'ia.jpg',
 'Une conférence pour comprendre le fonctionnement des grands modèles de langage.', 80),
('Atelier Git et GitHub', 'Atelier', '2026-12-05 10:00:00', 'Laboratoire 2045', 'git.jpg',
 'Atelier pratique : dépôt, commit, branche et fusion.', 25),
('Tournoi de volleyball', 'Sport', '2026-12-06 18:00:00', 'CAPS – gymnase double', 'volley.jpg',
 'Tournoi amical inter-programmes, équipes formées sur place.', 36),
('Soirée cinéma', 'Culture', '2026-12-10 19:00:00', 'Salle Anaïs-Allard-Rousseau', 'cinema.jpg',
 'Projection d''un film suivie d''une discussion.', 120);
