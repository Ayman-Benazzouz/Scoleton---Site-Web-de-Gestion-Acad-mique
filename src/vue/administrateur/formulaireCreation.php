<?php

use App\Scoleton\Configuration\ConfigurationSite;

?>
<div class="create-account-container">
    <h1 class="create-account-title">Créer un compte Administrateur</h1>

    <div class="form-container">
        <form method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>" action="../web/controleurFrontal.php">
            <input type='hidden' name='action' value='creerDepuisFormulaire'>
            <input type='hidden' name='controleur' value='utilisateur'>
            <input type='hidden' name='classe_name' value='Administrateur'>

            <div class="form-group required">
                <label for="admin_name" class="control-label">Nom de l'administrateur</label>
                <input type="text" id="admin_name" name="nom" class="form-control" required placeholder="Nom de l'administrateur">
            </div>

            <div class="form-group required">
                <label for="password" class="control-label">Mot de passe</label>
                <input type="password" id="password" name="mdp" class="form-control" required placeholder="Mot de passe">
            </div>

            <div class="form-group required">
                <label for="confirm_password" class="control-label">Confirmez le mot de passe</label>
                <input type="password" id="confirm_password" name="mdp2" class="form-control" required placeholder="Confirmez le mot de passe">
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Créer un compte">
            </div>
        </form>
    </div>
</div>
