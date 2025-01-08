<?php
namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Enseignant;

class EnseignantRepository extends UtilisateurRepository
{

    protected function getNomTable(): string
    {
        return 'Enseignants';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_enseignant';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_enseignant', 'nom_enseignant', 'mdpHache', 'adresseMail', 'email_verifie', 'verification_token'];
    }

    protected function construireDepuisTableauSQL(array $enseignantFormatTableau): Enseignant
    {
        return new Enseignant($enseignantFormatTableau['id_enseignant'],
            $enseignantFormatTableau['nom_enseignant'],
            $enseignantFormatTableau['mdpHache'],
            $enseignantFormatTableau['adresseMail'],
            $enseignantFormatTableau['email_verifie'],
            $enseignantFormatTableau['verification_token']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $enseignant): array
    {
        /** @var Enseignant $enseignant */
        return array(
            "id_enseignantTag" => $enseignant->getIdEnseignant(),
            "nom_enseignantTag" => $enseignant->getNomEnseignant(),
            "mdpHacheTag" => $enseignant->getMdpHache(),
            "adresseMailTag" => $enseignant->getEmail(),
            "email_verifieTag" => $enseignant->getEmailVerifie(),
            "verification_tokenTag" => $enseignant->getVerificationToken()
        );
    }
}
