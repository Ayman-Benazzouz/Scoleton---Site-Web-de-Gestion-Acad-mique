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
            'cheminCorpsVue' => 'etudiant/profil.php',
            'notes' => $notes,
            'etudiant' => $etudiant
        ]);
    }

    public static function afficherNotes($idetudiant) {
        $notes = (new EtudiantRepository())->recupererNotesParEtudiant($idetudiant);
        self::afficherVue('vueGenerale.php', [
            'notes' => $notes,
            'cheminCorpsVue' => 'etudiant/detail.php'
        ]);
    }

    public static function creerAvisPDF(): void
    {
        $utilisateur = self::construireDepuisFormulaire($_GET);
        (new UtilisateurRepository())->ajouter($utilisateur);
        $utilisateurs = (new UtilisateurRepository())->recuperer(); //appel au modèle pour gérer la BD
        self::afficherVue('vueGenerale.php', [
            'titre' => "Liste des utilisateurs",
            'cheminCorpsVue' => 'utilisateur/utilisateurCree.php',
            'utilisateurs' => $utilisateurs
        ]);
    }
}