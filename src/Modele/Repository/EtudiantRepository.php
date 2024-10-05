<?php
namespace App\Scoleton\Modele\Repository;


require __DIR__ . '/ConnexionBaseDeDonnees.php';

use App\Scoleton\Modele\Repository\ConnexionBaseDeDonnees;
use \PDO as PDO;
class EtudiantRepository{
    public static function recupererNotesParEtudiant(int $idEtudiant) : array {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $sql = 'SELECT * FROM Semestre1 WHERE etudid = :etudiantId';
        $statement = $pdo->prepare($sql);

        // Vérifie si l'ID étudiant est valide
        if ($idEtudiant <= 0) {
            throw new \InvalidArgumentException("L'ID de l'étudiant doit être un entier positif.");
        }

        $statement->bindParam(':etudiantId', $idEtudiant);

        try {
            $statement->execute();
            return $statement->fetchAll(PDO::FETCH_ASSOC);

        } catch (\PDOException $e) {
            die("Erreur lors de la récupération des notes : " . $e->getMessage());
        }
    }

}