<?php

class NieuwsbriefRegistratie {
    private $connectie;
    private $tabel = "nieuwsbrief_gebruikers";

    public $naam;
    public $email;
    public $gebruikersnaam;

    public function __construct($database) {
        $this->connectie = $database;
    }

    public function registreerGebruiker() {

        $query = "INSERT INTO " . $this->tabel . " 
                  SET naam = :naam, 
                      email = :email, 
                      gebruikersnaam = :gebruikersnaam";

        $statement = $this->connectie->prepare($query);

        $this->naam = htmlspecialchars(strip_tags($this->naam));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->gebruikersnaam = htmlspecialchars(strip_tags($this->gebruikersnaam));

        $statement->bindParam(":naam", $this->naam);
        $statement->bindParam(":email", $this->email);
        $statement->bindParam(":gebruikersnaam", $this->gebruikersnaam);

        if($statement->execute()) {
            return true;
        }

        return false;
    }
}