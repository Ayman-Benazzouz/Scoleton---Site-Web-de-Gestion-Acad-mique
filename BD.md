# Scoleton - Base de données

## Informations

Nom de la BD MySQL: ***SAE3A\_Q1B***

Vous pouvez retrouver les modèles EA des bases de données utilisés lors des sprints dans le même dossier que ce fichier.
Pour chaque modele nous fournissont un fichier \****.loo*** et \****.png*** .

## Techniques provenant des cours de BD utilisées

### Procédures

#### calculer\_notes\_competences

Cette procédure calcule les notes des compétences des étudiants en utilisant une moyenne pondérée basée sur les notes et coefficients des ressources. Elle stocke temporairement les résultats dans une table temporaire et insère ou met à jour ces résultats dans la table NotesCompetences. Enfin, la table temporaire est supprimée pour libérer de l'espace.

```sql
CREATE DEFINER=`marzewskia`@`%` PROCEDURE `calculer_notes_competences`() BEGIN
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
```

---

#### calculer\_notes\_agregations

Cette procédure calcule les notes d'agrégation des étudiants en combinant les notes des modules en utilisant des coefficients d'agrégation définis dans la table AgregationsModulesCoefficients.

```sql
CREATE DEFINER=`marzewskia`@`%` PROCEDURE `calculer_notes_agregations` ()   BEGIN
    CREATE TEMPORARY TABLE temp_results (
        id_etudiant INT,
        nom_agregation VARCHAR(255),
        note DECIMAL(16, 14)
    );
    INSERT INTO temp_results (id_etudiant, nom_agregation, note)
    SELECT 
        nm.id_etudiant,
        acm.nom_agregation,
        COALESCE(SUM(nm.note * acm.coefficient) / NULLIF(SUM(acm.coefficient), 0), 0) AS weighted_average
    FROM 
        NotesModules nm
    JOIN 
        AgregationsModulesCoefficients acm ON nm.id_module = acm.id_module
    JOIN 
        Modules m ON acm.id_module = m.id_module
    WHERE nm.note IS NOT NULL
    GROUP BY 
        nm.id_etudiant, acm.nom_agregation;
    INSERT INTO NotesAgregations (id_etudiant, nom_agregation, note)
    SELECT id_etudiant, nom_agregation, note
    FROM temp_results
    ON DUPLICATE KEY UPDATE note = VALUES(note);
    DROP TEMPORARY TABLE temp_results;
```

#### calculer\_notes\_agregations\_semestre

```sql
CREATE TEMPORARY TABLE temp_results (
        id_etudiant INT,
        nom_agregation VARCHAR(255),
        semestre INT,
        note DECIMAL(16, 14)
    );

    INSERT INTO temp_results (id_etudiant, nom_agregation, semestre, note)
    SELECT 
        nm.id_etudiant,
        acm.nom_agregation,
        m.semestre,
        COALESCE(SUM(nm.note * acm.coefficient) / NULLIF(SUM(acm.coefficient), 0), 0) AS weighted_average
    FROM 
        NotesModules nm
    JOIN 
        AgregationsModulesCoefficients acm ON nm.id_module = acm.id_module
    JOIN 
        Modules m ON acm.id_module = m.id_module
    GROUP BY 
        nm.id_etudiant, acm.nom_agregation, m.semestre;

    INSERT INTO NotesAgregationsSemestre (id_etudiant, nom_agregation, semestre, note)
    SELECT id_etudiant, nom_agregation, semestre, note
    FROM temp_results
    ON DUPLICATE KEY UPDATE note = VALUES(note);

    DROP TEMPORARY TABLE temp_results;
```

Cette procédure calcule les notes d'agrégation au niveau des semestres pour chaque étudiant en sommant les résultats agrégés des modules du semestre concerné.

#### remplir\_avis\_poursuite\_etudes

```sql
DELETE FROM AvisPoursuiteEtudesEtudiants;

    INSERT INTO AvisPoursuiteEtudesEtudiants (id_etudiant, nom_poursuite, nom_agregation, avis)
    SELECT 
        na.id_etudiant,
        sp.nom_poursuite,
        na.nom_agregation,
        sp.avis
    FROM 
        NotesAgregations na
    JOIN 
        SeuilsAvisPDF sp
    ON 
        na.note >= sp.note_min AND na.note < sp.note_max;
```

