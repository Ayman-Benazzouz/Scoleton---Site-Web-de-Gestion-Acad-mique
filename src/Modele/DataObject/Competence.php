<?php

namespace App\Scoleton\Modele\DataObject;

class Competence extends AbstractDataObject
{
    private int$id_competence;
    private string $nom;

    /**
     * @param int $id_competence
     * @param string $nom
     */
    public function __construct(int $id_competence, string $nom)
    {
        $this->id_competence = $id_competence;
        $this->nom = $nom;
    }

    public function getIdCompetence(): int
    {
        return $this->id_competence;
    }

    public function setIdCompetence(int $id_competence): void
    {
        $this->id_competence = $id_competence;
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