
CREATE DATABASE IF NOT EXISTS livraison CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE livraison;


DROP TABLE IF EXISTS parametre_salaire;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS moto;

CREATE TABLE moto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    marque VARCHAR(50),
    versement_minimum DECIMAL(12,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE livreur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50)
) ENGINE=InnoDB;

CREATE TABLE depot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE zone (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE trajet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_depot INT NOT NULL,
    id_zone INT NOT NULL,
    distance_km DECIMAL(6,2) NOT NULL,
    UNIQUE (id_depot, id_zone),
    FOREIGN KEY (id_depot) REFERENCES depot(id),
    FOREIGN KEY (id_zone) REFERENCES zone(id)
) ENGINE=InnoDB;


CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_livreur INT NOT NULL,
    id_moto INT NOT NULL,
    id_trajet INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    carburant DECIMAL(12,2) NOT NULL,
    CHECK (date_fin > date_debut),
    FOREIGN KEY (id_livreur) REFERENCES livreur(id),
    FOREIGN KEY (id_moto) REFERENCES moto(id),
    FOREIGN KEY (id_trajet) REFERENCES trajet(id)
) ENGINE=InnoDB;


CREATE TABLE panne (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_moto INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    CHECK (date_fin >= date_debut),
    FOREIGN KEY (id_moto) REFERENCES moto(id)
) ENGINE=InnoDB;


CREATE TABLE parametre_salaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    taux_haut DECIMAL(5,2) NOT NULL,
    taux_bas DECIMAL(5,2) NOT NULL,
    date_effet DATE NOT NULL UNIQUE
) ENGINE=InnoDB;
