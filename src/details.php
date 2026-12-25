
<?php
require __DIR__ . '/data.php';

// Vérifier si l'ID existe
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Formation introuvable.");
}

// Récupérer l'ID
$id = (int) $_GET['id'];

// Récupérer les détails de la formation
$stmt = $pdo->prepare("
    SELECT 
        formations.*,
        categories.nom AS categorie,
        CONCAT(formateurs.prenom, ' ', formateurs.nom) AS formateur
    FROM formations
    INNER JOIN categories ON categories.id = formations.categorie_id
    INNER JOIN formateurs ON formateurs.id = formations.formateur_id
    WHERE formations.id = ?
");

$stmt->execute([$id]);

$formation = $stmt->fetch();

// Vérifier si la formation existe
if (!$formation) {
    die("Cette formation n'existe pas.");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails | SkillHub</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50 text-slate-800">

    <main class="max-w-4xl mx-auto px-6 py-10">

        <a href="index.php" class="text-teal-700 font-semibold">
            ← Retour au catalogue
        </a>

        <div class="bg-white rounded-xl shadow-sm border mt-6 overflow-hidden">

            <img
                src="<?= htmlspecialchars($formation['image_url']) ?>"
                alt="<?= htmlspecialchars($formation['intitule']) ?>"
                class="w-full h-64 object-cover"
            >

            <div class="p-8">

                <span class="bg-teal-50 text-teal-700 px-3 py-1 rounded-full text-sm">
                    <?= htmlspecialchars($formation['categorie']) ?>
                </span>

                <h1 class="text-3xl font-bold text-blue-950 mt-5">
                    <?= htmlspecialchars($formation['intitule']) ?>
                </h1>

                <p class="text-slate-500 mt-4">
                    <?= htmlspecialchars($formation['description']) ?>
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">

                    <div>
                        <p class="text-sm text-slate-500">Formateur</p>
                        <strong><?= htmlspecialchars($formation['formateur']) ?></strong>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Niveau</p>
                        <strong><?= htmlspecialchars($formation['niveau']) ?></strong>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Durée</p>
                        <strong><?= $formation['duree_heures'] ?> heures</strong>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Prix</p>
                        <strong><?= $formation['prix'] ?> DH</strong>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Date de début</p>
                        <strong><?= htmlspecialchars($formation['date_debut']) ?></strong>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Nombre de places</p>
                        <strong><?= $formation['nombre_places'] ?></strong>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Statut</p>
                        <strong><?= htmlspecialchars($formation['statut']) ?></strong>
                    </div>

                </div>

            </div>
        </div>

    </main>

</body>
</html>
