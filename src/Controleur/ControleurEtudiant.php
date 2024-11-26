<?php
namespace App\Scoleton\Controleur;

use App\Scoleton\Lib\ConnexionUtilisateur;
use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Etudiant;
use App\Scoleton\Modele\Repository\EtudiantRepository;



class ControleurEtudiant extends ControleurUtilisateur
{
    public static function afficherConnexion()
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'etudiant/connexion.php'
        ]);
    }

    public static function afficherFormulaireCreation()
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Creation etudiant',
            'cheminCorpsVue' => 'etudiant/formulaireCreation.php'
        ]);
    }

    public static function connecter(): void
    {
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

    public static function afficherProfil($idetudiant)
    {
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($idetudiant);

        $notesCompetences = [];
        for ($semestre = 1; $semestre <= 4; $semestre++) {
            $notesCompetences[$semestre] = (new EtudiantRepository())->recupererNotesCompetencesParEtudiantParSemestre($idetudiant, $semestre);
        }

        $notesRessources = (new EtudiantRepository())->recupererNotesRessourcesParEtudiant($idetudiant);
        $coeffsRessources = (new EtudiantRepository())->recupererCoeffsRessourcesParEtudiant($idetudiant);

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Profil',
            'cheminCorpsVue' => 'etudiant/profil.php',
            'notesCompetences' => [$idetudiant => $notesCompetences],
            'notesRessources' => [$idetudiant => $notesRessources],
            'coeffsRessources' => [$idetudiant => $coeffsRessources],
            'etudiants' => [$etudiant],
        ]);
    }

    public static function genererCode($idetudiant)
    {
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

    public static function construireDepuisFormulaire(array $tableauDonneesFormulaire): AbstractDataObject
    {
        $codeNip = $tableauDonneesFormulaire['codeNip'] ?? null;

        $id_etudiant = (new EtudiantRepository())->recupererIdParcodeNip($codeNip);
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($id_etudiant['id_etudiant']);

        $prenom = $etudiant->getPrenom();
        $nom = $etudiant->getNom();
        $email = $tableauDonneesFormulaire['email'];

        var_dump($prenom, $nom, $email);
        $result = self::verifierFormatEmail($email, $prenom, $nom);
        var_dump($result);

        if (!self::verifierFormatEmail($email, $prenom, $nom)) {
            MessageFlash::ajouter('warning', "L'email $email n'est pas valide");
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Creation etudiant',
                'cheminCorpsVue' => 'etudiant/formulaireCreation.php'
            ]);
        }

        //$mailV2 = mb_convert_encoding($email, 'UTF-8', 'auto');
        //self::verifierEmail($mailV2, $etudiant->getIdEtudiant());



        $mdp = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);

        $etudiant->setMdpHache($mdp);
        $etudiant->setEmail($email);
        return $etudiant;
    }


    private static function verifierFormatEmail(string $email, string $prenom, string $nom): bool
    {
        $prenom = strtolower(trim(str_replace([' ', 'é'], ['', 'e'], $prenom)));
        $nom = strtolower(trim(str_replace([' ', 'é'], ['', 'e'], $nom)));
        $email = strtolower(trim(str_replace([' ', 'é'], ['', 'e'], $email)));

        $pattern = "/^" . preg_quote($prenom, '/') . "\." . preg_quote($nom, '/') . "@etu\.umontpellier\.fr$/";

        return preg_match($pattern, $email) === 1;
    }



    public static function verifierEmail(string $email, int $id_etudiant): bool
    {
        $cleSecrete = 'slknzapndpnand';
        $jeton = self::genererJetonPourEmail($email,$cleSecrete);
        self::envoyerEmailDeValidation($email, $jeton);

        if (isset($_GET['token'])) {
            $jeton = $_GET['token'];

            if (self::verifierJetonEmail($jeton,$cleSecrete)) {
                echo "Adresse e-mail validée avec succès.";
                return true;
            } else {
                echo "Lien de validation invalide ou expiré.";
                return false;
            }
        } else {
            echo "Aucun jeton fourni.";
            return false;
        }
    }


}