<?php
require __DIR__ . '/data.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
$stmt->execute([$id]);
$f = $stmt->fetch();

if (!$f) {
    header('Location: index.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 p-10">

<form action="edit.php" method="POST" class="bg-white p-6 rounded-xl grid md:grid-cols-2 gap-5 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold md:col-span-2">Modifier la formation</h2>

    <input type="hidden" name="id" value="<?= $f['id'] ?>">

    <input name="intitule" value="<?= htmlspecialchars($f['intitule']) ?>" class="border rounded-lg p-3" required>

    <select name="categorie_id" class="border rounded-lg p-3">
        <option value="1" <?= $f['categorie_id'] == 1 ? 'selected' : '' ?>>Développement Web</option>
        <option value="2" <?= $f['categorie_id'] == 2 ? 'selected' : '' ?>>Design</option>
        <option value="3" <?= $f['categorie_id'] == 3 ? 'selected' : '' ?>>Marketing Digital</option>
        <option value="4" <?= $f['categorie_id'] == 4 ? 'selected' : '' ?>>Data</option>
        <option value="5" <?= $f['categorie_id'] == 5 ? 'selected' : '' ?>>Management</option>
    </select>

    <textarea name="description" class="border rounded-lg p-3 md:col-span-2" required><?= htmlspecialchars($f['description']) ?></textarea>

    <select name="formateur_id" class="border rounded-lg p-3">
        <option value="1" <?= $f['formateur_id'] == 1 ? 'selected' : '' ?>>Youssef Amrani</option>
        <option value="2" <?= $f['formateur_id'] == 2 ? 'selected' : '' ?>>Salma Benali</option>
        <option value="3" <?= $f['formateur_id'] == 3 ? 'selected' : '' ?>>Mehdi Alaoui</option>
    </select>

    <select name="niveau" class="border rounded-lg p-3">
        <option <?= $f['niveau'] == 'Debutant' ? 'selected' : '' ?>>Debutant</option>
        <option <?= $f['niveau'] == 'Intermediaire' ? 'selected' : '' ?>>Intermediaire</option>
        <option <?= $f['niveau'] == 'Avance' ? 'selected' : '' ?>>Avance</option>
    </select>

    <input type="number" name="duree_heures" value="<?= $f['duree_heures'] ?>" class="border rounded-lg p-3" required>
    <input type="number" step="0.01" name="prix" value="<?= $f['prix'] ?>" class="border rounded-lg p-3" required>
    <input type="date" name="date_debut" value="<?= $f['date_debut'] ?>" class="border rounded-lg p-3" required>
    <input type="number" name="nombre_places" value="<?= $f['nombre_places'] ?>" class="border rounded-lg p-3" required>
    <input type="url" name="image_url" value="<?= htmlspecialchars($f['image_url']) ?>" class="border rounded-lg p-3 md:col-span-2" required>

    <select name="statut" class="border rounded-lg p-3">
        <option <?= $f['statut'] == 'Disponible' ? 'selected' : '' ?>>Disponible</option>
        <option <?= $f['statut'] == 'Complet' ? 'selected' : '' ?>>Complet</option>
        <option <?= $f['statut'] == 'Annule' ? 'selected' : '' ?>>Annule</option>
    </select>

    <div class="md:col-span-2 flex justify-end gap-3">
        <a href="index.php" class="border px-5 py-3 rounded-lg">Annuler</a>
        <button class="bg-blue-950 text-white px-5 py-3 rounded-lg">Modifier</button>
    </div>
</form>

</body>
</html>