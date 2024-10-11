<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Modele\Repository\EtudiantRepository;
class ControleurAdmin extends ControleurUtilisateur
{
    public static function afficherConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'admin/connexion.php'
        ]);
    }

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
}