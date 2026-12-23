
<?php
require_once 'datas.php';

$erreurs = $_SESSION["erreurs"] ?? [];

unset($_SESSION["erreurs"]);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une classe</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body class="bg-pink-50">

    <?php require_once 'nav.php' ?>

    <div class="w-auto ml-20 mt-10 text-pink-600 text-2xl font-bold h-full flex items-center ml-10">
        <a href="classe.php">
            <i class="fa-solid fa-chevron-left text-[20px] text-pink-600 mr-2"></i>
        </a>
        <p>Ajouter une classe</p>
    </div>

    <form action="classe.php" method="POST" class="mt-5 mb-10 w-[30%] space-y-2 rounded-xl shadow-xl mx-auto border border-pink-600 p-4">

        <?php foreach ($erreurs as $erreur): ?>

            <p class="text-red-600 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </p>

        <?php endforeach; ?>

        <label class="font-semibold text-pink-600 text-sm">Code</label><br>
        <input name="code" pattern="[A-Z0-9-]{2,30}" title="Le code doit contenir entre 2 et 30 caractères en majuscules, chiffres ou tirets." class="focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-full" type="text" placeholder="DEV-WEB-L1-A"><br><br>

        <label class="font-semibold text-pink-600 text-sm">Nom de la classe</label><br>
        <input name="nom" pattern="[a-zA-Z0-9\sÀ-ÿ-]{2,30}" title="Le nom doit contenir entre 2 et 30 caractères." class="focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-full" type="text" placeholder="L1 Développement Web A"><br><br>

        <label class="font-semibold text-pink-600 text-sm">Capacité</label><br>
        <input name="capacite" pattern="[0-9]+" title="Veuillez saisir une capacité numérique." class="focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-full" type="number" placeholder="40"><br><br>

        <label class="font-semibold text-pink-600 text-sm">Filière</label><br>
        <select name="code_filiere" class="focus:outline focus:outline-pink-600 border border-pink-300 rounded-lg p-2 w-full">
            <option value="">Choisir une filière</option>

            <?php foreach ($_SESSION["filieres"] as $f): ?>
                <option value="<?= htmlspecialchars($f["code"]) ?>">
                    <?= htmlspecialchars($f["nom"]) ?>
                </option>
            <?php endforeach; ?>

        </select><br><br>

        <label class="font-semibold text-pink-600 text-sm">Niveau</label><br>
        <select name="code_niveau" class="focus:outline focus:outline-pink-600 border border-pink-300 rounded-lg p-2 w-full">
            <option value="">Choisir un niveau</option>

            <?php foreach ($_SESSION["niveaux"] as $n): ?>
                <option value="<?= htmlspecialchars($n["code"]) ?>">
                    <?= htmlspecialchars($n["libelle"]) ?>
                </option>
            <?php endforeach; ?>

        </select><br><br>

        <div class="flex items-center justify-center gap-14">

            <a href="classe.php" class="mt-3 px-6 py-2 rounded-xl text-pink-600 border border-pink-600 text-sm font-bold">
                Annuler
            </a>

            <button class="mt-3 px-6 py-2 rounded-xl bg-pink-600 hover:bg-white hover:text-pink-600 border border-pink-600 text-white text-sm font-bold" name="ajoutclasse" type="submit">
                Envoyer
            </button>

        </div>

    </form>

</body>
</html>
