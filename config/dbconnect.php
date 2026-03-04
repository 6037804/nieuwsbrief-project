<?php

class DatabaseConnectie {
    private $host = "localhost";
    private $db_naam = "nieuwsbrief_db";
    private $gebruikersnaam = "Admin";
    private $wachtwoord = "";
    private $connectie;

    public function maakConnectie() {
        $this->connectie = null;

        try {
            $this->connectie = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_naam,
                $this->gebruikersnaam,
                $this->wachtwoord
            );
            $this->connectie->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $fout) {
            echo "Connectie mislukt: " . $fout->getMessage();
        }

        return $this->connectie;
    }
}