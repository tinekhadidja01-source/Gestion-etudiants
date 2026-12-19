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