<?php
namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Etudiant;
use \PDO as PDO;

class EtudiantRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return 'Etudiants';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_etudiant';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_etudiant', 'code_nip', 'civilite', 'nom', 'prenom', 'mdpHache', 'parcours', 'cursus', 'bac'];
    }

    protected function construireDepuisTableauSQL(array $etudiantFormatTableau): Etudiant
    {
        return new Etudiant($etudiantFormatTableau['id_etudiant'],
            $etudiantFormatTableau['code_nip'],
            $etudiantFormatTableau['civilite'],
            $etudiantFormatTableau['nom'],
            $etudiantFormatTableau['prenom'],
            $etudiantFormatTableau['mdpHache'],
            $etudiantFormatTableau['parcours'],
            $etudiantFormatTableau['cursus'],
            $etudiantFormatTableau['bac'],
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
            "mdpHacheTag" => $etudiant->getMdpHache(),
            "parcoursTag" => $etudiant->getParcours(),
            "cursusTag" => $etudiant->getCursus(),
            "bacTag" => $etudiant->getBac(),
        );
    }

    public function recupererNotesParEtudiant(int $idEtudiant): array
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

    public function recupererEtudiantParCodeAcces(string $codeAcces): array
    {
        $sql = 'SELECT id_etudiant FROM Etudiants WHERE codeAcces = :codeAccesTag';
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        if ($codeAcces == null) {
            throw new \InvalidArgumentException("Le code d'accès ne peut pas être null.");
        }

        $values = [
            "codeAccesTag" => $codeAcces
        ];

        try {
            $pdoStatement->execute($values);
            return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);

        } catch (\PDOException $e) {
            die("Erreur lors de la récupération de l'id : " . $e->getMessage());
        }

    }


    public function recupererAdresseEmailParId(int $idEtudiant): array
    {
        $sql = 'SELECT adresseMail FROM Etudiants WHERE id_etudiant = :idEtudiant';
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        if ($idEtudiant <= 0) {
            throw new \InvalidArgumentException("L'ID de l'étudiant doit être valide.");
        }

        $values = [
            "idEtudiant" => $idEtudiant
        ];

        try {
            $pdoStatement->execute($values);
            return $pdoStatement->fetch(PDO::FETCH_ASSOC);



        } catch (\PDOException $e) {
            die("Erreur lors de la récupération de l'adresse email : " . $e->getMessage());
        }
    }


    public function recupererTousLesEtudiants(): array
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $sql = 'SELECT id_etudiant, nom, prenom FROM Etudiants';
        $statement = $pdo->prepare($sql);

        try {
            $statement->execute();
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die("Erreur lors de la récupération des étudiants : " . $e->getMessage());
        }
    }

    public function genererCodeAcces(int $idetudiant): string
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $codeAcces = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

        $sql = 'UPDATE Etudiants SET codeAcces = :code_acces WHERE id_etudiant = :etudiantId';
        $statement = $pdo->prepare($sql);
        $statement->bindParam(':code_acces', $codeAcces);
        $statement->bindParam(':etudiantId', $idetudiant);

        try {
            $statement->execute();
            return $codeAcces;
        } catch (\PDOException $e) {
            die("Erreur lors de la génération du code d'accès : " . $e->getMessage());
        }
    }
}