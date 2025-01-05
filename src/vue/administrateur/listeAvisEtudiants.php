<?php

use App\Scoleton\Configuration\ConfigurationSite;
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\AvisPoursuiteEtude;
use App\Scoleton\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
/** @var float[] $notes */
/** @var Agregation $agregation */
/** @var Agregation[] $agregations */
/** @var AvisPoursuiteEtude[] $avis_poursuites_etudes */
?>
<div>
    <!-- Formulaire pour sélectionner une agrégation -->
    <form method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>" action="controleurFrontal.php" style="margin-bottom: 20px;">
        <input type="hidden" name="controleur" value="administrateur">
        <input type="hidden" name="action" value="afficherListeAvisEtudiants">
        <!-- Champs cachés pour les étudiants sélectionnés -->
        <?php foreach ($etudiants as $etudiant): ?>
            <input type="hidden" name="etudiants_selectionnes[]" value="<?= htmlspecialchars($etudiant->getIdEtudiant()) ?>">
        <?php endforeach; ?>

        <!-- Sélection de l'agrégation -->
        <label for="nom_agregation">Agrégation :</label>
        <select name="nom_agregation" id="nom_agregation" required>
            <option value="" disabled>-- Sélectionnez une agrégation --</option>
            <?php foreach ($agregations as $agregation): ?>
                <option value="<?= htmlspecialchars($agregation->getNomAgregation()) ?>"
                    <?= isset($_REQUEST['nom_agregation']) && $_REQUEST['nom_agregation'] === $agregation->getNomAgregation() ? 'selected' : '' ?>>
                    <?= htmlspecialchars($agregation->getNomAgregation()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Bouton de soumission -->
        <button type="submit">Changer</button>
    </form>

    <h2>Liste des étudiants</h2>

    <table>
        <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Groupe</th>
            <th>Avis</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <!-- Nom -->
                <td><?= htmlspecialchars($etudiant->getNom()) ?></td>

                <!-- Prénom -->
                <td><?= htmlspecialchars($etudiant->getPrenom()) ?></td>

                <!-- Groupe -->
                <td><?= htmlspecialchars($etudiant->getParcours()) ?></td>

                <!-- Avis de poursuite -->
                <td>
                    <select name="avis_poursuite_<?= htmlspecialchars($etudiant->getIdEtudiant()) ?>" id="avis_poursuite_<?= htmlspecialchars($etudiant->getIdEtudiant()) ?>">
                        <option value="" disabled selected>-- Sélectionnez un avis --</option>
                        <?php foreach ($avis_poursuites_etudes as $avis): ?>
                            <option value="<?= htmlspecialchars($avis->getAvis()) ?>">
                                <?= htmlspecialchars($avis->getAvis()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>

                <!-- Moyenne -->
                <td>
                    <?= isset($notes[$etudiant->getIdEtudiant()]) ? htmlspecialchars(number_format($notes[$etudiant->getIdEtudiant()], 2)) : 'N/A' ?>
                </td>

                <!-- Actions -->
                <td>
                    <a href="#" class="btn-action" style="text-decoration: none; color: #007bff;">Générer PDF</a>
                    <a href="#" class="btn-action" style="text-decoration: none; color: #007bff;">Afficher Profil</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

