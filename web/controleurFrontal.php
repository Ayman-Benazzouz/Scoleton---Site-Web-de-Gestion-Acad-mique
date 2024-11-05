<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

use App\Scoleton\Controleur\ControleurAdmin;
use App\Scoleton\Controleur\ControleurEtudiant;
use App\Scoleton\Controleur\ControleurUtilisateur;


// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Scoleton\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Scoleton', __DIR__ . '/../src');

// On récupère le controleur passée dans l'URL
$controleur = $_GET['controleur'] ?? 'utilisateur';

// On récupère le nom de la classe du controleur
$nomDeClasseControleur = 'App\Scoleton\Controleur\Controleur' . ucfirst($controleur);

if (class_exists($nomDeClasseControleur)) {
    $action = $_GET['action'] ?? 'afficherAccueil';

    if ($controleur === 'admin') {
        $action = $_POST['action'] ?? $_GET['action'] ?? 'afficherRecherche';

        if (!in_array($action, get_class_methods(App\Scoleton\Controleur\ControleurAdmin::class))) {
            $action = 'afficherErreur';
        }

        $etudiantsSelectionnes = $_GET['etudiants_selectionnes'] ?? []; // a changer peut etre (get ou post)

        if ($action === 'afficherProfilsEtudiants' && !empty($etudiantsSelectionnes)) {
            ControleurAdmin::afficherProfilsEtudiants($etudiantsSelectionnes);
        } else {
            ControleurAdmin::$action();
        }
    } else if ($controleur === 'etudiant') {
        $action = $_GET['action'] ?? 'afficherNotes';
        if (!in_array($action, get_class_methods(App\Scoleton\Controleur\ControleurEtudiant::class))) {
            $action = 'afficherErreur';
        }
        $boolEtudiantID = isset($_GET['idetudiant']);
        if ($boolEtudiantID) {
            $etudiantID = $_GET['idetudiant'];
            ControleurEtudiant::$action($etudiantID);
        } else {
            ControleurEtudiant::$action();
        }
    } else {
        ControleurUtilisateur::$action();
    }
} else {
    ControleurUtilisateur::afficherErreur("Ce controleur n'existe pas");
}
?>