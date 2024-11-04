<?php
/** @var Competence[] $competences */
/** @var array $poursuitesEtudes */

use App\Scoleton\Modele\DataObject\Competence;
use App\Scoleton\Modele\Repository\SeuilAvisPDFRepository;

$thresholdsByPoursuite = [];

// Récupérer les seuils pour chaque poursuite et compétence
foreach ($poursuitesEtudes as $poursuite) {
    foreach ($competences as $competence) {
        $valeurSeuil = (new SeuilAvisPDFRepository())->getSeuilParPoursuiteEtude($poursuite, $competence->getIdCompetence());
        $thresholdsByPoursuite[$poursuite][$competence->getIdCompetence()] = $valeurSeuil;
    }
}

echo '<div style="display: flex; justify-content: center; align-items: center; flex-direction: column;">';
echo '<form method="POST" action="controleurFrontal.php">';
echo '<input type="hidden" name="controleur" value="admin">';
echo '<input type="hidden" name="action" value="mettreAJourSeuil">';

echo '<table style="border-collapse: collapse; width: 100%;">';
echo '<thead>';
echo '<tr>';
echo '<th style="border: 1px solid #ddd; padding: 8px;">Poursuite d\'étude</th>';

foreach ($competences as $competence) {
    echo '<th style="border: 1px solid #ddd; padding: 8px;">Compétence ' . htmlspecialchars($competence->getIdCompetence()) . '</th>';
}

echo '</tr>';
echo '</thead>';
echo '<tbody>';

foreach ($poursuitesEtudes as $poursuite) {
    echo '<tr>';
    echo '<td style="border: 1px solid #ddd; padding: 8px;">' . htmlspecialchars($poursuite) . '</td>';

    foreach ($competences as $competence) {
        $competenceId = $competence->getIdCompetence();
        $valeurSeuil = $thresholdsByPoursuite[$poursuite][$competenceId] ?? 0;

        echo '<td style="border: 1px solid #ddd; padding: 8px; text-align: center;">';
        echo '<input type="number" name="valeurSeuil[' . htmlspecialchars($poursuite) . '][' . htmlspecialchars($competenceId) . ']" value="' . htmlspecialchars($valeurSeuil) . '" required style="width: 60px; text-align: center;">';
        echo '<input type="hidden" name="idCompetence[' . htmlspecialchars($poursuite) . '][]" value="' . htmlspecialchars($competenceId) . '">';
        echo '</td>';
    }

    echo '</tr>';
}

echo '</tbody>';
echo '</table>';
echo '<input type="submit" value="Mettre à jour les seuils" style="margin-top: 20px; padding: 5px 10px;">';
echo '</form>';
echo '</div>';
?>
