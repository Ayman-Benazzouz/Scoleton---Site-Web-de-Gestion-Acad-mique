<?php
namespace App\Scoleton\Controleur;

use App\Scoleton\Lib\MessageFlash;
use App\Scoleton\Lib\MotDePasse;
use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\Repository\EtudiantRepository;

class ControleurEtudiant extends ControleurUtilisateur
{
    public static function genererCode($idetudiant) {
        if (ConnexionUtilisateur::verificationUtilisateur("etudiant")) {
            $code = (new EtudiantRepository())->genererCodeAcces($idetudiant);
            MessageFlash::ajouter('success', "Le code d'accès généré est $code");
            self::redirectionVersURL("controleurFrontal.php?controleur=etudiant&action=afficherProfil&id=$idetudiant");
        } else {
            self::afficherErreur("Vous n'avez pas les droits pour accéder à cette page");
        }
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
        $verif_email = $tableauDonneesFormulaire['email_verifie'];
        $verif_token = $tableauDonneesFormulaire['verification_token'] ?? null;
        $id_etudiant = (new EtudiantRepository())->recupererIdParcodeNip($codeNip);
        $etudiant = (new EtudiantRepository())->recupererParClePrimaire($id_etudiant['id_etudiant']);

        $prenom = $etudiant->getPrenom();
        $nom = $etudiant->getNom();
        $email = $tableauDonneesFormulaire['email'];


        if (!self::verifierFormatEmail($email, $prenom, $nom)) {
            MessageFlash::ajouter('warning', "L'email $email n'est pas valide");
            self::afficherVue('vueGenerale.php', [
                'titre' => 'Creation etudiant',
                'cheminCorpsVue' => 'etudiant/formulaireCreation.php'
            ]);
        }


        $mdp = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $etudiant->setEmailVerifie($verif_email);
        $etudiant->setVerificationToken($verif_token);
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






}