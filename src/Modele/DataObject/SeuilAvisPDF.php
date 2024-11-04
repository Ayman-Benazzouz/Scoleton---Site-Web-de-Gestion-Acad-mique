<?php

namespace App\Scoleton\Modele\DataObject;

class SeuilAvisPDF extends AbstractDataObject
{
    private int $id_Seuil;
    private int $id_Competence;
    private string $poursuiteEtude;
    private int $valeurSeuil;

    /**
     * @param int $id_Seuil
     * @param int $id_Competence
     * @param string $poursuiteEtude
     * @param int $valeurSeuil
     */
    public function __construct(int $id_Seuil, int $id_Competence, string $poursuiteEtude, int $valeurSeuil)
    {
        $this->id_Seuil = $id_Seuil;
        $this->id_Competence = $id_Competence;
        $this->poursuiteEtude = $poursuiteEtude;
        $this->valeurSeuil = $valeurSeuil;
    }

    public function getIdSeuil(): int
    {
        return $this->id_Seuil;
    }

    public function setIdSeuil(int $id_Seuil): void
    {
        $this->id_Seuil = $id_Seuil;
    }

    public function getIdCompetence(): int
    {
        return $this->id_Competence;
    }

    public function setIdCompetence(int $id_Competence): void
    {
        $this->id_Competence = $id_Competence;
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