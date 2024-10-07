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
        <a class="logoUM" href="vueGenerale.php">
            <img src="../ressources/image/logoAutre/logoUM.png" alt="logoUM" class="logo">
            Scoleton
        </a>
        <nav>
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Formation</a></li>
                <li><a href="/sae3a-base/src/vue/vueRecherche.php">Recherche</a></li>
                <li><a href="#">International</a></li>
                <li><a href="#">Campus</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?php
        /** * @var string $cheminCorpsVue */
        if (isset($cheminCorpsVue) && isset($notes)) {
            require __DIR__ . "/$cheminCorpsVue";
        }
        ?>
    </main>
    <footer>
        <p>&copy; 2024 Université de Montpellier. Tous droits réservés.</p>
    </footer>
</body>
</html>