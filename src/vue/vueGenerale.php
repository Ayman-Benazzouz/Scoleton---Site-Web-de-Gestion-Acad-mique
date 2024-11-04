<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Université de Montpellier</title>
    <link rel="stylesheet" href="../ressources/css/style.css">
</head>
<body>
<header>
    <a class="logoUM" href="controleurFrontal.php?action=afficherAccueil">
        <img src="../ressources/image/logoAutre/logoUM.png" alt="logoUM" class="logo">
        Scoleton
    </a>
    <nav>
        <ul>
            <li><a href="controleurFrontal.php?action=afficherAccueil">Accueil</a></li>
            <li><a href="controleurFrontal.php?action=afficherConnexion">Connexion</a></li>
            <li><a href="controleurFrontal.php?action=afficherRecherche">Recherche</a></li>
            <li><a href="controleurFrontal.php?controleur=admin&action=afficherFormulaireSeuils">Seuils</a></li>
            <li><a href="controleurFrontal.php?controleur=admin&action=afficherCoefficientRessources&semestre=1">Coefficients</a></li>
            <li><a href="https://iut-montpellier-sete.edu.umontpellier.fr/">L'IUT</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>
</header>
<main>
    <?php
    /** * @var string $cheminCorpsVue */
    require __DIR__ . "/$cheminCorpsVue";
    ?>
</main>
<footer>
    <p>&copy; 2024 Université de Montpellier. Tous droits réservés.</p>
</footer>
</body>
</html>