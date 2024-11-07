<?php
namespace App\Scoleton\Controleur;

use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Enseignant;

class ControleurEnseignant extends ControleurUtilisateur
{
    public static function afficherConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'enseignant/connexion.php'
        ]);
    }

    public static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Enseignant {
        $mdpUser = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $id_enseignant = 2000;
        return new Enseignant($id_enseignant , $tableauDonneesFormulaire['nom'], $mdpUser);
    }

    public static function afficherFormulaireCreation() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Creation Enseignant',
            'cheminCorpsVue' => 'enseignant/formulaireCreation.php'
        ]);
    }
}