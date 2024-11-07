<?php
use App\Scoleton\Modele\DataObject\Etudiant;

/**
 * @var Etudiant[] $etudiants
 */
?>

<style> /* ne marche plus quand on l'ajoute a style.css, a revoir */
    #listeEtudiants th {
        cursor: pointer;
        position: relative;
    }
    #listeEtudiants th::after {
        content: '\25B2';
        position: absolute;
        right: 8px;
        opacity: 0.5;
    }
    #listeEtudiants th.asc::after {
        content: '\25B2';
        opacity: 1;
    }
    #listeEtudiants th.desc::after {
        content: '\25BC';
        opacity: 1;
    }
</style>

<form id="formulaireSelectionEtudiants" method="get" action="../web/controleurFrontal.php" style="width: 100%;">
    <input type="hidden" name="controleur" value="administrateur">
    <input type="hidden" name="action" value="afficherProfilsEtudiants">
    <table id="listeEtudiants">
        <thead>
        <tr>
            <th>Sélectionner</th>
            <th onclick="trierTable(1)">Code NIP</th>
            <th onclick="trierTable(2)">Civilité</th>
            <th onclick="trierTable(3)">Nom</th>
            <th onclick="trierTable(4)">Prénom</th>
            <th onclick="trierTable(5)">Parcours</th>
        </tr>
        </thead>
        <tbody>
        <input type="hidden" name="etudiants_selectionnes[]" value= "999999999">
        <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <td>
                    <input type="checkbox" name="etudiants_selectionnes[]" value="<?= htmlspecialchars($etudiant['id_etudiant']) ?>">
                </td>
                <td><?= htmlspecialchars($etudiant['code_nip']) ?></td>
                <td><?= htmlspecialchars($etudiant['civilite'] ?? '') ?></td>
                <td><?= htmlspecialchars($etudiant['nom'] ?? '') ?></td>
                <td><?= htmlspecialchars($etudiant['prenom'] ?? '') ?></td>
                <td><?= htmlspecialchars($etudiant['parcours'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <button type="submit" class="btn-primary">Valider la sélection</button>
</form>

<script>
    function trierTable(n) {
        var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
        table = document.getElementById("listeEtudiants");
        switching = true;
        dir = "asc";

        // enlever toutes les classes des elements th
        var headers = table.getElementsByTagName("TH");
        for (i = 0; i < headers.length; i++) {
            headers[i].classList.remove("asc", "desc");
        }

        // ajout de la direction au header cliqué
        headers[n].classList.add(dir);

        while (switching) {
            switching = false;
            rows = table.rows;
            for (i = 1; i < (rows.length - 1); i++) { // boucle pour toutes les lignes du tableau
                shouldSwitch = false;
                x = rows[i].getElementsByTagName("TD")[n];
                y = rows[i + 1].getElementsByTagName("TD")[n];
                if (dir == "asc") { // si direction asc
                    if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) { // on compare les valeurs
                        shouldSwitch = true;
                        break;
                    }
                } else if (dir == "desc") { // si direction desc
                    if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) { // on compare les valeurs
                        shouldSwitch = true;
                        break;
                    }
                }
            }
            if (shouldSwitch) { // si il est neccesaire d'echanger 2 lignes
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                switching = true;
                switchcount++;
            } else {
                if (switchcount == 0 && dir == "asc") { // si apres la boucle entiere aucune ligne n'a ete changé cela veut dire que le colonne est deja trié en asc
                    dir = "desc";
                    headers[n].classList.remove("asc");
                    headers[n].classList.add("desc");
                    switching = true;
                }
            }
        }
    }
</script>
