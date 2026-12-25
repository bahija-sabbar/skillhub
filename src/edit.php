<?php
require_once __DIR__ . "/data.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    exit('Méthode non autorisée!');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    exit("id is required!");
}

$sql = "UPDATE formations SET
    intitule=?, description=?, categorie_id=?, formateur_id=?, niveau=?,
    duree_heures=?, prix=?, date_debut=?, nombre_places=?, image_url=?, statut=?
    WHERE id=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    trim($_POST['intitule']),
    trim($_POST['description']),
    $_POST['categorie_id'],
    $_POST['formateur_id'],
    $_POST['niveau'],
    $_POST['duree_heures'],
    $_POST['prix'],
    $_POST['date_debut'],
    $_POST['nombre_places'],
    $_POST['image_url'],
    $_POST['statut'],
    $id
]);

header("Location: index.php");
exit;