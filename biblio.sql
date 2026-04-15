CREATE DATABASE IF NOT EXISTS biblio;
USE biblio;

CREATE TABLE IF NOT EXISTS etudiant (
    CodeEtudiant INT PRIMARY KEY,
    Nom VARCHAR(100),
    Prenom VARCHAR(100),
    Adresse TEXT,
    Classe VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS livre (
    CodeLivre INT PRIMARY KEY,
    Titre VARCHAR(150),
    Auteur VARCHAR(100),
    DateEdition DATE
);

CREATE TABLE IF NOT EXISTS emprunter (
    CodeEtudiant INT,
    CodeLivre INT,
    DateEmprunt DATE,
    PRIMARY KEY (CodeEtudiant, CodeLivre),
    FOREIGN KEY (CodeEtudiant) REFERENCES etudiant(CodeEtudiant) ON DELETE CASCADE,
    FOREIGN KEY (CodeLivre) REFERENCES livre(CodeLivre) ON DELETE CASCADE
);
