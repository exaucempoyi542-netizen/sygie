
<?php

ob_start();

require('fpdf.php');

class PDF extends FPDF
{

} 

// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->SetFont('arial','B',12);
$pdf->AddPage();

/* Entete */
$pdf->MultiCell(0,1,"REPUBLIQUE DEMOCRATIQUE DU CONGO",0, "C", false);
$pdf->MultiCell(0,11,"MINISTERE DE L'ENSEIGNEMENT PRIMAIRE, SECONDAIRE",0, "C", false);
$pdf->MultiCell(0,1,"ET TECHNIQUE",0, "C", false); 
$pdf->Image("drapeau.png", 5,5,30,30,"png");
$pdf->Image("armoirie.png", 175,5,30,30,"png");
$pdf->MultiCell(0,10," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);
$case=7;
$pdf->Cell(7,7,utf8_decode("N° ID."), 0,0,"L", false);
$pdf->Cell(10,7,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->MultiCell(0,5," ",0, "C", false);
$pdf->MultiCell(0,2,"","T", "C", false);
$pdf->SetFont('arial','B',10);
$pdf->Cell(100,7,"PROVINCE: ............................................................. ", "R", 0, "L", false);
$pdf->Cell(100,7," ELEVE: .............................................................", 0, 0, "L", false);
$pdf->Ln();
$pdf->Cell(100,7,"VILLE: ...................................................................... ", "R", 0, "L", false);
$pdf->Cell(100,7," SEXE: ...............................................................", 0, 0, "L", false);
$pdf->Ln();
$pdf->Cell(100,7,"COMMUNE, TER(1): ............................................... ", "R", 0, "L", false);
$pdf->Cell(100,7," NE(E) A: ....................................LE...../..../.........", 0, 0, "L", false);

$pdf->Ln();
$pdf->Cell(100,7,"ECOLE: ................................................................... ", "R", 0, "L", false);
$pdf->Cell(100,7," CLASSE: ............................................................", 0, 0, "L", false);
$pdf->Ln();
$pdf->Cell(7,7,utf8_decode("CODE: "), 0,0,"L", false);
$pdf->Cell(10,7,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell(21,7,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell(7,7,utf8_decode("N°PERM: "), 0,0,"L", false);
$pdf->Cell(15,7,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,7,utf8_decode(" "), 1,0,"C", false); 
$pdf->Ln();
$pdf->MultiCell(0,3,"",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);
/* Entete */

/* Bannière */
$pdf->MultiCell(0,5,"BULLETIN DE L'ELEVE DEGRE ELEMENTAIRE (1ere, 2e ANNEE)     ANNEE SCOLAIRE 20....../ 20........",0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
//$pdf->MultiCell(0,3,"","T", "C", false);
$case_trimestre=45.2;
$pdf->SetFont('arial','B',10);
$pdf->Cell(35,15,"BRANCHE", 1,0,"C",false);
$pdf->SetFont('arial','B',7);
$pdf->Cell($case_trimestre,5,"PREMIER TRIMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,5,"DEUXIEME TRIMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,5,"TROISIEME TRIMESTRE", 1,0,"C",false);
$pdf->Cell(20.5,5,"TOTAL", 1,0,"C",false);
$pdf->Ln();
$case=7.5;
$case1=6.5;
$pdf->SetFont('arial','',7);
$pdf->Cell(35,15,"", 0,0,"C",false);
$pdf->Cell($case1,10,utf8_decode("Max"), 1,0,"C", false); 
$pdf->Cell($case1,10,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,10,utf8_decode("2e p"), 1,0,"C", false); 
$pdf->Cell($case1,10,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case1,10,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case1,10,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case1,10,utf8_decode(" P obt"), 1,0,"C", false);

$pdf->Cell($case,10,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode("4e p"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode(" P obt"), 1,0,"C", false);


$pdf->Cell($case,10,utf8_decode("5e P"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode("6e p"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case,10,utf8_decode(" P obt"), 1,0,"C", false);

$pdf->Cell(13.5,10,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell(7,10,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();
/* Bannière */


/* Données */
$pdf->SetFillColor(204,204,204);
$pdf->SetFont('arial','B',10);
$pdf->MultiCell(0,7,"DOMAINE xyz",0, "C", false);
$pdf->MultiCell(0,1,"","T", "C", false);
$pdf->MultiCell(191,7,"SOUS DOMAINE xyz",0, "L", true);
$case=7.5;
$case1=6.5;
$h=5;

$pdf->Cell(35,$h,"Libelle cours", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();


$pdf->Cell(35,$h,"Sous-total", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();



$pdf->SetFillColor(0,0,0);
$pdf->Cell(35,$h,"POURCENTAGE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();

$pdf->Cell(35,$h,"PLACE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();
$pdf->Cell(35,$h,"NBR ELEVE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();

$pdf->Cell(35,$h,"APPLICATION", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();
$pdf->Cell(35,$h,"CONDUITE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();

$pdf->Cell(35,$h,"SIGNAT DE L'INST", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();

$pdf->Cell(35,$h,"SIGNAT RESP", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();


$pdf->Cell(35,$h," ", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();

/* Données */



/*  Pied de page */
$pdf->SetFont('arial','',5);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->Cell(80,10,utf8_decode("- L'élève passe dans la classe supérieur(1) "), 0,0,"L", false); 
$pdf->Cell(100,10,utf8_decode(" Fait à ........................Le......../......./..........."), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("- L'élève double la classe(1) "), 0,0,"L", false);
$pdf->SetFont('arial','B',10);
$pdf->Cell(100,10,utf8_decode(" LE CHEF D'ETABLISSEMENT"), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("SCEAU DE L'ECOLE"), 0,0,"R", false);
$pdf->Cell(100,2,utf8_decode("NOM & SIGNATURE"), 0,0,"R", false);
$pdf->Cell(80,30,utf8_decode("  "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,10,utf8_decode("(1) Buffer la mention inutile. "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("NOTE IMPORTANTE: le bulletin est sans valeur s'il est raturé ou surchargé "), 0,0,"L", false);
/* Pied de page */


$pdf->Output();
ob_end_flush();
?>


