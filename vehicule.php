<?php
class Vehicule {
    private string $nomVehicule;
    private int $nbrRoues;
    private int $vitesse;

    public function __construct(string $nom, int $nbrRoues, int $vitesse) {
        $this->nomVehicule = $nom;
        $this->nbrRoues = $nbrRoues;
        $this->vitesse = $vitesse;
    }

    public function detect(): string {
        if ($this->nbrRoues == 2) {
            return " est une moto";
        } else {
            return " est une voiture";
        }
    }
    public function getNom() {
        return $this->nomVehicule;
    }
    public function boost() {
        return $this->vitesse += 50;
    }
    public function plusRapide(object $voiture, object $moto) {
        if ($voiture->vitesse > $moto->vitesse) {
            return "La voiture est plus rapide";
        } else {
            return "La moto est plus rapide";
        }
    }
}
?>