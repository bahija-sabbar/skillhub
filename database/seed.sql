
USE skillhub_db;

INSERT INTO categories (nom) VALUES
('Développement Web'),
('Design'),
('Marketing Digital'),
('Data'),
('Management');

INSERT INTO formateurs (nom, prenom, email) VALUES
('Amrani', 'Sara', 'sara@gmail.com'),
('Bennani', 'Youssef', 'youssef@gmail.com'),
('Alaoui', 'Salma', 'salma@gmail.com'),
('Idrissi', 'Omar', 'omar@gmail.com'),
('Tazi', 'Mehdi', 'mehdi@gmail.com');



INSERT INTO formations (
    intitule,
    description,
    categorie_id,
    formateur_id,
    niveau,
    duree_heures,
    prix,
    date_debut,
    nombre_places,
    image_url,
    statut
) VALUES
(
    'Développement PHP',
    'Apprendre PHP et MySQL pour créer des applications web.',
    1, 1, 'Debutant', 40, 1500,
    '2027-01-15', 20,
    'https://images.unsplash.com/photo-1516321318423-f06f85e504b3',
    'Disponible'
),
(
    'React JS Avancé',
    'Développer des interfaces modernes avec React.',
    1, 2, 'Avance', 50, 2500,
    '2027-02-01', 15,
    'https://images.unsplash.com/photo-1633356122544-f134324a6cee',
    'Disponible'
),
(
    'UI UX Design',
    'Apprendre les principes du design et de lexpérience utilisateur.',
    2, 3, 'Intermediaire', 30, 1200,
    '2027-01-20', 12,
    'https://images.unsplash.com/photo-1561070791-2526d30994b5',
    'Complet'
),
(
    'Marketing Digital',
    'Découvrir les stratégies du marketing digital.',
    3, 4, 'Debutant', 25, 1000,
    '2027-02-10', 25,
    'https://images.unsplash.com/photo-1460925895917-afdab827c52f',
    'Disponible'
),
(
    'Data Analysis',
    'Analyser les données avec Python et Excel.',
    4, 5, 'Intermediaire', 45, 2000,
    '2027-03-01', 18,
    'https://images.unsplash.com/photo-1551288049-bebda4e38f71',
    'Disponible'
),
(
    'Gestion de Projet',
    'Apprendre les méthodes de gestion de projet.',
    5, 1, 'Avance', 35, 1800,
    '2027-03-15', 10,
    'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40',
    'Annule'
);