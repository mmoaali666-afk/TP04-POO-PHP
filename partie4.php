<?php

class Personne {
    public function __construct(
        public string $nom,
        public string $prenom,
        public int $age
    ) {}

    public function __toString(): string {
        return "Nom : " . $this->nom .
               " | Prenom : " . $this->prenom .
               " | Age : " . $this->age . " ans";
    }
}

$p = new Personne("Hachimi", "Sara", 20);

echo $p;

?>