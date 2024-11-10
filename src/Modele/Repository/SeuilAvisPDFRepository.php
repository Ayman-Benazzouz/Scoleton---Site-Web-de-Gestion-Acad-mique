<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\SeuilAvisPDF;
use PDO;

class SeuilAvisPDFRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return 'SeuilsAvisPDF';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_Seuil';
    }

    protected function getNomsColonnes(): array
    {
        return [
            'id_Seuil',
            'id_competence',
            'poursuiteEtude',
            'valeurSeuil'
        ];
    }

    protected function construireDepuisTableauSQL(array $seuilTableau): AbstractDataObject
    {
        return new SeuilAvisPDF(
            $seuilTableau['id_Seuil'],
            $seuilTableau['id_competence'],
            $seuilTableau['poursuiteEtude'],
            $seuilTableau['valeurSeuil']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $seuil): array
    {
        /** @var SeuilAvisPDF $seuil */
        return array(
            $seuil->getIdSeuil(),
            $seuil->getIdCompetence(),
            $seuil->getPoursuiteEtude(),
            $seuil->getValeurSeuil()
        );
    }

    public function getSeuilParPoursuiteEtude($idPoursuiteEtude, $id_competence): int {
        $sql = "SELECT valeurSeuil FROM SeuilsAvisPDF WHERE nomPoursuite = :idPoursuiteEtude AND id_competence = :id_competence";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = ['idPoursuiteEtude' => $idPoursuiteEtude, 'id_competence' => $id_competence];
        $pdoStatement->execute($values);

        $resultat = $pdoStatement->fetchColumn();

        return $resultat !== false ? (int)$resultat : 0;
    }


    public function mettreAJourSeuil(string $poursuiteEtude, int $id_competence, float $valeurSeuil): void {
        $sql = "UPDATE SeuilsAvisPDF SET valeurSeuil = :valeurSeuil 
            WHERE nomPoursuite = :nomPoursuite AND id_competence = :id_competence";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'valeurSeuil' => $valeurSeuil,
            'nomPoursuite' => $poursuiteEtude,
            'id_competence' => $id_competence
        ];
        $pdoStatement->execute($values);
    }


    public function getPoursuiteEtudes(): array {
        $sql = "SELECT DISTINCT nomPoursuite FROM SeuilsAvisPDF";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        return $pdoStatement->fetchAll(PDO::FETCH_COLUMN);
    }


}