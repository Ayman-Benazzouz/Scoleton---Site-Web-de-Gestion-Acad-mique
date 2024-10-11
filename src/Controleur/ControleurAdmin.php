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
    public static function genererCodeAcces(int $idEtudiant) {

        $codeAcces = EtudiantRepository::genererCodeAcces($idEtudiant);

        $Message = "Le code d'accès généré pour l'étudiant $idEtudiant est : $codeAcces";
        self::afficherVue('vueGenerale.php', [
            'Message' => $Message,
            'cheminCorpsVue' => 'etudiant/detail.php'
        ]);
    }
}