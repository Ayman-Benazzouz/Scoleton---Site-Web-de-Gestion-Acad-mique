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
        return 'nom_agregation';
    }

    protected function getNomsColonnes(): array
    {
        return [
            'nom_agregation',
            'poursuiteEtude',
            'valeur_seuil'
        ];
    }

    protected function construireDepuisTableauSQL(array $seuilTableau): AbstractDataObject
    {
        return new SeuilAvisPDF(
            $seuilTableau['id_Seuil'],
            $seuilTableau['nom_agregation'],
            $seuilTableau['poursuiteEtude'],
        );
    }

    protected function formatTableauSQL(AbstractDataObject $seuil): array
    {
        /** @var SeuilAvisPDF $seuil */
        return array(
            $seuil->getNomAgregation(),
            $seuil->getNomPoursuite(),
            $seuil->getValeurSeuil()
        );
    }

    public function getSeuilParPoursuiteEtude(string $nom_poursuite, string $nom_agregation): int {
        $sql = "SELECT valeur_seuil FROM SeuilsAvisPDF WHERE nom_poursuite = :nom_poursuite AND nom_agregation = :nom_agregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'nom_poursuite' => $nom_poursuite, // Correction ici
            'nom_agregation' => $nom_agregation
        ];
        $pdoStatement->execute($values);

        $resultat = $pdoStatement->fetchColumn();

        return $resultat !== false ? (int)$resultat : 0;
    }



    public function mettreAJourSeuil(string $poursuiteEtude, string $nom_agregation, float $valeur_seuil): void {
        $sql = "UPDATE SeuilsAvisPDF SET valeur_seuil = :valeur_seuil 
            WHERE nom_poursuite = :nom_poursuite AND nom_agregation = :nom_agregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'valeur_seuil' => $valeur_seuil,
            'nom_poursuite' => $poursuiteEtude,
            'nom_agregation' => $nom_agregation
        ];
        $pdoStatement->execute($values);
    }


    public function getPoursuiteEtudes(): array {
        $sql = "SELECT DISTINCT nom_poursuite FROM PoursuiteEtudes";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        return $pdoStatement->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getAgregation() : array {
        $sql = "SELECT nom_agregation FROM Agregations";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        return $pdoStatement->fetchAll(PDO::FETCH_COLUMN);
    }

    public function creerSeuil(string $poursuiteEtude, string $nomAgregation, float $valeurSeuil): void {
        $sql = "INSERT INTO SeuilsAvisPDF (nom_poursuite, nom_agregation, valeur_seuil)
            VALUES (:nom_poursuite, :nom_agregation, :valeur_seuil)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'nom_poursuite' => $poursuiteEtude,
            'nom_agregation' => $nomAgregation,
            'valeur_seuil' => $valeurSeuil
        ];
        $pdoStatement->execute($values);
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