<?php
use App\Scoleton\Modele\DataObject\Etudiant;

/**
 * @var Etudiant[] $etudiants
 */
?>
<form action="controleurFrontal.php" method="get">
    <input type="hidden" name="controleur" value="administrateur">
    <input type="hidden" name="action" value="afficherProfilEtudiant">

    <label for="etudiant-select">Choisissez un étudiant:</label>
    <select name="idetudiant" id="etudiant-select" required>
        <option value="">--Choisissez une option--</option>
        <?php foreach ($etudiants as $etudiant): ?>
            <option value="<?= $etudiant['id_etudiant'] ?>">
                <?= $etudiant['id_etudiant']?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Rechercher</button>
</form>
