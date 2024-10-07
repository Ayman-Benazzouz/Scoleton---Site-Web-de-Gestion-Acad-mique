<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

use App\Scoleton\Controleur\ControleurAdmin;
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
        $action = $_GET['action'] ?? 'consulterNotes';
        if (!in_array($action, get_class_methods(App\Scoleton\Controleur\ControleurAdmin::class))) {
            $action = 'afficherErreur';
        }
        $boolEtudiantID = isset($_GET['idetudiant']);
        if ($boolEtudiantID) {
            $etudiantID = $_GET['idetudiant'];
            ControleurAdmin::$action($etudiantID);
        } else {
            ControleurAdmin::$action();
        }
    } else {
        ControleurUtilisateur::$action();
    }
}
?>