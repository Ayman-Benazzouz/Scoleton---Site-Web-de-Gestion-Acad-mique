<?php
namespace App\Scoleton\Controleur;

require_once __DIR__ . '/../Lib/phpmailer/src/Exception.php';
require_once __DIR__ . '/../Lib/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../Lib/phpmailer/src/SMTP.php';

use App\Scoleton\Modele\DataObject\Etudiant;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Scoleton\Modele\Repository\EtudiantRepository;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\Ecole;
use App\Scoleton\Lib\MessageFlash;


class ControleurEcole extends ControleurUtilisateur
{

    public static function afficherConnexion()
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'ecole/connexion.php'
        ]);
    }


    public static function afficherNotesEtudiant()
    {
        $codeAcces = $_GET['codeAcces'] ?? '';

        if ($codeAcces == null) {
            ControleurUtilisateur::afficherErreur("Veuillez mettre le code d'accès dans le champ dédié. Merci.");
            return;
        }

        $etudiantRepository = new EtudiantRepository();
        $etudiant = $etudiantRepository->recupererEtudiantParCodeAcces($codeAcces);

        if (!$etudiant) {
            ControleurUtilisateur::afficherErreur("Code d'accès invalide ou étudiant non trouvé.");
            return;
        }

        $idetudiant = $etudiant->getIdEtudiant();
        $notesCompetences = [];
        for ($semestre = 1; $semestre <= 4; $semestre++) {
            $notesCompetences[$semestre] = $etudiantRepository->recupererNotesCompetencesParEtudiantParSemestre($idetudiant, $semestre);
        }

        $notesRessources = $etudiantRepository->recupererNotesModulesParEtudiant($idetudiant);
        $coeffsRessources = $etudiantRepository->recupererCoeffsRessourcesParEtudiant($idetudiant);

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profil',
            'cheminCorpsVue' => 'etudiant/detailNotes.php',
            'notesCompetences' => [$idetudiant => $notesCompetences],
            'notesRessources' => [$idetudiant => $notesRessources],
            'coeffsRessources' => [$idetudiant => $coeffsRessources],
            'etudiants' => [$etudiant],
            'utilisateurRole' => 'ecole'
        ]);
    }

    public static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Ecole {
        $mdpUser = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $id_ecole = $tableauDonneesFormulaire['login'] ?? null;
        $verif_email = $tableauDonneesFormulaire['email_verifie'];
        $verif_token = $tableauDonneesFormulaire['verification_token'] ?? null;
        return new Ecole($id_ecole , $tableauDonneesFormulaire['nom'], $mdpUser,$verif_email, $verif_token);
    }

    public static function afficherFormulaireCreation() {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Creation Ecole',
            'cheminCorpsVue' => 'ecole/formulaireCreation.php'
        ]);
    }


}
