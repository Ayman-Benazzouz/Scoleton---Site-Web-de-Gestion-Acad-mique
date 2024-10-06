<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Modele\Repository\EtudiantRepository;
class ControleurAdmin
{
    public static function consulterNotes($idEtudiant) {
        $notes = (new EtudiantRepository())->recupererNotesParEtudiant($idEtudiant);

        $message = "Aucune note trouvée.";
        if (empty($notes)) {
            $notes = [];
        }

        self::afficherVue('vueGenerale.php', [
            'notes' => $notes,
            'cheminCorpsVue' => 'etudiant/detail.php'
        ]);
    }

    public static function afficherErreur(string $messageErreur = "") : void
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Erreur etudiant',
            'cheminCorpsVue' => 'etudiant/erreur.php',
            'messageErreur' => $messageErreur
        ]);
    }

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

}