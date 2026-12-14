-- Jeu de données de test - Coopérative de livraison à moto
-- À exécuter après database/create_tables.sql

USE livraison_moto;

-- Réinitialisation (ordre inverse des dépendances)
DELETE FROM tournees;
DELETE FROM pannes_moto;
DELETE FROM parametres_salaire;
DELETE FROM distances_depot_zone;
DELETE FROM motos;
DELETE FROM livreurs;
DELETE FROM zones_livraison;
DELETE FROM depots;

-- ------------------------------------------------------------
-- Dépôts (2)
-- ------------------------------------------------------------
INSERT INTO depots (id, nom, adresse) VALUES
  (1, 'Dépôt Analakely', 'Lot II A 12, Analakely, Antananarivo'),
  (2, 'Dépôt Andraharo', 'Zone Industrielle, Andraharo, Antananarivo');

-- ------------------------------------------------------------
-- Zones de livraison (4)
-- ------------------------------------------------------------
INSERT INTO zones_livraison (id, nom, description) VALUES
  (1, 'Analakely', 'Centre-ville'),
  (2, 'Ivandry', 'Quartier affaires'),
  (3, 'Ankorondrano', 'Zone commerciale'),
  (4, '67 Ha', 'Quartier résidentiel');

-- ------------------------------------------------------------
-- Distances dépôt -> zone (km) pour tous les couples utilisés
-- ------------------------------------------------------------
INSERT INTO distances_depot_zone (depot_id, zone_id, distance_km) VALUES
  (1, 1, 2.0),
  (1, 2, 7.5),
  (1, 3, 6.0),
  (1, 4, 4.5),
  (2, 1, 6.5),
  (2, 2, 5.0),
  (2, 3, 4.0),
  (2, 4, 8.0);

-- ------------------------------------------------------------
-- Livreurs (4)
-- ------------------------------------------------------------
INSERT INTO livreurs (id, nom, telephone, actif) VALUES
  (1, 'Rakoto Jean',      '034 01 111 11', TRUE),
  (2, 'Randria Paul',     '034 02 222 22', TRUE),
  (3, 'Rabe Hery',        '034 03 333 33', TRUE),
  (4, 'Andry Solo',       '034 04 444 44', TRUE);

-- ------------------------------------------------------------
-- Motos (4)
-- ------------------------------------------------------------
INSERT INTO motos (id, immatriculation, marque, modele, active) VALUES
  (1, '1234-TAA', 'Honda',  'Wave 110', TRUE),
  (2, '5678-TAB', 'Yamaha', 'Crypton',  TRUE),
  (3, '9012-TAC', 'Suzuki', 'Smash',    TRUE),
  (4, '3456-TAD', 'Honda',  'XR 125',   TRUE);

-- ------------------------------------------------------------
-- Paramètres salaire (versement minimum par moto, historisés)
-- ------------------------------------------------------------
INSERT INTO parametres_salaire
  (moto_id, applicable_a_partir_du, versement_minimum, taux_si_minimum_atteint, taux_si_inferieur)
VALUES
  (1, '2026-04-01', 20000.00, 0.2500, 0.0800),
  (2, '2026-04-01', 20000.00, 0.2500, 0.0800),
  (3, '2026-04-01', 18000.00, 0.2500, 0.0800),
  (4, '2026-04-01', 18000.00, 0.2500, 0.0800);

-- ------------------------------------------------------------
-- Tournées (réparties sur 2 mois, plusieurs par jour)
-- Cas particulier : livreur 1 (Rakoto Jean) sur moto 1 le 2026-04-10
--                   puis sur moto 2 le 2026-04-11 (deux motos, deux jours différents)
-- ------------------------------------------------------------
INSERT INTO tournees
  (id, debut, fin, recette, carburant, moto_id, livreur_id, depot_id, zone_id)
VALUES
  -- 2026-04-10 (3 tournées)
  (1,  '2026-04-10 08:00:00', '2026-04-10 09:30:00', 25000.00, 5000.00, 1, 1, 1, 1),
  (2,  '2026-04-10 10:00:00', '2026-04-10 11:15:00', 30000.00, 6000.00, 2, 2, 1, 2),
  (3,  '2026-04-10 14:00:00', '2026-04-10 15:30:00', 18000.00, 4000.00, 3, 3, 2, 3),

  -- 2026-04-11 (3 tournées) - livreur 1 change de moto (moto 2) ce jour-là
  (4,  '2026-04-11 08:30:00', '2026-04-11 10:00:00', 22000.00, 4500.00, 2, 1, 2, 4),
  (5,  '2026-04-11 09:00:00', '2026-04-11 10:30:00', 35000.00, 7000.00, 1, 4, 1, 2),
  (6,  '2026-04-11 13:00:00', '2026-04-11 14:00:00', 15000.00, 3000.00, 4, 2, 2, 1),

  -- 2026-04-15 (2 tournées)
  (7,  '2026-04-15 07:45:00', '2026-04-15 09:00:00', 28000.00, 5500.00, 3, 3, 1, 3),
  (8,  '2026-04-15 11:00:00', '2026-04-15 12:30:00', 32000.00, 6500.00, 4, 4, 2, 2),

  -- 2026-05-05 (3 tournées, 2e mois)
  (9,  '2026-05-05 08:00:00', '2026-05-05 09:20:00', 27000.00, 5000.00, 1, 1, 1, 4),
  (10, '2026-05-05 09:30:00', '2026-05-05 11:00:00', 40000.00, 8000.00, 2, 2, 1, 2),
  (11, '2026-05-05 13:30:00', '2026-05-05 15:00:00', 20000.00, 4500.00, 3, 3, 2, 1),

  -- 2026-05-06 (2 tournées, 2e mois)
  (12, '2026-05-06 08:15:00', '2026-05-06 09:45:00', 26000.00, 5200.00, 4, 4, 2, 3),
  (13, '2026-05-06 10:00:00', '2026-05-06 11:30:00', 31000.00, 6000.00, 1, 2, 1, 1);

-- ------------------------------------------------------------
-- Pannes (dont une qui chevauche deux mois)
-- ------------------------------------------------------------
INSERT INTO pannes_moto (id, moto_id, debut, fin, description) VALUES
  -- Panne chevauchant avril -> mai (deux mois)
  (1, 3, '2026-04-28 06:00:00', '2026-05-03 18:00:00', 'Panne moteur - réparation prolongée'),
  -- Panne sur une seule journée
  (2, 4, '2026-04-12 07:00:00', '2026-04-12 17:00:00', 'Crevaison pneu arrière');
