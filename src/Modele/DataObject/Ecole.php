<?php
namespace App\Scoleton\Modele\DataObject;

class Ecole extends Utilisateur
{

    protected ?int $id_utilisateur; // Propriété peut être null
    protected string $nom_utilisateur;
    protected string $mdpHache;
    protected int $email_verifie;
    protected string $verification_token;


    public function __construct(?int $id_utilisateur, string $nom_utilisateur, string $mdpHache, int $email_verifie,  string $verification_token) {
        $this->id_utilisateur = $id_utilisateur; // Peut être null
        $this->nom_utilisateur = $nom_utilisateur;
        $this->mdpHache = $mdpHache;
        $this->verification_token = $verification_token;
        $this->email_verifie = $email_verifie;
    }

    public function getIdEcole() : ?int {
        return $this->id_utilisateur;
    }

    public function setIdEcole($id_ecole) : void {
        $this->id_utilisateur = $id_ecole;
    }

    public function getNomEcole() : string {
        return $this->nom_utilisateur;
    }

    public function setNomEcole($nom_ecole) : void {
        $this->nom_utilisateur = $nom_ecole;
    }

    public function getMdpHache() : string {
        return $this->mdpHache;
    }

    public function setMdpHache($mdpHache): void {
        $this->mdpHache = $mdpHache;
    }

    public function getControleur(): string
    {
        return "ecole";
    }
    public function getVerificationToken(): string
    {
        return $this->verification_token;
    }

    public function setVerificationToken(string $token): void
    {
        $this->verification_token = $token;
    }

    public function getEmailVerified(): int
    {
        return $this->email_verifie;
    }

    public function setEmailVerified(bool $emailVerified): void
    {
        $this->email_verifie = $emailVerified;
    }

    public function __toString(): string {
        return "Utilisateur: {$this->nom_utilisateur}";
    }
}