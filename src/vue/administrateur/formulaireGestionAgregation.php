<main class="elementajouter">
    <h1>Gestion des Matières</h1>

    <!-- Liste des matières -->
    <section style="margin-right: 500px">
        <h2>Liste des matières</h2>
        <ul>
            <?php /** @var Array $matieres */ foreach ($matieres as $matiere): ?>
                <li>
                    <a href="/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=afficherRessourcesMatiere&nomMatiere=<?= urlencode($matiere['nom_agregation']) ?>"
                       class="matiere-link">
                        <span class="matiere-nom"><?= htmlspecialchars($matiere['nom_agregation']) ?></span>
                        <span class="matiere-parcours"><?= htmlspecialchars($matiere['parcours']) ?></span>
                    </a>
                    <a href="controleurFrontal.php?action=supprimerMatiere&controleur=administrateur&nomMatiere=<?= urlencode($matiere['nom_agregation']) ?>" style="color: #eaaa0b;">Supprimer</a><br>

                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Ajouter une nouvelle matière -->
    <section>
        <h2>Ajouter une matière</h2>
        <form action="controleurFrontal.php" method="get">
            <input type="hidden" name="controleur" value="administrateur">
            <input type="hidden" name="action" value="ajouterMatiere">

            <label for="nomMatiere">Nom de la matière :</label>
            <input type="text" id="nomMatiere" name="nomMatiere" required>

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
