<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\AgregationModuleCoefficient;

class AgregationModuleCoefficientRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return "AgregationModuleCoefficient";
    }

    protected function getNomClePrimaire(): string
    {
        return "nom_agregation,id_module";
    }

    protected function getNomsColonnes(): array
    {
        return ["nom_agregation", "id_module", "coefficient"];
    }

    protected function construireDepuisTableauSQL(array $agregationModuleCoefficientTableau): AgregationModuleCoefficient
    {
        return new AgregationModuleCoefficient(
            (new AgregationRepository())->recupererParClePrimaire($agregationModuleCoefficientTableau["nom_agregation"]),
            (new ModuleRepository())->recupererParClePrimaire($agregationModuleCoefficientTableau["id_module"]),
            $agregationModuleCoefficientTableau["coefficient"]
        );
    }

    protected function formatTableauSQL(AbstractDataObject $agregationModuleCoefficient): array
    {
        /** @var AgregationModuleCoefficient $agregationModuleCoefficient */
        return array(
            "nom_agregationTag" => $agregationModuleCoefficient->getAgregation()->getNomAgregation(),
            "id_moduleTag" => $agregationModuleCoefficient->getModule()->getIdModule(),
            "coefficientTag" => $agregationModuleCoefficient->getCoefficient()
        );
    }
}