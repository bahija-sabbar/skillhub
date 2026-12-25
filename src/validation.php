<?php 
function validerFormation():? array{
    $intitule = trim($_POST['intitule'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categorie = filter_var($_POST['categorie_id'] ?? '', FILTER_VALIDATE_INT);
    $formateur = filter_var($_POST['formateur_id'] ?? '', FILTER_VALIDATE_INT);
    $niveau = trim($_POST['niveau'] ?? '');
    $duree = filter_var($_POST['duree_heures'] ?? '', FILTER_VALIDATE_INT);
    $prix = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
    $date = trim($_POST['date_debut'] ?? '');
    $places = filter_var($_POST['nombre_places'] ?? '', FILTER_VALIDATE_INT);
    $image = trim($_POST['image_url'] ?? '');
    $statut = trim($_POST['statut'] ?? '');
      if ($intitule === '' || mb_strlen($intitule) > 100||
        $description === '' ||
        $categorie === false || $categorie <= 0 ||
        $formateur === false || $formateur <=0 ||
        !in_array($niveau, ['Debutant', 'Intermediaire', 'Avance']) ||
        $duree === false || $duree <= 0 ||
        $prix === false || $prix < 0 ||
        $date === '' ||
        $places === false || $places <= 0 ||
        !in_array($statut, ['Disponible', 'Complet', 'Annule'])) {
              return null;
    }

    return [$intitule, $description, $categorie, $formateur, $niveau,
            $duree, $prix, $date, $places, $image, $statut];

} 