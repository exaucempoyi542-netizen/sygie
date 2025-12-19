
<?php

ob_start();

require('fpdf.php');
require '../base.php';
require 'fonction.php';
class PDF extends FPDF
{

} 
$cycle=$_POST['cycle'];
$classe=$_POST['classe'];
$option="Aucune";
$section="Aucune";
if ($cycle=="MATERNELLE" || $cycle=="PRIMAIRE" || $cycle=="EDUCATION DE BASE") {
	// code...
}else{



	$option=$_POST['option'];
	$section=$_POST['section'];

}


/*
Titre
*/


$titre="";



if ($cycle=="PRIMAIRE" && $classe=="1" || $cycle=="PRIMAIRE" && $classe=="2") {
	// code...
	$titre="BULLETIN DE L'ELEVE DEGRE ELEMENTAIRE (1ere, 2e ANNEE)     ANNEE SCOLAIRE 20....../ 20........";
}

if ($cycle=="PRIMAIRE" && $classe=="4" || $cycle=="PRIMAIRE" && $classe=="3") {
	// code...
	$titre="BULLETIN DE L'ELEVE: DEGRE MOYEN (3e, 4e ANNEE)     ANNEE SCOLAIRE 20....../ 20........";
}

if ($cycle=="PRIMAIRE" && $classe=="5") {
	// code...
	$titre="BULLETIN DE L'ELEVE: DEGRE TERMINAL (5e ANNEE)     ANNEE SCOLAIRE 20....../ 20........";
}
if ($cycle=="PRIMAIRE" && $classe=="6") {
	// code...
	$titre="BULLETIN DE L'ELEVE: DEGRE TERMINAL (6e ANNEE)     ANNEE SCOLAIRE 20....../ 20........";
}

if ($cycle=="EDUCATION DE BASE" && $classe=="7") {
	// code...
	$titre=" BULLETIN DE LA 7ème ANNEE CYCLE TERMINAL DE L'EDUCATION DE BASE ANNEE SCOLAIRE 20....../ 20........";
}
if ($cycle=="EDUCATION DE BASE" && $classe=="8") {
	// code...
	$titre=" BULLETIN DE LA 8ème ANNEE CYCLE TERMINAL DE L'EDUCATION DE BASE ANNEE SCOLAIRE 20....../ 20........";
}

/*
Titre
*/





// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->SetFont('arial','B',12);
$pdf->AddPage();

/* Entete */
$pdf->MultiCell(0,1,"REPUBLIQUE DEMOCRATIQUE DU CONGO",0, "C", false);
$pdf->MultiCell(0,11,utf8_decode("MINISTERE DE L'EDUCATION NATIONALE"),0, "C", false);
$pdf->MultiCell(0,1," ET NOUVELLE CITOYENNETE",0, "C", false); 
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

















