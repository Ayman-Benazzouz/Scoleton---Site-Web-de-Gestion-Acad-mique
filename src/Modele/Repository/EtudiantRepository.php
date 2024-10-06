<?php
namespace App\Scoleton\Modele\Repository;

use \PDO as PDO;

class EtudiantRepository{

    public function recupererNotesParEtudiant(int $idEtudiant) : array {
        $sql = 'SELECT * FROM Semestre1 WHERE etudid = :etudiantIdTag';
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        if ($idEtudiant <= 0) {
            throw new \InvalidArgumentException("L'ID de l'étudiant doit être un entier positif.");
        }

        $values = [
            "etudiantIdTag" => $idEtudiant
        ];

        try {
            $pdoStatement->execute($values);
            return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);

        } catch (\PDOException $e) {
            die("Erreur lors de la récupération des notes : " . $e->getMessage());
        }
    }

}