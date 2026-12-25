 <!-- Créer une base de données et une table
 Insérer des données avec INSERT
 Créer une connexion PDO
 Comprendre try / catch / PDOException
 Utiliser query()
 Utiliser prepare() et execute()
 Récupérer une seule ligne avec fetch()
 Récupérer plusieurs lignes avec fetchAll()
 Créer un formulaire HTML
 Ajouter une formation (CREATE)
 Afficher les formations (READ)
 Modifier une formation (UPDATE)
Supprimer une formation (DELETE)
Utiliser les paramètres nommés :id, :titre...
Valider les données avec PHP



PDO Connection: -->
<?php

$host = "localhost";
$dbname = "gestion_formations";
$user = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host ;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
