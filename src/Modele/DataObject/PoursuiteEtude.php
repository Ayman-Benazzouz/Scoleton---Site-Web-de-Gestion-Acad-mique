<?php

namespace App\Scoleton\Modele\DataObject;

class PoursuiteEtude extends AbstractDataObject
{
    private string $nom_poursuite;

    public function __construct(string $nomPoursuite) {
        $this->nom_poursuite = $nomPoursuite;
    }

    public function getNomPoursuite(): string
    {
        return $this->nom_poursuite;
    }

    public function setNomPoursuite(string $nom_poursuite): void
    {
        $this->nom_poursuite = $nom_poursuite;
    }
}