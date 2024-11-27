<?php

use App\Scoleton\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
?>
<div>
    <h2>Liste des étudiants</h2>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Groupe</th>
                <th>Avis</th>
                <th>Note</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($etudiants as $etudiant): ?>
            <tr>
                <td><?= htmlspecialchars($etudiant->getNom()) ?></td>
                <td><?= htmlspecialchars($etudiant->getPrenom()) ?></td>
                <td><?= htmlspecialchars($etudiant->getParcours()) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
