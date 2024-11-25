<h1>Importation des notes</h1>

<form action="controleurFrontal.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="controleur" value="administrateur">
    <input type="hidden" name="action" value="importerNotes">
    <div>
        <label for="fichier_notes">Sélectionnez un fichier CSV :</label>
        <input type="file" id="fichier_notes" name="fichier_notes" accept=".csv" required>
    </div>
    <div>
        <button type="submit">Importer</button>
    </div>
</form>
