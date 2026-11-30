<?php

class CompteBancaire {

    private string $titulaire;
    private float $solde;

    public function __construct(string $titulaire, float $solde = 0) {
        $this->titulaire = $titulaire;
        $this->solde = $solde;
    }

    public function deposer(float $montant): void {
        if ($montant > 0) {
            $this->solde += $montant;
            echo "Depot de " . $montant . " DH effectue.<br>";
        } else {
            echo "Montant invalide.<br>";
        }
    }

    public function retirer(float $montant): void {
        if ($montant <= 0) {
            echo "Montant invalide.<br>";
        } elseif ($montant > $this->solde) {
            echo "Solde insuffisant.<br>";
        } else {
            $this->solde -= $montant;
            echo "Retrait de " . $montant . " DH effectue.<br>";
        }
    }

    public function afficherSolde(): void {
        echo "Titulaire : " . $this->titulaire . "<br>";
        echo "Solde actuel : " . $this->solde . " DH<br>";
    }
}

// Création du compte
$compte = new CompteBancaire("Sara Hachimi", 1000);

echo "<h3>Solde initial :</h3>";
$compte->afficherSolde();

echo "<h3>Operations :</h3>";
$compte->deposer(500);
$compte->retirer(200);

echo "<h3>Solde final :</h3>";
$compte->afficherSolde();

?>