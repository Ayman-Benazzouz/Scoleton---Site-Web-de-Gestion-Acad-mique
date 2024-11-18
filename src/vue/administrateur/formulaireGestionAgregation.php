<main class="elementajouter">
    <h1>Gestion des Matières</h1>

    <!-- Liste des matières -->
    <section style="margin-right: 500px">
        <h2>Liste des matières</h2>
        <ul>
            <?php /** @var Array $matieres */ foreach ($matieres as $matiere): ?>
                <li>
                    <a href="/sae3a-base/web/controleurFrontal.php?controleur=administrateur&action=afficherRessourcesMatiere&nomMatiere=<?= urlencode($matiere['nom_agregation']) ?>" style="color: #c42a3f">
                        <?= htmlspecialchars($matiere['nom_agregation']) ?>
                    </a>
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

            <button type="submit">Ajouter</button>
        </form>
    </section>
</main>
