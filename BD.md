# Scoleton - Base de données

## Informations
Nom de la BD MySQL: ***SAE3A_Q1B***

Vous pouvez retrouver les modèles EA des bases de données utilisés lors des sprints dans le même dossier que ce fichier.
Pour chaque modele nous fournissont un fichier ****.loo*** et ****.png*** .

## Techniques provenant des cours de BD utilisées

### Procédures

#### calculer_notes_competences

Cette procédure calcule les notes des compétences des étudiants en utilisant une moyenne pondérée basée sur les notes et 
coefficients des ressources. Elle stocke temporairement les résultats dans une table temporaire et insère ou met à jour 
ces résultats dans la table NotesCompetences. Enfin, la table temporaire est supprimée pour libérer de l'espace.

```sql
DELIMITER $$
CREATE DEFINER=`marzewskia`@`%` PROCEDURE `calculer_notes_competences`()
BEGIN
    CREATE TEMPORARY TABLE temp_results (
        id_etudiant INT,
        id_competence INT,
        semestre INT,
        note DECIMAL(16, 14)
    );

    INSERT INTO temp_results (id_etudiant, id_competence, semestre, note)
    SELECT 
        nr.id_etudiant,
        cr.id_competence,
        r.semestre,
        SUM(nr.note * cr.coefficient) / NULLIF(SUM(cr.coefficient), 0) AS weighted_average
    FROM 
        NotesRessources nr
    JOIN 
        CoeffsRessources cr ON nr.id_ressource = cr.id_ressource
    JOIN 
        Ressources r ON cr.id_ressource = r.id_ressource
    GROUP BY 
        nr.id_etudiant, cr.id_competence, r.semestre;

    INSERT INTO NotesCompetences (id_etudiant, id_competence, semestre, note)
    SELECT id_etudiant, id_competence, semestre, note
    FROM temp_results
    ON DUPLICATE KEY UPDATE note = VALUES(note);

    DROP TEMPORARY TABLE temp_results;
END$$
DELIMITER ;
```

---

### Triggers

#### tr_after_insert_PoursuiteEtudes

Ce trigger s'active après l'insertion d'un nouvel enregistrement dans la table PoursuiteEtudes et insère six 
enregistrements dans la table SeuilsAvisPDF, chacun ayant une id_Competence allant de 1 à 6, avec le nom de la 
poursuite provenant de la nouvelle ligne insérée et une valeur de seuil initiale de 0.

```sql
CREATE TRIGGER `tr_after_insert_PoursuiteEtudes` AFTER INSERT ON `PoursuiteEtudes`
 FOR EACH ROW BEGIN
  DECLARE i INT DEFAULT 1;

  WHILE i <= 6 DO
    INSERT INTO SeuilsAvisPDF (id_Competence, nomPoursuite, valeurSeuil)
    VALUES (i, NEW.nomPoursuite, 0);
    SET i = i + 1;
  END WHILE;
END
```
---

#### trg_calculer_notes_competences_si_coeff_ressource_insert

Ce trigger s'active après chaque insertion dans la table CoeffsRessources et appelle la procédure 
calculer_notes_competences pour recalculer les notes des compétences des étudiants en fonction des nouvelles données 
de coefficients. 

```sql
CREATE TRIGGER `trg_calculer_notes_competences_si_coeff_ressource_insert` AFTER INSERT ON `CoeffsRessources`
 FOR EACH ROW BEGIN
    CALL calculer_notes_competences;
END
```

Il existe aussi:
#### trg_calculer_notes_competences_si_coeff_ressource_update
#### trg_calculer_notes_competences_si_coeff_ressource_delete
Qui font exactement la meme chose mais pour les actions update et delete.

---

#### trg_calculer_notes_competences_si_note_ressource_insert

Ce trigger est similaire aux précédents mais s'active après une insertion dans la table NotesRessources

```sql
CREATE TRIGGER `trg_calculer_notes_competences_si_note_ressource_insert` AFTER INSERT ON `NotesRessources`
 FOR EACH ROW BEGIN
    CALL calculer_notes_competences;
END
```

Il existe aussi:
#### trg_calculer_notes_competences_si_note_ressource_update
#### trg_calculer_notes_competences_si_note_ressource_delete
Qui font exactement la meme chose mais pour les actions update et delete.

---

Remarque : Nous avons essayé de regrouper les triggers en créant un seul trigger par table avec la syntaxe:
```sql
INSERT OR UPDATE OR DELETE
```
mais cela n’a pas fonctionné.




