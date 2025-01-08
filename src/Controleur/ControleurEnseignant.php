<?php
namespace App\Scoleton\Controleur;

use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Enseignant;

class ControleurEnseignant extends ControleurUtilisateur
{
    public static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Enseignant {
        $mdpUser = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $id_enseignant = $tableauDonneesFormulaire['login'] ?? null;
        $email = $tableauDonneesFormulaire['email'];
        $verif_email = $tableauDonneesFormulaire['email_verifie'];
        $verif_token = $tableauDonneesFormulaire['verification_token'] ?? null;
        return new Enseignant($id_enseignant , $tableauDonneesFormulaire['nom'], $mdpUser, $email, $verif_email, $verif_token);
    }
}