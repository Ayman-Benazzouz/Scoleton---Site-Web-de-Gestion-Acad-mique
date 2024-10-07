<?php

namespace App\Scoleton\Controleur;
use App\Scoleton\Modele\Repository\EtudiantRepository;
class ControleurUtilisateur
{
    public static function afficherAccueil() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Accueil',
            'cheminCorpsVue' => 'vueAccueil.php'
        ]);
    }

    public static function afficherRecherche() {
        $etudiants = EtudiantRepository::recupererTousLesEtudiants();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Recherche',
            'etudiants' => $etudiants,
            'cheminCorpsVue' => 'vueRecherche.php'
        ]);
    }

    protected static function afficherErreur(string $messageErreur = "") : void
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Erreur etudiant',
            'cheminCorpsVue' => 'etudiant/erreur.php',
            'messageErreur' => $messageErreur
        ]);
    }

    protected static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }
}