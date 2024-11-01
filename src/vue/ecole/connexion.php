<div class="login-container">
    <h1 class="login-title">Connexion Ecole</h1>

    <div class="cas-else">
        Sinon, vous pouvez vous connecter avec votre compte Scoleton :
    </div>

    <div class="form-container">
        <form class="form" method="get" action="../web/controleurFrontal.php">
            <input type="hidden" name="controleur" value="ecole">
            <input type="hidden" name="action" value="afficherProfil">


            <div class="form-group required">
                <label for="user_name" class="control-label">Nom de l'école</label>
                <input type="text" id="ecoleid" name="idecole" class="form-control" required placeholder="Votre nom d'école">
            </div>

           <!-- <div class="form-group required">
                <label for="password" class="control-label">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Votre mot de passe">
            </div> -->

            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Connexion">
            </div>
        </form>

        <div>
            <a href="/sae3a-base/src/vue/ecole/formulaireCreation.php" class="btn btn-secondary">Créer un compte</a>
        </div>
    </div>
</div>
