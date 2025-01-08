<?php

use App\Scoleton\Configuration\ConfigurationSite;
use App\Scoleton\Modele\DataObject\Agregation;

/** @var Agregation[] $agregations */
?>
<main class="elementajouter">
    <h1>Gestion des Agrégations</h1>

    <!-- Liste des agrégations -->
    <section style="margin-right: 500px">
        <h2>Liste des agrégations</h2>
        <ul>
            <?php foreach ($agregations as $agregation): ?>
                <li>
                    <a href="controleurFrontal.php?controleur=administrateur&action=afficherRessourcesAgregation&nom_agregation=<?= urlencode($agregation->getNomAgregation()) ?>"
                       class="matiere-link">
                        <span class="matiere-nom"><?= htmlspecialchars($agregation->getNomAgregation()) ?></span>
                        <span class="matiere-parcours"><?= htmlspecialchars($agregation->getParcours()) ?></span>
                    </a>
                    <a href="controleurFrontal.php?action=supprimerAgregation&controleur=administrateur&nom_agregation=<?= urlencode($agregation->getNomAgregation()) ?>" style="color: #eaaa0b;">Supprimer</a><br>

                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Ajouter une nouvelle agrégation -->
    <section>
        <h2>Ajouter une agrégation</h2>
        <form action="controleurFrontal.php" method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>">
            <input type="hidden" name="controleur" value="administrateur">
            <input type="hidden" name="action" value="ajouterAgregation">

            <label for="nomAgregation">Nom de l'agrégation :</label>
            <input type="text" id="nomAgregation" name="nom_agregation" required>

            <label for="parcours">Choisissez un parcours :</label>
            <select id="parcours" name="parcours">
                <?php $parcours = '';?>
                <option value="Tout parcours" <?= $parcours === '' ? 'selected' : '' ?>>Tous les parcours</option>
                <option value="RACDV" <?= $parcours === 'RACDV' ? 'selected' : '' ?>>RACDV</option>
                <option value="DACS" <?= $parcours === 'DACS' ? 'selected' : '' ?>>DACS</option>
                <option value="IAMSI" <?= $parcours === 'IAMSI' ? 'selected' : '' ?>>IAMSI</option>
            </select>

            <button type="submit">Ajouter</button>
        </form>
    </section>
</main>
