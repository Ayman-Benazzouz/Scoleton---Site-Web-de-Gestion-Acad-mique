<?php
/** @var Module[] $ressources */
/** @var int $semestre */
/** @var Competence[] $competences */

use App\Scoleton\Configuration\ConfigurationSite;
use App\Scoleton\Modele\DataObject\Competence;
use App\Scoleton\Modele\DataObject\Module;
use App\Scoleton\Modele\Repository\ModuleRepository;

$semestres = [1, 2, 3, 4];
?>

<div style="display: flex; justify-content: center; align-items: center; flex-direction: column;">
    <form method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>" action="controleurFrontal.php">
        <input type="hidden" name="controleur" value="administrateur">
        <input type="hidden" name="action" value="afficherCoefficientsModules">

        <label for="semestre">Choisir Semestre:</label>
        <select name="semestre" id="semestre" onchange="this.form.submit()">
            <?php foreach ($semestres as $semestreOption): ?>
                <option value="<?= $semestreOption ?>" <?= ($semestreOption == $semestre) ? 'selected' : '' ?>><?= $semestreOption ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <form method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>" action="controleurFrontal.php">
        <input type="hidden" name="controleur" value="administrateur">
        <input type="hidden" name="action" value="mettreAJourCoeff">
        <input type="hidden" name="semestre" value="<?= htmlspecialchars($semestre) ?>">

        <table style="border-collapse: collapse; width: 100%;">
            <thead>
            <tr>
                <th style="border: 1px solid #ddd; padding: 8px;">Id Ressource</th>
                <th style="border: 1px solid #ddd; padding: 8px;">Nom Ressource</th>
                <?php foreach ($competences as $competence): ?>
                    <th style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($competence->getIdCompetence()) ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($ressources as $ressource): ?>
                <tr>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($ressource->getIdModule()) ?></td>
                    <td style="border: 1px solid #ddd; padding: 8px;"><?= htmlspecialchars($ressource->getNom()) ?></td>
                    <?php foreach ($competences as $competence):
                        $coefficient = (new ModuleRepository())->getCoefficientModule($ressource->getIdModule(), $competence->getIdCompetence());
                        ?>
                        <td style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                            <input type="hidden" name="idRessources[]" value="<?= htmlspecialchars($ressource->getIdModule()) ?>">
                            <input type="hidden" name="idCompetences[]" value="<?= htmlspecialchars($competence->getIdCompetence()) ?>">
                            <input type="number" name="coefficients[]" value="<?= htmlspecialchars($coefficient) ?>" required style="width: 60px; text-align: center;">
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <input type="submit" value="Mettre à Jour" style="padding: 5px 10px;">
        <a class="btn-primary" href="controleurFrontal.php?controleur=administrateur&action=reinitialiserCoefficients">Réinitialiser les coefficients</a>
    </form>
</div>