<?php
namespace App\Scoleton\Controleur;

use App\Scoleton\Modele\Repository\EtudiantRepository;

class ControleurEtudiant extends ControleurUtilisateur
{
    public static function afficherConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'etudiant/connexion.php'
        ]);
    }

    public static function afficherProfil($idetudiant) {
        $notes = (new EtudiantRepository())->recupererNotesParEtudiant($idetudiant);
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idetudiant);
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profil',
            'cheminCorpsVue' => 'etudiant/profils.php',
            'notes' => $notes,
            'etudiant' => $etudiant
        ]);
    }

    public static function genererCode($idetudiant) {
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idetudiant);
        $code = (new EtudiantRepository())->genererCodeAcces($idetudiant);
        self::afficherVue('vueGenerale.php', [
            'titre' => "Code généré",
            'cheminCorpsVue' => 'etudiant/generationCode.php',
            'code' => $code,
            'etudiant' => $etudiant
        ]);
    }

    public static function creerAvisPDF($idetudiant): void
    {
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idetudiant);
        self::afficherVue('vueGenerale.php', [
            'titre' => "Génération PDF",
            'cheminCorpsVue' => 'etudiant/generationPDF.php',
            'etudiant' => $etudiant
        ]);
    }


}