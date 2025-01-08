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
$controleur = $_REQUEST['controleur'] ?? $_REQUEST['controleur'] ?? 'utilisateur';

$action = $_REQUEST['action'] ?? 'afficherAccueil';

// On récupère le nom de la classe du controleur
$nomDeClasseControleur = 'App\Scoleton\Controleur\Controleur' . ucfirst($controleur);

try {
    if (!class_exists($nomDeClasseControleur)) {
        throw new Exception("Le contrôleur $nomDeClasseControleur n'existe pas.");
    }
    if (!method_exists($nomDeClasseControleur, $action)) {
        throw new Exception("L'action $action n'existe pas dans le contrôleur $controleur.");
    }
    $nomDeClasseControleur::$action();
} catch (Exception $e) {
    ControleurUtilisateur::afficherErreur($e->getMessage());
}