<?php
namespace App\Scoleton\Modele\DataObject;

class Enseignant extends Utilisateur
{
    private string $prenom_enseignant;

    public function __construct($id_enseignant, $nom_enseignant, $prenom_enseignant, $mdpHache) {
        $this->id_utilisateur = $id_enseignant;
        $this->nom_utilisateur = $nom_enseignant;
        $this->prenom_enseignant = $prenom_enseignant;
        $this->mdpHache = $mdpHache;
    }

    public function getIdEnseignant() : int {
        return $this->id_utilisateur;
    }

    public function setIdEnseignant($id_enseignant) : void {
        $this->id_utilisateur = $id_enseignant;
    }

    public function getNomEnseignant() : string {
        return $this->nom_utilisateur;
    }

    public function setNomEnseignant($nom_enseignant) : void {
        $this->nom_utilisateur = $nom_enseignant;
    }

    public function getPrenomEnseignant() : string {
        return $this->prenom_enseignant;
    }

    public function setPrenomEnseignant($prenom_enseignant) : void {
        $this->prenom_enseignant = $prenom_enseignant;
    }

    public function getMdpHache() : string {
        return $this->mdpHache;
    }

    public function setMdpHache($mdpHache): void {
        $this->mdpHache = $mdpHache;
    }

    public function getControleur(): string
    {
        return "enseignant";
    }
}