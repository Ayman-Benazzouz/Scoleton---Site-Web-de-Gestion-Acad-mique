<?php
use App\Scoleton\Modele\DataObject\Agregation;
use App\Scoleton\Modele\DataObject\PoursuiteEtude;
use App\Scoleton\Modele\DataObject\SeuilAvisPDF;

/** @var PoursuiteEtude[] $poursuites_etudes */
/** @var Agregation[] $agregations */
/** @var SeuilAvisPDF[] $seuils */
?>
<style>
    h2 {
        color: #333;
    }

    form {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    form label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    form select,
    form input[type="number"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    form button {
        background-color: #E7314B;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    form button:hover {
        background-color: #D72E43;
    }

    section {
        max-width: 600px;
        margin: 20px auto 0;
        padding: 20px;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    section ul {
        list-style: none;
        padding: 0;
    }

    section li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    section li span {
        margin-right: 10px;
        font-size: 14px;
    }

    section li a {
        text-decoration: none;
        color: #E7314B;
    }

    section li a:hover {
        color: #D72E43;
    }
</style>

<!-- Formulaire -->
<form method="GET" action="controleurFrontal.php" onsubmit="return validateForm()">
    <input type="hidden" name="controleur" value="administrateur">
    <input type="hidden" name="action" value="creerSeuil">

    <h2>Gestion des seuils</h2>

    <label for="poursuiteEtude">Poursuite d'étude :</label>
    <select name="nom_poursuite" id="poursuiteEtude" required>
        <option value="" disabled selected>-- Sélectionnez --</option>
        <?php foreach ($poursuites_etudes as $poursuite): ?>
            <option value="<?= htmlspecialchars($poursuite->getNomPoursuite()) ?>">
                <?= htmlspecialchars($poursuite->getNomPoursuite()) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="agregation">Agrégation :</label>
    <select name="nom_agregation" id="agregation" required>
        <option value="" disabled selected>-- Sélectionnez --</option>
        <?php foreach ($agregations as $agregation): ?>
            <option value="<?= htmlspecialchars($agregation->getNomAgregation()) ?>">
                <?= htmlspecialchars($agregation->getNomAgregation()) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="categorieSeuil">Catégorie de seuil :</label>
    <select name="categorie_seuil" id="categorieSeuil" required>
        <option value="" disabled selected>-- Sélectionnez --</option>
        <option value="favorable">Favorable</option>
        <option value="reserve">Réservé</option>
        <option value="insuffisant">Insuffisant</option>
    </select>

    <label for="conditionComparaison">Condition de comparaison :</label>
    <select name="condition_comparaison" id="conditionComparaison" required>
        <option value="" disabled selected>-- Sélectionnez --</option>
        <option value="supérieur">Supérieur à</option>
        <option value="inférieur">Inférieur à</option>
    </select>


    <label for="valeurSeuil">Valeur de seuil :</label>
    <input type="number" step="0.01" name="valeur_seuil" id="valeurSeuil" required>


    <button type="submit">Mettre à jour</button>
</form>

<section>
    <h2>Liste des seuils</h2>
    <ul>
        <?php foreach ($seuils as $seuil): ?>
            <li>
                <span><?= htmlspecialchars($seuil->getAgregation()->getNomAgregation()) ?></span>
                <span><?= htmlspecialchars($seuil->getPoursuiteEtude()->getNomPoursuite()) ?></span>
                <span><?= htmlspecialchars($seuil->getCategorieSeuil()) ?></span>
                <span><?= htmlspecialchars($seuil->getConditionComparaison()) ?></span>
                <span><?= htmlspecialchars($seuil->getValeurSeuil()) ?></span>
                <a href="controleurFrontal.php?controleur=administrateur&action=supprimerSeuil&nom_agregation=<?= htmlspecialchars($seuil->getAgregation()->getNomAgregation()) ?>&nom_poursuite=<?= htmlspecialchars($seuil->getPoursuiteEtude()->getNomPoursuite()) ?>&categorie_seuil=<?= htmlspecialchars($seuil->getCategorieSeuil()) ?>"
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce seuil ?')">Supprimer</a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>