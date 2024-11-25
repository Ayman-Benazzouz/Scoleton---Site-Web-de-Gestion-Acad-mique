<?php

namespace App\Scoleton\Modele\Repository;

use App\Scoleton\Modele\DataObject\AbstractDataObject;
use App\Scoleton\Modele\DataObject\Ressource;
use PDO;

class RessourceRepository extends AbstractRepository
{
    protected function getNomTable(): string
    {
        return 'ressources';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id_ressource';
    }

    protected function getNomsColonnes(): array
    {
        return ['id_ressource', 'semestre', 'nom'];
    }

    protected function construireDepuisTableauSQL(array $ressourceFormatTableau): AbstractDataObject
    {
        return new Ressource(
            $ressourceFormatTableau['id_ressource'],
            $ressourceFormatTableau['semestre'],
            $ressourceFormatTableau['nom'],
        );
    }

    protected function formatTableauSQL(AbstractDataObject $ressource): array
    {
        /** @var Ressource $ressource */
        return array(
            "id_ressourceTag" => $ressource->getIdRessource(),
            "semestreTag" => $ressource->getSemestre(),
            "nomTag" => $ressource->getNom(),
        );
    }

    public function getCoefficientRessource($idRessource, $idCompetence) : int {
        $sql = "SELECT coefficient FROM CoeffsRessources WHERE id_ressource = :id_ressourceTag AND id_competence = :id_competenceTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'id_ressourceTag' => $idRessource,
            'id_competenceTag' => $idCompetence
        ];

        $pdoStatement->execute($values);

