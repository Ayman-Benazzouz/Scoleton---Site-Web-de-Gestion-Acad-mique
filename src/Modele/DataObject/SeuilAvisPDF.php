<?php

namespace App\Scoleton\Modele\DataObject;

class SeuilAvisPDF extends AbstractDataObject
{
    private int $id_seuil;
    private int $id_competence;
    private string $poursuiteEtude;
    private int $valeurSeuil;

    /**
     * @param int $id_seuil
     * @param int $id_competence
     * @param string $poursuiteEtude
     * @param int $valeurSeuil
     */
    public function __construct(int $id_seuil, int $id_competence, string $poursuiteEtude, int $valeurSeuil)
    {
        $this->id_seuil = $id_seuil;
        $this->id_competence = $id_competence;
        $this->poursuiteEtude = $poursuiteEtude;
        $this->valeurSeuil = $valeurSeuil;
    }

    public function getIdSeuil(): int
    {
        return $this->id_seuil;
    }

    public function setIdSeuil(int $id_seuil): void
    {
        $this->id_seuil = $id_seuil;
    }

    public function getIdCompetence(): int
    {
        return $this->id_competence;
    }

    public function setIdCompetence(int $id_competence): void
    {
        $this->id_competence = $id_competence;
    }

    public function getPoursuiteEtude(): string
    {
        return $this->poursuiteEtude;
    }

    public function setPoursuiteEtude(string $poursuiteEtude): void
    {
        $this->poursuiteEtude = $poursuiteEtude;
    }

    public function getValeurSeuil(): int
    {
        return $this->valeurSeuil;
    }

    public function setValeurSeuil(int $valeurSeuil): void
    {
        $this->valeurSeuil = $valeurSeuil;
    }

}