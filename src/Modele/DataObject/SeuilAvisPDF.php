<?php

namespace App\Scoleton\Modele\DataObject;

class SeuilAvisPDF extends AbstractDataObject
{
    private Agregation $agregation;
    private PoursuiteEtude $poursuite_etude;
    private int $valeur_seuil;
    private string $categorie_seuil;
    private string $condition_comparaison;

    public function __construct(Agregation $agregation, PoursuiteEtude $nom_poursuite, int $valeur_seuil, string $categorie_seuil, string $condition_comparaison)
    {
        $this->agregation = $agregation;
        $this->poursuite_etude = $nom_poursuite;
        $this->valeur_seuil = $valeur_seuil;
        $this->categorie_seuil = $categorie_seuil;
        $this->condition_comparaison = $condition_comparaison;
    }

    public function getAgregation(): Agregation
    {
        return $this->agregation;
    }

    public function setAgregation(Agregation $agregation): void
    {
        $this->agregation = $agregation;
    }

    public function getPoursuiteEtude(): PoursuiteEtude
    {
        return $this->poursuite_etude;
    }

    public function setPoursuiteEtude(PoursuiteEtude $poursuite_etude): void
    {
        $this->poursuite_etude = $poursuite_etude;
    }

    public function getValeurSeuil(): int
    {
        return $this->valeur_seuil;
    }

    public function setValeurSeuil(int $valeur_seuil): void
    {
        $this->valeur_seuil = $valeur_seuil;
    }

    public function getCategorieSeuil(): string
    {
        return $this->categorie_seuil;
    }

    public function setCategorieSeuil(string $categorie_seuil): void
    {
        $this->categorie_seuil = $categorie_seuil;
    }

    public function getConditionComparaison(): string
    {
        return $this->condition_comparaison;
    }

    public function setConditionComparaison(string $condition_comparaison): void
    {
        $this->condition_comparaison = $condition_comparaison;
    }

}