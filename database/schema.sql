
USE skillhub_db;
drop table formations;
drop TABLE formateurs;
drop TABLE  categories ;

CREATE TABLE  categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE  formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);


CREATE TABLE  formations(
    id INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(100) NOT NULL ,
    description VARCHAR(255) NOT NULL,
    categorie_id  INT  NOT NULL,
    formateur_id INT NOT NULL,
    niveau ENUM('Debutant', 'Intermediaire', 'Avance') NOT NULL,
    duree_heures INT NOT NULL CHECK (duree_heures > 0),
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    date_debut DATE NOT NULL,
    nombre_places INT NOT NULL CHECK (nombre_places > 0),
    image_url VARCHAR(255) NOT NULL,
    statut ENUM('Disponible', 'Complet', 'Annule') NOT NULL DEFAULT 'Disponible',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_formations_categories FOREIGN KEY (categorie_id) REFERENCES categories(id)  ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_formations_formateurs FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE RESTRICT ON UPDATE CASCADE
);





