<body>
<h1>Résultats de l'Étudiant</h1>

<?php if (isset($notes) && !empty($notes)): ?>
    <table>
        <thead>
        <tr>
            <th>Étudiant</th>
            <th>Matière</th>
            <th>Note</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($notes as $note): ?>
            <tr>
                <td><?= htmlspecialchars($note['Moy'] ?? 'Inconnu') ?></td>
                <td><?= htmlspecialchars($note['Just.'] ?? 'Inconnu') ?></td>
                <td><?= htmlspecialchars($note['Rg'] ?? 'Inconnu') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p><?= htmlspecialchars($message ?? 'Aucune note à afficher.') ?></p>
<?php endif; ?>

<a href="index.php">Retour à l'accueil</a>
</body>
</html>