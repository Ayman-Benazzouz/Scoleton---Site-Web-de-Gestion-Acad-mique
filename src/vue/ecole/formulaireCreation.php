<div class="create-account-container">
    <h1 class="create-account-title">Créer un compte École</h1>

    <div class="form-container">
        <form action="enregistrementCompteEcole.php" method="post" class="form" role="form">
            <input id="csrf_token" name="csrf_token" type="hidden" value="example_csrf_token_value">

            <div class="form-group required">
                <label for="school_name" class="control-label">Nom de l'école</label>
                <input type="text" id="school_name" name="school_name" class="form-control" required placeholder="Nom de l'école">
            </div>

            <div class="form-group required">
                <label for="email" class="control-label">Adresse email</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="Email de l'école">
            </div>

            <div class="form-group required">
                <label for="password" class="control-label">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Mot de passe">
            </div>

            <div class="form-group required">
                <label for="confirm_password" class="control-label">Confirmez le mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Confirmez le mot de passe">
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Créer un compte">
            </div>
        </form>
    </div>
</div>
