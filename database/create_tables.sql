DROP DATABASE IF EXISTS livraison_moto;
CREATE DATABASE IF NOT EXISTS livraison_moto;
USE livraison_moto;

CREATE TABLE depots (
    id INT AUTO_INCREMENT,
    nom VARCHAR(120) NOT NULL,
    adresse VARCHAR(255) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_depots_nom (nom)
);

CREATE TABLE zones_livraison (
    id INT AUTO_INCREMENT,
    nom VARCHAR(120) NOT NULL,
    description VARCHAR(255) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_zones_nom (nom)
);

CREATE TABLE livreurs (
    id INT AUTO_INCREMENT,
    nom VARCHAR(120) NOT NULL,
    telephone VARCHAR(30) NULL,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    PRIMARY KEY (id)
);

CREATE TABLE motos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(30) NOT NULL,
    marque VARCHAR(80) NULL,
    modele VARCHAR(80) NULL,
    active BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE distances_depot_zone (
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    distance_km DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (depot_id, zone_id),
    CONSTRAINT chk_distance_positive CHECK (distance_km > 0),
    CONSTRAINT fk_distance_depot FOREIGN KEY (depot_id) REFERENCES depots (id),
    CONSTRAINT fk_distance_zone FOREIGN KEY (zone_id) REFERENCES zones_livraison (id)
);

CREATE TABLE tournees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    debut DATETIME NOT NULL,
    fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL DEFAULT 0,
    carburant DECIMAL(12,2) NOT NULL DEFAULT 0,
    moto_id INT NOT NULL,
    livreur_id INT NOT NULL,
    depot_id INT NOT NULL,
    zone_id INT NOT NULL,
    CONSTRAINT chk_tournee_dates CHECK (fin > debut),
    CONSTRAINT chk_tournee_recette CHECK (recette >= 0),
    CONSTRAINT chk_tournee_carburant CHECK (carburant >= 0),
    CONSTRAINT fk_tournee_moto FOREIGN KEY (moto_id) REFERENCES motos (id),
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (livreur_id) REFERENCES livreurs (id),
    CONSTRAINT fk_tournee_distance FOREIGN KEY (depot_id, zone_id)
        REFERENCES distances_depot_zone (depot_id, zone_id)
);

CREATE TABLE pannes_moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    debut DATETIME NOT NULL,
    fin DATETIME NULL,
    description VARCHAR(255) NULL,
    CONSTRAINT chk_panne_dates CHECK (fin IS NULL OR fin > debut),
    CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES motos (id)
);

CREATE TABLE parametres_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT NOT NULL,
    applicable_a_partir_du DATE NOT NULL,
    versement_minimum DECIMAL(12,2) NOT NULL,
    taux_si_minimum_atteint DECIMAL(5,4) NOT NULL DEFAULT 0.2500,
    taux_si_inferieur DECIMAL(5,4) NOT NULL DEFAULT 0.0800,
    CONSTRAINT uq_parametres_moto_date UNIQUE (moto_id, applicable_a_partir_du),
    CONSTRAINT chk_parametre_minimum CHECK (versement_minimum >= 0),
    CONSTRAINT chk_taux_minimum CHECK (taux_si_minimum_atteint BETWEEN 0 AND 1),
    CONSTRAINT chk_taux_inferieur CHECK (taux_si_inferieur BETWEEN 0 AND 1),
    CONSTRAINT fk_parametre_moto FOREIGN KEY (moto_id) REFERENCES motos (id)
);
