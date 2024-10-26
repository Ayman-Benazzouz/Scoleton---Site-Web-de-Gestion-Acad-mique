<?php
namespace App\Scoleton\Modele\DataObject;

class Etudiant extends Utilisateur
{
    private int $code_nip;
    private string $civilite;
    private string $prenom;
    private string $parcours;
    private string $cursus;
    private string $bac;

    public function __construct(int $id, int $codenip, string $civilite, string $nom, string $prenom, string $parcours, string $cursus, string $bac) {
        $this->id_utilisateur = $id;
        $this->code_nip = $codenip;
        $this->civilite = $civilite;
        $this->nom_utilisateur = $nom;
        $this->prenom = $prenom;
        $this->parcours = $parcours;
        $this->cursus = $cursus;
        $this->bac = $bac;
    }

    public function getIdEtudiant(): int
    {
        return $this->id_utilisateur;
    }

    public function setIdEtudiant(int $id_etudiant): void
    {
        $this->id_utilisateur = $id_etudiant;
    }

    public function getCodeNip(): int
    {
        return $this->code_nip;
    }

    public function setCodeNip(int $code_nip): void
    {
        $this->code_nip = $code_nip;
    }

    public function getCivilite(): string
    {
        return $this->civilite;
    }

    public function setCivilite(string $civilite): void
    {
        $this->civilite = $civilite;
    }

    public function getNom(): string
    {
        return $this->nom_utilisateur;
    }

    public function setNom(string $nom): void
    {
        $this->nom_utilisateur = $nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getParcours(): string
    {
        return $this->parcours;
    }

    public function setParcours(string $parcours): void
    {
        $this->parcours = $parcours;
    }

    public function getCursus(): string
    {
        return $this->cursus;
    }

    public function setCursus(string $cursus): void
    {
        $this->cursus = $cursus;
    }

    public function getBac(): string
    {
        return $this->bac;
    }

    public function setBac(string $bac): void
    {
        $this->bac = $bac;
    }
}