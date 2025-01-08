<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;


abstract class UtilisateurRepository extends AbstractRepository
{
    public static function recupererUtilisateurParClePrimaire($controleur, $id) : ?AbstractDataObject {
        try {
            $repositoryName = 'App\Scoleton\Modele\Repository\\' . ucfirst($controleur) . 'Repository';
            $repository = new $repositoryName();
            return $repository->recupererParClePrimaire($id);
        } catch (\InvalidArgumentException $e) {
            return null;
        }
    }
}


