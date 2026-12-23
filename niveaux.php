<?php
require_once 'datas.php';

if (isset($_POST["ajoutniv"])) {

    $code = trim($_POST["code"]);
    $libelle = trim($_POST["libelle"]);

    $regexcode = "/^[A-Z0-9-]{2,30}$/u";
    $regexlibelle = "/^[a-zA-Z0-9\sÀ-ÿ-]{2,30}$/u";
    $erreurs = [];

    if (preg_match($regexcode, $code)) {

        foreach ($_SESSION["niveaux"] as $n) {
            if ($n["code"] == $code) {
                $erreurs[] = "Ce code de niveau existe déjà.";
                break;
            }
        }
    } else {
        $erreurs[] = "Veuillez saisir un code valide.";
    }

    if (preg_match($regexlibelle, $libelle)) {
        // Libellé valide
    } else {
        $erreurs[] = "Veuillez saisir un libellé valide.";
    }

    if (!empty($erreurs)) {

        $_SESSION["erreurs"] = $erreurs;
    } else {

        $newniveau = [
            "code" => $code,
            "libelle" => $libelle
        ];

        $_SESSION["niveaux"][] = $newniveau;
    }

    header("Location: niveaux.php");
    exit();
}

$erreurs = $_SESSION["erreurs"] ?? [];
unset($_SESSION["erreurs"]);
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
                    Niveaux
                </h2>

                <p class="text-gray-500 text-sm">
                    Liste complète des niveaux
                </p>
            </div>
        </div>

        <!-- Formulaire d'ajout -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-pink-300 mb-8">

            <h3 class="text-base font-semibold text-gray-900 mb-4">
                <i class="fa-solid fa-plus text-pink-600 mr-2"></i>
                Ajouter un niveau
            </h3>

            <?php foreach ($erreurs as $erreur): ?>

                <p class="text-red-600 text-sm mb-2">
                    <?= htmlspecialchars($erreur) ?>
                </p>

            <?php endforeach; ?>

            <form action="niveaux.php" method="POST"
                class="flex flex-col sm:flex-row gap-3">

                <input type="text" name="code" pattern="[A-Z0-9-]{2,30}"
                    title="Veuillez saisir un code valide."
                    placeholder="Code du niveau (L1)"
                    required
                    class="flex-1 px-4 py-3 rounded-xl border border-pink-300 bg-pink-50 text-gray-900 text-sm outline-none focus:ring-2 focus:ring-pink-400 focus:border-pink-500 transition">

                <input type="text" name="libelle" pattern="[a-zA-Z0-9\sÀ-ÿ-]{2,30}"
                    title="Veuillez saisir un libellé valide."
                    placeholder="Libellé (LICENCE 1)"
                    required
                    class="flex-1 px-4 py-3 rounded-xl border border-pink-300 bg-pink-50 text-gray-900 text-sm outline-none focus:ring-2 focus:ring-pink-400 focus:border-pink-500 transition">

                <button type="submit" name="ajoutniv"
                    class="px-6 py-3 rounded-xl bg-gradient-to-br from-pink-600 to-black text-white text-sm font-semibold shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-200">

                    <i class="fa-solid fa-plus mr-2"></i>
                    Ajouter

                </button>

            </form>

        </div>

        <!-- Liste des niveaux -->
        <div class="bg-white mb-10 rounded-2xl shadow-sm border border-pink-300 overflow-hidden">

            <div class="p-6 border-b border-pink-200 flex items-center justify-between">

                <div>
                    <h3 class="text-base font-semibold text-gray-900">
                        Liste des niveaux
                    </h3>

                    <p class="text-gray-500 text-sm mt-1">
                        Les niveaux enregistrés
                    </p>
                </div>

                <span class="bg-indigo-50 text-pink-600 text-xs font-semibold px-3 py-1.5 rounded-full">
                    <?= count($_SESSION["niveaux"]) ?> niveaux
                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-pink-50 text-gray-700 uppercase text-xs">

                        <tr>
                            <th class="px-10 py-4 font-semibold">CODE</th>
                            <th class="px-10 py-4 font-semibold">LIBELLÉ</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-pink-100">

                        <?php foreach ($_SESSION["niveaux"] as $n): ?>

                            <tr class="hover:bg-pink-50 transition-colors duration-200">

                                <td class="px-10 py-4">
                                    <span class="bg-indigo-50 text-pink-600 text-xs font-semibold px-3 py-1 rounded-full">
                                        <?= htmlspecialchars($n["code"]) ?>
                                    </span>
                                </td>

                                <td class="px-10 py-4 font-semibold text-gray-900">
                                    <i class="fa-solid fa-graduation-cap text-pink-600 mr-2"></i>
                                    <?= htmlspecialchars($n["libelle"]) ?>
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