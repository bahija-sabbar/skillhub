<?php
session_start();
require __DIR__ . '/data.php';
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$formateurs = $pdo->query("SELECT * FROM formateurs")->fetchAll();

$formations = $pdo->query("
    SELECT formations.*, categories.nom AS categorie,CONCAT(formateurs.prenom, ' ', formateurs.nom) AS formateur
    FROM formations 
     INNER JOIN categories  ON categories.id = formations.categorie_id
     INNER JOIN formateurs  ON formateurs.id = formations.formateur_id
    ORDER BY formations.date_creation DESC
")->fetchAll();


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub | Gestion des formations</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50 text-slate-800">

    <!-- HEADER -->
    <header class="bg-white border-b border-slate-200">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="#" class="text-2xl font-bold text-blue-950">
                Skill<span class="text-teal-600">Hub</span>
            </a>

            <div class="flex gap-6 text-sm font-medium">
                <a href="#" class="text-teal-700">Dashboard</a>
                <a href="#formations" class="hover:text-teal-600">Formations</a>
            </div>

            <span class="text-sm font-semibold">Administrateur</span>

        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- WELCOME -->
        <section class="flex flex-col md:flex-row justify-between items-center gap-5 mb-10">

            <div>
                <p class="text-teal-600 text-xs font-bold uppercase tracking-widest">
                    Espace de gestion
                </p>

                <h1 class="text-3xl font-bold text-blue-950 mt-2">
                    Bienvenue sur SkillHub 👋
                </h1>

                <p class="text-slate-500 mt-2">
                    Gérez votre catalogue de formations facilement.
                </p>
            </div>

            <button type="button" onclick="ouvrirFormulaire()"
                class="bg-blue-950 text-white px-5 py-3 rounded-lg font-semibold hover:bg-teal-700 transition">
                + Ajouter une formation
            </button>

        </section>

        <!-- FORMULAIRE -->
        <section id="formulaire"
            class="hidden bg-white border border-slate-200 rounded-xl p-6 md:p-8 mb-10 shadow-sm" >

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-2xl font-bold text-blue-950">
                        Ajouter une formation
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Remplissez tous les champs obligatoires.
                    </p>
                </div>

                <button type="button" onclick="fermerFormulaire()"
                    class="text-2xl text-slate-500 hover:text-red-600">
                    &times;
                </button>

            </div>
    <?php if (!empty($_SESSION['message'])): ?>
    <div class="bg-teal-50 border border-teal-200 text-teal-800 rounded-xl p-4">
        <?= htmlspecialchars($_SESSION['message']) ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>
            <form action="ajout.php" method="POST"
                class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- INTITULE -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Intitulé *
                    </label>

                    <input type="text" name="intitule"
                        maxlength="100"
                        pattern=".*\S.*"
                        placeholder="Ex : Développement Web"
                        class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-teal-600">
                </div>

                <!-- CATEGORIE -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Catégorie *
                    </label>

                    <select name="categorie_id" 
                        class="w-full border border-slate-300 rounded-lg p-3">
                        <option value="">Choisir une catégorie</option>
                        <option value="1">Développement Web</option>
                        <option value="2">Design</option>
                        <option value="3">Marketing Digital</option>
                        <option value="4">Data</option>
                        <option value="5">Management</option>
                    </select>
                </div>

                <!-- DESCRIPTION -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">
                        Description *
                    </label>

                    <textarea name="description"  maxlength="255"
                        rows="3"
                        placeholder="Décrivez la formation..."
                        class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-teal-600"></textarea>
                </div>

                <!-- FORMATEUR -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Formateur *
                    </label>

                    <select name="formateur_id" 
                        class="w-full border border-slate-300 rounded-lg p-3">
                        <option value="">Choisir un formateur</option>
                        <option value="1">Youssef Amrani</option>
                        <option value="2">Salma Benali</option>
                        <option value="3">Mehdi Alaoui</option>
                    </select>
                </div>

                <!-- NIVEAU -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Niveau *
                    </label>

                    <select name="niveau"
                        class="w-full border border-slate-300 rounded-lg p-3">
                        <option value="">Choisir un niveau</option>
                        <option value="Debutant">Débutant</option>
                        <option value="Intermediaire">Intermédiaire</option>
                        <option value="Avance">Avancé</option>
                    </select>
                </div>

                <!-- DUREE -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Durée (heures) *
                    </label>

                    <input type="number" name="duree_heures"
                        min="1" step="1" 
                        placeholder="Ex : 40"
                        class="w-full border border-slate-300 rounded-lg p-3">
                </div>

                <!-- PRIX -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Prix (DH) *
                    </label>

                    <input type="number" name="prix"
                        min="0" step="0.01"
                        placeholder="Ex : 1500"
                        class="w-full border border-slate-300 rounded-lg p-3">
                </div>

                <!-- DATE -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Date de début *
                    </label>

                    <input type="date" name="date_debut"
                        
                        class="w-full border border-slate-300 rounded-lg p-3">
                </div>

                <!-- PLACES -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Nombre de places *
                    </label>

                    <input type="number" name="nombre_places"
                        min="1" step="1" 
                        placeholder="Ex : 20"
                        class="w-full border border-slate-300 rounded-lg p-3">
                </div>

                <!-- IMAGE -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">
                        URL de l'image *
                    </label>

                    <input type="url" name="image_url"
                         pattern="https?://.+"
                        placeholder="https://exemple.com/image.jpg"
                        class="w-full border border-slate-300 rounded-lg p-3">
                </div>

                <!-- STATUT -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Statut *
                    </label>

                    <select name="statut" 
                        class="w-full border border-slate-300 rounded-lg p-3">
                        <option value="Disponible">Disponible</option>
                        <option value="Complet">Complet</option>
                        <option value="Annule">Annulé</option>
                    </select>
                </div>

                <!-- BUTTONS -->
                <div class="md:col-span-2 flex justify-end gap-3 mt-3">

                    <button type="button" onclick="fermerFormulaire()"
                        class="border border-slate-300 px-5 py-3 rounded-lg hover:bg-slate-100">
                        Annuler
                    </button>

                    <button type="submit"
                        class="bg-blue-950 text-white px-5 py-3 rounded-lg hover:bg-teal-700">
                        Enregistrer
                    </button>

                </div>

            </form>

        </section>

        <!-- STATISTICS -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">

            <article class="bg-white p-6 rounded-xl border border-slate-200">
                <p class="text-sm text-slate-500">Total formations</p>
                <h2 class="text-3xl font-bold text-blue-950 mt-3">24</h2>
            </article>

            <article class="bg-white p-6 rounded-xl border border-slate-200">
                <p class="text-sm text-slate-500">Disponibles</p>
                <h2 class="text-3xl font-bold text-teal-600 mt-3">18</h2>
            </article>

            <article class="bg-white p-6 rounded-xl border border-slate-200">
                <p class="text-sm text-slate-500">Prix moyen</p>
                <h2 class="text-3xl font-bold text-orange-500 mt-3">1 250 DH</h2>
            </article>

            <article class="bg-white p-6 rounded-xl border border-slate-200">
                <p class="text-sm text-slate-500">Places disponibles</p>
                <h2 class="text-3xl font-bold text-purple-600 mt-3">320</h2>
            </article>

        </section>

        <!-- CATALOGUE -->
        <section id="formations">

            <div class="mb-6">
                <p class="text-teal-600 text-xs font-bold uppercase tracking-widest">
                    Notre offre
                </p>

                <h2 class="text-2xl font-bold text-blue-950 mt-2">
                    Catalogue des formations
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Consultez et gérez vos formations.
                </p>
            </div>

            <!-- SEARCH -->
            <form action="#" method="GET"
                class="bg-white border border-slate-200 rounded-xl p-4 grid grid-cols-1 md:grid-cols-3 gap-4 mb-7">

                <input type="search" name="search"
                    placeholder="Rechercher une formation..."
                    class="border border-slate-300 rounded-lg px-4 py-3">

                <select name="category"
                    class="border border-slate-300 rounded-lg px-4 py-3">
                    <option value="">Toutes les catégories</option>
                    <option>Développement Web</option>
                    <option>Design</option>
                    <option>Marketing Digital</option>
                    <option>Data</option>
                    <option>Management</option>
                </select>

                <select name="status"
                    class="border border-slate-300 rounded-lg px-4 py-3">
                    <option value="">Tous les statuts</option>
                    <option>Disponible</option>
                    <option>Complet</option>
                    <option>Annule</option>
                </select>

            </form>

            <!-- FORMATION CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (empty($formations)): ?>
             <p>Aucune formation dans le catalogue pour le moment.</p>
                <?php else: ?>
     <?php foreach ($formations as $f): ?>
    <article class="bg-white border border-slate-200 rounded-xl overflow-hidden">

        <img src="<?= htmlspecialchars($f['image_url']) ?>" alt=""
             class="h-40 w-full object-cover">

        <div class="p-5">
            <span class="text-xs bg-teal-50 text-teal-700 px-3 py-1 rounded-full">
                <?= htmlspecialchars($f['categorie']) ?>
            </span>

            <h3 class="text-lg font-bold text-blue-950 mt-4">
                <?= htmlspecialchars($f['intitule']) ?>
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                <?= htmlspecialchars($f['description']) ?>
            </p>

            <div class="mt-4 text-sm text-slate-500">
                Formateur : <?= htmlspecialchars($f['formateur']) ?>
            </div>

            <div class="flex justify-between mt-4 text-sm text-slate-500">
                <span><?= $f['duree_heures'] ?> heures</span>
                <span><?= $f['nombre_places'] ?> places</span>
            </div>

            <div class="border-t mt-4 pt-4 flex justify-between items-center">
                <strong class="text-blue-950"><?= $f['prix'] ?> DH</strong>
                <span class="text-green-700 text-sm"><?= htmlspecialchars($f['statut']) ?></span>
            </div>
        </div>
        <div class="flex gap-2 mt-4">
    <a href="details.php?id=<?= $f['id'] ?>"
       class="flex-1 text-center border border-slate-300 py-2 rounded-lg text-sm">Détails</a>
    <a href="modifier.php?id=<?= $f['id'] ?>"
       class="flex-1 text-center bg-blue-950 text-white py-2 rounded-lg text-sm">Modifier</a>
    <form method="post" action="supprimer.php" class="flex-1"
          onsubmit="return confirm('Supprimer cette formation ?')">
        <input type="hidden" name="id" value="<?= $f['id'] ?>">
        <button class="w-full bg-red-600 text-white py-2 rounded-lg text-sm">Supprimer</button>
    </form>
</div>
    </article>
<?php endforeach; ?>
<?php endif; ?>

</div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 mt-12 py-6 text-center">
        <p class="text-sm text-slate-500">
            © 2026 SkillHub - Tous droits réservés.
        </p>
    </footer>

    <!-- JAVASCRIPT -->
    <script>

        function ouvrirFormulaire() {

            const formulaire = document.getElementById('formulaire');

            formulaire.classList.remove('hidden');

            formulaire.scrollIntoView({
                behavior: 'smooth'
            });

        }

        function fermerFormulaire() {

            document.getElementById('formulaire').classList.add('hidden');

        }

    </script>

</body>
</html>
