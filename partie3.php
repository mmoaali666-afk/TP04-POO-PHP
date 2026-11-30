<?php

class Personne {
    private array $donnees = [];

    public function __get(string $nom) {
        if (array_key_exists($nom, $this->donnees)) {
            return $this->donnees[$nom];
        }

        return null;
    }

    public function __set(string $nom, $valeur): void {
        $this->donnees[$nom] = $valeur;
    }

    public function __isset(string $nom): bool {
        return isset($this->donnees[$nom]);
    }

    public function __unset(string $nom): void {
        unset($this->donnees[$nom]);
    }
}

$p = new Personne();

$p->nom = "Hachimi";
$p->prenom = "Sara";

echo "Nom : " . $p->nom . "<br>";
echo "Prenom : " . $p->prenom . "<br>";

echo "Nom existe : ";
var_dump(isset($p->nom));

unset($p->nom);

echo "<br>Nom existe apres suppression : ";
var_dump(isset($p->nom));

?>