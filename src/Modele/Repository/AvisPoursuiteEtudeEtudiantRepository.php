<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\AvisPoursuiteEtudeEtudiant;

class AvisPoursuiteEtudeEtudiantRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return "AvisPoursuiteEtudesEtudiants";
    }

    protected function getNomClePrimaire(): string
    {
        return "id_etudiant,nom_poursuite,nom_agregation";
    }

    protected function getNomsColonnes(): array
    {
        return ["id_etudiant", "nom_poursuite", "nom_agregation", "avis"];
    }

    protected function construireDepuisTableauSQL(array $avisPoursuiteEtudeEtudiantTableau): AbstractDataObject
    {
        return new AvisPoursuiteEtudeEtudiant(
            (new EtudiantRepository())->recupererParClePrimaire($avisPoursuiteEtudeEtudiantTableau["id_etudiant"]),
            (new PoursuiteEtudeRepository())->recupererParClePrimaire($avisPoursuiteEtudeEtudiantTableau["nom_poursuite"]),
            (new AgregationRepository())->recupererParClePrimaire($avisPoursuiteEtudeEtudiantTableau["nom_agregation"]),
            (new AvisPoursuiteEtudeRepository())->recupererParClePrimaire($avisPoursuiteEtudeEtudiantTableau["avis"])
        );
    }

    protected function formatTableauSQL(AbstractDataObject $avisPoursuiteEtudeEtudiant): array
    {
        /** @var AvisPoursuiteEtudeEtudiant $avisPoursuiteEtudeEtudiant */
        return array(
            "id_etudiantTag" => $avisPoursuiteEtudeEtudiant->getEtudiant()->getIdEtudiant(),
            "nom_poursuiteTag" => $avisPoursuiteEtudeEtudiant->getPoursuiteEtude()->getNomPoursuite(),
            "nom_agregationTag" => $avisPoursuiteEtudeEtudiant->getAgregation()->getNomAgregation(),
            "avisTag" => $avisPoursuiteEtudeEtudiant->getAvis()->getAvis()
        );
    }
}