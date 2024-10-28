<?php
namespace App\Scoleton\Modele\DataObject;

class Ecole extends Utilisateur
{
    public function __construct($id_ecole, $nom_ecole, $mdpHache) {
        $this->id_utilisateur = $id_ecole;
        $this->nom_utilisateur = $nom_ecole;
        $this->mdpHache = $mdpHache;
    }

    public function getIdEcole() : int {
        return $this->id_utilisateur;
    }

    public function setIdEcole($id_ecole) : void {
        $this->id_utilisateur = $id_ecole;
    }

    public function getNomEcole() : string {
        return $this->nom_utilisateur;
    }

    public function setNomEcole($nom_ecole) : void {
        $this->nom_utilisateur = $nom_ecole;
    }

    public function getMdpHache() : string {
        return $this->mdpHache;
    }

    public function setMdpHache($mdpHache): void {
        $this->mdpHache = $mdpHache;
    }

    public function getControleur(): string
    {
        return "ecole";
    }
}