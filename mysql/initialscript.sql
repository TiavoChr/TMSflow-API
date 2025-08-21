
-- Base de données : tmsflow

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('exploitant', 'admin', 'chauffeur') NOT NULL
);

CREATE TABLE chauffeurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    id_utilisateur INT,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

CREATE TABLE camions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(50) NOT NULL UNIQUE,
    capacite FLOAT,
    type VARCHAR(50)
);

CREATE TABLE voyages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    id_camion INT,
    id_chauffeur INT,
    statut ENUM('planifiee', 'en_cours', 'terminee') DEFAULT 'planifiee',
    FOREIGN KEY (id_camion) REFERENCES camions(id),
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeurs(id)
);

CREATE TABLE factures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_emission DATETIME NOT NULL,
    montant_ht FLOAT NOT NULL,
    tva FLOAT NOT NULL,
    total_ttc FLOAT NOT NULL,
    tiers_facture VARCHAR(150)
);

CREATE TABLE positions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_voyage INT,
    id_facture INT,
    adresse TEXT NOT NULL,
    expediteur VARCHAR(150),
    poids FLOAT,
    volume FLOAT,
    colis INT,
    date_livraison DATETIME,
    statut ENUM('en_attente', 'livree', 'echouee') DEFAULT 'en_attente',
    remarques TEXT,
    FOREIGN KEY (id_voyage) REFERENCES voyages(id) ON DELETE SET NULL,
    FOREIGN KEY (id_facture) REFERENCES factures(id) ON DELETE SET NULL
);
