<?php
require_once 'datas.php';

$erreurs = $_SESSION["erreurs"] ?? [];

unset($_SESSION["erreurs"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Produits</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

</head>

<body class=" bg-pink-50">
    <?php require_once 'nav.php' ?>

    <div class="w-auto ml-20 mt-10 text-pink-600 text-2xl font-bold h-full flex items-center ml-10  ">
        <a href="etud.php"> <i class="fa-solid fa-chevron-left text-[20px] text-bold  text-pink-600 mr-2"></i>
        </a>
        <p>Ajouter un etudiants</p>

    </div>

    <form action="etud.php" method="POST" enctype="multipart/form-data" class=" mt-5 mb-10 w-[30%] space-y-2 rounded-xl shadow-xl mx-auto border border-pink-600 p-4">

        <?php foreach ($erreurs as $erreur): ?>

            <p class="text-red-600 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </p>

        <?php endforeach; ?>

        <label class=" font-semibold text-pink-600 text-sm" for="">Nom</label><br>
        <input name="nom" pattern="[a-zA-Z\sÀ-ÿ-]{2,30}" title="Le nom doit contenir entre 2 et 30 lettres." class=" focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-[100%]" type="text"><br><br>


        <label for="" class="font-semibold text-pink-600 text-sm">Prénom</label>
        <input name="prenom" pattern="[a-zA-Z\sÀ-ÿ-]{2,30}" title="Le prenom doit contenir entre 2 et 30 lettres." class=" focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none border border-pink-300 rounded-lg p-2 w-[100%]" type="text"><br><br>


        <label class=" font-semibold text-pink-600 text-sm" for="">E-mail</label><br>
        <input name="email" pattern="[a-z0-9._ %+-]+@[a-z0-9.-]+\.[a-z]{2,}" title="Veuillez saisir une adresse e-mail valide." class="focus:outline focus:outline-pink-600 focus:ring-0 focus:border-none text-xs  border border-pink-300 rounded-lg p-2 w-[100%]" type="email" placeholder="nomchiffres@gmail.com"><br><br>


        <div class="flex ietms-center justify-center gap-14">

            <a href="etud.php" class=" mt-3 px-6 py-2  rounded-xl text-pink-600 border border-pink-600 text-sm font-bold " name="ajout" type="submit">
                Annuler
            </a>

            <button class=" mt-3  px-6 py-2  rounded-xl bg-pink-600 hover:bg-white hover:text-pink-600 border border-pink-600 text-white text-sm font-bold " name="ajoutetud" type="submit">
                Envoyer
        </boutton>
        </div>
    </form>

</body>

</html>