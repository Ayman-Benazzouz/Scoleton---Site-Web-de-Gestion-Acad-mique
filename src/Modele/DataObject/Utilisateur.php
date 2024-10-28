<?php

namespace App\Scoleton\Modele\DataObject;

abstract class Utilisateur extends AbstractDataObject
{
    protected int $id_utilisateur;
    protected string $nom_utilisateur;

    public function estAdmin() : bool {
        return false;
    }
}