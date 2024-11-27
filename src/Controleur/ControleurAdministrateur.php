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
            'cheminCorpsVue' => 'etudiant/profil.php',
            'notesCompetences' => $allNotesCompetences,
            'notesRessources' => $allNotesRessources,
            'coeffsRessources' => $allCoeffsRessources,
            'etudiants' => $etudiants
        ]);
    }

    public static function afficherCoefficientRessources()
    {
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

    public static function afficherFormulaireSeuils()
    {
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

    public static function afficherCourbeProgression()
    {
        $etudiantRepository = new EtudiantRepository();

        $idetudiant = $_GET['id'];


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


    static function afficherMatieres(): void
    {
        $repo = new RessourceRepository();
        $matieres = $repo->recupererToutesLesMatieres();


        self::afficherVue('vueGenerale.php', [
            'matieres' => $matieres,
            'cheminCorpsVue' => 'administrateur/formulaireGestionAgregation.php'
        ]);
    }

    static public function ajouterMatiere(): void
    {
        $nomMatiere = $_GET['nomMatiere'] ?? '';
        $parcours = $_GET['parcours'] ?? null;


        if (empty($nomMatiere) || empty($parcours)) {
            die("Le nom de la matière et du parcours sont requis !");
        }

        $repo = new RessourceRepository();
        $repo->ajouterMatiere($nomMatiere,$parcours);

        self::afficherMatieres();
    }

    static public function supprimerMatiere(): void
    {
        $nomMatiere = $_GET['nomMatiere'] ?? '';


        if (empty($nomMatiere)) {
            die("Le nom de la matière est requis !");
        }

        $repo = new RessourceRepository();
        $repo->supprimerMatiere($nomMatiere);

        self::afficherMatieres();
    }

  static public function afficherRessourcesMatiere(): void {
        $nomMatiere = $_GET['nomMatiere'] ?? null;
        $semestre = $_GET['semestre'] ?? null;

        if (!$nomMatiere) {
            die("Le nom de la matière est requis !");
        }

        $ressourceRepo = new RessourceRepository();
        $ressources = $ressourceRepo->recupererToutesLesRessources($nomMatiere, $semestre);

      self::afficherVue('vueGenerale.php', [
          'nomMatiere' => $nomMatiere,
          'ressources' => $ressources,
          'semestre' => $semestre,
          'cheminCorpsVue' => 'administrateur/formulaireGestionRessource.php'
      ]);
    }

    static function mettreAJourRessourcesMatiere(): void {
        $nomMatiere = $_GET['nomMatiere'] ?? null;
        $associer = $_GET['associer'] ?? [];
        $coefficients = $_GET['coef'] ?? [];
        $semestre = $_GET['semestre'] ?? '';

        if (!$nomMatiere) {
            die("Le nom de la matière est requis !");
        }
        $argCoefRepo = new RessourceRepository();


        if(!empty($associer)) {
            $ressourcesAssociees = $argCoefRepo->recupererToutesLesRessources($nomMatiere, $semestre);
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
                $moduleColumns = array_filter($headers, function($header) {
                    return preg_match('/^R\d+\./', $header);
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
        $ressourceRepository = new RessourceRepository();
        if ($ressourceRepository->noteExiste($idEtudiant, $idModule)) {
            return;
        } else if (!is_numeric(str_replace(',', '.', $note))) {
            $message .= "La donnée recuperé n'est pas numerique: $note <br>";
        } else {
            $note = str_replace(',', '.', $note);
            $ressourceRepository->insererNote($idEtudiant, $idModule, $note);
            $message .= "La note $note pour le module $idModule a bien été inseré<br>";
        }
    }

}