<?php
use App\Scoleton\Modele\DataObject\Etudiant;
/**
 * @var Etudiant $etudiant
 * @var int $code
 */
$idetudiantHTML = htmlspecialchars($etudiant->getIdEtudiant());
echo "<p> Le code d'accès généré pour l'étudiant " . $idetudiantHTML . " est " . $code . "</p>";