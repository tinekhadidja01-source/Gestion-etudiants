<?php
require_once 'datas.php';


if (isset($_POST["ajoutetud"])) {

    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);

    $regexnom = "/^[a-zA-Z\sÀ-ÿ-]{2,30}$/u";
    $regexprenom = "/^[a-zA-Z\sÀ-ÿ-]{2,30}$/u";
    $regexemail = "/^[a-z0-9._ %+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i";

    $erreurs = [];

    if (preg_match($regexnom, $nom)) {
        echo "Nom valide";
    } else {
        $erreurs[] = "invalide! veuillez saisir un nom valide";
    }

    if (preg_match($regexprenom, $prenom)) {
        echo "Prenom valide";
    } else {
        $erreurs[] = "invalide! veuillez saisir un prenom valide";
    }

    if (preg_match($regexemail, $email)) {
        echo "Email valide";
    } else {
        $erreurs[] = "invalide! veuillez saisir une email valide";
    }

    if (!empty($erreurs)) {

        $_SESSION["erreurs"] = $erreurs;

        header("Location: ajoutetud.php");
        exit();
    } else {

        $newetudiant = [
            "id" => count($_SESSION["etudiants"]) + 1,
            "nom" => $nom,
            "prenom" => $prenom,
            "email" => $email,

        ];

        $_SESSION["etudiants"][] = $newetudiant;

        header("Location: etud.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des etudiants</title>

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
                    Etudiants
                </h2>

                <p class="text-gray-500 text-sm">
                    Liste complète des etudiants
                </p>
            </div>

            <!-- Bouton Ajout -->
            <a href="ajoutetud.php">
                <button class="flex items-center gap-2 bg-gradient-to-br from-pink-600 to-black hover:bg-pink-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-200 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="hidden lg:block">Ajouter un etudiant</span>
                </button>
            </a>
        </div>


        <!-- Liste des catégories -->
        <div class="bg-white mb-10 rounded-2xl shadow-sm border border-pink-300 overflow-hidden">

            <div class="p-6 border-b border-pink-200 flex items-center justify-between">

                <div>

                    <p class="text-gray-500 text-sm mt-1">
                        Les etudiants enregistrées
                    </p>
                </div>



                <span class="bg-indigo-50 text-pink-600 text-xs font-semibold px-3 py-1.5 rounded-full">
                    <?= count($_SESSION["etudiants"]) ?> etudiants
                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-pink-50 text-gray-700 uppercase text-xs">

                        <tr>
                            <th class="px-14 py-4 font-semibold">ID</th>
                            <th class="px-14 py-4 font-semibold">NOM</th>
                            <th class="px-14 py-4 font-semibold">PRENOM</th>
                            <th class="px-14 py-4 font-semibold">Email</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-pink-100">

                        <?php foreach ($_SESSION["etudiants"] as $e): ?>

                            <tr class="hover:bg-pink-50 transition-colors duration-200">

                                <td class="px-14 py-4">
                                    <span class="bg-pink-50 text-pink-600 text-xs font-semibold px-3 py-1 rounded-full">
                                        ID-<?= $e['id'] ?>
                                    </span>
                                </td>

                                <td class="px-14 py-4 font-semibold text-gray-900">
                                    <?= htmlspecialchars($e['nom']) ?>
                                </td>

                                <td class="px-14 py-4 font-semibold text-gray-900">
                                    <?= htmlspecialchars($e['prenom']) ?>
                                </td>

                                <td class="px-14 py-4 font-semibold text-gray-900">
                                    <i class="fa-regular fa-envelope  text-pink-600 mr-2"></i>
                                    <?= htmlspecialchars($e['email']) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</body>

</html>