if ($cycle=="PRIMAIRE") {
	// Bulletin primaire


/* Bannière */
$pdf->MultiCell(0,5,utf8_decode($titre),0, "C", false);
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

$pdf->Cell(13.5,10,utf8_decode("MAX "), 1,0,"C", false); 
$pdf->Cell(7,10,utf8_decode("P obt"), 1,0,"C", false);
$pdf->Ln();
/* Bannière */
$case=7.5;
$case1=6.5;
$h=5;
$un_max=0;
$deux_max=0;
$trois_max=0;
$quatre_max=0;
$cinq_max=0;
$six_max=0;
$sept_max=0;
$huit_max=0;

/* Données */
$req_cours=$con->query("SELECT DISTINCT domaine FROM cours WHERE ecole='all' AND classe='$classe' AND section='$section' AND cycle='$cycle'");
while ($data_cours=$req_cours->fetch_assoc()) {
	// code...
$id_domaine=$data_cours['domaine'];


$pdf->SetFillColor(204,204,204);
$pdf->SetFont('arial','B',10);
$pdf->MultiCell(0,7,utf8_decode(getLib($id_domaine, 'cours_domaine')),0, "C", false);
$pdf->MultiCell(0,1,"","T", "C", false);
$un=0;
$deux=0;
$trois=0;
$quatre=0;
$cinq=0;
$six=0;
$sept=0;
$huit=0;

$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");
while ($data_sousdoamine=$req_sousdomaine->fetch_assoc()) {
	// code...
$id_sousdomaine=$data_sousdoamine['id'];
$sd=getLib($id_sousdomaine,'cours_sousdomaine');
if ($sd=="Aucun") {
	$sd="";
}
$pdf->MultiCell(191,7,utf8_decode($sd),0, "L", true);

$req_all_cours=$con->query("SELECT * FROM cours WHERE ecole='all' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

while ($all_cours=$req_all_cours->fetch_assoc()) {
	// code...

$pdf->Cell(35,$h,utf8_decode(substr($all_cours['lib'], 0,18)), 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']), 1,0,"C", false); 
$un=$un+$all_cours['points'];
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false); 
$deux=$deux+$all_cours['points']*2;
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);
$trois=$trois+$all_cours['points']*2*2;
$pdf->Cell($case1,$h,utf8_decode("  "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
$quatre=$quatre+$all_cours['points']*2;
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);
$cinq=$cinq+$all_cours['points']*2*2;
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
$six=$six+$all_cours['points']*2; 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);
$sept=$sept+$all_cours['points']*2*2; 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($all_cours['points']*12), 1,0,"C", false);
$huit=$huit+$all_cours['points']*12; 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();
}



$pdf->Cell(35,$h,"Sous-total", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($un), 1,0,"C", false);
$un_max=$un_max+$un; 
$pdf->Cell($case1,$h,utf8_decode(""), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($deux), 1,0,"C", false);
$deux_max=$deux_max+$deux; 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trois), 1,0,"C", false);
$trois_max=$trois_max+$trois; 
$pdf->Cell($case1,$h,utf8_decode(""), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($quatre), 1,0,"C", false);
$quatre_max=$quatre_max+$quatre; 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($cinq), 1,0,"C", false);
$cinq_max=$cinq_max+$cinq; 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($six), 1,0,"C", false);
$six_max=$six_max+$six; 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($sept), 1,0,"C", false);
$sept_max=$sept_max+$sept; 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($huit), 1,0,"C", false);
$huit_max=$huit_max+$huit; 
$pdf->Cell(7,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Ln();
}
}

