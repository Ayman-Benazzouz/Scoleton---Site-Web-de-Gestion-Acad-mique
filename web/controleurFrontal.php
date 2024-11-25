<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

use App\Scoleton\Controleur\ControleurAdministrateur;
use App\Scoleton\Controleur\ControleurEcole;
use App\Scoleton\Controleur\ControleurEnseignant;
use App\Scoleton\Controleur\ControleurEtudiant;
use App\Scoleton\Controleur\ControleurUtilisateur;


// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Scoleton\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Scoleton', __DIR__ . '/../src');

// On récupère le controleur passée dans l'URL
$controleur = $_GET['controleur'] ?? $_POST['controleur'] ?? 'utilisateur';

// On récupère le nom de la classe du controleur
$nomDeClasseControleur = 'App\Scoleton\Controleur\Controleur' . ucfirst($controleur);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mise à jour des coefficients
    if (isset($_POST['action']) && $_POST['action'] === 'mettreAJourCoeff') {
        $ressourceRepository = new App\Scoleton\Modele\Repository\RessourceRepository();

        $idRessources = $_POST['idRessources'] ?? [];
        $idCompetences = $_POST['idCompetences'] ?? [];
        $coefficients = $_POST['coefficients'] ?? [];
        $semestre = $_POST['semestre'] ?? '';

        foreach ($idRessources as $index => $idRessource) {
            $idCompetence = $idCompetences[$index] ?? null;
            $coefficient = $coefficients[$index] ?? null;

            if ($idRessource && $idCompetence && $coefficient !== null) {
                $ressourceRepository->mettreAJourCoeff($idRessource, $coefficient, $idCompetence);
            }
        }

        header("Location: controleurFrontal.php?controleur=administrateur&action=afficherCoefficientRessources&semestre=" . htmlspecialchars($semestre));
        exit;
    }

    // Mise à jour des seuils
    if (isset($_POST['action']) && $_POST['action'] === 'mettreAJourSeuil') {
        $seuilAvisPDFRepository = new App\Scoleton\Modele\Repository\SeuilAvisPDFRepository();

        $valeurSeuil = $_POST['valeurSeuil'] ?? [];
        $idCompetences = $_POST['idCompetence'] ?? [];

        foreach ($valeurSeuil as $poursuite => $competences) {
            foreach ($competences as $idCompetence => $seuil) {
                if (is_numeric($seuil)) {
                    $seuilAvisPDFRepository->mettreAJourSeuil($poursuite, $idCompetence, $seuil);
                }
            }
        }

        header("Location: controleurFrontal.php?controleur=administrateur&action=afficherFormulaireSeuils");
        exit;
    }
}



if (class_exists($nomDeClasseControleur)) {
    $action = $_GET['action'] ?? $_POST['action'] ?? 'afficherAccueil';
    
    if ($controleur === 'administrateur') {
        $action = $_POST['action'] ?? $_GET['action'] ?? 'afficherAccueil';

        if (!in_array($action, get_class_methods(App\Scoleton\Controleur\ControleurAdministrateur::class))) {
            $action = 'afficherErreur';
        }

        $etudiantsSelectionnes = $_GET['etudiants_selectionnes'] ?? []; // a changer peut etre (get ou post)
        $boolAdministrateurID = isset($_GET['id']);

        if ($action === 'afficherProfilsEtudiants' && !empty($etudiantsSelectionnes)) {
            ControleurAdministrateur::afficherProfilsEtudiants($etudiantsSelectionnes);
        } else if ($boolAdministrateurID) {
            $adminID = $_GET['id'];
            ControleurAdministrateur::$action($adminID);
        } else {
            ControleurAdministrateur::$action();
        }
    } else if ($controleur === 'etudiant') {
        $action = $_GET['action'] ?? 'afficherNotes';
        if (!in_array($action, get_class_methods(App\Scoleton\Controleur\ControleurEtudiant::class))) {
            $action = 'afficherErreur';
        }
        $boolEtudiantID = isset($_GET['id']);
        if ($boolEtudiantID) {
            $etudiantID = $_GET['id'];
            ControleurEtudiant::$action($etudiantID);
        } else {
            ControleurEtudiant::$action();
        }
    } else if ($controleur === 'ecole') {
        $boolEcoleID = isset($_GET['id']);
        if ($boolEcoleID) {
            $ecoleID = $_GET['id'];
            ControleurEcole::$action($ecoleID);
        } else {
            ControleurEcole::$action();
        }
    } else if ($controleur === 'enseignant') {
        $boolEnseignantID = isset($_GET['id']);
        if ($boolEnseignantID) {
            $enseignantID = $_GET['id'];
            ControleurEnseignant::$action($enseignantID);
        } else {
            ControleurEnseignant::$action();
        }
    } else {
        $boolUtilisateurID = isset($_GET['id']);
        if ($boolUtilisateurID) {
            $utilisateurID = $_GET['id'];
            ControleurUtilisateur::$action($utilisateurID);
        } else {
            ControleurUtilisateur::$action();
        }
    }
} else {
    ControleurUtilisateur::afficherErreur("Ce controleur n'existe pas");
}
?>