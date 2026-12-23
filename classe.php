<?php
require_once 'datas.php';


if (isset($_POST["ajoutclasse"])) {

    $code = trim($_POST["code"]);
    $nom = trim($_POST["nom"]);
    $capacite = trim($_POST["capacite"]);
    $code_filiere = trim($_POST["code_filiere"]);
    $code_niveau = trim($_POST["code_niveau"]);


    $regexnom = "/^[a-zA-Z0-9\sÀ-ÿ-]{2,30}$/u";
    $regexcode = "/^[A-Z0-9-]{2,30}$/u";
    $regexcapacite = "/^[0-9]+$/";

    $erreurs = [];

    if (preg_match($regexnom, $nom)) {
        // Nom valide
    } else {
        $erreurs[] = "invalide! veuillez saisir un nom valide";
    }

    if (preg_match($regexcode, $code)) {
                foreach ($_SESSION["classes"] as $c) {
        if ($c["code"] == $code) {
            $erreurs[] = "Ce code de classe existe déjà.";
            break;
        }
    }
    } else {
        $erreurs[] = "invalide! veuillez saisir un code valide";
    }

    if (preg_match($regexcapacite, $capacite)) {
        // capacite valide
    } else {
        $erreurs[] = "invalide! veuillez saisir une capacite valide";
    }




    if (empty($code_filiere)) {
        $erreurs[] = "Veuillez choisir une filière";
    }

    if (empty($code_niveau)) {
        $erreurs[] = "Veuillez choisir un niveau";
    }

    if (!empty($erreurs)) {

        $_SESSION["erreurs"] = $erreurs;

        header("Location: ajoutclasse.php");
        exit();
    } else {

        $newclasse = [

            "code" => $code,
            "nom" => $nom,
            "capacite" => $capacite,
            "code_filiere" => $code_filiere,
            "code_niveau" => $code_niveau,

        ];

        $_SESSION["classes"][] = $newclasse;

        header("Location: classe.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Classes</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body class="bg-pink-50">

    <?php require_once 'nav.php' ?>

    <main class="max-w-6xl mx-auto px-6 mt-10">

        <!-- En-tête -->
        <div class="flex justify-between items-center  ">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-1">
                    Classe
                </h2>

                <p class="text-gray-500 text-sm">
                    Liste complète des classes
                </p>
            </div>

            <!-- Bouton Ajout -->
            <a href="ajoutclasse.php">
                <button class="flex items-center gap-2 bg-gradient-to-br from-pink-600 to-black hover:bg-pink-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-200 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="hidden lg:block">Ajouter une classe</span>
                </button>
            </a>
        </div>


        <div class=" grid grid-cols-1 sm:grid-cols-2  md:grid-cols-3 lg:grid-cols-4 gap-4 my-8">
            <?php foreach ($_SESSION["classes"] as $c): ?>

                <?php
                // Recherche du nom de la filiere
                $nomFiliere = "filiere inconnue";

                foreach ($_SESSION["filieres"] as $f) {
                    if ($c["code_filiere"] == $f["code"]) {
                        $nomFiliere = $f["nom"];
                        break;
                    }
                }


                // Recherche du libelle du niveau
                $libelleNiveau = "niveau inconnue";

                foreach ($_SESSION["niveaux"] as $n) {
                    if ($c["code_niveau"] == $n["code"]) {
                        $libelleNiveau = $n["libelle"];
                        break;
                    }
                }
                ?>
                <div class="bg-white rounded-2xl  p-6 shadow-sm border border-pink-300 transition-all duration-200 relative hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                    <!-- code de la classe -->
                    <span class="absolute top-5 right-5 bg-indigo-50 text-pink-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                        <?= htmlspecialchars($c["code"]) ?>
                    </span>

                    <!-- Nom de la classe -->
                    <div class="w-10 h-10 rounded-md bg-gradient-to-br from-pink-300 via-pink-900 to-rose-950 text-white flex items-center justify-center font-medium text-xs mb-4">
                        <i class="fa-solid fa-chalkboard-user text-md"></i>
                    </div>

                    <div class="text-base font-semibold text-pink-900">
                        <?= htmlspecialchars($c["nom"]) ?>
                    </div>

                    <!-- Filiere de la classe -->

                    <div class="flex items-center gap-12 text-sm font-semibold text-gray-900 mt-2">
                        Filière : <?= htmlspecialchars($nomFiliere) ?>
                    </div>

                    <!-- libelle de la classe -->
                    <div class="flex items-center gap-12 text-sm font-semibold text-gray-900 mt-2">
                        Niveau : <?= htmlspecialchars($libelleNiveau) ?>
                    </div>

                    <div class="flex items-center gap-12 text-sm font-semibold text-gray-600 mt-2">
                        <span class="text-gray-800 w-4 text-center flex items-center">
                            Capacité: </span><?= htmlspecialchars($c["capacite"]) ?> étudiants

                    </div>

                </div>
            <?php endforeach ?>
        </div>

    </main>

</body>

</html>