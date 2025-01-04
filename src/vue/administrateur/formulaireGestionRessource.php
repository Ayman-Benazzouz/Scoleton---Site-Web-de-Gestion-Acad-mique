<?php

use App\Scoleton\Configuration\ConfigurationSite;
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\AgregationModuleCoefficient;
use App\Scoleton\Modele\DataObject\Module;

/** @var AgregationModuleCoefficient[] $agregations_modules_coefficients */
/** @var Agregation $agregation */
/** @var Module[] $modules */
?>
<div>
    <h1>Ressources pour l'agrégation : <?= htmlspecialchars($agregation->getNomAgregation()) ?></h1>

    <!-- Liste des ressources de l'agrégation -->
    <form action="controleurFrontal.php" method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>">
        <input type="hidden" name="controleur" value="administrateur">
        <input type="hidden" name="action" value="mettreAJourModulesAgregation">
        <input type="hidden" name="nom_agregation" value="<?= htmlspecialchars($agregation->getNomAgregation()) ?>">

        <table>
            <thead>
            <tr>
                <th>Ressource</th>
                <th>Nom de la ressource</th>
                <th>Semestre</th>
                <th>Coefficient</th>
                <th>Supprimer</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($agregations_modules_coefficients as $agregation_module_coefficient): ?>
                <tr>
                    <td><?= htmlspecialchars($agregation_module_coefficient->getModule()->getIdModule()) ?></td>
                    <td><?= htmlspecialchars($agregation_module_coefficient->getModule()->getNom()) ?></td>
                    <td> <?= htmlspecialchars($agregation_module_coefficient->getModule()->getSemestre()) ?></td>
                    <td>
                        <input type="number" name="coefficients[<?= $agregation_module_coefficient->getModule()->getIdModule() ?>]"
                               value="<?= htmlspecialchars($agregation_module_coefficient->getCoefficient() ?? 1) ?>"
                               step="1" min="0">
                    </td>
                    <td>
                        <a href="controleurFrontal.php?controleur=administrateur&action=supprimerModuleAgregation&nom_agregation=<?= urlencode($agregation->getNomAgregation()) ?>&id_module=<?= urlencode($agregation_module_coefficient->getModule()->getIdModule()) ?>">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit">Mettre à jour</button>
    </form>

    <!-- Liste des ressources qui peuvent être ajouté-->
    <table>
        <thead>
        <tr>
            <th>Ressource</th>
            <th>Nom de la ressource</th>
            <th>Semestre</th>
            <th>Ajouter</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($modules as $module): ?>
            <tr>
                <td><?= htmlspecialchars($module->getIdModule()) ?></td>
                <td><?= htmlspecialchars($module->getNom()) ?></td>
                <td> <?= htmlspecialchars($module->getSemestre()) ?></td>
                <td>
                    <a href="controleurFrontal.php?controleur=administrateur&action=ajouterModuleAgregation&nom_agregation=<?= urlencode($agregation->getNomAgregation()) ?>&id_module=<?= urlencode($module->getIdModule()) ?>">Ajouter</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>