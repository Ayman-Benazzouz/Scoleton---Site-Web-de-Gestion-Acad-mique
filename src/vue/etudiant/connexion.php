<?php

use App\Scoleton\Configuration\ConfigurationSite;

?>
<div class="login-container">
    <h1 class="login-title">Connexion Étudiant</h1>

    <div class="cas-invite">
        Pour vous connecter avec vos <b>identifiants ENT (CAS)</b> :
        <a href="/cas/login/" class="stdlink">cliquez ici</a>.
    </div>

    <div class="cas-else">
        Sinon, vous pouvez vous connecter avec votre compte Scoleton :
    </div>

    <div class="form-container">
        <form class="form" method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>" action="../web/controleurFrontal.php">
            <input type="hidden" name="controleur" value="etudiant">
            <input type="hidden" name="action" value="connecter">

            <div class="form-group required">
                <label for="etudiantid" class="control-label">ID Etudiant</label>
                <input type="text" id="etudiantid" name="id" class="form-control" placeholder="Votre ID etudiant" required>
            </div>

            <!--<div class="form-group required">
                <label for="password" class="control-label">Mot de passe</label>
                <input type="password" id="password" name="mdp" class="form-control" placeholder="Votre mot de passe">
            </div>-->

            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Connexion">
            </div>
        </form>

        <!--<div>
            <a href="controleurFrontal.php?action=afficherFormulaireCreation&controleur=etudiant" class="btn btn-secondary">Créer un compte</a>
        </div>-->
    </div>
</div>