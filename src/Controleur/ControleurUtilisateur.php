<?php

namespace App\Scoleton\Controleur;
use App\Scoleton\Lib\ConnexionUtilisateur;
use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Utilisateur;
use App\Scoleton\Modele\Repository\EtudiantRepository;
use App\Scoleton\Modele\Repository\UtilisateurRepository;
use App\Scoleton\Lib\EmailServiceVerification;


abstract class ControleurUtilisateur
{
    public static function afficherConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => "{$_REQUEST['controleur']}/connexion.php"
        ]);
    }

    public static function connecter(): void {
        $id = $_REQUEST['id'] ?? null;
        $mdp = $_REQUEST['mdp'] ?? null;
        $controleur = $_REQUEST['controleur'] ?? null;

        if (isset($id, $mdp)) {
            /** @var Utilisateur $utilisateur */
            $utilisateur = UtilisateurRepository::recupererUtilisateurParClePrimaire($controleur, $id);
            if ($utilisateur) {
                if ($controleur != 'administrateur' && $utilisateur->getEmailVerifie() != 1) {
                    MessageFlash::ajouter('danger', "Veuillez vérifier votre email");
                } else {
                    // Vérifier le mot de passe
                    if (MotDePasse::verifier($mdp, $utilisateur->getMdpHache())) {
                        ConnexionUtilisateur::connecter($id);
                        MessageFlash::ajouter('success', "L'utilisateur a bien été connecté");

                        // Redirection vers le profil
                        $loginURL = rawurlencode($id);
                        self::redirectionVersURL("controleurFrontal.php?controleur=" . $utilisateur->getControleur() . "&action=afficherProfil&id=$loginURL");
                        return;
                    } else {
                        MessageFlash::ajouter('warning', "Mot de passe incorrect");
                    }
                }
            } else {
                MessageFlash::ajouter('warning', "Login inconnu");
            }
        } else {
            MessageFlash::ajouter('danger', "Login et/ou mot de passe manquant");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=utilisateur&action=afficherAccueil");
    }


    public static function deconnecter() {
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter('success', "L'utilisateur a bien été déconnecté");
        self::redirectionVersURL("controleurFrontal.php?controleur=utilisateur&action=afficherAccueil");
    }

    public static function afficherProfil() {
        if (ConnexionUtilisateur::estUtilisateur($_REQUEST['id'])) {
            /** @var Utilisateur $utilisateur */
            $utilisateur = UtilisateurRepository::recupererUtilisateurParClePrimaire($_REQUEST['controleur'], $_REQUEST['id']);
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Profil',
                'utilisateur' => $utilisateur,
                'cheminCorpsVue' => "{$utilisateur->getControleur()}/profil.php",
            ]);
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
    }

    public static function afficherFormulaireCreation() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Creation Compte',
            'cheminCorpsVue' => "{$_REQUEST['controleur']}/formulaireCreation.php"
        ]);
    }

    public static function creerDepuisFormulaire(): void
    {

        $classeCible = $_GET['classe_name'] ?? null;

        if (!empty($classeCible) && !empty($_GET)) {
            if ($_GET['mdp'] !== $_GET['mdp2']) {
                self::afficherErreur("Mots de passe distincts");
            } else {
                $donneesFormulaire = $_GET;

                // Génération d'un token de vérification
                $donneesFormulaire['verification_token'] = bin2hex(random_bytes(16));
                $donneesFormulaire['email_verifie'] = 0;

                $controleurClass = 'App\Scoleton\Controleur\\' . 'Controleur' . $classeCible;
                if (method_exists($controleurClass, 'construireDepuisFormulaire')) {
                    $objet = $controleurClass::construireDepuisFormulaire($donneesFormulaire);
                }
                $repositoryClass = 'App\Scoleton\Modele\Repository\\' . $classeCible . 'Repository';
                if ($repositoryClass == 'App\Scoleton\Modele\Repository\EtudiantRepository') {
                    $repository = new $repositoryClass();
                    $repository->mettreAJour($objet);
                }
                elseif(class_exists($repositoryClass)) {
                    $repository = new $repositoryClass();
                    $repository->ajouter($objet);
                }


                $repository = new $repositoryClass();
                $user = $repository->trouverParToken($objet->getVerificationToken());

                $methodName = 'getId' . ucfirst($classeCible);

                if (method_exists($user, $methodName)) {
                    $id = $user->$methodName();
                }
                // Envoi d'email de vérification
                EmailServiceVerification::envoyerVerificationEmail(
                    $donneesFormulaire['email'],
                    $donneesFormulaire['verification_token'],
                    $classeCible,
                    $id
                );

                self::afficherVue('vueGenerale.php', [
                    'objet' => $objet,
                    'titre' => 'Création réussie',
                    'cheminCorpsVue' => 'vueAccueil.php',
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
        $etudiants = (new EtudiantRepository())->recuperer();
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
            'titre' => 'Erreur',
            'cheminCorpsVue' => 'erreur.php',
            'messageErreur' => $messageErreur
        ]);
    }

    protected static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        $messagesFlash = MessageFlash::lireTousMessages();
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

    public static function verifierEmail(): void
    {
        $token = $_GET['token'] ?? null;
        $classeCible = $_GET['classe'];

        if ($token) {
            $repositoryClass = 'App\Scoleton\Modele\Repository\\' . $classeCible . 'Repository';
            $repository = new $repositoryClass();
            $Utilisateur = $repository->trouverParToken($token); // Trouver l'utilisateur avec le token

            if ($Utilisateur) {
                $Utilisateur->setEmailVerifie(1);
                $repository->mettreAJour($Utilisateur); // Mettre à jour l'état de vérification dans la base
                MessageFlash::ajouter('success', "Votre mail à bien été vérifié");
                self::afficherVue('vueGenerale.php', [
                    'titre' => 'Email vérifié',
                    'cheminCorpsVue' => 'vueAccueil.php',
                ]);

            } else {
                self::afficherErreur("Token invalide.");
            }
        } else {
            self::afficherErreur("Aucun token fourni.");
        }
    }


}