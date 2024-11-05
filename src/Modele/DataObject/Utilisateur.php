<?php

namespace App\Scoleton\Modele\DataObject;

abstract class Utilisateur extends AbstractDataObject
{
    protected ?int $id_utilisateur;
    protected string $nom_utilisateur;
    protected string $mdpHache;

    public abstract function getControleur(): string;

    public function estAdmin() : bool {
        return false;
    }
}