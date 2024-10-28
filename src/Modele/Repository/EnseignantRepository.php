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
        return ['id_enseignant', 'nom_enseignant', 'prenom_enseignant', 'mdpHache'];
    }

    protected function construireDepuisTableauSQL(array $enseignantFormatTableau): Enseignant
    {
        return new Enseignant($enseignantFormatTableau['id_enseignant'],
            $enseignantFormatTableau['nom_enseignant'],
            $enseignantFormatTableau['prenom_enseignant'],
            $enseignantFormatTableau['mdpHache']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $enseignant): array
    {
        /** @var Enseignant $enseignant */
        return array(
            "id_enseignantTag" => $enseignant->getIdEnseignant(),
            "nom_enseignant" => $enseignant->getNomEnseignant(),
            "prenom_enseignant" => $enseignant->getPrenomEnseignant(),
            "mdpHacheTag" => $enseignant->getMdpHache()
        );
    }
}