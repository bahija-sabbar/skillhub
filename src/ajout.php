<?php

require_once __DIR__ . '/data.php';
require __DIR__ . '/validation.php';

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donnees = validerFormation();
    if ($donnees === null) {
        $erreur = "Veuillez remplir tous les champs correctement.";
    } else {
        $stmt = $pdo->prepare("
        INSERT INTO formations
        (intitule, description, categorie_id, formateur_id, niveau,
         duree_heures, prix, date_debut, nombre_places, image_url, statut)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
        $stmt->execute($donnees);
        header('Location: index.php');
        exit;
    }
}
?>




