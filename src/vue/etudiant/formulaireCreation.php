<div class="create-account-container">
    <h1 class="create-account-title">Créer un compte Étudiant</h1>

    <div class="form-container">
        <form method="GET" action="../web/controleurFrontal.php">
            <input type='hidden' name='action' value='creerDepuisFormulaire'>
            <input type='hidden' name='controleur' value='utilisateur'>
            <input type='hidden' name='classe_name' value='Etudiant'>

            <div class="form-group required">
                <label for="nipcode" class="control-label">Code NIP</label>
                <input type="text" id="nipcode" name="codenip" class="form-control" required placeholder="Code NIP">
            </div>

            <div class="form-group required">
                <label for="name" class="control-label">Nom de l'étudiant</label>
                <input type="text" id="name" name="nom" class="form-control" required placeholder="Nom de l'étudiant">
            </div>

            <div class="form-group required">
                <label for="surname" class="control-label">Prénom de l'étudiant</label>
                <input type="text" id="surname" name="prenom" class="form-control" required placeholder="Prénom de l'étudiant">
            </div>

            <div class="form-group required">
                <label for="email" class="control-label">Adresse email</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="Email de l'étudiant">
            </div>

            <div class="form-group required">
                <label for="parcour" class="control-label">Parcours de l'étudiant</label>
                <input type="text" id="parcour" name="parcours" class="form-control" required placeholder="Parcours de l'étudiant">
            </div>

            <div class="form-group required">
                <label for="cursu" class="control-label">Cursus de l'étudiant</label>
                <input type="text" id="cursu" name="cursus" class="form-control" required placeholder="Cursus de l'étudiant">
            </div>

            <div class="form-group required">
                <label for="bacc" class="control-label">Bac de l'étudiant</label>
                <input type="text" id="bacc" name="bac" class="form-control" required placeholder="Bac de l'étudiant">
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
