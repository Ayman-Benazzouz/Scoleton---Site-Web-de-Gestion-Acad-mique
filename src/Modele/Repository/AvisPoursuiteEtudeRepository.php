<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\AvisPoursuiteEtude;
use App\Scoleton\Modele\DataObject\PoursuiteEtude;

class AvisPoursuiteEtudeRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return "AvisPoursuiteEtudes";
    }

    protected function getNomClePrimaire(): string
    {
        return "avis";
    }

    protected function getNomsColonnes(): array
    {
        return ["avis"];
    }

    protected function construireDepuisTableauSQL(array $avisPoursuiteEtudeTableau): AbstractDataObject
    {
        return new AvisPoursuiteEtude(
            $avisPoursuiteEtudeTableau["avis"]
        );
    }

    protected function formatTableauSQL(AbstractDataObject $avisPoursuiteEtude): array
    {
        /** @var AvisPoursuiteEtude $avisPoursuiteEtude */
        return array(
            "avis" => $avisPoursuiteEtude->getAvis()
        );
    }
}