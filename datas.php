    <?php
    session_start();
    // session_destroy();
    // die("ok");


    $etudiants = [
        ["id" => 1, "nom" => "Ndiaye", "prenom" => "Rokhaya D", "email" => "R45223@gmail.com"],
        ["id" => 2, "nom" => "Sow", "prenom" => "Maryam", "email" => "mya3@gmail.com"],
        ["id" => 3, "nom" => "Lô", "prenom" => "Mouhamed", "email" => "locire23@gmail.com"],
        ["id" => 4, "nom" => "Diop", "prenom" => "Aissatou", "email" => "aida22@gmail.com"],
        ];
    if (!isset($_SESSION["etudiants"])) {
        $_SESSION["etudiants"] = $etudiants;
    }

    $classes = [
        ["code"=>"DEV-WEB-L1-A", "nom"=>"L1 Développement Web A", "code_filiere" => "DEV-WEB", "code_niveau" => "L1", "capacite"=>"40"],
        ["code"=>"DEV-WEB-L2-B", "nom"=>"L2 Développement Web B", "code_filiere" => "DEV-WEB","code_niveau" => "L2", "capacite"=>"45"],
        ["code"=>"RES-INFO-L1-A", "nom"=>"L1 Réseaux Informatiques A", "code_filiere" => "RES-INFO","code_niveau" => "L1", "capacite"=>"35"],
        ["code"=>"GENIE-LOG-L3-A", "nom"=>"L3 Génie Logiciel A","code_filiere"=>"GEN-LOG", "code_niveau" =>"L3", "capacite"=>"30"],
    ];
    if (!isset($_SESSION["classes"])) {
        $_SESSION["classes"] = $classes;
    }

    $niveaux=[
        ["code"=>"L1", "libelle"=>"LICENCE 1" ],
        ["code"=>"L2", "libelle"=>"LICENCE 2" ],
        ["code"=>"L3", "libelle"=>"LICENCE 3" ],
        ["code"=>"M1", "libelle"=>"MASTER 1" ],
    ];
    if (!isset($_SESSION["niveaux"])) {
        $_SESSION["niveaux"] = $niveaux;
    }


    $filieres=[
        ["code"=>"DEV-WEB", "nom"=>"Développement Web", "responsable"=>"Mamadou Diop", "description"=>"154 étudiants" ],
        ["code"=>"RES-INFO", "nom"=>"Réseaux Informatiques", "responsable"=>"Maman Fall", "description"=>"132 étudiants"],
        ["code"=>"DES-GRA", "nom"=>"Designe graphique", "responsable"=>"Saliou Ba", "description"=>"98 étudiants", ],
        ["code"=>"GEN-LOG", "nom"=>"Génie Logiciel", "responsable"=>"Ousmane Kane", "description"=>"76 étudiants",],
    ];
    if (!isset($_SESSION["filieres"])) {
        $_SESSION["filieres"] = $filieres;
    }
