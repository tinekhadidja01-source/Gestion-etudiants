
<?php
require_once 'datas.php';


if (isset($_POST["ajoutfil"])) {

    $code = trim($_POST["code"]);
    $nom = trim($_POST["nom"]);
    $responsable = trim($_POST["responsable"]);
    $description = trim($_POST["description"]);

    $regexcode = "/^[A-Z0-9-]{2,30}$/u";
    $regexnom = "/^[a-zA-Z\sÀ-ÿ-]{2,30}$/u";
    $regexresponsable = "/^[a-zA-Z\sÀ-ÿ-]{2,30}$/u";

    $erreurs = [];

    if (preg_match($regexcode, $code)) {
        foreach ($_SESSION["filieres"] as $f) {
            if ($f["code"] == $code) {
                $erreurs[] = "Ce code de filière existe déjà.";
                break;
            }
        }
    } else {
        $erreurs[] = "Invalide ! Veuillez saisir un code valide.";
    }

    if (preg_match($regexnom, $nom)) {
        // Nom valide
    } else {
        $erreurs[] = "Invalide ! Veuillez saisir un nom valide.";
    }

    if (preg_match($regexresponsable, $responsable)) {
        // Responsable valide
    } else {
        $erreurs[] = "Invalide ! Veuillez saisir un responsable valide.";
    }

    if (!empty($description)) {
        // Description valide
    } else {
        $erreurs[] = "Veuillez saisir une description.";
    }

    if (!empty($erreurs)) {

        $_SESSION["erreurs"] = $erreurs;

        header("Location: ajoutfil.php");
        exit();

    } else {

        $newfiliere = [
            "code" => $code,
            "nom" => $nom,
            "responsable" => $responsable,
            "description" => $description,
        ];

        $_SESSION["filieres"][] = $newfiliere;

        header("Location: filiere.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des filières</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body class="bg-pink-50">

    <?php require_once 'nav.php' ?>

    <main class="max-w-6xl mx-auto px-6 mt-10">

        <!-- En-tête -->
        <div class="flex justify-between items-center">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-1">
                    Filière
                </h2>

                <p class="text-gray-500 text-sm">
                    Liste complète des filières
                </p>
            </div>

            <!-- Bouton Ajout -->
            <a href="ajoutfil.php">
                <button class="flex items-center gap-2 bg-gradient-to-br from-pink-600 to-black hover:bg-pink-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-200 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>

                    <span class="hidden lg:block">Ajouter une filière</span>
                </button>
            </a>
        </div>

        <!-- Affichage des filières -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 my-8">

            <?php foreach ($_SESSION["filieres"] as $f): ?>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-pink-300 relative hover:shadow-lg hover:-translate-y-1 transition-all duration-200">

                    <!-- Code de la filière -->
                    <span class="absolute top-5 right-5 bg-indigo-50 text-pink-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                        <?= htmlspecialchars($f["code"]) ?>
                    </span>

                    <!-- Icône -->
                    <div class="w-10 h-10 rounded-md bg-gradient-to-br from-pink-300 via-pink-900 to-rose-950 text-white flex items-center justify-center text-xs mb-4">
                        <i class="fa-solid fa-graduation-cap text-md"></i>
                    </div>

                    <!-- Nom -->
                    <div class="text-base font-semibold text-pink-900">
                        <?= htmlspecialchars($f["nom"]) ?>
                    </div>

                    <!-- Responsable -->
                    <div class="text-sm font-semibold text-gray-900 mt-2">
                        Responsable : <?= htmlspecialchars($f["responsable"]) ?>
                    </div>

                    <!-- Description -->
                    <div class="text-sm font-semibold text-gray-600 mt-2">
                        Description : <?= htmlspecialchars($f["description"]) ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </main>

</body>
</html>
