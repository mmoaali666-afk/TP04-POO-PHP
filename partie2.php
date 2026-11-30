<?php

// Partie 2.1 : Constructeur avec valeurs par defaut

class Voiture {

    public function __construct(
        public string $couleur = "Blanche",
        public int $vitesse = 0
    ) {}

    public function afficher(): void {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h<br>";
    }
}

// Creation des objets
$v1 = new Voiture();
$v2 = new Voiture("Rouge", 50);
$v3 = new Voiture("Noire");

// Affichage
$v1->afficher();
$v2->afficher();
$v3->afficher(); 