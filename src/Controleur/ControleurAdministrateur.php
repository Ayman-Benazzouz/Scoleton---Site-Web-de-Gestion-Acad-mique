<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Lib\ConnexionUtilisateur;
use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Administrateur;
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\AgregationModuleCoefficient;
use App\Scoleton\Modele\DataObject\AvisPoursuiteEtude;
use App\Scoleton\Modele\DataObject\Etudiant;
use App\Scoleton\Modele\DataObject\Module;
use App\Scoleton\Modele\DataObject\PoursuiteEtude;
use App\Scoleton\Modele\DataObject\SeuilAvisPDF;
use App\Scoleton\Modele\Repository\AgregationModuleCoefficientRepository;
use App\Scoleton\Modele\Repository\AgregationRepository;
use App\Scoleton\Modele\Repository\AvisPoursuiteEtudeRepository;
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

    /*public static function afficherProfilsEtudiants($idsetudiants = [])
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
    }*/

    public static function afficherListeAvisEtudiants() {
        $idetudiants = $_GET['etudiants_selectionnes'];
        $nom_agregation = $_GET['nom_agregation'] ?? 'Mathématiques';
        if (!empty($idetudiants)) {
            // Agregation choisi
            /** @var Agregation $agregation */
            $agregation = (new AgregationRepository())->recupererParClePrimaire($nom_agregation);
            // Liste des étudiant séléctionnés je sais pas écrire
            $etudiants = [];
            $notes = [];
            foreach ($idetudiants as $idetudiant) {
                /** @var Etudiant $etudiant */
                $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idetudiant);
                $etudiants[] = $etudiant;
                $notes[$idetudiant] = (new SeuilAvisPDFRepository())->recupererMoyenneNotesAgregationParEtudiant($etudiant, $agregation);
            }
            // Liste de toutes les agrégations
            $agregations = (new AgregationRepository())->recuperer();
            // Liste des avis de poursuite d'études
            $avis_poursuites_etudes = (new AvisPoursuiteEtudeRepository())->recuperer();
            self::afficherVue("vueGenerale.php", [
                'titre' => 'Liste des etudiants',
                'etudiants' => $etudiants,
                'notes' => $notes,
                'agregation' => $agregation,
                'agregations' => $agregations,
                'avis_poursuites_etudes' => $avis_poursuites_etudes,
                'cheminCorpsVue' => 'administrateur/listeAvisEtudiants.php'
            ]);
        } else {
            MessageFlash::ajouter("warning", "Veuillez sélectionner au moins un étudiant");
            self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRecherche");
        }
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

    public static function afficherAgregations(): void
    {
        $agregations = (new AgregationRepository())->recuperer();

        self::afficherVue('vueGenerale.php', [
            'agregations' => $agregations,
            'cheminCorpsVue' => 'administrateur/formulaireGestionAgregation.php'
        ]);
    }

    public static function ajouterAgregation(): void
    {
        $nom_agregation = $_GET['nom_agregation'];
        $parcours = $_GET['parcours'];

        $agregation = new Agregation($nom_agregation, $parcours);
        (new AgregationRepository())->ajouter($agregation);

        self::afficherAgregations();
    }

    public static function supprimerAgregation(): void
    {
        $nom_agregation = $_GET['nom_agregation'];

        (new AgregationRepository())->supprimer($nom_agregation);

        self::afficherAgregations();
    }

    public static function afficherRessourcesAgregation(): void {
        if (ConnexionUtilisateur::estAdministrateur()) {
            /** @var Agregation $agregation */
            $agregation = (new AgregationRepository())->recupererParClePrimaire($_GET['nom_agregation']);
            $agregations_modules_coefficients = (new AgregationModuleCoefficientRepository())->recupererParAgregation($agregation);
            /** @var Module[] $modules */
            $modules = (new ModuleRepository())->recuperer();

            $idsModules = [];
            foreach ($agregations_modules_coefficients as $agregationModuleCoefficient) {
                $idsModules[] = $agregationModuleCoefficient->getModule()->getIdModule();
            }

            $modulesDisponibles = [];
            foreach ($modules as $module) {
                if (!in_array($module->getIdModule(), $idsModules)) {
                    $modulesDisponibles[] = $module;
                }
            }

            self::afficherVue('vueGenerale.php', [
                'titre' => 'Gestion des ressources',
                'modules' => $modulesDisponibles,
                'agregation' => $agregation,
                'agregations_modules_coefficients' => $agregations_modules_coefficients,
                'cheminCorpsVue' => 'administrateur/formulaireGestionRessource.php'
            ]);
        }
    }

    public static function ajouterModuleAgregation(): void {
        /** @var Agregation $agregation */
        $agregation = (new AgregationRepository())->recupererParClePrimaire($_GET['nom_agregation']);
        /** @var Module $module */
        $module = (new ModuleRepository())->recupererParClePrimaire($_GET['id_module']);
        if (isset($agregation, $module) && ConnexionUtilisateur::estAdministrateur()) {
            $agregation_module_coefficient = new AgregationModuleCoefficient($agregation, $module, 0);
            (new AgregationModuleCoefficientRepository())->ajouter($agregation_module_coefficient);
            MessageFlash::ajouter("success", "La ressource a été ajouté");
        } else {
            MessageFlash::ajouter("danger", "Une erreur est survenue lors de l'ajout de la ressource");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRessourcesAgregation&nom_agregation=" . $agregation->getNomAgregation());
    }

    public static function supprimerModuleAgregation(): void {
        $nom_agregation = $_GET['nom_agregation'];
        $id_module = $_GET['id_module'];
        if (isset($nom_agregation, $id_module) && ConnexionUtilisateur::estAdministrateur()) {
            $cle_primaire = $_GET["nom_agregation"] . "," . $_GET["id_module"];
            (new AgregationModuleCoefficientRepository())->supprimer($cle_primaire);
            MessageFlash::ajouter("success", "La ressource a été supprimé");
        } else {
            MessageFlash::ajouter("danger", "Une erreur est survenue lors de la suppression de la ressource");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRessourcesAgregation&nom_agregation=$nom_agregation");
    }

    public static function mettreAJourModulesAgregation(): void {
        $coefficients = $_GET['coefficients'];
        /** @var Agregation $agregation */
        $agregation = (new AgregationRepository())->recupererParClePrimaire($_GET['nom_agregation']);
        if (ConnexionUtilisateur::estAdministrateur()) {
            /** @var AgregationModuleCoefficient[] $agregations_modules_coefficients */
            $agregations_modules_coefficients = (new AgregationModuleCoefficientRepository())->recupererParAgregation($agregation);
            foreach ($agregations_modules_coefficients as $agregations_modules_coefficient) {
                if ($coefficients[$agregations_modules_coefficient->getModule()->getIdModule()] != $agregations_modules_coefficient->getCoefficient()) {
                    $nouvelle_agregation_module_coefficient = new AgregationModuleCoefficient(
                        $agregations_modules_coefficient->getAgregation(),
                        $agregations_modules_coefficient->getModule(),
                        $coefficients[$agregations_modules_coefficient->getModule()->getIdModule()]);
                    (new AgregationModuleCoefficientRepository())->mettreAJour($nouvelle_agregation_module_coefficient);
                }
            }
            MessageFlash::ajouter("success", "La modification a été effectué");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRessourcesAgregation&nom_agregation=" . $agregation->getNomAgregation());
    }

    public static function afficherFormulaireSeuils()
    {
        $poursuites_etudes = (new PoursuiteEtudeRepository())->recuperer();
        $agregations = (new AgregationRepository())->recuperer();
        $seuils = (new SeuilAvisPDFRepository())->recuperer();

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Formulaire seuils',
            'poursuites_etudes' => $poursuites_etudes,
            'agregations' => $agregations,
            'seuils' => $seuils,
            'cheminCorpsVue' => 'administrateur/formulaireMiseAJourSeuil.php'
        ]);
    }

    public static function creerSeuil() {
        /** @var Agregation $nom_agregation */
        $nom_agregation = (new AgregationRepository())->recupererParClePrimaire($_GET['nom_agregation']);
        /** @var PoursuiteEtude $nom_poursuite */
        $nom_poursuite = (new PoursuiteEtudeRepository())->recupererParClePrimaire($_GET['nom_poursuite']);
        $categorie_seuil = $_GET['categorie_seuil'];
        $condition_comparaison = $_GET['condition_comparaison'];

        if (isset($nom_agregation, $nom_poursuite, $_GET['valeur_seuil'], $condition_comparaison) && ConnexionUtilisateur::estAdministrateur()) {
            $valeur_seuil = (float)$_GET['valeur_seuil'];

            $seuil_repository = new SeuilAvisPDFRepository();

            // Génération de la clé primaire
            $cle_primaire = $nom_agregation->getNomAgregation() . "," . $nom_poursuite->getNomPoursuite() . "," . $categorie_seuil;

            // Récupération du seuil existant
            $seuil_existant = $seuil_repository->recupererParClePrimaire($cle_primaire);

            if (isset($seuil_existant)) {
                // Mise à jour du seuil existant
                $seuil_existant->setValeurSeuil($valeur_seuil);
                $seuil_existant->setCategorieSeuil($categorie_seuil);
                $seuil_existant->setConditionComparaison($condition_comparaison);
                $seuil_repository->mettreAJour($seuil_existant);
                MessageFlash::ajouter("success", "Le seuil a bien été mis à jour");
            } else {
                // Création d'un nouveau seuil
                $nouveau_seuil = new SeuilAvisPDF($nom_agregation, $nom_poursuite, $valeur_seuil, $categorie_seuil, $condition_comparaison);
                $seuil_repository->ajouter($nouveau_seuil);
                MessageFlash::ajouter("success", "Le seuil a bien été créé");
            }
        }

        // Redirection après l'ajout ou la mise à jour
        self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherFormulaireSeuils");
    }


    public static function supprimerSeuil() {
        /** @var Agregation $nom_agregation */
        $nom_agregation = (new AgregationRepository())->recupererParClePrimaire($_GET['nom_agregation']);
        /** @var PoursuiteEtude $nom_poursuite */
        $nom_poursuite = (new PoursuiteEtudeRepository())->recupererParClePrimaire($_GET['nom_poursuite']);
        if (isset($nom_agregation, $nom_poursuite) && ConnexionUtilisateur::estAdministrateur()) {
            $cle_primaire = $nom_agregation->getNomAgregation() . "," . $nom_poursuite->getNomPoursuite();
            (new SeuilAvisPDFRepository())->supprimer($cle_primaire);
            MessageFlash::ajouter("success", "Le seuil a bien été supprimé");
        } else {
            MessageFlash::ajouter("danger", "Une erreur est survenue lors de la suppression du seuil");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherFormulaireSeuils");
    }



    public static function afficherImportation()
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Importation des notes',
            'cheminCorpsVue' => 'administrateur/importation.php'
        ]);
    }

    public static function importerNotes() {
        $message = "";

        if (isset($_FILES['fichier_notes'])) {
            $fichier = $_FILES['fichier_notes'];

            if (($handle = fopen($fichier['tmp_name'], "r")) !== FALSE) {
                $headers = fgetcsv($handle, 0, ",");

                $idColumn = array_search('id_etudiant', $headers);
                $moduleRepository = new ModuleRepository();
                $moduleColumns = array_filter($headers, function($header) use ($moduleRepository) {
                    return $moduleRepository->idModuleExiste($header);
                });

                $message .= "Colonnes identifiées : ID étudiant et " . count($moduleColumns) . " modules.<br>";

                while (($data = fgetcsv($handle, 0, ",")) !== FALSE) {
                    $idEtudiant = $data[$idColumn];
                    if (ctype_digit($idEtudiant)) {
                        $message .= "Traitement des notes pour l'étudiant ID : $idEtudiant<br>";
                        foreach ($moduleColumns as $index => $moduleId) {
                            if (isset($data[$index]) && $data[$index] !== '') {
                                $note = str_replace(',', '.', $data[$index]);
                                if (is_numeric($note)) {
                                    self::insererNoteSiManquante($idEtudiant, $moduleId, $note, $message);
                                }
                            }
                        }
                    }
                }
                fclose($handle);
            }
        }
        $message .= "Le reste des notes existait déjà dans la BD<br>";
        $message .= "Fin de l'importation";

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Résultat de l\'importation',
            'cheminCorpsVue' => 'administrateur/importationResultat.php',
            'message' => $message
        ]);
    }

    private static function insererNoteSiManquante($idEtudiant, $idModule, $note, &$message): void
    {
        $moduleRepository = new ModuleRepository();
        if ($moduleRepository->noteExiste($idEtudiant, $idModule)) {
            return;
        } else if (!is_numeric(str_replace(',', '.', $note))) {
            $message .= "La donnée recuperé n'est pas numerique: $note <br>";
        } else {
            $note = str_replace(',', '.', $note);
            $moduleRepository->insererNote($idEtudiant, $idModule, $note);
            $message .= "La note $note pour le module $idModule a bien été inseré<br>";
        }
    }
}