<?php

// Classe parent
class Personne {
    public function __construct(
        public string $nom,
        public string $prenom
    ) {}

    public function afficher(): void {
        echo "Nom : " . $this->nom . "<br>";
        echo "Prenom : " . $this->prenom . "<br>";
    }
}

// Classe enfant
class Etudiant extends Personne {
    public function __construct(
        string $nom,
        string $prenom,
        public string $filiere
    ) {
        parent::__construct($nom, $prenom);
    }

    public function afficherEtudiant(): void {
        $this->afficher();
        echo "Filiere : " . $this->filiere . "<br>";
    }
}

// Création d'un étudiant
$e = new Etudiant("Hachimi", "Sara", "Informatique");

$e->afficherEtudiant();

?>