<?php

namespace App\Scoleton\Modele\DataObject;

class AvisPoursuiteEtude extends AbstractDataObject
{
    private string $avis;

    public function __construct(string $avis) {
        $this->avis = $avis;
    }

    public function getAvis(): string
    {
        return $this->avis;
    }

    public function setAvis(string $avis): void
    {
        $this->avis = $avis;
    }
}