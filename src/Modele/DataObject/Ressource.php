<?php

namespace App\Scoleton\Modele\DataObject;

class Ressource extends AbstractDataObject
{
    private string $id_ressource;
    private int $semestre;
    private string $nom;


    /**
     * @param string $id_ressource
     * @param int $semestre
     * @param string $nom
     */
    public function __construct(string $id_ressource, int $semestre, string $nom)
    {
        $this->id_ressource = $id_ressource;
        $this->semestre = $semestre;
        $this->nom = $nom;
    }

    public function getIdRessource(): string
    {
        return $this->id_ressource;
    }

    public function setIdRessource(string $id_ressource): void
    {
        $this->id_ressource = $id_ressource;
    }

    public function getSemestre(): int
    {
        return $this->semestre;
    }

    public function setSemestre(int $semestre): void
    {
        $this->semestre = $semestre;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }


}