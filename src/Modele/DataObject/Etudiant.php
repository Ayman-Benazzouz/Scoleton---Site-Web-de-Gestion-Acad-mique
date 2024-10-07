<?php
namespace App\Scoleton\Modele\DataObject;

class Etudiant extends AbstractDataObject
{
    private int $idEtudiant;
    private string $nomEtudiant;
    private string $prenomEtudiant;
    private string $codeNIP;
    private int $rang;

    public function __construct(int $id, string $nom, string $prenom, string $codenip, int $rang) {
        $this->idEtudiant = $id;
        $this->nomEtudiant = $nom;
        $this->prenomEtudiant = $prenom;
        $this->codeNIP = $codenip;
        $this->rang = $rang;
    }

    public function getIdEtudiant(): int
    {
        return $this->idEtudiant;
    }

    public function setIdEtudiant(int $idEtudiant): void
    {
        $this->idEtudiant = $idEtudiant;
    }

    public function getNomPrenomEtudiant(): string
    {
        return $this->nomPrenomEtudiant;
    }

    public function setNomPrenomEtudiant(string $nomPrenomEtudiant): void
    {
        $this->nomPrenomEtudiant = $nomPrenomEtudiant;
    }

    public function getNomEtudiant(): string
    {
        return $this->nomEtudiant;
    }

    public function setNomEtudiant(string $nomEtudiant): void
    {
        $this->nomEtudiant = $nomEtudiant;
    }

    public function getPrenomEtudiant(): string
    {
        return $this->prenomEtudiant;
    }

    public function setPrenomEtudiant(string $prenomEtudiant): void
    {
        $this->prenomEtudiant = $prenomEtudiant;
    }

    public function getCodeNIP(): string
    {
        return $this->codeNIP;
    }

    public function setCodeNIP(string $codeNIP): void
    {
        $this->codeNIP = $codeNIP;
    }

    public function getRang(): int
    {
        return $this->rang;
    }

    public function setRang(int $rang): void
    {
        $this->rang = $rang;
    }
}