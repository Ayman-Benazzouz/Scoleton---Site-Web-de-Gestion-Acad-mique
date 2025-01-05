<?php
namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Ecole;

class EcoleRepository extends UtilisateurRepository
{

    protected function getNomTable(): string
    {
        return 'Ecoles';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_ecole';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_ecole', 'nom_ecole', 'mdpHache', 'email_verifie', 'verification_token'];
    }

    protected function construireDepuisTableauSQL(array $ecoleFormatTableau): Ecole
    {
        return new Ecole($ecoleFormatTableau['id_ecole'],
            $ecoleFormatTableau['nom_ecole'],
            $ecoleFormatTableau['mdpHache'],
            $ecoleFormatTableau['email_verifie'],
            $ecoleFormatTableau['verification_token']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $ecole): array
    {
        /** @var Ecole $ecole */
        return array(
            "id_ecoleTag" => $ecole->getIdEcole(),
            "nom_ecoleTag" => $ecole->getNomEcole(),
            "mdpHacheTag" => $ecole->getMdpHache(),
            "email_verifieTag" => $ecole->getEmailVerified(),
            "verification_tokenTag" => $ecole->getVerificationToken()
        );
    }




}