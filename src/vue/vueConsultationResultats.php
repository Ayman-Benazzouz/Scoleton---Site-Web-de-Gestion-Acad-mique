<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation des Résultats</title>
    <link rel="stylesheet" href="../ressources/css/styleC.R.css">
</head>
<body>
<div class="container">

    <h1>Résultats de l'Étudiant</h1>

    <?php if (isset($notes) && !empty($notes)): ?>
        <div class="scrollable">
            <table>
                <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Code NIP</th>
                    <th>Rang</th>
                    <th>Civilité</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Absence</th>
                    <th>Justification</th>
                    <th>Moyenne</th>
                    <th>UE 1.1</th>
                    <th>UE 1.2</th>
                    <th>UE 1.3</th>
                    <th>UE 1.4</th>
                    <th>UE 1.5</th>
                    <th>UE 1.6</th>
                    <th>R1.01</th>
                    <th>R1.02</th>
                    <th>R1.03</th>
                    <th>R1.04</th>
                    <th>R1.05</th>
                    <th>R1.06</th>
                    <th>R1.07</th>
                    <th>R1.08</th>
                    <th>R1.09</th>
                    <th>R1.10</th>
                    <th>R1.11</th>
                    <th>R1.12</th>
                    <th>Groupes de TD</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($notes as $note): ?>
                    <tr>
                        <td><?= htmlspecialchars($note['etudid'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['code_nip'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['Rg'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['Civ.'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['Nom'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['Prénom'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['Abs'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['Just.'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['Moy'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['UE 1.1'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['UE 1.2'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['UE 1.3'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['UE 1.4'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['UE 1.5'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['UE 1.6'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.01'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.02'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.03'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.04'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.05'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.06'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.07'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.08'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.09'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.10'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.11'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['R1.12'] ?? 'Inconnu') ?></td>
                        <td><?= htmlspecialchars($note['groupes de TD'] ?? 'Inconnu') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="no-results"><?= htmlspecialchars($message ?? 'Aucune note à afficher.') ?></p>
    <?php endif; ?>

    <a href="index.php" class="button">Retour à l'accueil</a>
</div>
</body>
</html>