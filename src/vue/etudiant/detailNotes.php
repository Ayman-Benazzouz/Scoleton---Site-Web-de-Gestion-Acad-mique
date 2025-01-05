<?php

use App\Scoleton\Lib\ConnexionUtilisateur;
use App\Scoleton\Modele\DataObject\Etudiant;

/**
 * @var array $notesCompetences
 * @var array $notesModules
 * @var array $coeffsModules
 * @var Etudiant[] $etudiants
 */
?>
<div class="scrollable">
    <h1>Détails des Étudiants</h1>
    <?php foreach ($etudiants as $etudiant):
        $idetudiantURL = urlencode($etudiant->getIdEtudiant());
        $etudiantNotesCompetences = $notesCompetences[$etudiant->getIdEtudiant()];
        $etudiantNotesModules = $notesModules[$etudiant->getIdEtudiant()];
        $etudiantCoeffsModules = $coeffsModules[$etudiant->getIdEtudiant()];
        ?>
        <h2>Informations de l'Étudiant</h2>
        <table>
            <tr>
                <th>ID Étudiant</th>
                <th>Code NIP</th>
                <th>Civilité</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Parcours</th>
                <th>Cursus</th>
                <th>Bac</th>
            </tr>
            <tr>
                <td><?= htmlspecialchars($etudiant->getIdEtudiant()) ?></td>
                <td><?= htmlspecialchars($etudiant->getCodeNip()) ?></td>
                <td><?= htmlspecialchars($etudiant->getCivilite()) ?></td>
                <td><?= htmlspecialchars($etudiant->getNom()) ?></td>
                <td><?= htmlspecialchars($etudiant->getPrenom()) ?></td>
                <td><?= htmlspecialchars($etudiant->getParcours()) ?></td>
                <td><?= htmlspecialchars($etudiant->getCursus()) ?></td>
                <td><?= htmlspecialchars($etudiant->getBac()) ?></td>
            </tr>
        </table>
        <?php for ($semestre = 1; $semestre <= 5; $semestre++): ?>
        <?php
        $competences = array_unique(array_column($etudiantCoeffsModules, 'nom_competence'));
        $modules = array_filter($etudiantNotesModules, function($m) use ($semestre) { return $m['semestre'] == $semestre; });
        if (!empty($modules)):
            ?>
            <h3>Semestre <?= $semestre ?></h3>
            <table>
                <thead>
                <tr>
                    <th>Compétences</th>
                    <?php foreach ($competences as $competence): ?>
                        <th><?= htmlspecialchars($competence) ?></th>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th>Moyennes</th>
                    <?php foreach ($competences as $competence): ?>
                        <td>
                            <?php
                            $competenceNote = array_filter($etudiantNotesCompetences[$semestre], function($nc) use ($competence) {
                                return $nc['nom'] == $competence;
                            });
                            if (!empty($competenceNote)) {
                                echo htmlspecialchars(round(current($competenceNote)['note'], 2));
                            }
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th>Ressources</th>
                    <?php foreach ($competences as $competence): ?>
                        <th></th>
                    <?php endforeach; ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($modules as $module): ?>
                    <tr>
                        <td><?= htmlspecialchars($module['id_module'] . ' - ' . $module['nom']) ?></td>
                        <?php foreach ($competences as $competence): ?>
                            <td>
                                <?php
                                $coeff = array_filter($etudiantCoeffsModules, function($cm) use ($module, $competence) {
                                    return $cm['id_module'] == $module['id_module'] && $cm['nom_competence'] == $competence;
                                });
                                if (!empty($coeff)) {
                                    $coeffValue = current($coeff)['coefficient'];
                                    echo htmlspecialchars(round($module['note'], 2));
                                    echo ' <span style="color: gray; font-size: 0.8em;">(' . htmlspecialchars($coeffValue) . ')</span>';
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endfor; ?>
        <div class="buttons-container" >
            <?php if (ConnexionUtilisateur::estUtilisateur($etudiant->getIdEtudiant()) || ConnexionUtilisateur::verificationUtilisateur("administrateur")): ?>
                <a href="controleurFrontal.php?controleur=etudiant&action=genererCode&id=<?= $idetudiantURL ?>" class="btn-primary">
                    Générer Code d'Accès
                </a>
            <?php endif; ?>
            <a href="../web/controleurFrontal.php?controleur=etudiant&action=creerAvisPDF&id=<?= $idetudiantURL ?>" class="btn-primary">
                Générer PDF Avis Poursuite D'Etudes
            </a>
            <a href="../web/controleurFrontal.php?controleur=administrateur&action=afficherCourbeProgression&id=<?= $idetudiantURL ?>" class="btn-primary" style="margin-bottom: 75px;">
                Voir Courbe de Progression
            </a>
        </div>
    <?php endforeach; ?>
</div>