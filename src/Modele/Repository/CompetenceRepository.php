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

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Competence $ressource */
        return array(
            "id_competenceTag" => $ressource->getIdCompetence(),
            "nomTag" => $ressource->getNom(),
        );
    }

    public function getRessourcesParCompetence($idCompetence): ?array {
        $sql = "SELECT * FROM Ressources WHERE id_ressource IN (SELECT id_ressource FROM CoeffsRessources WHERE id_competence = :id_competenceTag);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [':id_competenceTag' => $idCompetence];

        $pdoStatement->execute($values);

        $resultSet = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        if (empty($resultSet)) {
            return null;
        }

        $resources = [];
        $ressourceRepository = new RessourceRepository();

        foreach ($resultSet as $row) {
            $ressources = $ressourceRepository->construireDepuisTableauSQL($row);
            $resources[] = $ressources;
        }

        return $resources;
    }

}