$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($un_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($deux_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trois_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($quatre_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($cinq_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($six_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($sept_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($huit_max), 1,0,"C", false); 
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


/*

Résultat 6em

*/

if ($cycle=="PRIMAIRE" && $classe=="6") {
$pdf->Ln();
$pdf->SetFont('arial','B',5);
$pdf->Cell(20, 5, "RESULTAT FINAL",1,0,"L", false);
$pdf->Cell(15, 5, "POINTS OBT.",1,0,"C", false);
$pdf->Cell(10, 5, "MAX",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "MOYENNE ECOLE",1,0,"L", false);
$pdf->Cell(15, 5, " ",1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "ENAFEP",1,0,"L", false);
$pdf->Cell(15, 5, " ",1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "TOTAL",1,0,"L", false);
$pdf->Cell(15, 5, " ",1,0,"C", false);
$pdf->Cell(10, 5, "100",1,0,"C", false);
}


/*  Pied de page */
$pdf->SetFont('arial','',5);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->Cell(80,10,utf8_decode("- L'élève passe dans la classe supérieur(1) "), 0,0,"L", false); 
$pdf->Cell(100,10,utf8_decode(" Fait à ........................Le......../......./..........."), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("- L'élève double la classe(1) "), 0,0,"L", false);
$pdf->SetFont('arial','B',9);
$pdf->Cell(100,10,utf8_decode(" LE CHEF D'ETABLISSEMENT"), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("SCEAU DE L'ECOLE"), 0,0,"R", false);
$pdf->Cell(100,2,utf8_decode("NOM & SIGNATURE"), 0,0,"R", false);
$pdf->Cell(80,10,utf8_decode("  "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,10,utf8_decode("(1) Buffer la mention inutile. "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("NOTE IMPORTANTE: le bulletin est sans valeur s'il est raturé ou surchargé "), 0,0,"L", false);
/* Pied de page */

}


if ($cycle=="EDUCATION DE BASE") {
$pdf->SetFont('arial','B',9);	
$pdf->MultiCell(0,5,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
//$pdf->MultiCell(0,3,"","T", "C", false);
$case_trimestre=55.2;
$pdf->SetFont('arial','B',10);
$pdf->Cell(35,15,"BRANCHE", 1,0,"C",false);
$pdf->SetFont('arial','B',7);
$pdf->Cell($case_trimestre,5,"PREMIER SEMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,5,"DEUXIEME SEMESTRE", 1,0,"C",false);
$pdf->Cell(20,5,"", 1,0,"C",false);
$pdf->Cell(8,5,"", 1,0,"C",true);
$pdf->Cell(20,5,"", 1,0,"C",false);
$pdf->Ln();


$case=7.9;
$case1=6.5;
$pdf->SetFont('arial','B',5);
$pdf->Cell(35,15,"", 0,0,"C",false);
$pdf->Cell($case,10,utf8_decode("Max"), 1,0,"C", false); 
$pdf->Cell($case*2,6,utf8_decode(" TRAV. JOURNAL."), "R",0,"C", false);//4 restant
$pdf->Cell($case*2,10,utf8_decode("Max Exam"), 1,0,"C", false);
$pdf->Cell($case*2,10,utf8_decode("TOTAL"), 1,0,"C", false);
$pdf->Cell($case,10,utf8_decode("Max"), 1,0,"C", false); 
$pdf->Cell($case*2,6,utf8_decode(" TRAV. JOURNAL."), "R",0,"C", false);//4 restant
$pdf->Cell($case*2,10,utf8_decode("Max Exam"), 1,0,"C", false);
$pdf->Cell($case*2,10,utf8_decode("TOTAL"), 1,0,"C", false);
$pdf->Cell(20,10,"TOTAL GENERAL", 1,0,"C",false);
$pdf->Cell(8,10,"", 1,0,"C",true);
$pdf->Cell(20,5,"Exam repechage", 1,0,"C",false);
$pdf->Ln();
$pdf->SetFont('arial','B',5);
$pdf->Cell(35,15,"", 0,0,"C",false);
$pdf->Cell($case,5,utf8_decode(""), "B",0,"C", false); 
$pdf->Cell($case,5,utf8_decode("1er P "), 1,0,"C", false);//4 restant
$pdf->Cell($case,5,utf8_decode("2em P "), 1,0,"C", false);

// Vide 


$pdf->Cell($case*2,10,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case*2,10,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case,10,utf8_decode(" "), 0,0,"C", false); 

// Vide

$pdf->Cell($case,5,utf8_decode("3em P "), 1,0,"C", false);//4 restant
$pdf->Cell($case,5,utf8_decode("4em P "), 1,0,"C", false);

// Vide 

$pdf->Cell($case*2,10,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case*2,10,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell(20,10," ", 0,0,"C",false);
$pdf->Cell(8,0,"", 1,0,"C",true);
// vide

$pdf->Cell(5,5,utf8_decode("%"), 1,0,"C",false);
$pdf->Cell(15,5,"Sign. Prof.", 1,0,"C",false);
$pdf->Ln();
/*********************************
Données *************************/

//193.4 - 48

$pdf->SetFont('arial','B',10);
$pdf->Cell(165.4,5,utf8_decode("Domaine"),"L", 0,"C", false);
$pdf->Cell(28,5,utf8_decode("Domaine"),1, 0,"C", true);
$pdf->Ln();
$pdf->SetFillColor(204,204,204);
$pdf->Cell(165.4,5,utf8_decode("Sous-domaine"),1, 0,"C", true);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(28,5,utf8_decode("Noir"),1, 0,"C", true);
$pdf->Ln();
$pdf->SetFillColor(204,204,204);



$pdf->SetFont('arial','B',9);
$pdf->Cell(35,5,"Cours", 1,0,"L",false);
$pdf->Cell($case,5,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,5,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell(10,5,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,5,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,5,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,5,"  ", 1,0,"C",false);
$pdf->Ln();


// sous-total

$pdf->SetFillColor(204,204,204);



$pdf->SetFont('arial','B',9);
$pdf->Cell(35,5,"Sous-total", 1,0,"L",false);
$pdf->Cell($case,5,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,5,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell(10,5,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,5,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,5,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,5,"  ", 1,0,"C",false);
$pdf->Ln();

// Maxima généraux

$pdf->SetFillColor(204,204,204);



$pdf->SetFont('arial','B',9);
$pdf->Cell(35,5,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case,5,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,5,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,5,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,5,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell(10,5,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,5,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,5,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,5,"  ", 1,0,"C",true);
$pdf->Ln();
$pdf->SetFillColor(204,204,204);
/*********************************
Données *************************/
}



$pdf->Output();
ob_end_flush();
?>


