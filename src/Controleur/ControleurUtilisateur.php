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
    public static function connecter(): void
    {
        $id = $_GET['id'];
        $mdp = $_GET['mdp'];
        if (isset($id) && isset($mdp)) {
            /** @var Utilisateur $utilisateur */
            $utilisateur = UtilisateurRepository::recupererUtilisateurParClePrimaire($id);
            if (isset($utilisateur) && MotDePasse::verifier($mdp, $utilisateur->getMdpHache())) {
                ConnexionUtilisateur::connecter($id);
                MessageFlash::ajouter('success', "L'utilisateur a bien été connecté");
                $loginURL = rawurlencode($id);
                self::redirectionVersURL("controleurFrontal.php?controleur=" . $utilisateur->getControleur() . "&action=afficherProfil&id=$loginURL");
                return;
            } else if (!isset($utilisateur)) {
                MessageFlash::ajouter('warning', "Login inconnu");
            } else {
                MessageFlash::ajouter('warning', "Mot de passe incorrect");
            }
        } else {
            MessageFlash::ajouter('danger', "Login et/ou mot de passe manquant");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=utilisateur&action=afficherAccueil");
    }

    public static function deconnecter()
    {
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter('success', "L'utilisateur a bien été déconnecté");
        self::redirectionVersURL("controleurFrontal.php?controleur=utilisateur&action=afficherAccueil");
    }

    public static function afficherProfil($id)
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = UtilisateurRepository::recupererUtilisateurParClePrimaire($id);
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profil',
            'cheminCorpsVue' => "{$utilisateur->getControleur()}/profil.php",
        ]);
    }


    public static function creerDepuisFormulaire(): void
    {

        $classeCible = $_GET['classe_name'] ?? null;

        $classeCibleTest = 'App\Scoleton\Modele\DataObject\\' . $classeCible;

        if (!empty($classeCible) && !empty($_GET)) {
            if ($_GET['mdp'] != $_GET['mdp2']) {
                self::afficherErreur("Mots de passe distincts");
            } else {
                $donneesFormulaire = $_GET;
                $controleurClass = 'App\Scoleton\Controleur\\' . 'Controleur' . $classeCible;
                if (method_exists($controleurClass, 'construireDepuisFormulaire')) {
                    $objet = $controleurClass::construireDepuisFormulaire($donneesFormulaire);
                }

                $repositoryClass = 'App\Scoleton\Modele\Repository\\' . $classeCible . 'Repository';
                if (class_exists($repositoryClass)) {
                    if ($classeCible == 'Etudiant') {
                        $repository = new $repositoryClass();
                        $repository->mettreAJour($objet);
                    } else {
                        $repository = new $repositoryClass();
                        $repository->ajouter($objet);
                    }
                }
                MessageFlash::ajouter('success', "Le compte a bien été créé");
                self::afficherVue('vueGenerale.php', [
                    'objet' => $objet,
                    'titre' => 'Création réussie',
                    'cheminCorpsVue' => 'vueAccueil.php'
                ]);
            }
        } else {
            self::afficherErreur("Données manquantes pour créer l'objet ou classe cible non spécifiée.");
        }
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

    public static function afficherPageConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'vueConnexion.php'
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

    protected static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        $messagesFlash = MessageFlash::lireTousMessages();
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }
}