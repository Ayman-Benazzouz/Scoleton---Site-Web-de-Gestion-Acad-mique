<?php
/** @var String[] $poursuitesEtudes */
/** @var String[] $agregations */
?>

<form method="GET" action="controleurFrontal.php">
    <input type="hidden" name="controleur" value="administrateur">
    <input type="hidden" name="action" value="creerSeuil">

    <h2>Gestion des seuils</h2>

    <label for="poursuiteEtude">Poursuite d'étude :</label>
    <select name="nom_poursuite" id="poursuiteEtude" required>
        <option value="" disabled selected>-- Sélectionnez --</option>
        <?php foreach ($poursuitesEtudes as $poursuite): ?>
            <option value="<?= htmlspecialchars($poursuite) ?>"><?= htmlspecialchars($poursuite) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="agregation">Agrégation :</label>
    <select name="nom_agregation" id="agregation" required>
        <option value="" disabled selected>-- Sélectionnez --</option>
        <?php foreach ($agregations as $agregation): ?>
            <option value="<?= htmlspecialchars($agregation) ?>"><?= htmlspecialchars($agregation) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="valeurSeuil">Valeur de seuil :</label>
    <input type="number" step="0.01" name="valeur_seuil" id="valeurSeuil" required>

    <button type="submit">Mettre à jour</button>
</form>
