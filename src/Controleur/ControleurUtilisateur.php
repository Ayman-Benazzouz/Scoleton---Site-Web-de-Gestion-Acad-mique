<?php

namespace App\Scoleton\Controleur;
use App\Scoleton\Lib\ConnexionUtilisateur;
use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Utilisateur;
use App\Scoleton\Modele\Repository\EtudiantRepository;
use App\Scoleton\Modele\Repository\UtilisateurRepository;

class ControleurUtilisateur
{
    public static function connecter() : void {
        $login = $_REQUEST['login'];
        $mdp = $_REQUEST['mdp'];
        if (isset($login) && isset($mdp)) {
            /** @var Utilisateur $utilisateur */
            $utilisateur = UtilisateurRepository::recupererUtilisateurParClePrimaire($login);
            if (isset($utilisateur) && MotDePasse::verifier($_REQUEST['mdp'], $utilisateur->getMdpHache())) {
                ConnexionUtilisateur::connecter($login);
                // MessageFlash::ajouter('success', "L'utilisateur a bien été connecté");
                $loginURL = rawurlencode($login);
                self::redirectionVersURL("controleurFrontal.php?controleur=utilisateur&action=afficherDetail&login=$loginURL");
                return;
            } else if (!isset($utilisateur)) {
                MessageFlash::ajouter('warning', "Login inconnu");
            } else {
                MessageFlash::ajouter('warning', "Mot de passe incorrect");
            }
        } else {
            MessageFlash::ajouter('danger', "Login et/ou mot de passe manquant");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireConnexion");
    }

    public static function afficherAccueil() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Accueil',
            'cheminCorpsVue' => 'vueAccueil.php'
        ]);
    }

    public static function afficherRecherche() {
        $etudiants = (new EtudiantRepository())->recupererTousLesEtudiants();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Recherche',
            'cheminCorpsVue' => 'vueRecherche.php',
            'etudiants' => $etudiants,
        ]);
    }

    public static function redirectionVersURL($url) : void {
        header("Location: $url");
        exit();
    }

    public static function afficherErreur(string $messageErreur = "") : void
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Erreur etudiant',
            'cheminCorpsVue' => 'etudiant/erreur.php',
            'messageErreur' => $messageErreur
        ]);
    }

    protected static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        $messagesFlash = MessageFlash::lireTousMessages();
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }
}