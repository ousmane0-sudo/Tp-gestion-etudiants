-- Fichier : base.sql
CREATE DATABASE IF NOT EXISTS gestion_etudiants CHARACTER SET utf8mb4;
USE gestion_etudiants;
CREATE TABLE filieres (id_filiere INT AUTO_INCREMENT PRIMARY KEY, nom_filiere VARCHAR(100) NOT NULL) ENGINE=InnoDB;
CREATE TABLE niveaux (id_niveau INT AUTO_INCREMENT PRIMARY KEY, nom_niveau VARCHAR(20) NOT NULL) ENGINE=InnoDB;
CREATE TABLE etudiants (
    matricule VARCHAR(20) PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(80) NOT NULL,
    date_naissance DATE NOT NULL,
    email VARCHAR(100) NOT NULL,
    id_filiere INT NOT NULL,
    id_niveau INT NOT NULL,
    FOREIGN KEY (id_filiere) REFERENCES filieres(id_filiere),
    FOREIGN KEY (id_niveau) REFERENCES niveaux(id_niveau)
) ENGINE=InnoDB;
INSERT INTO niveaux (nom_niveau) VALUES ('L1'), ('L2'), ('L3');
