<?php

use App\Scoleton\Lib\ConnexionUtilisateur;
use App\Scoleton\Modele\DataObject\Etudiant;

/**
 * @var array $notesCompetences
 * @var array $notesRessources
 * @var array $coeffsRessources
 * @var Etudiant[] $etudiants
 */
?>
<div class="scrollable">
    <h1>Détails des Étudiants</h1>
    <?php foreach ($etudiants as $etudiant):
        $idetudiantURL = urlencode($etudiant->getIdEtudiant());
        $etudiantNotesCompetences = $notesCompetences[$etudiant->getIdEtudiant()];
        $etudiantNotesRessources = $notesRessources[$etudiant->getIdEtudiant()];
        $etudiantCoeffsRessources = $coeffsRessources[$etudiant->getIdEtudiant()];
        ?>
        <h2>Étudiant: <?= htmlspecialchars($etudiant->getNom() . ' ' . $etudiant->getPrenom()) ?></h2>

        <?php for ($semestre = 1; $semestre <= 4; $semestre++): ?>
            <h3>Semestre <?= $semestre ?></h3>
            <?php
            $competences = array_unique(array_column($etudiantCoeffsRessources, 'nom_competence'));
            $ressources = array_filter($etudiantNotesRessources, function($r) use ($semestre) { return $r['semestre'] == $semestre; });
            ?>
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
                <?php foreach ($ressources as $ressource): ?>
                    <tr>
                        <td><?= htmlspecialchars($ressource['id_ressource'] . ' - ' . $ressource['nom']) ?></td>
                        <?php foreach ($competences as $competence): ?>
                            <td>
                                <?php
                                $coeff = array_filter($etudiantCoeffsRessources, function($cr) use ($ressource, $competence) {
                                    return $cr['id_ressource'] == $ressource['id_ressource'] && $cr['nom_competence'] == $competence;
                                });
                                if (!empty($coeff)) {
                                    $coeffValue = current($coeff)['coefficient'];
                                    echo htmlspecialchars(round($ressource['note'], 2));
                                    echo ' <span style="color: gray; font-size: 0.8em;">(' . htmlspecialchars($coeffValue) . ')</span>';
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endfor; ?>
        <?php if (ConnexionUtilisateur::getLoginUtilisateurConnecte() === $etudiant->getIdEtudiant() || ConnexionUtilisateur::estAdministrateur()): ?>
            <div class="buttons-container" >
                <a href="controleurFrontal.php?controleur=etudiant&action=genererCode&idetudiant=<?= $idetudiantURL ?>" class="btn-primary"> Générer code </a>
            </div>
        <?php endif; ?>
            <div class="buttons-container" >
                <a href="controleurFrontal.php?controleur=etudiant&action=creerAvisPDF&idetudiant=<?= $idetudiantURL ?>" class="btn-primary"> Générer PDF Avis Poursuite D'Etude pour <?= htmlspecialchars($etudiant->getPrenom() . ' ' . $etudiant->getNom())?></a>
            </div>
    <?php endforeach; ?>
</div>
