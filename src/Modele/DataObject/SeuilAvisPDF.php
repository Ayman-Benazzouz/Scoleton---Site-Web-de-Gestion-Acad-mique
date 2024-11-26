<?php

namespace App\Scoleton\Modele\DataObject;

class SeuilAvisPDF extends AbstractDataObject
{
    private int $nom_agregation;
    private string $nom_poursuite;
    private int $valeur_seuil;

    /**
     * @param string $nom_agregation
     * @param string $nom_poursuite
     * @param int $valeur_seuil
     */
    public function __construct(string $nom_agregation, string $nom_poursuite, int $valeur_seuil)
    {
        $this->nom_agregation = $nom_agregation;
        $this->nom_poursuite = $nom_poursuite;
        $this->valeur_seuil = $valeur_seuil;
    }

    public function getNomAgregation(): int
    {
        return $this->nom_agregation;
    }

    public function setNomAgregation(int $nom_agregation): void
    {
        $this->nom_agregation = $nom_agregation;
    }

    public function getNomPoursuite(): string
    {
        return $this->nom_poursuite;
    }

    public function setNomPoursuite(string $nom_poursuite): void
    {
        $this->nom_poursuite = $nom_poursuite;
    }

    public function getValeurSeuil(): int
    {
        return $this->valeur_seuil;
    }

    public function setValeurSeuil(int $valeur_seuil): void
    {
        $this->valeur_seuil = $valeur_seuil;
    }


}