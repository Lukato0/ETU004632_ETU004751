# MLD — Livraison à moto

`PK` = primary key, `FK` = Foreign Key, `UQ` = valeur unique.

- DEPOTS (`id` INT PK, `nom` VARCHAR(120) UQ, `adresse` VARCHAR(255))
- ZONES_LIVRAISON (`id` INT PK, `nom` VARCHAR(120) UQ, `description` VARCHAR(255))
- LIVREURS (`id` INT PK, `nom` VARCHAR(120), `telephone` VARCHAR(30), `actif` BOOLEAN)
- MOTOS (`id` INT PK, `immatriculation` VARCHAR(30) UQ, `marque` VARCHAR(80), `modele` VARCHAR(80), `active` BOOLEAN)
- DISTANCES_DEPOT_ZONE (`depot_id` INT PK/FK → DEPOTS.id, `zone_id` INT PK/FK → ZONES_LIVRAISON.id, `distance_km` DECIMAL(8,2))
- TOURNEES (`id` INT PK, `debut` DATETIME, `fin` DATETIME, `recette` DECIMAL(12,2), `carburant` DECIMAL(12,2), `moto_id` INT FK → MOTOS.id, `livreur_id` INT FK → LIVREURS.id, `depot_id` INT, `zone_id` INT, FK (`depot_id`, `zone_id`) → DISTANCES_DEPOT_ZONE)
- PANNES_MOTO (`id` INT PK, `moto_id` INT FK → MOTOS.id, `debut` DATETIME, `fin` DATETIME, `description` VARCHAR(255))
- PARAMETRES_SALAIRE (`id` INT PK, `moto_id` INT FK → MOTOS.id, `applicable_a_partir_du` DATE, `versement_minimum` DECIMAL(12,2), `taux_si_minimum_atteint` DECIMAL(5,4), `taux_si_inferieur` DECIMAL(5,4), UQ (`moto_id`, `applicable_a_partir_du`))

Le MLD décrit les tables et leurs clés. Le script correspondant est [`create_tables.sql`](create_tables.sql).
