CREATE DATABASE IF NOT EXISTS `gestion.etudiant`;
USE `gestion.etudiant`;

CREATE TABLE filieres (
    id_filiere INT AUTO_INCREMENT PRIMARY KEY,
    code_filiere VARCHAR(250) NOT NULL UNIQUE,
    libelle VARCHAR(250) NOT NULL
);

CREATE TABLE niveau (
    id_niveau INT AUTO_INCREMENT PRIMARY KEY,
    code_niveau VARCHAR(250) NOT NULL UNIQUE,
    libelle_niveau VARCHAR(250) NOT NULL
);

CREATE TABLE etudiants (
    matricule VARCHAR(250) PRIMARY KEY,
    prenom VARCHAR(250) NOT NULL,
    nom VARCHAR(250) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    dateNais DATE NOT NULL,
    id_filiere INT NOT NULL,
    id_niveau INT NOT NULL,
    FOREIGN KEY (id_filiere) REFERENCES filieres(id_filiere),
    FOREIGN KEY (id_niveau) REFERENCES niveau(id_niveau)
);
