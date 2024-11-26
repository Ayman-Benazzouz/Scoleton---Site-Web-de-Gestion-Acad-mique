<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Agregation;

class AgregationRepository extends AbstractRepository
{
    protected function getNomTable(): string
    {
        return 'Agregations';
    }

    protected function getNomClePrimaire(): string
    {
        return 'nom_agregation';
    }

    protected function getNomsColonnes(): array
    {
        return ['nom_agregation', 'parcours'];
    }

    protected function construireDepuisTableauSQL(array $agregationFormatTableau): AbstractDataObject
    {
        return new Agregation(
            $agregationFormatTableau['nom_agregation'],
            $agregationFormatTableau['parcours']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $agregation): array
    {
        /** @var Agregation $agregation */
        return array(
            "nom_agregationTag" => $agregation->getNomAgregation(),
            "parcoursTag" => $agregation->getParcours(),
        );
    }
}
