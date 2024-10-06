<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche Étudiant</title>
    <link rel="stylesheet" href="../ressources/css/style.css">
</head>
<body>
<div class="container">
    <h1>Rechercher un étudiant</h1>
    <form method="GET" action="../../web/controleurFrontal.php">
        <input type='hidden' name='route' value='afficherNotesEtudiant'>
        <label for="idEtudiant">Entrez l'ID de l'étudiant :</label>
        <input type="text" id="idEtudiant" name="idEtudiant" required>
        <button type="submit">Rechercher</button>
    </form>
</div>
</body>
</html>