<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Administrateur;

class AdministrateurRepository extends UtilisateurRepository
{

    protected function getNomTable(): string
    {
        return 'Administrateurs';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_administrateur';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_administrateur', 'nom_administrateur', 'mdpHache'];
    }

    protected function construireDepuisTableauSQL(array $administrateurFormatTableau): Administrateur
    {
        return new Administrateur($administrateurFormatTableau['id_administrateur'],
            $administrateurFormatTableau['nom_administrateur'],
            $administrateurFormatTableau['mdpHache']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $administrateur): array
    {
        /** @var Administrateur $administrateur */
        return array(
            'id_administrateurTag' => $administrateur->getIdAdministrateur(),
            'nom_administrateurTag' => $administrateur->getNomAdministrateur(),
            'mdpHacheTag' => $administrateur->getMdpHache()
        );
    }
}