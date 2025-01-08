<?php

namespace App\Scoleton\Modele\DataObject;

class SeuilAvisPDF extends AbstractDataObject
{
    private Agregation $agregation;
    private PoursuiteEtude $poursuite_etude;
    private AvisPoursuiteEtude $avis;
    private float $note_min;
    private float $note_max;

    public function __construct(Agregation $agregation, PoursuiteEtude $nom_poursuite, AvisPoursuiteEtude $avis, float $note_min, float $note_max)
    {
        $this->agregation = $agregation;
        $this->poursuite_etude = $nom_poursuite;
        $this->avis = $avis;
        $this->note_min = $note_min;
        $this->note_max = $note_max;
    }

    public function getNoteMin(): float
    {
        return $this->note_min;
    }

    public function setNoteMin(float $note_min): void
    {
        $this->note_min = $note_min;
    }

    public function getNoteMax(): float
    {
        return $this->note_max;
    }

    public function setNoteMax(float $note_max): void
    {
        $this->note_max = $note_max;
    }

    public function getAgregation(): Agregation
    {
        return $this->agregation;
    }

    public function setAgregation(Agregation $agregation): void
    {
        $this->agregation = $agregation;
    }

    public function getPoursuiteEtude(): PoursuiteEtude
    {
        return $this->poursuite_etude;
    }

    public function setPoursuiteEtude(PoursuiteEtude $poursuite_etude): void
    {
        $this->poursuite_etude = $poursuite_etude;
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