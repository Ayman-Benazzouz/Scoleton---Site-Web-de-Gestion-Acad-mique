<?php

namespace App\Scoleton\Modele\DataObject;

class Module extends AbstractDataObject
{
    private string $id_module;
    private int $semestre;
    private string $nom;


    /**
     * @param string $id_module
     * @param int $semestre
     * @param string $nom
     */
    public function __construct(string $id_module, int $semestre, string $nom)
    {
        $this->id_module = $id_module;
        $this->semestre = $semestre;
        $this->nom = $nom;
    }

    public function getIdModule(): string
    {
        return $this->id_module;
    }

    public function setIdModule(string $id_module): void
    {
        $this->id_module = $id_module;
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