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
        <form class="form" method="get" action="../web/controleurFrontal.php">
            <input type="hidden" name="controleur" value="etudiant">
            <input type="hidden" name="action" value="afficherProfil">

            <div class="form-group required">
                <label for="etudiantid" class="control-label">ID Etudiant</label>
                <input type="text" id="etudiantid" name="idetudiant" class="form-control" required placeholder="Votre ID etudiant">
            </div>

            <!--<div class="form-group required">
                <label for="password" class="control-label">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Votre mot de passe">
            </div>-->

            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Connexion">
            </div>
        </form>
    </div>
</div>