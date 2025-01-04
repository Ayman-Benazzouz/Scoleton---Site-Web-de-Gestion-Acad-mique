<?php
namespace App\Scoleton\Controleur;

require_once __DIR__ . '/../Lib/phpmailer/src/Exception.php';
require_once __DIR__ . '/../Lib/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../Lib/phpmailer/src/SMTP.php';

use App\Scoleton\Lib\ConnexionUtilisateur;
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

    public static function envoyerMessage() {
        // Récupérer et valider les paramètres
        $idEtudiant = $_GET['idetudiant'] ?? null;
        $message = $_GET['message'] ?? '';

        if (!is_numeric($idEtudiant) || $idEtudiant <= 0) {
            self::afficherErreur("Erreur : ID d'étudiant invalide.");
            return;
        }

        $mailArray = (new EtudiantRepository())->recupererAdresseEmailParId($idEtudiant);

        if (!$mailArray || !isset($mailArray['adresseMail'])) {
            self::afficherErreur("Erreur : Email non trouvé pour cet étudiant.");
            return;
        }

        $mail = $mailArray['adresseMail'];

        if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            self::afficherErreur("Erreur : L'adresse email est invalide.");
            return;
        }

        /** @var Etudiant $etudiant */
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idEtudiant);
        $nomEtudiant = $etudiant->getNom() . ' ' . $etudiant->getPrenom();

        $mailSender = new PHPMailer(true);

        $nomEcole = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        try {
            // Configurer SMTP pour Gmail
            $mailSender->isSMTP();
            $mailSender->Host       = 'smtp.gmail.com';
            $mailSender->SMTPAuth   = true;
            $mailSender->Username   = 'icivotreecole@gmail.com'; // adresse Gmail
            $mailSender->Password   = 'klnn sqdv rzqn tlkf'; // mot de passe d'application
            $mailSender->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mailSender->Port       = 587;

            // Configuration des informations de l'email
            $mailSender->CharSet = 'UTF-8';
            $mailSender->setFrom('icivotreecole@gmail.com', 'Votre École ' . $nomEcole);
            $mailSender->addAddress($mail, $nomEtudiant);

            $mailSender->isHTML(false); // Envoyer en texte brut
            $mailSender->Subject = "Message de votre école " . $nomEcole;
            $mailSender->Body    = "Bonjour $nomEtudiant,\n\n" . $message . "\n\nCordialement,\nVotre école " . $nomEcole;

            // Tenter d'envoyer l'email
            $mailSender->send();
            MessageFlash::ajouter('success', "Le mail a bien été envoyé");
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Profil',
                'cheminCorpsVue' => 'ecole/profil.php',
            ]);
        } catch (Exception $e) {
            self::afficherErreur("Erreur : Le message n'a pas pu être envoyé. PHPMailer Error: {$mailSender->ErrorInfo}");
        }
    }
}
