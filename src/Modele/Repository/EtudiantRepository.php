<?php
namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Etudiant;
use \PDO as PDO;

class EtudiantRepository extends AbstractRepository {

    protected function getNomTable(): string
    {
        return 'etudiants';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_etudiant';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_etudiant', 'code_nip', 'civilite', 'nom', 'prenom', 'parcours', 'groupe_td', 'cursus', 'bac'];
    }

    protected function construireDepuisTableauSQL(array $etudiantFormatTableau): Etudiant
    {
        return new Etudiant($etudiantFormatTableau['id_etudiant'],
            $etudiantFormatTableau['code_nip'],
            $etudiantFormatTableau['civilite'],
            $etudiantFormatTableau['nom'],
            $etudiantFormatTableau['prenom'],
            $etudiantFormatTableau['parcours'],
            $etudiantFormatTableau['groupe_td'],
            $etudiantFormatTableau['cursus'],
            $etudiantFormatTableau['bac']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $etudiant): array
    {
        /** @var Etudiant $etudiant */
        return array(
            "id_etudiantTag" => $etudiant->getIdEtudiant(),
            "code_nipTag" => $etudiant->getCodeNip(),
            "civiliteTag" => $etudiant->getCivilite(),
            "nomTag" => $etudiant->getNom(),
            "prenomTag" => $etudiant->getPrenom(),
            "parcoursTag" => $etudiant->getParcours(),
            "groupe_tdTag" => $etudiant->getGroupeTd(),
            "cursusTag" => $etudiant->getCursus(),
            "bacTag" => $etudiant->getBac(),
        );
    }

    public function recupererNotesParEtudiant(int $idEtudiant) : array
    {
        $sql = 'SELECT * FROM Semestre1 WHERE etudid = :id_etudiantTag';
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        if ($idEtudiant <= 0) {
            throw new \InvalidArgumentException("L'ID de l'étudiant doit être un entier positif.");
        }

        $values = [
            "id_etudiantTag" => $idEtudiant
        ];

        try {
            $pdoStatement->execute($values);
            return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);

        } catch (\PDOException $e) {
            die("Erreur lors de la récupération des notes : " . $e->getMessage());
        }

    }
        public static function recupererTousLesEtudiants(): array {
            $pdo = ConnexionBaseDeDonnees::getPdo();

            $sql = 'SELECT etudid, Nom, Prénom FROM Semestre1';
            $statement = $pdo->prepare($sql);

            try {
                $statement->execute();
                return $statement->fetchAll(PDO::FETCH_ASSOC);
            } catch (\PDOException $e) {
                die("Erreur lors de la récupération des étudiants : " . $e->getMessage());
            }
        }

    public static function genererCodeAcces(int $idEtudiant): string
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $codeAcces = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);


        $sql = 'UPDATE etudiants SET codeAcces = :code_acces WHERE id_etudiant = :etudiantId';
        $statement = $pdo->prepare($sql);
        $statement->bindParam(':code_acces', $codeAcces);
        $statement->bindParam(':etudiantId', $idEtudiant);

        try {
            $statement->execute();
            return $codeAcces; // Retourne le code généré
        } catch (\PDOException $e) {
            die("Erreur lors de la génération du code d'accès : " . $e->getMessage());
        }

    }
    }