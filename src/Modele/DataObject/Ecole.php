<?php
namespace App\Scoleton\Modele\DataObject;

class Ecole extends Utilisateur
{

    protected ?int $id_utilisateur; // Propriété peut être null
    protected string $nom_utilisateur;
    protected string $mdpHache;

    public function __construct(?int $id_utilisateur, string $nom_utilisateur, string $mdpHache) {
        $this->id_utilisateur = $id_utilisateur; // Peut être null
        $this->nom_utilisateur = $nom_utilisateur;
        $this->mdpHache = $mdpHache;
    }

    public function getIdEcole() : ?int {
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

    public function __toString(): string {
        return "Utilisateur: {$this->nom_utilisateur}";
    }


}