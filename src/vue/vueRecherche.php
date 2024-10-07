<h1>Rechercher un étudiant</h1>
<form method="GET" action="../../web/controleurFrontal.php">
    <input type='hidden' name='route' value='afficherNotesEtudiant'>
    <label for="idEtudiant">Entrez l'ID de l'étudiant :</label>
    <input type="text" id="idEtudiant" name="idEtudiant" required>
    <button type="submit">Rechercher</button>
</form>