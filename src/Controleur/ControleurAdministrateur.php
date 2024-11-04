<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Modele\Repository\EtudiantRepository;
class ControleurAdministrateur extends ControleurUtilisateur
{
    public static function afficherConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'admin/connexion.php'
        ]);
    }

    public static function afficherProfilEtudiant($idetudiant) {
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idetudiant);
        $notes = (new EtudiantRepository())->recupererNotesParEtudiant($idetudiant);
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profil',
            'cheminCorpsVue' => 'etudiant/profil.php',
            'notes' => $notes,
            'etudiant' => $etudiant
        ]);
    }
}