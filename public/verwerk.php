<?php

require_once "../config/DatabaseConnectie.php";
require_once "../classes/NieuwsbriefRegistratie.php";

$database = new DatabaseConnectie();
$db = $database->maakConnectie();

$registratie = new NieuwsbriefRegistratie($db);

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $registratie->naam = $_POST["naam"];
    $registratie->email = $_POST["email"];
    $registratie->gebruikersnaam = $_POST["gebruikersnaam"];

    if($registratie->registreerGebruiker()) {
        echo "Succesvol geregistreerd voor de nieuwsbrief!";
    } else {
        echo "Er is iets misgegaan.";
    }
}