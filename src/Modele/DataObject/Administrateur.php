<?php

namespace App\Scoleton\Modele\DataObject;

class Administrateur extends Utilisateur
{
    public function __construct($id_administrateur, $nom_administrateur, $mdpHache) {
        $this->id_utilisateur = $id_administrateur;
        $this->nom_utilisateur = $nom_administrateur;
        $this->mdpHache = $mdpHache;
    }

    public function getIdAdministrateur() : int {
        return $this->id_utilisateur;
    }

    public function setIdAdministrateur(int $id_administrateur) : void {
        $this->id_utilisateur = $id_administrateur;
    }

    public function getNomAdministrateur() : string {
        return $this->nom_utilisateur;
    }

    public function setNomAdministrateur(string $nom_administrateur) : void {
        $this->nom_utilisateur = $nom_administrateur;
    }

    public function getMdpHache() : string {
        return $this->mdpHache;
    }

    public function setMdpHache($mdpHache): void {
        $this->mdpHache = $mdpHache;
    }

    public function estAdmin() : bool {
        return true;
    }

    public function getControleur(): string
    {
        return "administrateur";
    }
}