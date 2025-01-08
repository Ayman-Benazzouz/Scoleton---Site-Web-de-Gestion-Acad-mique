<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;


abstract class UtilisateurRepository extends AbstractRepository
 {


    public static function recupererUtilisateurParClePrimaire($controleur, $id) : ?AbstractDataObject {
        try {
            $repositoryName = 'App\Scoleton\Modele\Repository\'' . ucfirst($controleur) . 'Repository';
            $repository = new $repositoryName();
            return $repository->recupererParClePrimaire($id);
        } catch (\InvalidArgumentException $e) {
            return null;
        }
    }
    public function trouverParToken(string $token): ?AbstractDataObject
    {
        $sql = "SELECT * FROM " . $this->getNomTable() . " WHERE verification_token = :token";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->bindValue(':token', $token);
        $pdoStatement->execute();

        $result = $pdoStatement->fetch(\PDO::FETCH_ASSOC);
        if ($result) {
            $utilisateur = $this->construireDepuisTableauSQL($result);
            $utilisateur->setEmailVerifie(1);
            return $utilisateur;
        }
        return null;
    }


}


