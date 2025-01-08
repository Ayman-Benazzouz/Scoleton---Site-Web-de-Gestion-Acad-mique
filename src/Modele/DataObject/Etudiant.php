<?php
namespace App\Scoleton\Modele\DataObject;

class Etudiant extends Utilisateur
{
    private int $code_nip;
    private string $civilite;
    private string $prenom_etudiant;
    private string $parcours;
    private string $cursus;
    private string $bac;
    private string $email;
    private int $email_verifie;
    private string $verification_token;
    public function __construct(int $id_etudiant, int $codenip, string $civilite, string $nom_etudiant, string $prenom_etudiant, string $mdpHache, string $parcours, string $cursus, string $bac, String $email, int $email_verifie,  string $verification_token) {
        $this->id_utilisateur = $id_etudiant;
        $this->code_nip = $codenip;
        $this->civilite = $civilite;
        $this->nom_utilisateur = $nom_etudiant;
        $this->prenom_etudiant = $prenom_etudiant;
        $this->mdpHache = $mdpHache;
        $this->parcours = $parcours;
        $this->cursus = $cursus;
        $this->bac = $bac;
        $this->email = $email;
        $this->email_verifie = $email_verifie;
        $this->verification_token = $verification_token;
    }

    public function getIdEtudiant(): int
    {
        return $this->id_utilisateur;
    }

    public function setIdEtudiant(int $id_etudiant): void
    {
        $this->id_utilisateur = $id_etudiant;
    }

    public function getCodeNip(): int
    {
        return $this->code_nip;
    }

    public function setCodeNip(int $code_nip): void
    {
        $this->code_nip = $code_nip;
    }

    public function getCivilite(): string
    {
        return $this->civilite;
    }

    public function setCivilite(string $civilite): void
    {
        $this->civilite = $civilite;
    }

    public function getNom(): string
    {
        return $this->nom_utilisateur;
    }

    public function setNom(string $nom_etudiant): void
    {
        $this->nom_utilisateur = $nom_etudiant;
    }

    public function getPrenom(): string
    {
        return $this->prenom_etudiant;
    }

    public function setPrenom(string $prenom_etudiant): void
    {
        $this->prenom_etudiant = $prenom_etudiant;
    }

    public function getMdpHache() : string {
        return $this->mdpHache;
    }

    public function setMdpHache($mdpHache): void {
        $this->mdpHache = $mdpHache;
    }

    public function getParcours(): string
    {
        return $this->parcours;
    }

    public function setParcours(string $parcours): void
    {
        $this->parcours = $parcours;
    }

    public function getCursus(): string
    {
        return $this->cursus;
    }

    public function setCursus(string $cursus): void
    {
        $this->cursus = $cursus;
    }

    public function getBac(): string
    {
        return $this->bac;
    }

    public function setBac(string $bac): void
    {
        $this->bac = $bac;
    }

    public function getControleur(): string
    {
        return "etudiant";
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getVerificationToken(): string
    {
        return $this->verification_token;
    }

    public function setVerificationToken(string $verification_token): void
    {
        $this->verification_token = $verification_token;
    }

    public function getEmailVerifie(): int
    {
        return $this->email_verifie;
    }

    public function setEmailVerifie(int $email_verifie): void
    {
        $this->email_verifie = $email_verifie;
    }



}