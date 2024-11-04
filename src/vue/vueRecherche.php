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
            <option value="<?= htmlspecialchars($etudiant['id_etudiant']) ?>">
                <?= htmlspecialchars($etudiant['id_etudiant'] .':'. ' ' . $etudiant['nom'] . ' ' . $etudiant['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Rechercher</button>
</form>

