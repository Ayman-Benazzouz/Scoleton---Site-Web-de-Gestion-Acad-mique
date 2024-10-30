<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Modele\Repository\CompetenceRepository;
use App\Scoleton\Modele\Repository\EtudiantRepository;
use App\Scoleton\Modele\Repository\RessourceRepository;

class ControleurAdmin extends ControleurUtilisateur
{
    public static function consulterNotes($idEtudiant) {
        $notes = (new EtudiantRepository())->recupererNotesParEtudiant($idEtudiant);

        $message = "Aucune note trouvée.";
        if (empty($notes)) {
            $notes = [];
        }

        self::afficherVue('vueGenerale.php', [
            'notes' => $notes,
            'cheminCorpsVue' => 'etudiant/detail.php'
        ]);
    }

    public static function mettreAJourCoeff(){
        $idRessource = $_GET['idRessource'];
        $nouveauCoeff = $_GET['coeff'];
        $competence = $_GET['idCompetence'];
        (new RessourceRepository())->mettreAJourCoeff($idRessource, $nouveauCoeff, $competence);
        self::afficherVue('vueGenerale.php', [
            'coeff' => $nouveauCoeff,
            'cheminCorpsVue' => 'ressource/formulaireMiseAJourCoeff.php'
        ]);
    }

    public static function afficherCoefficientRessources() {
        $semestre = $_GET['semestre'];
        $ressources = (new RessourceRepository())->getRessourcesParSemestre($semestre);
        $competences = (new CompetenceRepository())->recuperer();

        self::afficherVue('vueGenerale.php', [
            'ressources' => $ressources,
            'semestre' => $semestre,
            'competences' => $competences,
            'cheminCorpsVue' => 'competence/coefficientRessources.php'
        ]);
    }


}