<?php
use App\Scoleton\Modele\DataObject\Ressource;

/** @var Ressource[] $ressources */
$idCompetence = $_GET['idCompetence'];

echo '<h2>Détails des Ressources :</h2>';
echo '<table style="border-collapse: collapse; width: 100%;">';
echo '<thead>';
echo '<tr>';
echo '<th style="border: 1px solid #ddd; padding: 8px;">ID Ressource</th>';
echo '<th style="border: 1px solid #ddd; padding: 8px;">Nom</th>';
echo '<th style="border: 1px solid #ddd; padding: 8px;">Semestre</th>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';

foreach ($ressources as $ressource) {
    echo '<tr>';
    echo '<td style="border: 1px solid #ddd; padding: 8px;">';
    echo '<a href="controleurFrontal.php?controleur=admin&action=afficherFormulaireMiseAJourCoeff&idRessource='
        . $ressource->getIdRessource()
        . '&idCompetence='
        . $idCompetence . '">';
    echo $ressource->getIdRessource();
    echo '</a></td>';
    echo '<td style="border: 1px solid #ddd; padding: 8px;">' . $ressource->getNom() . '</td>';
    echo '<td style="border: 1px solid #ddd; padding: 8px;">' . $ressource->getSemestre() . '</td>';
    echo '</tr>';
}

echo '</tbody>';
echo '</table>';
