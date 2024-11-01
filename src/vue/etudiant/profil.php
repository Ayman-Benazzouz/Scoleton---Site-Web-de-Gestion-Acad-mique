<?php
use App\Scoleton\Modele\DataObject\Etudiant;

/**
 * @var String[] $notes
 * @var Etudiant $etudiant
 */

$idetudiantURL = urldecode($etudiant->getIdEtudiant());
$utilisateurRole = $utilisateurRole ?? "etudiant";
?>
<div class="scrollable">
    <h1>Détail de l'Étudiant</h1>
    <table>
        <thead>
        <tr>
            <th>Étudiant</th>
            <th>Code NIP</th>
            <th>Rang</th>
            <th>Civilité</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Groupes de TD</th>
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
            <?php if ($utilisateurRole !== 'ecole'): ?>
            <th>Code</th>
            <?php endif; ?>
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
                <td><?= htmlspecialchars($note['groupes de TD'] ?? 'Inconnu') ?></td>
                <td><?= htmlspecialchars($note['Abs'] ?? 'Inconnu') ?></td>
                <td><?= htmlspecialchars($note['Just.'] ?? 'Inconnu') ?></td>
                <td><?= htmlspecialchars(round($note['Moy'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['UE 1.1'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['UE 1.2'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['UE 1.3'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['UE 1.4'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['UE 1.5'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['UE 1.6'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.01'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.02'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.03'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.04'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.05'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.06'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.07'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.08'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.09'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.10'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.11'], 2)) ?></td>
                <td><?= htmlspecialchars(round($note['R1.12'], 2)) ?></td>
                <?php if ($utilisateurRole !== 'ecole'): ?>
                <td>
                    <!-- Bouton pour générer un code d'accès -->
                    <form action="controleurFrontal.php" method="get">
                        <input type="hidden" name="controleur" value="etudiant">
                        <input type="hidden" name="action" value="genererCode">
                        <input type="hidden" name="idetudiant" value="<?= htmlspecialchars($note['etudid']) ?>">
                        <button type="submit">Générer Code Accès</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <div class="buttons-container">
        <a href="http://localhost/SAE3A/web/controleurFrontal.php?controleur=etudiant&action=creerAvisPDF&idetudiant=<?= $idetudiantURL ?>" class="btn-primary">Générer PDF Avis Poursuite D'Etude</a>
    </div>
</div>