        return $pdoStatement->fetchColumn();
    }


    public function mettreAJourCoeff($idRessource,$coefficient,$idCompetence){
        $sql = "UPDATE CoeffsRessources SET coefficient  = :coefficient WHERE id_ressource = :id_ressourceTag AND id_competence = :id_competenceTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = [
            'coefficient' => $coefficient,
            'id_ressourceTag' => $idRessource,
            'id_competenceTag' => $idCompetence,
        ];

        $pdoStatement->execute($values);

    }

    public function getRessourcesParSemestre($numSemestre): array {
        $sql = "SELECT * FROM Ressources WHERE semestre = :semestreTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = ['semestreTag' => $numSemestre];
        $pdoStatement->execute($values);
        $resultat = $pdoStatement->fetchAll(PDO::FETCH_ASSOC);

        $tableau = [];
        foreach ($resultat as $ressourceFormatTableau) {
            $tableau[] = $this->construireDepuisTableauSQL($ressourceFormatTableau);
        }

        return $tableau;
    }

    public function reinitialiserCoefficients(): void {
        $sql = "TRUNCATE TABLE CoeffsRessources;
            INSERT INTO `CoeffsRessources` (`id_competence`, `id_ressource`, `coefficient`) VALUES
                (1, 'R1.01', 42),
                (1, 'R1.02', 12),
                (1, 'R1.10', 6),
                (1, 'R2.01', 20),
                (1, 'R2.02', 21),
                (1, 'R2.03', 12),
                (1, 'R2.13', 6),
                (1, 'R3.01', 15),
                (1, 'R3.02', 10),
                (1, 'R3.03', 12),
                (1, 'R3.04', 15),
                (1, 'R3.11', 8),
                (1, 'R4.A.01', 16),
                (1, 'R4.A.02', 8),
                (1, 'R4.A.10', 8),
                (1, 'R4.A.11', 8),
                (1, 'R4.B.01', 27),
                (1, 'R4.B.02', 13),
                (1, 'R4.D.01', 23),
                (1, 'R4.D.02', 17),
                (2, 'R1.01', 24),
                (2, 'R1.03', 6),
                (2, 'R1.06', 15),
                (2, 'R1.07', 15),
                (2, 'R2.01', 15),
                (2, 'R2.04', 12),
                (2, 'R2.07', 21),
                (2, 'R2.09', 12),
                (2, 'R3.01', 5),
                (2, 'R3.02', 13),
                (2, 'R3.03', 5),
                (2, 'R3.06', 5),
                (2, 'R3.08', 17),
                (2, 'R3.09', 10),
                (2, 'R3.12', 5),
                (2, 'R4.A.04', 12),
                (2, 'R4.A.05', 4),
                (2, 'R4.A.09', 4),
                (2, 'R4.A.10', 4),
                (2, 'R4.A.11', 4),
                (2, 'R4.A.12', 12),
                (2, 'R4.B.04', 18),
                (2, 'R4.B.05', 4),
                (2, 'R4.B.09', 7),
                (2, 'R4.B.10', 11),
                (2, 'R4.D.04', 20),
                (2, 'R4.D.05', 4),
                (2, 'R4.D.09', 12),
                (2, 'R4.D.10', 4),
                (3, 'R1.03', 21),
                (3, 'R1.04', 21),
                (3, 'R1.10', 12),
                (3, 'R1.11', 6),
                (3, 'R2.04', 36),
                (3, 'R2.05', 15),
                (3, 'R2.12', 6),
                (3, 'R2.13', 3),
                (3, 'R3.01', 5),
                (3, 'R3.05', 22),
                (3, 'R3.06', 18),
                (3, 'R3.09', 10),
                (3, 'R3.12', 5),
                (3, 'R4.A.01', 12),
                (3, 'R4.A.08', 28),
                (3, 'R4.B.01', 4),
                (3, 'R4.B.08', 10),
                (3, 'R4.B.10', 4),
                (3, 'R4.B.11', 11),
                (3, 'R4.B.12', 11),
                (3, 'R4.D.01', 13),
                (3, 'R4.D.08', 27),
                (4, 'R1.05', 36),
                (4, 'R1.06', 18),
                (4, 'R1.09', 6),
                (4, 'R2.06', 30),
                (4, 'R2.08', 12),
                (4, 'R2.10', 12),
                (4, 'R2.12', 6),
                (4, 'R3.01', 10),
                (4, 'R3.07', 25),
                (4, 'R3.08', 5),
                (4, 'R3.09', 5),
                (4, 'R3.10', 10),
                (4, 'R3.11', 5),
                (4, 'R4.A.03', 18),
                (4, 'R4.A.06', 6),
                (4, 'R4.A.10', 8),
                (4, 'R4.A.11', 8),
                (4, 'R4.B.03', 27),
                (4, 'R4.B.06', 6),
                (4, 'R4.B.10', 7),
                (4, 'R4.D.03', 23),
                (4, 'R4.D.06', 5),
                (4, 'R4.D.10', 12),
                (5, 'R1.02', 18),
                (5, 'R1.08', 27),
                (5, 'R1.11', 15),
                (5, 'R2.02', 3),
                (5, 'R2.03', 6),
                (5, 'R2.07', 6),
                (5, 'R2.10', 30),
                (5, 'R2.12', 6),
                (5, 'R2.13', 9),
                (5, 'R3.03', 10),
                (5, 'R3.04', 8),
                (5, 'R3.10', 18),
                (5, 'R3.11', 10),
                (5, 'R3.12', 7),
                (5, 'R3.13', 7),
                (5, 'R4.A.02', 10),
                (5, 'R4.A.09', 22),
                (5, 'R4.A.10', 4),
                (5, 'R4.A.11', 4),
                (5, 'R4.B.02', 13),
                (5, 'R4.B.09', 27),
                (5, 'R4.D.02', 4),
                (5, 'R4.D.09', 7),
                (5, 'R4.D.10', 29),
                (6, 'R1.02', 5),
                (6, 'R1.08', 11),
                (6, 'R1.09', 11),
                (6, 'R1.10', 11),
                (6, 'R1.11', 11),
                (6, 'R1.12', 11),
                (6, 'R2.02', 4),
                (6, 'R2.11', 17),
                (6, 'R2.12', 17),
                (6, 'R2.13', 11),
                (6, 'R2.14', 11),
                (6, 'R3.04', 5),
                (6, 'R3.10', 16),
                (6, 'R3.12', 8),
                (6, 'R3.13', 16),
                (6, 'R3.14', 15),
                (6, 'R4.A.01', 4),
                (6, 'R4.A.05', 13),
                (6, 'R4.A.06', 13),
                (6, 'R4.A.07', 10),
                (6, 'R4.B.01', 4),
                (6, 'R4.B.05', 13),
                (6, 'R4.B.06', 13),
                (6, 'R4.B.07', 10),
                (6, 'R4.D.01', 4),
                (6, 'R4.D.05', 13),
                (6, 'R4.D.06', 13),
                (6, 'R4.D.07', 10);";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute();
    }

    public function recupererToutesLesRessources(string $nomMatiere, ?string $semestre): array {

        $sql = "
        SELECT r.id_module, acr.nom_agregation, r.nom, r.semestre,
            IFNULL(acr.coefficient, 0) AS coef,
            IF(acr.nom_agregation IS NOT NULL, 1, 0) AS associee
        FROM Modules r
        LEFT JOIN AgrCoeffsModules acr
        ON r.id_module = acr.id_module AND acr.nom_agregation = :nomMatiere
    ";
        $params = ['nomMatiere' => $nomMatiere];

        if (!empty($semestre)) {
            $sql .= " WHERE r.semestre = :semestre";
            $params['semestre'] = $semestre;
        }

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute($params);
        return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function associerRessourceAMatiere(string $nomMatiere, string $idRessource, float $coef): void {
        $sql = "
        INSERT INTO AgrCoeffsModules (nom_agregation, id_module, coefficient)
        VALUES (:nomMatiere, :idRessource, :coef)
        ON DUPLICATE KEY UPDATE coefficient = :coef
    ";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute([
            'nomMatiere' => $nomMatiere,
            'idRessource' => $idRessource,
            'coef' => $coef
        ]);
    }

    public function dissocierRessourceDeMatiere(string $nomMatiere, string $idRessource): void {
        $sql = "
        DELETE FROM AgrCoeffsModules
        WHERE nom_agregation = :nomMatiere AND id_module = :idRessource
    ";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute([
            'nomMatiere' => $nomMatiere,
            'idRessource' => $idRessource
        ]);
    }

    public function recupererToutesLesMatieres(): array {
        $sql = "SELECT nom_agregation, parcours FROM Agregation ORDER BY nom_agregation";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        return $pdoStatement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterMatiere(string $nomMatiere, string $parcours): void {
        $sql = "INSERT INTO Agregation (nom_agregation, parcours) VALUES (:nomMatiere, :parcours)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['nomMatiere' => $nomMatiere, 'parcours' => $parcours]);
    }

    public function supprimerMatiere(string $nomMatiere): void {
        $sql = "DELETE FROM Agregation WHERE nom_agregation = (:nomMatiere)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['nomMatiere' => $nomMatiere]);
    }

    public function idModuleExiste($idModule): bool {
        $sql = "SELECT COUNT(*) FROM Modules WHERE id_module = :idModule";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['idModule' => $idModule]);
        return $pdoStatement->fetchColumn() > 0;
    }

    public function noteExiste($idEtudiant, $idModule): bool {
        $sql = "SELECT COUNT(*) FROM NotesModules WHERE id_etudiant = :idEtudiant AND id_module = :idModule";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['idEtudiant' => $idEtudiant, 'idModule' => $idModule]);
        return $pdoStatement->fetchColumn() > 0;
    }

    public function insererNote($idEtudiant, $idModule, $note): void {
        $sql = "INSERT INTO NotesModules (id_etudiant, id_module, note) VALUES (:idEtudiant, :idModule, :note)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute([
            'idEtudiant' => $idEtudiant,
            'idModule' => $idModule,
            'note' => $note
        ]);
    }


}
