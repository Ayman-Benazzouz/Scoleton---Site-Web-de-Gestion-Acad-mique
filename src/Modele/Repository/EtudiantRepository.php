<?php
namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Etudiant;
use \PDO as PDO;

class EtudiantRepository extends UtilisateurRepository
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
        return ['id_etudiant', 'code_nip', 'civilite', 'nom', 'prenom', 'mdpHache', 'parcours', 'cursus', 'bac', 'adresseMail', 'email_verifie', 'verification_token'];
    }

    protected function construireDepuisTableauSQL(array $etudiantFormatTableau): Etudiant
    {
        return new Etudiant($etudiantFormatTableau['id_etudiant'],
            $etudiantFormatTableau['code_nip'],
            $etudiantFormatTableau['civilite'],
            $etudiantFormatTableau['nom'],
            $etudiantFormatTableau['prenom'],
            $etudiantFormatTableau['mdpHache'] ?? '',
            $etudiantFormatTableau['parcours'],
            $etudiantFormatTableau['cursus'],
            $etudiantFormatTableau['bac'],
            $etudiantFormatTableau['adresseMail'],
            $etudiantFormatTableau['email_verifie'],
            $etudiantFormatTableau['verification_token']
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
            "adresseMailTag" => $etudiant->getEmail(),
            "email_verifieTag" => $etudiant->getEmailVerifie(),
            "verification_tokenTag" => $etudiant->getVerificationToken()
        );
    }


    public function recupererNotesCompetencesParEtudiantParSemestre(int $idEtudiant, int $semestre): array
    {
        $sql = 'SELECT nc.id_competence, c.nom, nc.note 
            FROM NotesCompetences nc
            JOIN Competences c ON nc.id_competence = c.id_competence
            WHERE nc.id_etudiant = :id_etudiantTag AND nc.semestre = :semestreTag';
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        if ($idEtudiant <= 0) {
            throw new \InvalidArgumentException("L'ID de l'étudiant doit être un entier positif.");
        }

        if ($semestre < 1 || $semestre > 6) {
            throw new \InvalidArgumentException("Le semestre doit être compris entre 1 et 6.");
        }

        $values = [
            "id_etudiantTag" => $idEtudiant,
            "semestreTag" => $semestre
        ];

        try {
            $pdoStatement->execute($values);
            return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            throw new \RuntimeException("Erreur lors de la récupération des notes de compétences : " . $e->getMessage());
        }
    }

    public function recupererNotesRessourcesParEtudiant(int $idEtudiant): array
    {
        $sql = 'SELECT nr.id_ressource, r.nom, r.semestre, nr.note 
            FROM NotesRessources nr
            JOIN Ressources r ON nr.id_ressource = r.id_ressource
            WHERE nr.id_etudiant = :id_etudiantTag';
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
            throw new \RuntimeException("Erreur lors de la récupération des notes de ressources : " . $e->getMessage());
        }
    }

    public function recupererCoeffsRessourcesParEtudiant(int $idEtudiant): array
    {
        $sql = 'SELECT cr.id_competence, cr.id_ressource, cr.coefficient, r.nom as nom_ressource, c.nom as nom_competence
            FROM CoeffsRessources cr
            JOIN Ressources r ON cr.id_ressource = r.id_ressource
            JOIN Competences c ON cr.id_competence = c.id_competence
            JOIN NotesRessources nr ON cr.id_ressource = nr.id_ressource
            WHERE nr.id_etudiant = :id_etudiantTag';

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
            throw new \RuntimeException("Erreur lors de la récupération des coefficients des ressources : " . $e->getMessage());
        }
    }

    public function recupererTousLesEtudiants(): array
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $sql = 'SELECT id_etudiant, code_nip, civilite, nom, prenom, parcours FROM Etudiants';
        $statement = $pdo->prepare($sql);

        try {
            $statement->execute();
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            die("Erreur lors de la récupération des étudiants : " . $e->getMessage());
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


    public function recupererIdParcodeNip(int $codeNip): array
    {
        $sql = 'SELECT id_etudiant FROM Etudiants WHERE code_nip = :codeNip';
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        if ($codeNip <= 0) {
            throw new \InvalidArgumentException("Le code NIP de l'étudiant doit être valide.");
        }

        $values = [
            "codeNip" => $codeNip
        ];

        try {
            $pdoStatement->execute($values);
            return $pdoStatement->fetch(PDO::FETCH_ASSOC);



        } catch (\PDOException $e) {
            die("Erreur lors de la récupération de l'adresse email : " . $e->getMessage());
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

    public function recupererEtudiantParCodeAcces(string $codeAcces): ?Etudiant
    {
        $sql = "SELECT * FROM Etudiants WHERE codeAcces = :code_acces_tag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = [
            "code_acces_tag" => $codeAcces
        ];

        try {
            $pdoStatement->execute($values);
            $etudiantData = $pdoStatement->fetch(PDO::FETCH_ASSOC);

            if ($etudiantData) {
                return $this->construireDepuisTableauSQL($etudiantData);
            } else {
                return null;
            }
        } catch (\PDOException $e) {
            throw new \RuntimeException("Erreur lors de la récupération de l'étudiant par code d'accès : " . $e->getMessage());
        }
    }

    public function insererOuMettreAJourEtudiant($etudiant) {
        $sql = "INSERT INTO Etudiants (id_etudiant, code_nip, civilite, nom, prenom, parcours, cursus, bac) 
            VALUES (:id_etudiant, :code_nip, :civilite, :nom, :prenom, :parcours, :cursus, :bac)
            ON DUPLICATE KEY UPDATE 
            code_nip = :code_nip, civilite = :civilite, nom = :nom, prenom = :prenom, 
            parcours = :parcours, cursus = :cursus, bac = :bac";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($etudiant);
    }

    public function etudiantExiste($idEtudiant): bool {
        $sql = "SELECT COUNT(*) FROM Etudiants WHERE id_etudiant = :idEtudiant";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['idEtudiant' => $idEtudiant]);
        return $pdoStatement->fetchColumn() > 0;
    }
}
