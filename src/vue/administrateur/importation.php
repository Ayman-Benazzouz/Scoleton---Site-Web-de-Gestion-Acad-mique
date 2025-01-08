<?php

use App\Scoleton\Configuration\ConfigurationSite;

?>
<h1>Importation des données</h1>

<form action="controleurFrontal.php?controleur=administrateur&action=importerEtudiants" method="post" enctype="multipart/form-data">
    <div>
        <label for="fichier_etudiants">Sélectionnez un fichier XLSX provenant de Scodoc :</label>
        <input type="file" id="fichier_etudiants" name="fichier_etudiants" accept=".xlsx" required>
    </div>
    <div>
        <button type="submit">Importer étudiants</button>
    </div>
</form>

<form action="controleurFrontal.php?controleur=administrateur&action=importerNotes" method="post" enctype="multipart/form-data">
    <div>
        <label for="fichier_notes">Sélectionnez un fichier XLSX provenant de Scodoc :</label>
        <input type="file" id="fichier_notes" name="fichier_notes" accept=".xlsx" required>
    </div>
    <div>
        <button type="submit">Importer notes</button>
    </div>
</form>

<div id="importProgress"></div>

<script>
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.action, true);
            var progressDiv = document.getElementById('importProgress');
            progressDiv.innerHTML = '';
            var lastResponseLength = 0;
            xhr.onprogress = function(e) {
                var newContent = e.currentTarget.responseText.substring(lastResponseLength);
                lastResponseLength = e.currentTarget.responseText.length;
                if (newContent.trim() !== '') {
                    progressDiv.innerHTML = newContent + '<br>' + progressDiv.innerHTML;
                }
            };
            xhr.send(formData);
        });
    });
</script>
