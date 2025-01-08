<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\AgregationModuleCoefficient;

class AgregationModuleCoefficientRepository extends AbstractRepository
{

    protected function getNomTable(): string
    {
        return "AgregationsModulesCoefficients";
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

    public function recupererParAgregation(Agregation $agregation): array {
        $sql = "SELECT * FROM AgregationsModulesCoefficients amc WHERE amc.nom_agregation = :nom_agregationTag;";
        // Préparation de la requête
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = array(
            "nom_agregationTag" => $agregation->getNomAgregation(),
        );
        // On donne les valeurs et on exécute la requête
        $pdoStatement->execute($values);

        $tableau = [];
        foreach($pdoStatement as $agregationModuleCoefficientFormatTableau) {
            $tableau[] = (new AgregationModuleCoefficientRepository())->construireDepuisTableauSQL($agregationModuleCoefficientFormatTableau);
        }
        return $tableau;
    }
}