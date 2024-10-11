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
        // On vérifie si l'action est valide pour le controleur Admin
        $action = $_GET['action'] ?? 'consulterNotes';

        if (!in_array($action, get_class_methods(App\Scoleton\Controleur\ControleurAdmin::class))) {
            $action = 'afficherErreur';
        }

        // Vérification si un ID étudiant est passé dans la requête
        $boolEtudiantID = isset($_GET['idetudiant']);

        // Gestion des différentes actions pour admin, incluant la génération de code d'accès
        if ($action === 'genererCodeAcces' && $boolEtudiantID) {
            $etudiantID = $_GET['idetudiant'];
            (new ControleurAdmin())->genererCodeAcces($etudiantID);
        } elseif ($boolEtudiantID) {
            $etudiantID = $_GET['idetudiant'];
            ControleurAdmin::$action($etudiantID);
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
        // Pour les autres contrôleurs comme 'utilisateur'
        ControleurUtilisateur::$action();
    }
} else {
    ControleurUtilisateur::afficherErreur("Ce controleur n'existe pas");
}
?>