<?php
namespace App\Scoleton\Modele\DataObject;

class Enseignant extends Utilisateur
{
    protected ?int $id_utilisateur;
    private String $email;
    private int $email_verifie;
    private string $verification_token;
    public function __construct(?int $id_utilisateur, $nom_enseignant, $mdpHache, $email, $email_verifie, $verification_token) {
        $this->id_utilisateur = $id_utilisateur;
        $this->nom_utilisateur = $nom_enseignant;
        $this->mdpHache = $mdpHache;
        $this->email = $email;
        $this->email_verifie = $email_verifie;
        $this->verification_token = $verification_token;
    }

    public function getIdEnseignant() : ?int {
        return $this->id_utilisateur;
    }

    public function setIdEnseignant($id_utilisateur) : void {
        $this->id_utilisateur = $id_utilisateur;
    }

    public function getNomEnseignant() : string {
        return $this->nom_utilisateur;
    }

    public function setNomEnseignant($nom_enseignant) : void {
        $this->nom_utilisateur = $nom_enseignant;
    }

    public function getMdpHache() : string {
        return $this->mdpHache;
    }

    public function setMdpHache($mdpHache): void {
        $this->mdpHache = $mdpHache;
    }

    public function getControleur(): string
    {
        return "enseignant";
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