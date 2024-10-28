<?php /** @var int $coeff */ ?>
<form method="get" action="controleurFrontal.php">
    <input type='hidden' name='action' value='mettreAJourCoeff'>
    <input type='hidden' name='controleur' value='admin'>
    <fieldset>
        <legend>Ressource :</legend>
        <p class="InputAddOn">
            <label class="InputAddOn-item" for="login_id">IdCompetence : </label>
            <input class="InputAddOn-field" type="text" value="<?= $_GET['idCompetence']?>" name="idCompetence" id="idCompetence_id" required readonly>
        </p>
        <p class="InputAddOn">
            <label class="InputAddOn-item" for="login_id">IdRessource : </label>
            <input class="InputAddOn-field" type="text" value="<?= $_GET['idRessource']?>" name="idRessource" id="idRessource_id" required readonly>
        </p>
        <p class="InputAddOn">
            <label class="InputAddOn-item" for="login_id">Coefficient : </label>
            <input class="InputAddOn-field" type="text" value="<?= $coeff ?>" name="coeff" id="coeff_id" required>
        </p>
        <p>
            <input type="submit" value="Envoyer" />
        </p>
    </fieldset>
</form>


