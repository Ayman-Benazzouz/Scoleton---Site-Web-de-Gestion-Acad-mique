<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\PoursuiteEtude;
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
        return 'nom_agregation,nom_poursuite';
    }

    protected function getNomsColonnes(): array
    {
        return [
            'nom_agregation',
            'nom_poursuite',
            'valeur_seuil'
        ];
    }

    protected function construireDepuisTableauSQL(array $seuilAvisTableau): AbstractDataObject
    {
        return new SeuilAvisPDF(
            (new AgregationRepository())->recupererParClePrimaire($seuilAvisTableau['nom_agregation']),
            (new PoursuiteEtudeRepository())->recupererParClePrimaire($seuilAvisTableau['nom_poursuite']),
            $seuilAvisTableau['valeur_seuil'],
        );
    }

    protected function formatTableauSQL(AbstractDataObject $seuilAvis): array
    {
        /** @var SeuilAvisPDF $seuilAvis */
        return array(
            "nom_agregationTag" => $seuilAvis->getAgregation()->getNomAgregation(),
            "nom_poursuiteTag" => $seuilAvis->getPoursuiteEtude()->getNomPoursuite(),
            "valeur_seuilTag" => $seuilAvis->getValeurSeuil()
        );
    }

    public function getNotesAgregationParEtudiant(int $idEtudiant): array {
        $sql = "
        SELECT semestre, nom_agregation, note 
        FROM NotesAgregations
        WHERE id_etudiant = :idEtudiant
        ORDER BY semestre, nom_agregation";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['idEtudiant' => $idEtudiant]);

        $result = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);

        $agregations = [];
        foreach ($result as $row) {
            $semestre = (int)$row['semestre'];
            $nomAgregation = $row['nom_agregation'];
            $note = (float)$row['note'];

            if (!isset($agregations[$semestre])) {
                $agregations[$semestre] = [];
            }
            $agregations[$semestre][$nomAgregation] = $note;
        }

        return $agregations;
    }




}