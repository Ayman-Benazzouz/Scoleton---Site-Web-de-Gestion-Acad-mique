<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Agregation;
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
        return 'nom_agregation,nom_poursuite,categorie_seuil';
    }

    protected function getNomsColonnes(): array
    {
        return [
            'nom_agregation',
            'nom_poursuite',
            'valeur_seuil',
            'categorie_seuil',
            'note_min',
            'note_max'
        ];
    }

    protected function construireDepuisTableauSQL(array $seuilAvisTableau): AbstractDataObject
    {
        return new SeuilAvisPDF(
            (new AgregationRepository())->recupererParClePrimaire($seuilAvisTableau['nom_agregation']),
            (new PoursuiteEtudeRepository())->recupererParClePrimaire($seuilAvisTableau['nom_poursuite']),
            $seuilAvisTableau['valeur_seuil'],
            $seuilAvisTableau['categorie_seuil'],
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
            "valeur_seuilTag" => $seuilAvis->getValeurSeuil(),
            "categorie_seuilTag" => $seuilAvis->getCategorieSeuil(),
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

    public function recupererMoyenneNotesAgregationParEtudiant(Etudiant $etudiant, Agregation $agregation): ?float {
        $sql = "SELECT AVG(note) AS moyenne_note FROM NotesAgregations WHERE id_etudiant = :id_etudiantTag AND nom_agregation = :nom_agregationTag";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute([
            'id_etudiantTag' => $etudiant->getIdEtudiant(), // Récupère l'identifiant de l'étudiant.
            'nom_agregationTag' => $agregation->getNomAgregation() // Récupère le nom de l'agrégation.
        ]);

        $result = $pdoStatement->fetch(PDO::FETCH_ASSOC);

        if ($result && $result['moyenne_note'] !== null) {
            return (float) $result['moyenne_note'];
        }

        // Si aucune note n'est trouvée, retourne null.
        return null;
    }

    public function recupererCategorieSeuil($nom_agregation, $nom_poursuite) {
        // Connexion à la base de données (utilisez votre propre méthode de connexion)
        $db = ConnexionBaseDeDonnees::getPdo();

        // Requête SQL pour récupérer la catégorie de seuil
        $sql = 'SELECT categorie_seuil FROM seuils WHERE nom_agregation = :nom_agregation AND nom_poursuite = :nom_poursuite';

        // Exécution de la requête préparée
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':nom_agregation', $nom_agregation);
        $stmt->bindParam(':nom_poursuite', $nom_poursuite);
        $stmt->execute();

        // Récupération du résultat
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si un seuil existe pour ces paramètres, retournez la catégorie de seuil
        if ($result) {
            return $result['categorie_seuil'];
        }

        // Sinon, retournez null ou une valeur par défaut
        return null;
    }


}