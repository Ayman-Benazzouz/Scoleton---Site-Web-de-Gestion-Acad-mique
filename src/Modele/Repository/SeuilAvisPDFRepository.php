<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\AvisPoursuiteEtude;
use App\Scoleton\Modele\DataObject\Etudiant;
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
        return 'nom_agregation,nom_poursuite,avis';
    }

    protected function getNomsColonnes(): array
    {
        return [
            'nom_agregation',
            'nom_poursuite',
            'avis',
            'note_min',
            'note_max'
        ];
    }

    protected function construireDepuisTableauSQL(array $seuilAvisTableau): AbstractDataObject
    {
        return new SeuilAvisPDF(
            (new AgregationRepository())->recupererParClePrimaire($seuilAvisTableau['nom_agregation']),
            (new PoursuiteEtudeRepository())->recupererParClePrimaire($seuilAvisTableau['nom_poursuite']),
            (new AvisPoursuiteEtudeRepository())->recupererParClePrimaire($seuilAvisTableau['avis']),
            $seuilAvisTableau['note_min'],
            $seuilAvisTableau['note_max']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $seuilAvis): array
    {
        /** @var SeuilAvisPDF $seuilAvis */
        return array(
            "nom_agregationTag" => $seuilAvis->getAgregation()->getNomAgregation(),
            "nom_poursuiteTag" => $seuilAvis->getPoursuiteEtude()->getNomPoursuite(),
            "avisTag" => $seuilAvis->getAvis()->getAvis(),
            "note_minTag" => $seuilAvis->getNoteMin(),
            "note_maxTag" => $seuilAvis->getNoteMax()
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

    public function recupererAvisParEtudiantAgregationPoursuite(Etudiant $etudiant, Agregation $agregation, PoursuiteEtude $poursuite): AvisPoursuiteEtude {
        $sql = "SELECT obtenirAvis(:id_etudiant, :nom_agregation, :poursuite) AS avis";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute([
            'id_etudiant' => $etudiant->getIdEtudiant(),
            'nom_agregation' => $agregation->getNomAgregation(),
            'poursuite' => $poursuite->getNomPoursuite()
        ]);

        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        /** @var AvisPoursuiteEtude $avis */
        $avis = (new AvisPoursuiteEtudeRepository())->recupererParClePrimaire($result['avis']);
        if ($avis === null) {
            return new AvisPoursuiteEtude('Aucun avis');
        }
        return $avis;
    }

    public function recupererNoteParEtudiantAgregation(Etudiant $etudiant, Agregation $agregation): float {
        $sql = "SELECT obtenirNoteAgregation(:id_etudiant, :nom_agregation) AS note";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute([
            'id_etudiant' => $etudiant->getIdEtudiant(),
            'nom_agregation' => $agregation->getNomAgregation()
        ]);

        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);
        return (float)$result['note'];
    }
}