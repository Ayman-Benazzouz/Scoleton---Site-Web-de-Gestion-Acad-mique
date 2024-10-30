<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Competence;
use PDO;

class CompetenceRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return 'Competences';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_competence';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_competence', 'nom'];
    }

    protected function construireDepuisTableauSQL(array $competenceFormatTableau): AbstractDataObject
    {
        return new Competence(
            $competenceFormatTableau['id_competence'],
            $competenceFormatTableau['nom'],
        );
    }

    protected function formatTableauSQL(AbstractDataObject $competence): array
    {
        /** @var Competence $competence */
        return array(
            "id_competenceTag" => $competence->getIdCompetence(),
            "nomTag" => $competence->getNom(),
        );
    }

}