Cette procédure génère les avis de poursuite d'études pour chaque étudiant en fonction des seuils définis dans SeuilsAvisPDF et des notes agrégées calculées. Les résultats sont stockés ou mis à jour dans une table AvisPoursuiteEtudes.

---

### Triggers

#### tr\_after\_insert\_PoursuiteEtudes

Ce trigger s'active après l'insertion d'un nouvel enregistrement dans la table PoursuiteEtudes et insère six enregistrements dans la table SeuilsAvisPDF, chacun ayant une id\_Competence allant de 1 à 6, avec le nom de la poursuite provenant de la nouvelle ligne insérée et une valeur de seuil initiale de 0.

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

#### Triggers liés à AgregationsModulesCoefficients

##### trg\_calculer\_NotesAgregations\_si\_AgrCoeffsModules\_insert

##### trg\_calculer\_NotesAgregations\_si\_AgrCoeffsModules\_update

##### trg\_calculer\_NotesAgregations\_si\_AgrCoeffsModules\_delete

Ces triggers s'activent respectivement après l'insertion, la mise à jour ou la suppression dans la table AgregationsModulesCoefficients. Ils appellent les procédures `calculer_notes_agregations` et `calculer_notes_agregations_semestre` pour recalculer les notes d'agrégation et les notes agrégées au niveau des semestres.

```sql
CREATE TRIGGER `trg_calculer_NotesAgregations_si_AgrCoeffsModules_insert` AFTER INSERT ON `AgregationsModulesCoefficients`
 FOR EACH ROW BEGIN
    CALL calculer_notes_agregations;
    CALL calculer_notes_agregations_semestre;
END
```

---

#### Triggers liés à CoefficientsModules

##### trg\_calculer\_notes\_competences\_si\_coeff\_module\_insert

##### trg\_calculer\_notes\_competences\_si\_coeff\_module\_update

##### trg\_calculer\_notes\_competences\_si\_coeff\_module\_delete

Ces triggers s'activent après une insertion, une mise à jour ou une suppression dans la table CoefficientsModules. Ils appellent la procédure `calculer_notes_competences` pour mettre à jour les notes des compétences.

```sql
CREATE TRIGGER `trg_calculer_notes_competences_si_coeff_module_insert` AFTER INSERT ON `CoefficientsModules`
 FOR EACH ROW BEGIN
    CALL calculer_notes_competences;
END
```

---

#### Triggers liés à NotesModules

##### trg\_calculer\_NotesAgregations\_si\_NotesModules\_insert

##### trg\_calculer\_NotesAgregations\_si\_NotesModules\_update

##### trg\_calculer\_NotesAgregations\_si\_NotesModules\_delete

Ces triggers s'activent après une insertion, une mise à jour ou une suppression dans la table NotesModules. Ils appellent les procédures `calculer_notes_agregations` et `calculer_notes_agregations_semestre` pour mettre à jour les notes agrégées.

```sql
CREATE TRIGGER `trg_calculer_NotesAgregations_si_NotesModules_insert` AFTER INSERT ON `NotesModules`
 FOR EACH ROW BEGIN
    CALL calculer_notes_agregations;
    CALL calculer_notes_agregations_semestre;
END
```

##### trg\_calculer\_notes\_competences\_si\_note\_module\_insert

##### trg\_calculer\_notes\_competences\_si\_note\_module\_update

##### trg\_calculer\_notes\_competences\_si\_note\_module\_delete

Ces triggers s'activent après une insertion, une mise à jour ou une suppression dans la table NotesModules. Ils appellent la procédure `calculer_notes_competences` pour recalculer les notes des compétences des étudiants.

```sql
CREATE TRIGGER `trg_calculer_notes_competences_si_note_module_insert` AFTER INSERT ON `NotesModules`
 FOR EACH ROW BEGIN
    CALL calculer_notes_competences;
END
```

---

#### Triggers liés à SeuilsAvisPDF

##### trg\_seuilsavispdf\_insert

##### trg\_seuilsavispdf\_update

##### trg\_seuilsavispdf\_delete

Ces triggers s'activent après une insertion, une mise à jour ou une suppression dans la table SeuilsAvisPDF. Ils appellent la procédure `remplir_avis_poursuite_etudes` pour recalculer les avis de poursuite d'études en fonction des nouvelles données de seuils.

```sql
CREATE TRIGGER `trg_seuilsavispdf_insert` AFTER INSERT ON `SeuilsAvisPDF`
 FOR EACH ROW BEGIN
    CALL remplir_avis_poursuite_etudes;
END
```

