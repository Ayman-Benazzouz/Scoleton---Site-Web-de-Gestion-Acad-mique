<h1>Importation des notes</h1>

<form action="controleurFrontal.php?controleur=administrateur&action=importerNotes" method="post" enctype="multipart/form-data">
    <div>
        <label for="fichier_notes">Sélectionnez un fichier CSV :</label>
        <input type="file" id="fichier_notes" name="fichier_notes" accept=".csv" required>
    </div>
    <div>
        <button type="submit">Importer</button>
    </div>
</form>