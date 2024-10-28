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

    public static function afficherListeCompetences() {
        $competences = (new CompetenceRepository())->recuperer();
        self::afficherVue('vueGenerale.php', [
            'competences' => $competences,
            'cheminCorpsVue' => 'competence/afficherListeCompetences.php'
        ]);
    }

    public static function afficherListeRessourcesParCompetences() {
        $idCompetence = $_GET['idCompetence'];
        $ressources = (new CompetenceRepository())->getRessourcesParCompetence($idCompetence);
        self::afficherVue('vueGenerale.php', [
            'ressources' => $ressources,
            'cheminCorpsVue' => 'competence/afficherDetailCompetence.php'
        ]);
    }

    public static function afficherFormulaireMiseAJourCoeff() {
        $idRessource = $_GET['idRessource'];
        $coeff = (new RessourceRepository())->getCoefficientRessource($idRessource);
        self::afficherVue('vueGenerale.php', [
            'coeff' => $coeff,
            'cheminCorpsVue' => 'ressource/formulaireMiseAJourCoeff.php'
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

}