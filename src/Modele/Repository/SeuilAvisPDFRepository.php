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
            'valeur_seuil'
        ];
    }

    protected function construireDepuisTableauSQL(array $seuilTableau): AbstractDataObject
    {
        return new SeuilAvisPDF(
            $seuilTableau['id_Seuil'],
            $seuilTableau['id_competence'],
            $seuilTableau['poursuiteEtude'],
            $seuilTableau['valeur_seuil']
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
        $sql = "SELECT valeur_seuil FROM SeuilsAvisPDF WHERE nom_poursuite = :idPoursuiteEtude AND id_competence = :id_competence";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = ['idPoursuiteEtude' => $idPoursuiteEtude, 'id_competence' => $id_competence];
        $pdoStatement->execute($values);

        $resultat = $pdoStatement->fetchColumn();

        return $resultat !== false ? (int)$resultat : 0;
    }


    public function mettreAJourSeuil(string $poursuiteEtude, int $id_competence, float $valeur_seuil): void {
        $sql = "UPDATE SeuilsAvisPDF SET valeur_seuil = :valeur_seuil 
            WHERE nom_poursuite = :nom_poursuite AND id_competence = :id_competence";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'valeur_seuil' => $valeur_seuil,
            'nom_poursuite' => $poursuiteEtude,
            'id_competence' => $id_competence
        ];
        $pdoStatement->execute($values);
    }


    public function getPoursuiteEtudes(): array {
        $sql = "SELECT DISTINCT nom_poursuite FROM SeuilsAvisPDF";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        return $pdoStatement->fetchAll(PDO::FETCH_COLUMN);
    }


}