<?php

use App\Scoleton\Lib\FPDF;
use App\Scoleton\Modele\DataObject\Etudiant;

/**
 * @var Etudiant $etudiant
 */
$nom = $etudiant->getNom();
$prenom = $etudiant->getPrenom();
$alternance = "oui"; // jsp comment on sait qu'il a fait une alternance
$parcours = $etudiant->getParcours();
$avisEcoleIngenieurEtMasterInfo = "Avis favorable"; // pour l'instant on laisse ça
$avisMasterManagement = "Avis défavorable"; // pour l'instant on laisse ça

ob_end_clean();

$pdf = new FPDF();
$pdf->SetTitle(mb_convert_encoding("Avis poursuite d'étude", 'ISO-8859-1', 'UTF-8'));
$pdf->AddPage();

$pdf->Image('../ressources/image/logoAutre/imagePDF1.png', 5, 5, 60);
$pdf->Image('../ressources/image/logoAutre/imagePDF2.png', 150, 2, 60);

$pdf->SetFont('Arial', 'B', 15);
$pdf->Ln(20);
$pdf->Cell(0, 10, mb_convert_encoding('Fiche Avis Poursuite d\'Études - Promotion 2023-2024', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Cell(0, 10, mb_convert_encoding('Département Informatique', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
$pdf->Cell(0, 10, mb_convert_encoding('IUT Montpellier-Sète', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');

$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 15);
$pdf->Cell(0, 10, strtoupper(mb_convert_encoding('FICHE D\'INFORMATION ETUDIANT(E)', 'ISO-8859-1', 'UTF-8')), 0, 1, 'L');

$pdf->SetLineWidth(0.5);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

$pdf->Ln(5);
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(80, 10, 'NOM :', 1);
$pdf->Cell(0, 10, mb_convert_encoding($nom, 'ISO-8859-1', 'UTF-8'), 1, 1);

$pdf->Cell(80, 10, mb_convert_encoding('Prénom :', 'ISO-8859-1', 'UTF-8'), 1);
$pdf->Cell(0, 10, mb_convert_encoding($prenom, 'ISO-8859-1', 'UTF-8'), 1, 1);

$pdf->Cell(80, 10, mb_convert_encoding('Apprentissage en BUT 3 : (oui/non)', 'ISO-8859-1', 'UTF-8'), 1);
$pdf->Cell(0, 10, mb_convert_encoding($alternance, 'ISO-8859-1', 'UTF-8'), 1, 1);

$pdf->Cell(80, 10, 'Parcours BUT :', 1);
$pdf->Cell(0, 10, mb_convert_encoding($parcours, 'ISO-8859-1', 'UTF-8'), 1, 1);

$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 15);
$pdf->Cell(0, 10, mb_convert_encoding('Avis de l\'équipe pédagogique pour la poursuite d\'études après le BUT3', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');

$pdf->SetLineWidth(0.5);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

$pdf->Ln(5);
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(50, 20, mb_convert_encoding('Pour l\'étudiant', 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->Cell(100, 10, mb_convert_encoding('En école d\'ingénieur et master informatique', 'ISO-8859-1', 'UTF-8'), 1);
$pdf->Cell(0, 10, mb_convert_encoding($avisEcoleIngenieurEtMasterInfo, 'ISO-8859-1', 'UTF-8'), 1, 1);

$pdf->Cell(50, 0, '', 0, 0);
$pdf->Cell(100, 10, mb_convert_encoding('En master en management', 'ISO-8859-1', 'UTF-8'), 1);
$pdf->Cell(0, 10, mb_convert_encoding($avisMasterManagement, 'ISO-8859-1', 'UTF-8'), 1, 1);

$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);

// Calcul de la hauteur pour chaque ligne
$cellWidth = 38;
$lineHeight = 5; // Hauteur de chaque ligne de texte dans MultiCell

// Ligne d'en-tête
$x = $pdf->GetX();
$y = $pdf->GetY();
$pdf->MultiCell($cellWidth, $lineHeight, mb_convert_encoding("Nombre d'avis pour la promotion", 'ISO-8859-1', 'UTF-8'), 1);
$pdf->SetXY($x + $cellWidth, $y); // Revenir pour la prochaine cellule

$pdf->Cell($cellWidth, 10, '', 1); // Cellule vide
$pdf->Cell($cellWidth, 10, mb_convert_encoding('Très Favorable', 'ISO-8859-1', 'UTF-8'), 1, 0, 'C');
$pdf->Cell($cellWidth, 10, 'Favorable', 1, 0, 'C');
$pdf->Cell($cellWidth, 10, mb_convert_encoding('Réservé', 'ISO-8859-1', 'UTF-8'), 1, 1, 'C');

// Ligne suivante avec texte long "En école d'ingénieur et master en informatique"
$x = $pdf->GetX();
$y = $pdf->GetY();
$pdf->Cell($cellWidth, 15, '', 1); // Cellule vide

$pdf->SetXY($x + $cellWidth, $y);
$pdf->MultiCell($cellWidth, $lineHeight, mb_convert_encoding("Ecole d'ingénieur et master informatique", 'ISO-8859-1', 'UTF-8'), 1);
$pdf->SetXY($x + 2 * $cellWidth, $y); // Revenir pour la prochaine cellule

// Cellules vides pour compléter la ligne avec la même hauteur
$pdf->Cell($cellWidth, 15, '', 1);
$pdf->Cell($cellWidth, 15, '', 1);
$pdf->Cell($cellWidth, 15, '', 1, 1);

// Ligne suivante avec "Master en management"
$x = $pdf->GetX();
$y = $pdf->GetY();
$pdf->Cell($cellWidth, 10, '', 1); // Cellule vide

$pdf->SetXY($x + $cellWidth, $y);
$pdf->MultiCell($cellWidth, $lineHeight, "Master en management", 1);
$pdf->SetXY($x + 2 * $cellWidth, $y); // Revenir pour la prochaine cellule

// Cellules vides pour compléter la ligne avec la même hauteur
$pdf->Cell($cellWidth, 10, '', 1);
$pdf->Cell($cellWidth, 10, '', 1);
$pdf->Cell($cellWidth, 10, '', 1, 1);

$pdf->Ln(10);

$pdf->SetFont('Arial', '', 13);

$pdf->Cell(0, 10, mb_convert_encoding("Signature du Responsable des Poursuites d'études", 'ISO-8859-1', 'UTF-8'), 0, 1, 'R'); // Première ligne, alignée à droite
$pdf->Cell(0, 10, mb_convert_encoding("par délégation du chef de département", 'ISO-8859-1', 'UTF-8'), 0, 1, 'R'); // Deuxième ligne, alignée à droite

$pdf->Output();
?>