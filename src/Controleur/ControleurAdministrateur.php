<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Administrateur;
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\PoursuiteEtude;
use App\Scoleton\Modele\DataObject\SeuilAvisPDF;
use App\Scoleton\Modele\Repository\AgregationRepository;
use App\Scoleton\Modele\Repository\CompetenceRepository;
use App\Scoleton\Modele\Repository\EtudiantRepository;
use App\Scoleton\Modele\Repository\ModuleRepository;
use App\Scoleton\Modele\Repository\PoursuiteEtudeRepository;
use App\Scoleton\Modele\Repository\SeuilAvisPDFRepository;

class ControleurAdministrateur extends ControleurUtilisateur
{
    public static function afficherConnexion()
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'administrateur/connexion.php'
        ]);
    }

    public static function afficherProfilsEtudiants($idsetudiants = [])
    {
        $etudiants = [];
        $allNotesCompetences = [];
        $allNotesModules = [];
        $allCoeffsModules = [];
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

            $notesRessources = $etudiantRepository->recupererNotesModulesParEtudiant($idetudiant);
            $allNotesModules[$idetudiant] = $notesRessources;

            $coeffsRessources = $etudiantRepository->recupererCoeffsRessourcesParEtudiant($idetudiant);
            $allCoeffsModules[$idetudiant] = $coeffsRessources;
        }

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profils',
            'cheminCorpsVue' => 'etudiant/detailNotes.php',
            'notesCompetences' => $allNotesCompetences,
            'notesModules' => $allNotesModules,
            'coeffsModules' => $allCoeffsModules,
            'etudiants' => $etudiants
        ]);
    }

    public static function afficherCoefficientRessources()
    {
        $semestre = $_GET['semestre'] ?? 1;
        $ressources = (new ModuleRepository())->getModuleParSemestre($semestre);
        $competences = (new CompetenceRepository())->recuperer();

        self::afficherVue('vueGenerale.php', [
            'ressources' => $ressources,
            'semestre' => $semestre,
            'competences' => $competences,
            'cheminCorpsVue' => 'administrateur/coefficientRessources.php'
        ]);
    }

    public static function afficherFormulaireSeuils()
    {
        $poursuites_etudes = (new PoursuiteEtudeRepository())->recuperer();
        $agregations = (new AgregationRepository())->recuperer();

        self::afficherVue('vueGenerale.php', [
            'poursuites_etudes' => $poursuites_etudes,
            'agregations' => $agregations,
            'cheminCorpsVue' => 'administrateur/formulaireMiseAJourSeuil.php'
        ]);
    }

    public static function afficherCourbeProgression()
    {
        $etudiantRepository = new EtudiantRepository();
        $seuilsRepo = new SeuilAvisPDFRepository();

        $idetudiant = $_GET['id'];

        $etudiant = $etudiantRepository->recupererParClePrimaire($idetudiant);

        $agregations = (new AgregationRepository())->recuperer();

        $noteAgregations = $seuilsRepo->getNotesAgregationParEtudiant($idetudiant);


        self::afficherVue('vueGenerale.php', [
            'titre' => 'Courbe de Progression',
            'cheminCorpsVue' => 'administrateur/courbeProgression.php',
            'etudiant' => $etudiant,
            'agregations' => $agregations,
            'notesAgregations' => $noteAgregations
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
        $ressourceRepo = new ModuleRepository();
        $ressourceRepo->reinitialiserCoefficients();
        self::afficherCoefficientRessources();
    }


    // GESTION DES AGREGATIONS

    static function afficherAgregations(): void
    {
        $agregations = (new AgregationRepository())->recuperer();

        self::afficherVue('vueGenerale.php', [
            'agregations' => $agregations,
            'cheminCorpsVue' => 'administrateur/formulaireGestionAgregation.php'
        ]);
    }

    static public function ajouterAgregation(): void
    {
        $nom_agregation = $_GET['nom_agregation'];
        $parcours = $_GET['parcours'];

        $agregation = new Agregation($nom_agregation, $parcours);
        (new AgregationRepository())->ajouter($agregation);

        self::afficherAgregations();
    }

    static public function supprimerAgregation(): void
    {
        $nom_agregation = $_GET['nom_agregation'];

        (new AgregationRepository())->supprimer($nom_agregation);

        self::afficherAgregations();
    }

  static public function afficherRessourcesMatiere(): void {
        $nomMatiere = $_GET['nomMatiere'] ?? null;
        $semestre = $_GET['semestre'] ?? null;

        if (!$nomMatiere) {
            die("Le nom de la matière est requis !");
        }

        $modules = (new ModuleRepository())->recupererToutesLesRessources($nomMatiere, $semestre);

      self::afficherVue('vueGenerale.php', [
          'nomMatiere' => $nomMatiere,
          'ressources' => $modules,
          'semestre' => $semestre,
          'cheminCorpsVue' => 'administrateur/formulaireGestionRessource.php'
      ]);
    }

    static function mettreAJourRessourcesMatiere(): void {
        $nomMatiere = $_GET['nomMatiere'] ?? null;
        $associer = $_GET['associer'] ?? [];
        $coefficients = $_GET['coef'] ?? [];
        $semestre = $_GET['semestre'] ?? '';

        $argCoefRepo = new ModuleRepository();


        if(!empty($associer)) {
            $ressourcesAssociees = (new ModuleRepository())->recupererToutesLesRessources($nomMatiere, $semestre);
            $ressourcesADissocier = array_diff(array_column($ressourcesAssociees, 'id_ressource'), $associer);

            // Supprimer les anciennes associations
            foreach ($ressourcesADissocier as $idRessource) {
                $argCoefRepo->dissocierRessourceDeMatiere($nomMatiere, $idRessource);
            }
        }
        // Ajouter les nouvelles associations
        foreach ($associer as $idRessource) {
            $coef = $coefficients[$idRessource] ?? 1;
            $argCoefRepo->associerRessourceAMatiere($nomMatiere, $idRessource, $coef);
        }

        self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRessourcesMatiere&nomMatiere=" . urlencode($nomMatiere));
    }

    public static function creerSeuil() {
        /** @var Agregation $nom_agregation */
        $nom_agregation = (new AgregationRepository())->recupererParClePrimaire($_GET['nom_agregation']);
        /** @var PoursuiteEtude $nom_poursuite */
        $nom_poursuite = (new PoursuiteEtudeRepository())->recupererParClePrimaire($_GET['nom_poursuite']);
        if (isset($nom_agregation, $nom_poursuite, $_GET['valeur_seuil'])) {
            $valeur_seuil = (float)$_GET['valeur_seuil'];

            $seuil_repository = new SeuilAvisPDFRepository();

            $cle_primaire = $nom_agregation->getNomAgregation() . "," . $nom_poursuite->getNomPoursuite();
            /** @var SeuilAvisPDF $seuil_existant */
            $seuil_existant = $seuil_repository->recupererParClePrimaire($cle_primaire);
            if (isset($seuil_existant)) {
                $seuil_existant->setValeurSeuil($valeur_seuil);
                $seuil_repository->mettreAJour($seuil_existant);
                MessageFlash::ajouter("success", "Le seuil a bien été mis à jour");
            } else {
                $nouveau_seuil = new SeuilAvisPDF($nom_agregation, $nom_poursuite, $valeur_seuil);
                $seuil_repository->ajouter($nouveau_seuil);
                MessageFlash::ajouter("success", "Le seuil a bien été crée");
            }
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherFormulaireSeuils");

    }

}
