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
        if (isset($_FILES['fichier_notes'])) {
            $fichier = $_FILES['fichier_notes'];

            $typefichier = pathinfo($fichier['name'], PATHINFO_EXTENSION);
            if ($typefichier != 'csv') {
                MessageFlash::ajouter("error", "Le fichier doit être au format CSV.");
                self::afficherImportation();
                return;
            }

            echo "Fichier CSV détecté. Début de l'importation...<br>";

            $ressourceRepository = new RessourceRepository();

            if (($handle = fopen($fichier['tmp_name'], "r")) !== FALSE) {
                $entetes = fgetcsv($handle, 1000, ",");
                $moduleValides = [];

                echo "Vérification des modules valides...<br>";
                foreach ($entetes as $index => $entete) {
                    if (!isset($moduleTraites[$entete]) && $ressourceRepository->idModuleExiste($entete)) {
                        $moduleValides[$index] = $entete;
                        $moduleTraites[$entete] = true;
                        echo "Module valide trouvé : $entete<br>";
                    }
                }

                echo "Début de l'importation des notes...<br>";
                while (($donnees = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $idEtudiant = $donnees[0];
                    echo "Traitement des notes pour l'étudiant ID : $idEtudiant<br>";
                    if (!is_numeric($idEtudiant)) {
                        echo "L'id de l'etudiant n'est pas numerique, cela est consideré comme fin de fichier.<br>";
                        echo "Importation terminée.<br>";
                        MessageFlash::ajouter("success", "Importation terminée.");
                        return;
                    }
                    foreach ($moduleValides as $index => $idModule) {
                        if (isset($donnees[$index]) && $donnees[$index] !== '') {
                            $note = $donnees[$index];
                            echo "Tentative d'insertion de la note $note pour le module $idModule de l'etudiant $idEtudiant<br>";
                            self::insererNoteSiManquante($idEtudiant, $idModule, $note);
                        }
                    }
                }
                fclose($handle);
                echo "Importation terminée.<br>";
                MessageFlash::ajouter("success", "Importation terminée.");
            } else {
                echo "Erreur lors de l'ouverture du fichier.<br>";
                MessageFlash::ajouter("error", "Erreur lors de l'ouverture du fichier.");
            }
        } else {
            echo "Aucun fichier n'a été uploadé.<br>";
            MessageFlash::ajouter("error", "Aucun fichier n'a été uploadé.");
        }

        self::afficherImportation();
    }

    private static function insererNoteSiManquante($idEtudiant, $idModule, $note): void
    {
        $ressourceRepository = new RessourceRepository();
        if ($ressourceRepository->noteExiste($idEtudiant, $idModule)) {
            echo "La note existe deja dans la BD<br>";
        } else if (!is_numeric(str_replace(',', '.', $note))) {
            echo "La donnée recuperé n'est pas numerique: $note <br>";
        } else {
            $note = str_replace(',', '.', $note);
            $ressourceRepository->insererNote($idEtudiant, $idModule, $note);
            echo "La note a bien été inseré<br>";
        }
    }
}