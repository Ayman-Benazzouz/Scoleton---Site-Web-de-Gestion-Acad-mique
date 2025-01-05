<?php

use App\Scoleton\Lib\ConnexionUtilisateur;

?>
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
        <nav>
            <a class="logoUM" href="controleurFrontal.php?action=afficherAccueil">
                <img src="../ressources/image/logoAutre/logoUM.png" alt="logoUM" class="logo">
                Scoleton
            </a>
            <ul>
                <li><a href="controleurFrontal.php?action=afficherAccueil">Accueil</a></li>
                <?php if (!ConnexionUtilisateur::estConnecte()): ?>
                    <li><a href="controleurFrontal.php?action=afficherPageConnexion">Connexion</a></li>
                <?php else: ?>
                    <li><a href="controleurFrontal.php?controleur=utilisateur&action=afficherProfil&id=<?= rawurlencode(ConnexionUtilisateur::getLoginUtilisateurConnecte()) ?>">Profil</a></li>
                    <li><a href="controleurFrontal.php?controleur=utilisateur&action=deconnecter">Deconnexion</a></li>
                <?php endif; ?>
                <?php if (ConnexionUtilisateur::verificationUtilisateur("administrateur|enseignant")): ?>
                    <li><a href="controleurFrontal.php?action=afficherRecherche">Recherche</a></li>
                <?php endif; if (ConnexionUtilisateur::verificationUtilisateur("administrateur")): ?>
                    <li><a href="controleurFrontal.php?controleur=administrateur&action=afficherFormulaireSeuils">Seuils</a></li>
                    <li><a href="controleurFrontal.php?controleur=administrateur&action=afficherCoefficientRessources&semestre=1">Coefficients</a></li>
                    <li><a href="controleurFrontal.php?controleur=administrateur&action=afficherAgregations">Agregation</a></li>
                    <li><a href="controleurFrontal.php?controleur=administrateur&action=afficherImportation">Importation</a></li>
                <?php endif; ?>
                <li><a href="https://iut-montpellier-sete.edu.umontpellier.fr/">L'IUT</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
        <div class="messages-flash">
            <?php
            /** @var string[][] $messagesFlash */
            foreach($messagesFlash as $type => $messagesFlashPourUnType) {
                // $type est l'une des valeurs suivantes : "success", "info", "warning", "danger"
                // $messagesFlashPourUnType est la liste des messages flash d'un type
                foreach ($messagesFlashPourUnType as $messageFlash) {
                    echo <<< HTML
            <div class="alert alert-$type">
               $messageFlash
            </div>
            HTML;
                }
            }
            ?>
        </div>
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