<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Ressource;
use PDO;

class RessourceRepository extends AbstractRepository
{
    protected function getNomTable(): string
    {
        return 'ressources';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_ressource';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_ressource', 'semestre', 'nom'];
    }

    protected function construireDepuisTableauSQL(array $ressourceFormatTableau): AbstractDataObject
    {
        return new Ressource(
            $ressourceFormatTableau['id_ressource'],
            $ressourceFormatTableau['semestre'],
            $ressourceFormatTableau['nom'],
        );
    }

    protected function formatTableauSQL(AbstractDataObject $ressource): array
    {
        /** @var Ressource $ressource */
        return array(
            "id_ressourceTag" => $ressource->getIdRessource(),
            "semestreTag" => $ressource->getSemestre(),
            "nomTag" => $ressource->getNom(),
        );
    }

    public function getCoefficientRessource($idRessource, $idCompetence) : int {
        $sql = "SELECT coefficient FROM CoeffsRessources WHERE id_ressource = :id_ressourceTag AND id_competence = :id_competenceTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'id_ressourceTag' => $idRessource,
            'id_competenceTag' => $idCompetence
        ];

        $pdoStatement->execute($values);

        return $pdoStatement->fetchColumn();
    }


    public function mettreAJourCoeff($idRessource,$coefficient,$idCompetence){
        $sql = "UPDATE CoeffsRessources SET coefficient  = :coefficient WHERE id_ressource = :id_ressourceTag AND id_competence = :id_competenceTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'coefficient' => $coefficient,
            'id_ressourceTag' => $idRessource,
            'id_competenceTag' => $idCompetence,
        ];

        $pdoStatement->execute($values);

    }

    public function getRessourcesParSemestre($numSemestre): array {
        $sql = "SELECT * FROM Ressources WHERE semestre = :semestreTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = ['semestreTag' => $numSemestre];
        $pdoStatement->execute($values);
        $resultat = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);

        $tableau = [];
        foreach ($resultat as $ressourceFormatTableau) {
            $tableau[] = $this->construireDepuisTableauSQL($ressourceFormatTableau);
        }

        return $tableau;
    }

}
