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
    <div class="logo-container">
        <img src="../ressources/image/logoUMMini/logo_um_mini_2022_blanc.svg" alt="Logo Université de Montpellier" class="logo">
    </div>
    <h1>Scoleton</h1>
    <nav>
        <ul>
            <li><a href="#">Accueil</a></li>
            <li><a href="#">Formation</a></li>
            <li><a href="#">Recherche</a></li>
            <li><a href="#">International</a></li>
            <li><a href="#">Campus</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </nav>
</header>
<div class="container">
    <main>
        <?php
        /** * @var string $cheminCorpsVue */
        if (isset($cheminCorpsVue) && isset($notes)) {
            var_dump($cheminCorpsVue);
                require __DIR__ . "/{$cheminCorpsVue}";
        }
        ?>
    </main>

    <aside class="sidebar">
        <nav>
            <ul>
                <li><a href="#">Espace étudiant</a></li>
                <li><a href="#">Services numériques</a></li>
                <li><a href="#">Bibliothèques</a></li>
                <li><a href="#">Associations</a></li>
                <li><a href="#">Calendrier universitaire</a></li>
            </ul>
        </nav>
    </aside>
</div>

<footer>
    <p>&copy; 2024 Université de Montpellier. Tous droits réservés.</p>
</footer>
</body>
</html>