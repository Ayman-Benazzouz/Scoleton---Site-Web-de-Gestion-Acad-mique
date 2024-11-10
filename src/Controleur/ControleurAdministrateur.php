<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Administrateur;
use App\Scoleton\Modele\Repository\CompetenceRepository;
use App\Scoleton\Modele\Repository\EtudiantRepository;
use App\Scoleton\Modele\Repository\RessourceRepository;
use App\Scoleton\Modele\Repository\SeuilAvisPDFRepository;

class ControleurAdministrateur extends ControleurUtilisateur
{
    public static function afficherConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'administrateur/connexion.php'
        ]);
    }

    public static function afficherProfilsEtudiants($idsetudiants = []) {
        $etudiants = [];
        $allNotesCompetences = [];
        $allNotesRessources = [];
        $allCoeffsRessources = [];
        $etudiantRepository = new EtudiantRepository();

        if (empty($idsetudiants)) {
            MessageFlash::ajouter('warning', "Veuillez choisir au moins un étudiant.");
            self::afficherRecherche();
            return;
        }

        foreach ($idsetudiants as $idetudiant) {
            $etudiant = $etudiantRepository->recupererParClePrimaire($idetudiant);
            $etudiants[] = $etudiant;

            $allNotesCompetences[$idetudiant] = [];
            for ($semestre = 1; $semestre <= 5; $semestre++) {
                $notesCompetences = $etudiantRepository->recupererNotesCompetencesParEtudiantParSemestre($idetudiant, $semestre);
                $allNotesCompetences[$idetudiant][$semestre] = $notesCompetences;
            }

            $notesRessources = $etudiantRepository->recupererNotesRessourcesParEtudiant($idetudiant);
            $allNotesRessources[$idetudiant] = $notesRessources;

            $coeffsRessources = $etudiantRepository->recupererCoeffsRessourcesParEtudiant($idetudiant);
            $allCoeffsRessources[$idetudiant] = $coeffsRessources;
        }

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profils',
            'cheminCorpsVue' => 'etudiant/profils.php',
            'notesCompetences' => $allNotesCompetences,
            'notesRessources' => $allNotesRessources,
            'coeffsRessources' => $allCoeffsRessources,
            'etudiants' => $etudiants
        ]);
    }

    public static function afficherCoefficientRessources() {
        $semestre = $_GET['semestre'] ?? 1;
        $ressources = (new RessourceRepository())->getRessourcesParSemestre($semestre);
        $competences = (new CompetenceRepository())->recuperer();

        self::afficherVue('vueGenerale.php', [
            'ressources' => $ressources,
            'semestre' => $semestre,
            'competences' => $competences,
            'cheminCorpsVue' => 'administrateur/coefficientRessources.php'
        ]);
    }

    public static function afficherFormulaireSeuils() {
        $seuilRepo = new SeuilAvisPDFRepository();
        $competenceRepo = new CompetenceRepository();

        $poursuitesEtudes = $seuilRepo->getPoursuiteEtudes();
        $competences = $competenceRepo->recuperer();

        self::afficherVue('vueGenerale.php', [
            'poursuitesEtudes' => $poursuitesEtudes,
            'competences' => $competences,
            'cheminCorpsVue' => 'administrateur/formulaireMiseAJourSeuil.php'
        ]);
    }

    public static function afficherCourbeProgression() {
        $etudiantRepository = new EtudiantRepository();

        $idetudiant = $_GET['idetudiant'];


        $etudiant = $etudiantRepository->recupererParClePrimaire($idetudiant);
        $notesCompetences = [];

        for ($semestre = 1; $semestre <= 4; $semestre++) {
            $notesCompetences[$semestre] = $etudiantRepository->recupererNotesCompetencesParEtudiantParSemestre($idetudiant, $semestre);
        }

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Courbe de Progression',
            'cheminCorpsVue' => 'administrateur/courbeProgression.php',
            'notesCompetences' => $notesCompetences,
            'etudiant' => $etudiant
        ]);
    }



    public static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Administrateur {
        $mdpUser = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $id_administrateur = 1000;
        return new Administrateur($id_administrateur , $tableauDonneesFormulaire['nom'], $mdpUser);
    }

    public static function afficherFormulaireCreation() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Creation Administrateur',
            'cheminCorpsVue' => 'administrateur/formulaireCreation.php'
        ]);
    }

    public static function reinitialiserCoefficients(): void {
        $ressourceRepo = new RessourceRepository();
        $ressourceRepo->reinitialiserCoefficients();
        self::afficherCoefficientRessources();
    }
}