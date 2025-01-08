<?php

namespace App\Scoleton\Lib;

use App\Scoleton\Modele\DataObject\Enseignant;
use App\Scoleton\Modele\DataObject\Utilisateur;
use App\Scoleton\Modele\HTTP\Session;
use App\Scoleton\Modele\Repository\UtilisateurRepository;

class ConnexionUtilisateur
{
    // L'utilisateur connecté sera enregistré en session associé à la clé suivante
    private static string $cleConnexion = "_utilisateurConnecte";

    public static function connecter(string $loginUtilisateur): void
    {
        Session::getInstance()->enregistrer(self::$cleConnexion, $loginUtilisateur);
    }

    public static function estConnecte(): bool
    {
        return Session::getInstance()->contient(self::$cleConnexion);
    }

    public static function deconnecter(): void
    {
        Session::getInstance()->supprimer(self::$cleConnexion);
    }

    public static function getLoginUtilisateurConnecte(): ?string
    {
        if (self::estConnecte()) {
            return Session::getInstance()->lire(self::$cleConnexion);
        }
        return null;
    }

    public static function estUtilisateur($login): bool {
        if (self::estConnecte() && self::getLoginUtilisateurConnecte() === $login) {
            return true;
        }
        return false;
    }

    public static function verificationUtilisateur(string $types): bool {
        if (self::estConnecte()) {
            /** @var Utilisateur $utilisateur */
            $typesAutorises = explode('|', $types);
            foreach ($typesAutorises as $type) {
                $utilisateur = UtilisateurRepository::recupererUtilisateurParClePrimaire($type, self::getLoginUtilisateurConnecte());
                if ($utilisateur) {
                    return true;
                }
            }
            return false;
        }
        return false;
    }
}