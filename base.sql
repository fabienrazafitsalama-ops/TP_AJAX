CREATE DATABASE cooperative_livraison;
USE cooperative_livraison;

CREATE TABLE moto (
    id INT PRIMARY KEY AUTO_INCREMENT,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    marque VARCHAR(50)
);

CREATE TABLE livreur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50)
);

CREATE TABLE depot (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE zone (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE trajet (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_depot INT NOT NULL,
    id_zone INT NOT NULL,
    distance_km DECIMAL(6,2) NOT NULL,  
    UNIQUE (id_depot, id_zone),
    FOREIGN KEY (id_depot) REFERENCES depot(id),
    FOREIGN KEY (id_zone) REFERENCES zone(id)
);

CREATE TABLE tournee (
    id INT PRIMARY KEY AUTO_INCREMENT,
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
);