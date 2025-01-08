<?php

namespace App\Scoleton\Modele\DataObject;

class Agregation extends AbstractDataObject
{
    private string $nom_agregation;
    private string $parcours;

    public function __construct(string $nom_agregation, string $parcours) {
        $this->nom_agregation = $nom_agregation;
        $this->parcours = $parcours;
    }

    public function getNomAgregation(): string
    {
        return $this->nom_agregation;
    }

    public function setNomAgregation(string $nom_agregation): void
    {
        $this->nom_agregation = $nom_agregation;
    }

    public function getParcours(): string
    {
        return $this->parcours;
    }

    public function setParcours(string $parcours): void
    {
        $this->parcours = $parcours;
    }
}