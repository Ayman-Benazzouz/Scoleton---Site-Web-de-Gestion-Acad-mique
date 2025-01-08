<?php

use App\Scoleton\Configuration\ConfigurationSite;
use App\Scoleton\Modele\DataObject\Ecole;
use App\Scoleton\Modele\Repository\EtudiantRepository;
$etudiants = (new EtudiantRepository())->recuperer();

/** @var Ecole $utilisateur */
?>

<h1>Profil de l'École <?= $utilisateur->getNomEcole() ?> </h1>

    <!-- Formulaire pour consulter les informations d'un étudiant avec un code -->
    <section style="margin-right: 200px">
        <h2>Accéder aux Notes de l'Étudiant</h2>
        <form action="../web/controleurFrontal.php" method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>">
            <input type="hidden" name="controleur" value="ecole">
            <input type="hidden" name="action" value="afficherNotesEtudiant">

            <div class="form-group required">
                <label for="code_acces" class="control-label">Code d'accès étudiant</label>
                <input type="text" id="code_acces" name="codeAcces" class="form-control" required placeholder="Entrez le code étudiant">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>
    </section>

    <!-- Formulaire pour envoyer un message à un étudiant -->
    <section class="section-mail-etudiant-ecole">
        <h2>Envoyer un message à un étudiant</h2>
        <form action="../web/controleurFrontal.php" method="<?= (ConfigurationSite::getDebug() ? 'get' : 'post') ?>">
            <input type="hidden" name="controleur" value="ecole">
            <input type="hidden" name="action" value="envoyerMessage">

            <div class="form-group required">
                <label for="code_etudiant_message" class="control-label">Étudiant :</label>
                <select name="idetudiant" id="etudiant-select" required>
                    <option value="">--Choisissez une option--</option>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <option value="<?= htmlspecialchars($etudiant->getIdEtudiant()) ?>">
                            <?= htmlspecialchars($etudiant->getNom() . ' ' . $etudiant->getPrenom()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group required">
                <label for="message" class="control-label">Message</label>
                <textarea id="message" name="message" class="form-control" required placeholder="Écrivez votre message ici..."></textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Envoyer le message</button>
            </div>
        </form>
    </section>