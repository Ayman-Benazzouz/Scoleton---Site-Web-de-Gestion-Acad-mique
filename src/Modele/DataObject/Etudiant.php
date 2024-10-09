<?php
namespace App\Scoleton\Modele\DataObject;

class Etudiant extends AbstractDataObject
{
    private int $id_etudiant;
    private int $code_nip;
    private string $civilite;
    private string $nom;
    private string $prenom;
    private string $parcours;
    private string $groupe_td;
    private string $cursus;
    private string $bac;

    public function __construct(int $id, int $codenip, string $civilite, string $nom, string $prenom, string $parcours, string $groupetd, string $cursus, string $bac) {
        $this->id_etudiant = $id;
        $this->code_nip = $codenip;
        $this->civilite = $civilite;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->parcours = $parcours;
        $this->groupe_td = $groupetd;
        $this->cursus = $cursus;
        $this->bac = $bac;
    }

    public function getIdEtudiant(): int
    {
        return $this->id_etudiant;
    }

    public function setIdEtudiant(int $id_etudiant): void
    {
        $this->id_etudiant = $id_etudiant;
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
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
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

    public function getGroupeTd(): string
    {
        return $this->groupe_td;
    }

    public function setGroupeTd(string $groupe_td): void
    {
        $this->groupe_td = $groupe_td;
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