<main>
    <h1>Ressources pour la matière : <?= htmlspecialchars($nomMatiere) ?></h1>

    <!-- Filtrer par semestre -->
    <form action="controleurFrontal.php" method="get">
        <input type="hidden" name="controleur" value="administrateur">
        <input type="hidden" name="action" value="afficherRessourcesMatiere">
        <input type="hidden" name="nomMatiere" value="<?= htmlspecialchars($nomMatiere) ?>">

        <label for="semestre">Filtrer par semestre :</label>
        <select id="semestre" name="semestre">
            <option value="" <?= $semestre === '' ? 'selected' : '' ?>>Tous les semestres</option>
            <option value="1" <?= $semestre === '1' ? 'selected' : '' ?>>Semestre 1</option>
            <option value="2" <?= $semestre === '2' ? 'selected' : '' ?>>Semestre 2</option>
            <option value="3" <?= $semestre === '3' ? 'selected' : '' ?>>Semestre 3</option>
            <option value="4" <?= $semestre === '4' ? 'selected' : '' ?>>Semestre 4</option>
            <option value="5" <?= $semestre === '5' ? 'selected' : '' ?>>Semestre 5</option>
        </select>

        <button type="submit">Filtrer</button>
    </form>

    <!-- Liste des ressources -->
    <form action="controleurFrontal.php" method="get">
        <input type="hidden" name="controleur" value="administrateur">
        <input type="hidden" name="action" value="mettreAJourRessourcesMatiere">
        <input type="hidden" name="nomMatiere" value="<?= htmlspecialchars($nomMatiere) ?>">
        <input type="hidden" name="semestre" value="<?= htmlspecialchars($semestre) ?>">

        <table>
            <thead>
            <tr>
                <th>Ressource</th>
                <th>Nom de la ressource</th>
                <th>Semestre</th>
                <th>Coefficient</th>
                <th>Associer</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($ressources as $ressource): ?>
                <tr>
                  <td><?= htmlspecialchars($ressource['id_module']) ?></td>
                    <td><?= htmlspecialchars($ressource['nom']) ?></td>
                     <td> <?= htmlspecialchars($ressource['semestre']) ?></td>
                    <td>
                        <input type="number" name="coef[<?= $ressource['id_module'] ?>]"
                               value="<?= htmlspecialchars($ressource['coef'] ?? 1) ?>"
                               step="1" min="0">
                    </td>
                    <td>
                        <input type="checkbox" name="associer[]"
                               value="<?= htmlspecialchars($ressource['id_module']) ?>"
                        <?= !empty($ressource['associee']) && $ressource['associee'] == 1 ? 'checked' : '' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit">Mettre à jour</button>
    </form>
</main>
