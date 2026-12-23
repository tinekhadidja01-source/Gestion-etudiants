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
    <title>Ajouter une filière</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

</head>

<body class="bg-pink-50">

    <?php require_once 'nav.php' ?>

    <div class="w-auto ml-20 mt-10 text-pink-600 text-2xl font-bold h-full flex items-center ml-10">

        <a href="filiere.php">
            <i class="fa-solid fa-chevron-left text-[20px] text-pink-600 mr-2"></i>
        </a>

        <p>Ajouter une filière</p>

    </div>

    <form action="filiere.php" method="POST" class="mt-5 mb-10 w-[30%] space-y-2 rounded-xl shadow-xl mx-auto border border-pink-600 p-4">

        <?php foreach ($erreurs as $erreur): ?>

            <p class="text-red-600 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </p>

        <?php endforeach; ?>

        <label class="font-semibold text-pink-600 text-sm">Code</label><br>

        <input name="code" pattern="[A-Z0-9-]{2,30}" title="Le code doit contenir entre 2 et 30 caractères en majuscules, chiffres ou tirets." class=" text-sm focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-[100%]" type="text" placeholder="DEV-WEB"><br><br>

        <label class="font-semibold text-pink-600 text-sm">Nom</label><br>

        <input name="nom" pattern="[a-zA-Z\sÀ-ÿ-]{2,30}" title="Le nom doit contenir entre 2 et 30 lettres." class=" text-sm focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-[100%]" type="text" placeholder="Développement Web"><br><br>

        <label class="font-semibold text-pink-600 text-sm">Responsable</label><br>

        <input name="responsable" pattern="[a-zA-Z\sÀ-ÿ-]{2,30}" title="Le responsable doit contenir entre 2 et 30 lettres." class=" text-sm focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-[100%]" type="text" placeholder="Mamadou Diop"><br><br>

        <label class="font-semibold text-pink-600 text-sm">Description</label><br>

        <input name="description" class="text-sm focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-[100%]" type="text" placeholder="154 étudiants"><br><br>

        <div class="flex items-center justify-center gap-14">

            <a href="filiere.php" class="mt-3 px-6 py-2 rounded-xl text-pink-600 border border-pink-600 text-sm font-bold">
                Annuler
            </a>

            <button class="mt-3 px-6 py-2 rounded-xl bg-pink-600 hover:bg-white hover:text-pink-600 border border-pink-600 text-white text-sm font-bold" name="ajoutfil" type="submit">
                Envoyer
            </button>

        </div>

    </form>

</body>

</html>