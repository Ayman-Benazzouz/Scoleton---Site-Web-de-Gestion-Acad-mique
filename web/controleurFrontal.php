<?php
// Inclure les fichiers nécessaires
require __DIR__ . '/../src/Configuration/ConfigurationBaseDeDonnees.php';
require __DIR__ . '/../src/Controleur/ControleurAdmin.php';

use App\Scoleton\Controleur\ControleurAdmin;

// Initialisation des variables
$route = $_GET['route'] ?? '';
if ($route === 'consulterNotes') {
    $idEtudiant = $_GET['id'] ?? null;
    if ($idEtudiant) {
        $controleur = new ControleurAdmin();
        $controleur->consulterNotes((int)$idEtudiant);
    } else {
        // Gérer le cas où l'ID de l'étudiant n'est pas fourni
        echo "ID de l'étudiant manquant.";
    }
}

?>