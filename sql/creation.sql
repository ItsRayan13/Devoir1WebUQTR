-- =========================================================
-- TP2 – Script de création de la base de données
-- Base : tp2_activites (MySQL 8 / MariaDB 10+)
-- Exécution : phpMyAdmin > onglet SQL, ou
--             mysql -u root -p < sql/creation.sql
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

-- Activités du Travail 1 (2 premières) + activités ajoutées pour le TP2
-- Catégories : Arts et artisanat, Arts visuels, Autre
-- Le champ image contient seulement le nom du fichier présent dans img/
INSERT INTO activite (titre, categorie, date_heure, lieu, image, description, places) VALUES
('Art & modelage terre', 'Arts et artisanat', '2027-01-16 10:00:00', 'Pavillon des arts, atelier 101', 'Art-et-modelage-terre.jpg',
 'Apprenez les bases du modelage avec de l’argile et repartez avec votre première création.', 15),

('Peinture aquarelle', 'Arts visuels', '2027-01-18 13:30:00', 'Pavillon des arts, salle 204', 'peinture-aquarelle.jpg',
 'Découvrez les techniques de base de l’aquarelle : dégradés, transparence et superposition de couleurs.', 20),

('Initiation à la poterie', 'Arts et artisanat', '2027-01-23 09:30:00', 'Pavillon des arts, atelier 102', 'poterie.jpg',
 'Atelier de tournage et de façonnage : fabriquez un bol ou une tasse avec l’aide d’un artisan.', 12),

('Atelier de calligraphie', 'Arts visuels', '2027-01-25 18:00:00', 'Bibliothèque, salle d’étude 3', 'calligraphie.jpg',
 'Initiez-vous à la calligraphie à la plume et à l’encre avec plusieurs styles d’écriture.', 18),

('Exposition photo étudiante', 'Arts visuels', '2027-01-30 11:00:00', 'Hall d’honneur', 'exposition-photo.jpg',
 'Venez découvrir les photographies prises par des étudiants sur le thème de la vie sur le campus.', 100),

('Atelier de couture et recyclage', 'Arts et artisanat', '2027-02-04 14:00:00', 'Centre étudiant, local 215', 'couture.jpg',
 'Donnez une seconde vie à vos vieux vêtements : retouches, customisation et petits accessoires.', 16),

('Soirée jeux de société', 'Autre', '2027-02-06 19:00:00', 'Centre étudiant, salle commune', 'jeux-societe.jpg',
 'Une soirée détendue pour rencontrer d’autres étudiants autour de jeux de société de tous genres.', 40),

('Atelier d’écriture créative', 'Autre', '2027-02-11 17:30:00', 'Bibliothèque, salle 2', 'ecriture.jpg',
 'Laissez libre cours à votre imagination avec des exercices d’écriture guidés et un partage en groupe.', 25);
