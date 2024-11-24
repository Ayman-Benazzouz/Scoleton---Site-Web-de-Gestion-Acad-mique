<?php
namespace App\Scoleton\Controleur;

use App\Scoleton\Lib\ConnexionUtilisateur;
use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Etudiant;
use App\Scoleton\Modele\Repository\EtudiantRepository;

class ControleurEtudiant extends ControleurUtilisateur
{
    public static function afficherConnexion() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'etudiant/connexion.php'
        ]);
    }

    public static function connecter() : void {
        $id = $_GET['id'];
        if (isset($id)) {
            /** @var Etudiant $utilisateur */
            $utilisateur = (new EtudiantRepository())->recupererParClePrimaire($id);
            if (isset($utilisateur)) {
                ConnexionUtilisateur::connecter($id);
                MessageFlash::ajouter('success', "L'utilisateur a bien été connecté");
                $loginURL = rawurlencode($id);
                self::redirectionVersURL("controleurFrontal.php?controleur=" . $utilisateur->getControleur() . "&action=afficherProfil&id=$loginURL");
                return;
            } else {
                MessageFlash::ajouter('warning', "Login inconnu");
            }
        } else {
            MessageFlash::ajouter('danger', "Login manquant");
        }
        self::redirectionVersURL("controleurFrontal.php?controleur=utilisateur&action=afficherAccueil");
    }

    public static function afficherProfil($idetudiant) {
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idetudiant);

        $notesCompetences = [];
        for ($semestre = 1; $semestre <= 4; $semestre++) {
            $notesCompetences[$semestre] = (new EtudiantRepository())->recupererNotesCompetencesParEtudiantParSemestre($idetudiant, $semestre);
        }

        $notesRessources = (new EtudiantRepository())->recupererNotesModulesParEtudiant($idetudiant);
        $coeffsRessources = (new EtudiantRepository())->recupererCoeffsRessourcesParEtudiant($idetudiant);

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profil',
            'cheminCorpsVue' => 'etudiant/detailNotes.php',
            'notesCompetences' => [$idetudiant => $notesCompetences],
            'notesRessources' => [$idetudiant => $notesRessources],
            'coeffsRessources' => [$idetudiant => $coeffsRessources],
            'etudiants' => [$etudiant],
        ]);
    }

    public static function genererCode($idetudiant) {
        $code = (new EtudiantRepository())->genererCodeAcces($idetudiant);
        MessageFlash::ajouter('success', "Le code d'accès généré est $code");
        self::redirectionVersURL("controleurFrontal.php?controleur=etudiant&action=afficherProfil&id=$idetudiant");
    }

    public static function creerAvisPDF($id): void
    {
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($id);
        self::afficherVue('vueGenerale.php', [
            'titre' => "Génération PDF",
            'cheminCorpsVue' => 'etudiant/generationPDF.php',
            'etudiant' => $etudiant
        ]);
    }

    public static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Etudiant {
        $mdp = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $id_etudiant = $tableauDonneesFormulaire['id'] ?? null;
        return new Etudiant($id_etudiant, $tableauDonneesFormulaire['codenip'], 'M.', $tableauDonneesFormulaire['nom'], $tableauDonneesFormulaire['prenom'], $mdp, $tableauDonneesFormulaire['parcours'], $tableauDonneesFormulaire['cursus'], $tableauDonneesFormulaire['bac']);
    }
}