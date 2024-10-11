<div class="login-container">
    <h1 class="login-title">Connexion Administrateur</h1>

    <div class="cas-else">
        Sinon, vous pouvez vous connecter avec votre compte Scoleton :
    </div>

    <div class="form-container">
        <form action="" method="post" class="form" role="form">
            <input id="next" name="next" type="hidden" value="https://example.com/dashboard">
            <input id="csrf_token" name="csrf_token" type="hidden" value="example_csrf_token_value">

            <div class="form-group required">
                <label for="user_name" class="control-label">Nom d'utilisateur</label>
                <input type="text" id="user_name" name="user_name" class="form-control" required placeholder="Votre nom d'utilisateur">
            </div>

            <div class="form-group required">
                <label for="password" class="control-label">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Votre mot de passe">
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Connexion">
            </div>
        </form>
    </div>
</div>