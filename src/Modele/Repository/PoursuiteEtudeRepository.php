<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\PoursuiteEtude;

class PoursuiteEtudeRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return "PoursuiteEtudes";
    }

    protected function getNomClePrimaire(): string
    {
        return "nom_poursuite";
    }

    protected function getNomsColonnes(): array
    {
        return ["nom_poursuite"];
    }

    protected function construireDepuisTableauSQL(array $poursuiteEtudeTableau): AbstractDataObject
    {
        return new PoursuiteEtude(
            $poursuiteEtudeTableau["nom_poursuite"]
        );
    }

    protected function formatTableauSQL(AbstractDataObject $poursuiteEtude): array
    {
        /** @var PoursuiteEtude $poursuiteEtude */
        return array(
            "nom_poursuite" => $poursuiteEtude->getNomPoursuite(),
        );
    }
}