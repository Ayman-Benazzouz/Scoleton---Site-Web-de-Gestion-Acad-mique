<?php

namespace App\Scoleton\Modele\DataObject;

abstract class Utilisateur
{
    protected ?int $id_utilisateur;
    protected string $nom_utilisateur;
    protected string $mdpHache;

    public abstract function getControleur(): string;
}