<?php

class Personne {
    public function __construct(
        public string $nom,
        public string $prenom,
        public int $age
    ) {}

    public function afficher(): void {
        echo "Nom : " . $this->nom . "<br>";
        echo "Prenom : " . $this->prenom . "<br>";
        echo "Age : " . $this->age . " ans<br>";
    }
}

// Création d'un objet
$p1 = new Personne("Hachimi", "Sara", 20);

echo "<h3>Objet initial :</h3>";
$p1->afficher();

// Sérialisation
$texte = serialize($p1);

echo "<h3>Objet sérialisé :</h3>";
echo htmlspecialchars($texte) . "<br>";

// Désérialisation
$p2 = unserialize($texte);

echo "<h3>Objet récupéré :</h3>";
$p2->afficher();

?>