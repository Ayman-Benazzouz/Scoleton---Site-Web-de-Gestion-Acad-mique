<?php
/** @var Ressource[] $ressources */
/** @var int $semestre */
/** @var Competence[] $competences */

use App\Scoleton\Modele\DataObject\Competence;
use App\Scoleton\Modele\DataObject\Ressource;
use App\Scoleton\Modele\Repository\RessourceRepository;

$semestres = [1, 2, 3, 4];
echo '<div style="display: flex; justify-content: center; align-items: center; flex-direction: column;">';
echo '<form method="GET" action="controleurFrontal.php">';
echo '<input type="hidden" name="controleur" value="administrateur">';
echo '<input type="hidden" name="action" value="afficherCoefficientRessources">';

echo '<label for="semestre">Choisir Semestre:</label>';
echo '<select name="semestre" id="semestre" onchange="this.form.submit()">';
foreach ($semestres as $semestreOption) {
    $selected = ($semestreOption == $semestre) ? 'selected' : '';
    echo '<option value="' . $semestreOption . '" ' . $selected . '>' . $semestreOption . '</option>';
}
echo '</select>';
echo '</form>';

echo '<form method="POST" action="controleurFrontal.php">';
echo '<input type="hidden" name="controleur" value="administrateur">';
echo '<input type="hidden" name="action" value="mettreAJourCoeff">';
echo '<input type="hidden" name="semestre" value="' . htmlspecialchars($semestre) . '">';


echo '<table style="border-collapse: collapse; width: 100%;">';
echo '<thead>';
echo '<tr>';
echo '<th style="border: 1px solid #ddd; padding: 8px;">Id Ressource</th>';
echo '<th style="border: 1px solid #ddd; padding: 8px;">Nom Ressource</th>';

foreach ($competences as $competence) {
    echo '<th style="border: 1px solid #ddd; padding: 8px;">' . htmlspecialchars($competence->getIdCompetence()) . '</th>';
}

echo '</tr>';
echo '</thead>';
echo '<tbody>';

foreach ($ressources as $ressource) {
    echo '<tr>';
    echo '<td style="border: 1px solid #ddd; padding: 8px;">' . htmlspecialchars($ressource->getIdRessource()) . '</td>';
    echo '<td style="border: 1px solid #ddd; padding: 8px;">' . htmlspecialchars($ressource->getNom()) . '</td>';

    foreach ($competences as $competence) {
        $coefficient = (new RessourceRepository())->getCoefficientRessource($ressource->getIdRessource(), $competence->getIdCompetence());

        echo '<td style="border: 1px solid #ddd; padding: 8px; text-align: center;">';
        echo '<input type="hidden" name="idRessources[]" value="' . htmlspecialchars($ressource->getIdRessource()) . '">';
        echo '<input type="hidden" name="idCompetences[]" value="' . htmlspecialchars($competence->getIdCompetence()) . '">';
        echo '<input type="number" name="coefficients[]" value="' . htmlspecialchars($coefficient) . '" required style="width: 60px; text-align: center;">';
        echo '</td>';
    }

    echo '</tr>';
}

echo '</tbody>';
echo '</table>';
echo '<input type="submit" value="Mettre à Jour" style="padding: 5px 10px;">';
echo '</form>';
echo '</div>';
?>
