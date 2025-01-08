<?php
namespace App\Scoleton\Controleur;

require_once __DIR__ . '/../Lib/SimpleXLSX.php';

use Shuchkin\SimpleXLSX;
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
    public static function afficherListeAvisEtudiants() {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $idetudiants = $_REQUEST['etudiants_selectionnes'];
            $nom_agregation = $_REQUEST['nom_agregation'] ?? 'Mathématiques';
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
                    $notes[$idetudiant] = (new SeuilAvisPDFRepository())->recupererNoteParEtudiantAgregation($etudiant, $agregation);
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
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function afficherCoefficientRessources()
    {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $semestre = $_REQUEST['semestre'] ?? 1;
            $ressources = (new ModuleRepository())->getModuleParSemestre($semestre);
            $competences = (new CompetenceRepository())->recuperer();

            self::afficherVue('vueGenerale.php', [
                'ressources' => $ressources,
                'semestre' => $semestre,
                'competences' => $competences,
                'cheminCorpsVue' => 'administrateur/coefficientRessources.php'
            ]);
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function afficherCourbeProgression()
    {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $etudiantRepository = new EtudiantRepository();
            $seuilsRepo = new SeuilAvisPDFRepository();

            $idetudiant = $_REQUEST['id'];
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
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Administrateur {
        $mdpUser = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $id_administrateur = 1000;
        return new Administrateur($id_administrateur , $tableauDonneesFormulaire['nom'], $mdpUser);
    }

    public static function reinitialiserCoefficients(): void {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $ressourceRepo = new ModuleRepository();
            $ressourceRepo->reinitialiserCoefficients();
            self::afficherCoefficientRessources();
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }


    // GESTION DES AGREGATIONS

    public static function afficherAgregations(): void
    {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $agregations = (new AgregationRepository())->recuperer();
            self::afficherVue('vueGenerale.php', [
                'agregations' => $agregations,
                'cheminCorpsVue' => 'administrateur/formulaireGestionAgregation.php'
            ]);
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function ajouterAgregation(): void
    {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $nom_agregation = $_REQUEST['nom_agregation'];
            $parcours = $_REQUEST['parcours'];
            $agregation = new Agregation($nom_agregation, $parcours);
            if ((new AgregationRepository())->recupererParClePrimaire($nom_agregation) === null) {
                (new AgregationRepository())->ajouter($agregation);
                self::ajoutAutomatiqueSeuil($agregation);
                self::afficherAgregations();
            } else {
                MessageFlash::ajouter("warning", "Cette agrégation existe déjà");
                self::afficherAgregations();
            }
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    private static function ajoutAutomatiqueSeuil($agregation): void {
        /** @var PoursuiteEtude[] $poursuites_etudes */
        $poursuites_etudes = (new PoursuiteEtudeRepository())->recuperer();
        /** @var AvisPoursuiteEtude[] $avis_poursuites_etudes */
        $avis_poursuites_etudes = (new AvisPoursuiteEtudeRepository())->recuperer();
        foreach ($poursuites_etudes as $poursuite_etude) {
            foreach ($avis_poursuites_etudes as $avis_poursuite_etude) {
                /** @var Agregation $agregation */
                $cle_primaire = $agregation->getNomAgregation() . "," . $poursuite_etude->getNomPoursuite() . "," . $avis_poursuite_etude->getAvis();
                if ((new SeuilAvisPDFRepository())->recupererParClePrimaire($cle_primaire) === null) {
                    switch ($avis_poursuite_etude->getAvis()) {
                        case "favorable":
                            $note_min = 12;
                            $note_max = 20;
                            break;
                        case "réservé":
                            $note_min = 8;
                            $note_max = 12;
                            break;
                        case "défavorable":
                            $note_min = 0;
                            $note_max = 8;
                            break;
                        default:
                            $note_min = 0;
                            $note_max = 0;
                    }
                    $seuil = new SeuilAvisPDF($agregation, $poursuite_etude, $avis_poursuite_etude, $note_min, $note_max);
                    (new SeuilAvisPDFRepository())->ajouter($seuil);
                }
            }
        }
    }



    public static function supprimerAgregation(): void
    {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $nom_agregation = $_REQUEST['nom_agregation'];
            (new AgregationRepository())->supprimer($nom_agregation);
            self::afficherAgregations();
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function afficherRessourcesAgregation(): void {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            /** @var Agregation $agregation */
            $agregation = (new AgregationRepository())->recupererParClePrimaire($_REQUEST['nom_agregation']);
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
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function ajouterModuleAgregation(): void {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            /** @var Agregation $agregation */
            $agregation = (new AgregationRepository())->recupererParClePrimaire($_REQUEST['nom_agregation']);
            /** @var Module $module */
            $module = (new ModuleRepository())->recupererParClePrimaire($_REQUEST['id_module']);
            if (isset($agregation, $module) && ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
                $agregation_module_coefficient = new AgregationModuleCoefficient($agregation, $module, 0);
                (new AgregationModuleCoefficientRepository())->ajouter($agregation_module_coefficient);
                MessageFlash::ajouter("success", "La ressource a été ajouté");
            } else {
                MessageFlash::ajouter("danger", "Une erreur est survenue lors de l'ajout de la ressource");
            }
            self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRessourcesAgregation&nom_agregation=" . $agregation->getNomAgregation());
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function supprimerModuleAgregation(): void {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $nom_agregation = $_REQUEST['nom_agregation'];
            $id_module = $_REQUEST['id_module'];
            if (isset($nom_agregation, $id_module) && ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
                $cle_primaire = $_REQUEST["nom_agregation"] . "," . $_REQUEST["id_module"];
                (new AgregationModuleCoefficientRepository())->supprimer($cle_primaire);
                MessageFlash::ajouter("success", "La ressource a été supprimé");
            } else {
                MessageFlash::ajouter("danger", "Une erreur est survenue lors de la suppression de la ressource");
            }
            self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRessourcesAgregation&nom_agregation=$nom_agregation");
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function mettreAJourModulesAgregation(): void {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $coefficients = $_REQUEST['coefficients'];
            /** @var Agregation $agregation */
            $agregation = (new AgregationRepository())->recupererParClePrimaire($_REQUEST['nom_agregation']);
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
            self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherRessourcesAgregation&nom_agregation=" . $agregation->getNomAgregation());
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function afficherFormulaireSeuils()
    {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            $poursuites_etudes = (new PoursuiteEtudeRepository())->recuperer();
            $agregations = (new AgregationRepository())->recuperer();
            $seuils = (new SeuilAvisPDFRepository())->recuperer();
            $avis_poursuites_etudes = (new AvisPoursuiteEtudeRepository())->recuperer();

            self::afficherVue('vueGenerale.php', [
                'titre' => 'Formulaire seuils',
                'poursuites_etudes' => $poursuites_etudes,
                'agregations' => $agregations,
                'seuils' => $seuils,
                'avis_poursuites_etudes' => $avis_poursuites_etudes,
                'cheminCorpsVue' => 'administrateur/formulaireMiseAJourSeuil.php'
            ]);
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function ajouterSeuil(): void {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            if (isset($_REQUEST['nom_poursuite'], $_REQUEST['nom_agregation'], $_REQUEST['avis'])) {
                /** @var PoursuiteEtude $poursuite_etude */
                $poursuite_etude = (new PoursuiteEtudeRepository())->recupererParClePrimaire($_REQUEST['nom_poursuite']);
                /** @var Agregation $agregation */
                $agregation = (new AgregationRepository())->recupererParClePrimaire($_REQUEST['nom_agregation']);
                /** @var AvisPoursuiteEtude $avis_poursuite_etude */
                $avis_poursuite_etude = (new AvisPoursuiteEtudeRepository())->recupererParClePrimaire($_REQUEST['avis']);
                $note_min = $_REQUEST['note_min'];
                $note_max = $_REQUEST['note_max'];
                $cle_primaire = $agregation->getNomAgregation() . "," . $poursuite_etude->getNomPoursuite(). "," . $avis_poursuite_etude->getAvis();
                if ((new SeuilAvisPDFRepository())->recupererParClePrimaire($cle_primaire) === null) {
                    $seuil = new SeuilAvisPDF($agregation, $poursuite_etude, $avis_poursuite_etude, $note_min, $note_max);
                    (new SeuilAvisPDFRepository())->ajouter($seuil);
                    MessageFlash::ajouter("success", "Le seuil a été ajouté");
                } else {
                    MessageFlash::ajouter("warning", "Ce seuil existe déjà");
                }
            } else {
                MessageFlash::ajouter("warning", "Tous les champs doivent être rempli");
            }
            self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherFormulaireSeuils");
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }


    public static function supprimerSeuil() {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            /** @var Agregation $nom_agregation */
            $nom_agregation = (new AgregationRepository())->recupererParClePrimaire($_REQUEST['nom_agregation']);
            /** @var PoursuiteEtude $nom_poursuite */
            $nom_poursuite = (new PoursuiteEtudeRepository())->recupererParClePrimaire($_REQUEST['nom_poursuite']);
            /** @var AvisPoursuiteEtude $avis_poursuite_etude */
            $avis_poursuite_etude = (new AvisPoursuiteEtudeRepository())->recupererParClePrimaire($_REQUEST['avis']);
            if (isset($nom_agregation, $nom_poursuite, $avis_poursuite_etude) && ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
                $cle_primaire = $nom_agregation->getNomAgregation() . "," . $nom_poursuite->getNomPoursuite(). "," . $avis_poursuite_etude->getAvis();
                (new SeuilAvisPDFRepository())->supprimer($cle_primaire);
                MessageFlash::ajouter("success", "Le seuil a été supprimé");
            } else {
                MessageFlash::ajouter("danger", "Une erreur est survenue lors de la suppression du seuil");
            }
            self::redirectionVersURL("controleurFrontal.php?controleur=administrateur&action=afficherFormulaireSeuils");
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function afficherImportation()
    {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Importation des notes',
                'cheminCorpsVue' => 'administrateur/importation.php'
            ]);
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function importerNotes() {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            header('Content-Type: text/html; charset=utf-8');
            ob_implicit_flush(true);
            ob_end_flush();

            echo "<h2>Importation des notes en cours...</h2>";

            if (isset($_FILES['fichier_notes'])) {
                $fichier = $_FILES['fichier_notes'];
                if ($xlsx = SimpleXLSX::parse($fichier['tmp_name'])) {
                    $rows = $xlsx->rows();
                    $headers = array_shift($rows);
                    $idColumn = array_search('id_etudiant', $headers);
                    $moduleRepository = new ModuleRepository();
                    $etudiantRepository = new EtudiantRepository();
                    $moduleColumns = array_filter($headers, function($header) use ($moduleRepository) {
                        return $moduleRepository->idModuleExiste($header);
                    });

                    $uniqueModules = count(array_unique($moduleColumns));
                    echo "<p>Colonnes identifiées : ID étudiant et $uniqueModules modules.</p>";

                    foreach ($rows as $data) {
                        $idEtudiant = $data[$idColumn];
                        if (ctype_digit((string)$idEtudiant) && $etudiantRepository->etudiantExiste($idEtudiant)) {
                            $notesImportees = 0;
                            $modulesExistants = [];
                            foreach ($moduleColumns as $index => $moduleId) {
                                if (isset($data[$index]) && $data[$index] !== '') {
                                    $note = str_replace(',', '.', $data[$index]);
                                    if (is_numeric($note)) {
                                        $resultat = self::insererNoteSiManquante($idEtudiant, $moduleId, $note);
                                        if ($resultat) {
                                            $notesImportees++;
                                        } else {
                                            $modulesExistants[$moduleId] = true;
                                        }
                                    }
                                }
                            }

                            $notesExistantes = count($modulesExistants);
                            $output = "<div style='border: 1px solid #ccc; margin: 10px 0; padding: 10px;'>";
                            $etudiant = $etudiantRepository->recupererParClePrimaire($idEtudiant);
                            $output .= "<p>Traitement des notes pour l'étudiant ID: {$idEtudiant}, NIP: {$etudiant->getCodeNip()}, Nom: {$etudiant->getNom()}, Prénom: {$etudiant->getPrenom()}</p>";
                            if ($notesImportees > 0) {
                                $output .= "<p style='color: green;'>$notesImportees notes importées</p>";
                            }
                            if ($notesExistantes > 0) {
                                $output .= "<p>$notesExistantes notes existaient déjà dans la base de données</p>";
                            }
                            $output .= "</div>";
                            echo $output;
                            self::flushOutput();
                        }
                    }
                } else {
                    echo SimpleXLSX::parseError();
                }
            }
            sleep(2);
            echo "<p style='color: blue;'><strong>Importation terminée.</strong></p>";
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    private static function insererNoteSiManquante($idEtudiant, $idModule, $note): bool
    {
        $moduleRepository = new ModuleRepository();
        if (!$moduleRepository->noteExiste($idEtudiant, $idModule) || $moduleRepository->getNoteExistante($idEtudiant, $idModule) != $note) {
            $moduleRepository->insererOuMettreAJourNote($idEtudiant, $idModule, $note);
            return true;
        }
        return false;
    }

    public static function importerEtudiants() {
        if (ConnexionUtilisateur::verificationUtilisateur("administrateur")) {
            header('Content-Type: text/html; charset=utf-8');
            ob_implicit_flush(true);
            ob_end_flush();

            echo "<h2>Importation des étudiants en cours...</h2>";

            if (isset($_FILES['fichier_etudiants'])) {
                $fichier = $_FILES['fichier_etudiants'];
                if ($xlsx = SimpleXLSX::parse($fichier['tmp_name'])) {
                    $rows = $xlsx->rows();
                    $headers = array_shift($rows);

                    $columnMap = [
                        'etudid' => array_search('etudid', $headers),
                        'code_nip' => array_search('code_nip', $headers),
                        'civilite' => array_search('Civ.', $headers),
                        'nom' => array_search('Nom', $headers),
                        'prenom' => array_search('Prénom', $headers),
                        'parcours' => array_search('Parcours', $headers),
                        'cursus' => array_search('Cursus', $headers),
                        'bac' => array_search('Bac', $headers)
                    ];

                    $etudiantRepository = new EtudiantRepository();

                    foreach ($rows as $data) {
                        $etudid = $data[$columnMap['etudid']] ?? '';
                        if (!is_numeric($etudid)) {
                            break;
                        }

                        $etudiant = [
                            'id_etudiant' => $etudid,
                            'code_nip' => $data[$columnMap['code_nip']] ?? 0,
                            'civilite' => $data[$columnMap['civilite']] ?? "",
                            'nom' => $data[$columnMap['nom']] ?? "",
                            'prenom' => $data[$columnMap['prenom']] ?? "",
                            'parcours' => $data[$columnMap['parcours']] ?? "",
                            'cursus' => $data[$columnMap['cursus']] ?? "",
                            'bac' => $data[$columnMap['bac']] ?? ""
                        ];

                        $result = $etudiantRepository->insererOuMettreAJourEtudiant($etudiant);
                        $action = $result === 'inserted' ? 'inséré' : 'mis à jour';
                        $color = $result === 'inserted' ? 'green' : 'black';
                        echo "<p style='color: $color;'>Étudiant ID: {$etudiant['id_etudiant']}, NIP: {$etudiant['code_nip']}, Nom: {$etudiant['nom']}, Prénom: {$etudiant['prenom']} a été $action.</p>";
                    }
                } else {
                    echo SimpleXLSX::parseError();
                }
            }
            sleep(2);
            echo "<p style='color: blue;'><strong>Importation des étudiants terminée.</strong></p>";
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    private static function flushOutput(): void
    {
        if (ob_get_length()) {
            ob_flush();
        }
        flush();
    }
}