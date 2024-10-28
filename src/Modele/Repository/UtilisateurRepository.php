<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;

abstract class UtilisateurRepository extends AbstractRepository
{
    public static function recupererUtilisateurParClePrimaire($id) : ?AbstractDataObject {
        $sql = 'SELECT * FROM find_user_table(:idTag)';
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = [
            "idTag" => $id
        ];

        $pdoStatement->execute($values);
        $pdoStatement->fetchColumn();

        switch($pdoStatement) {
            case 'Etudiants':
                return (new EtudiantRepository())->recupererParClePrimaire($id);
            case 'Ecoles':
                return (new EcoleRepository())->recupererParClePrimaire($id);
            case 'Enseignants':
                return (new EnseignantRepository())->recupererParClePrimaire($id);
            case 'Administrateurs':
                return (new AdministrateurRepository())->recupererParClePrimaire($id);
            default:
                return null;
        }
    }
}