<?php
use App\Scoleton\Modele\DataObject\Etudiant;

/**
 * @var Etudiant[] $etudiants
 */
?>
<form action="controleurFrontal.php" method="get">
    <input type="hidden" name="controleur" value="admin">
    <input type="hidden" name="action" value="afficherProfilEtudiant">

    <label for="etudiant-select">Choisissez un étudiant:</label>
    <select name="idetudiant" id="etudiant-select" required>
        <option value="">--Choisissez une option--</option>
        <?php foreach ($etudiants as $etudiant): ?>
            <option value="<?= $etudiant['etudid'] ?>">
                <?= $etudiant['etudid']?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Rechercher</button>
</form>
