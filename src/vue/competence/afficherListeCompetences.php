<?php
use App\Scoleton\Modele\DataObject\Competence;

/** @var Competence[] $competences */
echo '<h2>Liste des Compétences :</h2>';

// Start of the table
echo '<table style="border-collapse: collapse; width: 100%;">';
    echo '<thead>';
    echo '<tr>';
        echo '<th style="border: 1px solid #ddd; padding: 8px;">ID Compétence</th>';
        echo '<th style="border: 1px solid #ddd; padding: 8px;">Nom</th>';
        echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($competences as $competence) {
    echo '<tr>';
        echo '<td style="border: 1px solid #ddd; padding: 8px;">' . $competence->getIdCompetence() . '</td>';


        echo '<td style="border: 1px solid #ddd; padding: 8px;">';
            echo '<a href="http://localhost/sae3a/web/controleurFrontal.php?controleur=admin&action=afficherListeRessourcesParCompetences&idCompetence=' . $competence->getIdCompetence() . '" style="text-decoration: none; color: blue;">' . $competence->getNom() . '</a>';
            echo '</td>';

        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
