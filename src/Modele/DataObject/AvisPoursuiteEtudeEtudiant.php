<?php

namespace App\Scoleton\Modele\DataObject;

class AvisPoursuiteEtudeEtudiant extends AbstractDataObject
{
    private Etudiant $etudiant;
    private PoursuiteEtude $poursuiteEtude;
    private Agregation $agregation;
    private AvisPoursuiteEtude $avis;

    public function __construct(Etudiant $etudiant, PoursuiteEtude $poursuiteEtude, Agregation $agregation, AvisPoursuiteEtude $avis) {
        $this->etudiant = $etudiant;
        $this->poursuiteEtude = $poursuiteEtude;
        $this->agregation = $agregation;
        $this->avis = $avis;
    }

    public function getEtudiant(): Etudiant
    {
        return $this->etudiant;
    }

    public function setEtudiant(Etudiant $etudiant): void
    {
        $this->etudiant = $etudiant;
    }

    public function getPoursuiteEtude(): PoursuiteEtude
    {
        return $this->poursuiteEtude;
    }

    public function setPoursuiteEtude(PoursuiteEtude $poursuiteEtude): void
    {
        $this->poursuiteEtude = $poursuiteEtude;
    }

    public function getAgregation(): Agregation
    {
        return $this->agregation;
    }

    public function setAgregation(Agregation $agregation): void
    {
        $this->agregation = $agregation;
    }

    public function getAvis(): AvisPoursuiteEtude
    {
        return $this->avis;
    }

    public function setAvis(AvisPoursuiteEtude $avis): void
    {
        $this->avis = $avis;
    }
}