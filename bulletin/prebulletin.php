
<?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  require("../base.php");
require("../variable_enseignant.php");
ob_start();

require('fpdf.php');
require '../fonction.php';
require 'fonction.php';
class PDF extends FPDF
{

} 



$eleve=!empty($_GET['eleve']) ? trim($_GET['eleve']) : '';
$req_eleve=$con->query("SELECT * FROM eleve  WHERE id='$eleve'");
$data_eleve=$req_eleve->fetch_assoc();

$classe=$data_eleve['classe'];
$cycle=$data_eleve['cycle'];
$section=$data_eleve['section'];
$option=$data_eleve['options'];
require("palmares_generateur.php");
if ($cycle=="MATERNELLE" || $cycle=="PRIMAIRE" || $cycle=="EDUCATION DE BASE") {
  // code...
}else{


/*
  $option=$_POST['option'];
  $section=$_POST['section'];*/

}


/*
Titre
*/


$titre="";


if ($cycle=="MATERNELLE") {
  // code...
  $titre="BULLETIN DE L'ELEVE DEGRE MATERNELLE ( ".getClasse($classe)." ANNEE)     ANNEE SCOLAIRE ".$annee_encours;
}
if ($cycle=="PRIMAIRE") {
  // code...
  $titre="BULLETIN DE L'ELEVE DEGRE PRIMAIRE ( ".getClasse($classe)." ANNEE)     ANNEE SCOLAIRE ".$annee_encours;
}

if ($cycle=="EDUCATION DE BASE") {
  // code...
  $titre=" BULLETIN DE LA ".getClasse($classe)." ANNEE CYCLE TERMINAL DE L'EDUCATION DE BASE ANNEE SCOLAIRE ".$annee_encours;
}
if ($cycle=="HUMANITE") {
  // code...
  $titre=" BULLETIN DE LA ".getClasse($classe)." ANNEE HUMANITE ".$annee_encours;
}

/*
Titre
*/





// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->SetFont('times','B',10);
$pdf->AddPage();

/* Entete */
$pdf->MultiCell(0,1,"R E P U B L I Q U E   D E M O C R A T I Q U E   D U   C O N G O",0, "C", false);
$pdf->MultiCell(0,6,utf8_decode("M I N I S T E R E   D E   L ' E D U C A T I O N   N A T I O N A L E"),0, "C", false);
$pdf->MultiCell(0,1," E T   N O U V E L L E   C I T O Y E N N E T E ",0, "C", false); 
$pdf->Image("drapeau.png", 5,5,20,20,"png");
$pdf->Image("armoirie.png", 175,5,20,20,"png");
$pdf->MultiCell(0,4," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);
$case=7;
$casex=4;
$pdf->Cell(7,$casex,utf8_decode("N° ID."), 0,0,"L", false);
$pdf->Cell(10,$casex,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->MultiCell(0,3," ",0, "C", false);
$pdf->MultiCell(0,2,"","T", "C", false);
$pdf->SetFont('times','B',8);
$req_info=$con->query("SELECT * FROM info_ecole WHERE id='$id_ecole'");
$data_info=$req_info->fetch_assoc();
$nom=$data_eleve['nom']." ".$data_eleve['post']." ".$data_eleve['prenom'];
$pdf->Cell(100,3,"PROVINCE:  ".strtoupper(utf8_decode($data_info['province']??'')), "R", 0, "L", false);
$pdf->Cell(100,3," ELEVE: ".strtoupper($nom), 0, 0, "L", false);
$pdf->Ln();
$pdf->Cell(100,3,"VILLE: ".strtoupper(utf8_decode($data_info['territoire']??'')), "R", 0, "L", false);
$pdf->Cell(100,3," SEXE: ".$data_eleve['sexe'], 0, 0, "L", false);
$pdf->Ln();
$pdf->Cell(100,3,"COMMUNE, TER(1): ".strtoupper(utf8_decode($data_info['commune']??'')), "R", 0, "L", false);
$pdf->Cell(100,3," NE(E) A: ".$data_eleve['lienais']." Le ".substr($data_eleve['datnais'], 8,2)." / ".substr($data_eleve['datnais'], 5,2)." / ".substr($data_eleve['datnais'], 0,4), 0, 0, "L", false);

$pdf->Ln();
$pdf->Cell(100,3,"ECOLE:  ".strtoupper(utf8_decode($nom_ecole)), "R", 0, "L", false);
$pdf->Cell(100,3," CLASSE: ".utf8_decode(getClasse($classe)." ".$cycle), 0, 0, "L", false);
$pdf->Ln();
$pdf->Cell(7,$casex,utf8_decode("CODE: "), 0,0,"L", false);
$pdf->Cell(10,$casex,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell(21,$casex,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell(7,$casex,utf8_decode("N°PERM: "), 0,0,"L", false);
$pdf->Cell(15,$casex,utf8_decode(" "), 0,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$casex,utf8_decode(" "), 1,0,"C", false); 
$pdf->Ln();
$pdf->MultiCell(0,2,"",0, "C", false);
$pdf->MultiCell(0,2,"","T", "C", false);
/* Entete */







/* PRIMAIRE */

if ($cycle=="PRIMAIRE") {
/* Dimensions */
$case=7.5;
$case1=6.5;
$case_trimestre=45.2;
/* Dimensions */ 
  $pdf->SetFont('times','B',7);
/* Bannière */
$pdf->MultiCell(0,2,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,1,"",0, "C", false);
$pdf->SetFont('times','B',10);
$pdf->Cell(35,12,"BRANCHE", 1,0,"C",false);
$pdf->SetFont('times','B',7);
$pdf->Cell($case_trimestre,4,"PREMIER TRIMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,4,"DEUXIEME TRIMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,4,"TROISIEME TRIMESTRE", 1,0,"C",false);
$pdf->Cell(20.5,4,"TOTAL", 1,0,"C",false);
$pdf->Ln();
$case=7.5;
$case1=6.5;
$pdf->SetFont('times','B',7);
$pdf->Cell(35,15,"", 0,0,"C",false);
$pdf->Cell($case1,8,utf8_decode("Max"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("2e p"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode(" P obt"), 1,0,"C", false);

$pdf->Cell($case,8,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("4e p"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false);


$pdf->Cell($case,8,utf8_decode("5e P"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("6e p"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false);

$pdf->Cell(13.5,8,utf8_decode("MAX "), 1,0,"C", false); 
$pdf->Cell(7,8,utf8_decode("P obt"), 1,0,"C", false);
$pdf->Ln();
/* Bannière */
$case=7.5;
$case1=6.5;
$h=3;


$pdf->SetFillColor(204,204,204);
$pdf->SetFont('times','B',7);

/* Variables */

$ponderations=0;
/* Variables */



$req_domaine=$con->query("SELECT * FROM cours_domaine");
while ($domaine=$req_domaine->fetch_assoc()) {
$id_domaine=$domaine['id'];
if (getSousDomaine($id_domaine, $id_ecole,$cycle, $classe, $option)=="vide") {
  
}else{
$pdf->MultiCell(0,4,utf8_decode($domaine['lib']),0, "C", false);
$pdf->MultiCell(0,1,"","T", "C", false);
}

$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");

 while ($sousdomaine=$req_sousdomaine->fetch_assoc()) {
 $id_sousdomaine=$sousdomaine['id'];  
 
if (getCourSD($id_sousdomaine,$id_ecole,$cycle, $classe, $option)=="vide") {
    
 }else{

  $pdf->MultiCell(191,3,utf8_decode($sousdomaine['lib']),0, "L", true);
}

/*
Variables 
*/
$soustotal=0;
$soustotal_cote=0;

/*
Variables 
*/

$req_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option' AND sousdomaine='$id_sousdomaine' OR  ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option' AND domaine='$id_domaine' AND sousdomaine='Aucun'");
  while ($cours=$req_cours->fetch_assoc()) {










    /* Cours */
$pdf->Cell(35,$h,utf8_decode(substr($cours['lib'], 0,26)), 1,0,"L",false);
/* Ponderations...*/
$id_cours=$cours['id'];
$ponderation=getPonderation($id_cours);

$ponderations=$ponderations+$ponderation;
$soustotal=$soustotal+$ponderation;




$pdf->Cell($case1,$h,$ponderation, 1,0,"C", false); 

$pdf->Cell($case1,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderation*2, 1,0,"C", false); 

$pdf->Cell($case1,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderation*4, 1,0,"C", false);

$pdf->Cell($case1,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);

$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false);

$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);
 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false);
 
$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre'), 1,0,"C", false);

$pdf->Cell(13.5,$h,$ponderation*12, 1,0,"C", false);
$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(7,$h,$finaly, 1,0,"C", false);
$pdf->Ln();
/* Cours */
   


  }/* Boucle cours */

if (getCourSD($id_sousdomaine,$id_ecole,$cycle, $classe, $option)!="vide") {
    

$pdf->Cell(35,$h,"SOUS-TOTAL", 1,0,"L",false);
$pdf->Cell($case1,$h,$soustotal, 1,0,"C", false);

$pdf->Cell($case1,$h,getSousTotal($eleve, $id_ecole, 'premier_trimestre', 'premiere',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case1,$h,getSousTotal($eleve, $id_ecole, 'premier_trimestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case1,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case1,$h,getSousTotal($eleve, $id_ecole, 'premier_trimestre', 'examen',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case1,$h,$soustotal*4, 1,0,"C", false);

$pdf->Cell($case1,$h,getStTrimestre($eleve, $id_ecole, 'premier_trimestre',$id_sousdomaine), 1,0,"C", false);

$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_trimestre', 'premiere',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_trimestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_trimestre', 'examen',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*4, 1,0,"C", false);
$pdf->Cell($case,$h,getStTrimestre($eleve, $id_ecole, 'deuxieme_trimestre',$id_sousdomaine), 1,0,"C", false);

$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'troisieme_trimestre', 'premiere',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'troisieme_trimestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'troisieme_trimestre', 'examen',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*4, 1,0,"C", false);
$pdf->Cell($case,$h,getStTrimestre($eleve, $id_ecole, 'troisieme_trimestre',$id_sousdomaine), 1,0,"C", false);

$pdf->Cell(13.5,$h,$soustotal*12, 1,0,"C", false);
 $finaly=(int)getStTrimestre($eleve, $id_ecole, 'premier_trimestre',$id_sousdomaine)+(int)getStTrimestre($eleve, $id_ecole, 'deuxieme_trimestre',$id_sousdomaine)+(int)getStTrimestre($eleve, $id_ecole, 'troisieme_trimestre',$id_sousdomaine);
 if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(7,$h,$finaly, 1,0,"C", false);
$pdf->Ln();
 }

}/* Boucle sous-domaine */




}/* Boucle domaine */











$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case1,$h,$ponderations, 1,0,"C", false); 
$pdf->Cell($case1,$h,getMaxima($eleve, $id_ecole,  'premier_trimestre','premiere'), 1,0,"C", false); 
$pdf->Cell($case1,$h,getMaxima($eleve, $id_ecole,  'premier_trimestre','deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderations*2, 1,0,"C", false); 
$pdf->Cell($case1,$h,getMaxima($eleve, $id_ecole,  'premier_trimestre','examen'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderations*4, 1,0,"C", false); 
$pdf->Cell($case1,$h,getTrimMaxima($eleve, $id_ecole, 'premier_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 
$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'troisieme_trimestre','premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'troisieme_trimestre','deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'troisieme_trimestre','examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 
$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre'), 1,0,"C", false);
$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(13.5,$h,$ponderations*12, 1,0,"C", false); 
$pdf->Cell(7,$h,$finaly, 1,0,"C", false);
$pdf->Ln();



$pdf->SetFillColor(0,0,0);
$pdf->Cell(35,$h,"POURCENTAGE", 1,0,"L",false);
$pdf->Cell($case1,$h,"", 1,0,"C", true); 
$pdf->Cell($case1,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_trimestre','premiere'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case1,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_trimestre','deuxieme'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_trimestre','examen'), $ponderations*2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'premier_trimestre'), $ponderations*4), 1,0,"C", false);

$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','premiere'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','deuxieme'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','examen'), $ponderations*2), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre'), $ponderations*4), 1,0,"C", false);

$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'troisieme_trimestre','premiere'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'troisieme_trimestre','deuxieme'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'troisieme_trimestre','examen'), $ponderations*2), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre'), $ponderations*4), 1,0,"C", false);

$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,getPourcentage($finaly, $ponderations*12), 1,0,"C", false);
$pdf->Ln();

$pdf->Cell(35,$h,"PLACE", 1,0,"L",false);

$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'premiere'), 1,0,"C", false);

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'deuxieme'), 1,0,"C", false); 

$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true);

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'examen'), 1,0,"C", false);

$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true);

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'all'), 1,0,"C", false);


$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'deuxieme'), 1,0,"C", false); 


$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 

$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'examen'), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 

$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'all'), 1,0,"C", false);

$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'all'), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'trimestre'), 1,0,"C", false);
$pdf->Ln();
$pdf->Cell(35,$h,"NBR ELEVE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);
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

if (getClasse($classe)=="6") {
$pdf->Ln();
$pdf->SetFont('arial','B',5);
$pdf->Cell(20, 5, "RESULTAT FINAL",1,0,"L", false);
$pdf->Cell(15, 5, "POINTS OBT.",1,0,"C", false);
$pdf->Cell(10, 5, "MAX",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "MOYENNE ECOLE",1,0,"L", false);
$pdf->Cell(15, 5, getPtsEpreuve($eleve, 'moyenne'),1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "ENAFEP",1,0,"L", false);
$pdf->Cell(15, 5, getPtsEpreuve($eleve, 'examen'),1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "TOTAL",1,0,"L", false);
$pdf->Cell(15, 5, (int)getPtsEpreuve($eleve, 'examen')+(int)getPtsEpreuve($eleve, 'moyenne'),1,0,"C", false);
$pdf->Cell(10, 5, "100",1,0,"C", false);
}


/*  Pied de page */
$pdf->SetFont('times','',5);
$pdf->MultiCell(0,5," ",0, "C", false);
$pdf->Cell(80,5,utf8_decode("- L'élève passe dans la classe supérieur(1) "), 0,0,"L", false); 
$pdf->Cell(100,5,utf8_decode(" Fait à ........................Le......../......./..........."), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("- L'élève double la classe(1) "), 0,0,"L", false);
$pdf->SetFont('times','B',9);
$pdf->Cell(100,5,utf8_decode(" LE CHEF D'ETABLISSEMENT"), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("SCEAU DE L'ECOLE"), 0,0,"R", false);
$pdf->Cell(100,2,utf8_decode("NOM & SIGNATURE"), 0,0,"R", false);
$pdf->Cell(80,5,utf8_decode("  "), 0,0,"L", false);
$pdf->Ln();
$pdf->SetFont('times','B',6);
$pdf->Cell(80,5,utf8_decode("(1) Buffer la mention inutile. "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("NOTE IMPORTANTE: le bulletin est sans valeur s'il est raturé ou surchargé "), 0,0,"L", false);
/* Pied de page */


}











/*
Education de base 
*/



if ($cycle=="EDUCATION DE BASE") {
$pdf->SetFont('times','B',9); 
$pdf->MultiCell(0,5,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
//$pdf->MultiCell(0,3,"","T", "C", false);
$case_trimestre=55.2;
$pdf->SetFont('times','B',10);
$pdf->Cell(35,15,"BRANCHE", 1,0,"C",false);
$pdf->SetFont('times','B',7);
$pdf->Cell($case_trimestre,5,"PREMIER SEMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,5,"DEUXIEME SEMESTRE", 1,0,"C",false);
$pdf->Cell(20,5,"", 1,0,"C",false);
$pdf->Cell(8,5,"", 1,0,"C",true);
$pdf->Cell(20,5,"", 1,0,"C",false);
$pdf->Ln();

$h=3;
$case=7.9;
$case1=6.5;
$pdf->SetFont('times','B',5);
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
$pdf->SetFont('times','B',5);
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
/* Variables */

$ponderations=0;
/* Variables */

$pdf->SetFont('times','B',7);

$req_domaine=$con->query("SELECT * FROM cours_domaine");
while ($domaine=$req_domaine->fetch_assoc()) {
  // code...
$id_domaine=$domaine['id'];
if (getSousDomaine($id_domaine, $id_ecole,$cycle, $classe, $option)=="vide") {
  
}else{

$pdf->Cell(165.4,$h,utf8_decode($domaine['lib']),"L", 0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(28,$h,utf8_decode("Domaine"),1, 0,"C", true);
$pdf->Ln();
}


$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");

 while ($sousdomaine=$req_sousdomaine->fetch_assoc()) {
 $id_sousdomaine=$sousdomaine['id'];  
 
if (getCourSD($id_sousdomaine,$id_ecole,$cycle, $classe, $option)=="vide") {
    
 }else{

$pdf->SetFillColor(204,204,204);
$pdf->Cell(165.4,$h,utf8_decode($sousdomaine['lib']),1, 0,"C", true);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(28,$h,utf8_decode("Noir"),1, 0,"C", true);
$pdf->Ln();
$pdf->SetFillColor(204,204,204);
}

/*
Variables 
*/
$soustotal=0;

/*
Variables 
*/

$req_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option' AND sousdomaine='$id_sousdomaine' OR  ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option' AND domaine='$id_domaine' AND sousdomaine='Aucun' ORDER BY points ASC");
  while ($cours=$req_cours->fetch_assoc()) {
$id_cours=$cours['id'];
$ponderation=getPonderation($id_cours);
$ponderations=$ponderations+$ponderation;
$soustotal=$soustotal+$ponderation;
$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode(substr($cours['lib'], 0,26)), 1,0,"L",false);
$pdf->Cell($case,$h,$ponderation,1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'deuxieme'), 1,0,"C", false);



$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false); 

$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre'), 1,0,"C", false);


// semestre 2


$pdf->Cell($case,$h,$ponderation,1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'deuxieme'), 1,0,"C", false);



$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false); 

$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre'), 1,0,"C", false);

// Total general
$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(10,$h,$ponderation*8, 1,0,"C", false);
$pdf->Cell(10,$h,$finaly, 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();
}/* Boucle Cours */

if (getCourSD($id_sousdomaine,$id_ecole,$cycle, $classe, $option)!="vide") {

$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,"Sous-total", 1,0,"L",false);
$pdf->Cell($case,$h,$soustotal,1,0,"C", false); 
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'premier_semestre', 'premiere',$id_sousdomaine), 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'premier_semestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false);




$pdf->Cell($case,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'premier_semestre', 'examen',$id_sousdomaine), 1,0,"C", false);
$pdf->Cell($case,$h,$soustotal*4, 1,0,"C", false); 



$pdf->Cell($case,$h,getStTrimestre($eleve, $id_ecole, 'premier_semestre',$id_sousdomaine), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,$soustotal,1,0,"C", false); 
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_semestre', 'premiere',$id_sousdomaine), 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_semestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false);




$pdf->Cell($case,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_semestre', 'examen',$id_sousdomaine), 1,0,"C", false);
$pdf->Cell($case,$h,$soustotal*4, 1,0,"C", false); 



$pdf->Cell($case,$h,getStTrimestre($eleve, $id_ecole, 'deuxieme_semestre',$id_sousdomaine), 1,0,"C", false);

// Total general
 $finaly=(int)getStTrimestre($eleve, $id_ecole, 'premier_semestre',$id_sousdomaine)+(int)getStTrimestre($eleve, $id_ecole, 'deuxieme_semestre',$id_sousdomaine);
 if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(10,$h,$soustotal*8, 1,0,"C", false);
$pdf->Cell(10,$h,$finaly, 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();

}




}/* Boucle sous-domaine */

}/* Boucle domaine */











$pdf->SetFillColor(0,0,0);











// Maxima généraux

$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case,$h,$ponderations,1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'premier_semestre','premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'premier_semestre','deuxieme'), 1,0,"C", false);




$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'premier_semestre','examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 



$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'premier_semestre'), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,$ponderations,1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_semestre','premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_semestre','deuxieme'), 1,0,"C", false);




$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_semestre','examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 



$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre'), 1,0,"C", false);

// Total general
$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_semestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(10,$h,$ponderations*8, 1,0,"C", false);
$pdf->Cell(10,$h,$finaly, 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();
$pdf->SetFillColor(0,0,0);


/*
$pdf->Cell(35,$h,utf8_decode("Totaux"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'premier_semestre','premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,"", 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,"", 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,"", 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();

*/

$pdf->Cell(35,$h,utf8_decode("POURCENTAGE"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_semestre','premiere'), $ponderations), 1,0,"C", false);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_semestre','deuxieme'), $ponderations), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_semestre','examen'), $ponderations*2), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'premier_semestre'), $ponderations*4), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_semestre','premiere'), $ponderations), 1,0,"C", false);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_semestre','deuxieme'), $ponderations), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_semestre','examen'), $ponderations*2), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre'), $ponderations*4), 1,0,"C", false);

// Total general
$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_semestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,getPourcentage($finaly, $ponderations*8), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("PLACE/NBR ELEVE"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'deuxieme'), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'all'), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'deuxieme'), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'all'), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'semestre'), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();




$pdf->Cell(35,$h,utf8_decode("APPLICATION"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("CONDUITE"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();


$pdf->Cell(35,$h,utf8_decode("SIGNATURE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode(" "),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();
/*********************************
Données *************************/


if (getClasse($classe)=="8") {
$pdf->Ln();
$pdf->SetFont('arial','B',5);


$pdf->Cell(20, 5, "RESULTAT FINAL",1,0,"L", false);
$pdf->Cell(15, 5, "POINTS OBT.",1,0,"C", false);
$pdf->Cell(10, 5, "MAX",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "MOYENNE ECOLE",1,0,"L", false);
$pdf->Cell(15, 5, getPtsEpreuve($eleve, 'moyenne'),1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "TENASOSP",1,0,"L", false);
$pdf->Cell(15, 5, getPtsEpreuve($eleve, 'examen'),1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "TOTAL",1,0,"L", false);
$pdf->Cell(15, 5, (int)getPtsEpreuve($eleve, 'examen')+(int)getPtsEpreuve($eleve, 'moyenne'),1,0,"C", false);
$pdf->Cell(10, 5, "100",1,0,"C", false);
}
/*  Pied de page */
$pdf->SetFont('times','',5);
$pdf->MultiCell(0,5," ",0, "C", false);
$pdf->Cell(80,5,utf8_decode("- L'élève passe dans la classe supérieur(1) "), 0,0,"L", false); 
$pdf->Cell(100,5,utf8_decode(" Fait à ........................Le......../......./..........."), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("- L'élève double la classe(1) "), 0,0,"L", false);
$pdf->SetFont('times','B',9);
$pdf->Cell(100,5,utf8_decode(" LE CHEF D'ETABLISSEMENT"), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("SCEAU DE L'ECOLE"), 0,0,"R", false);
$pdf->Cell(100,2,utf8_decode("NOM & SIGNATURE"), 0,0,"R", false);
$pdf->Cell(80,5,utf8_decode("  "), 0,0,"L", false);
$pdf->Ln();
$pdf->SetFont('times','B',6);
$pdf->Cell(80,5,utf8_decode("(1) Buffer la mention inutile. "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("NOTE IMPORTANTE: le bulletin est sans valeur s'il est raturé ou surchargé "), 0,0,"L", false);


}








if ($cycle=="HUMANITE") {
$pdf->SetFont('times','B',9); 
$pdf->MultiCell(0,5,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
//$pdf->MultiCell(0,3,"","T", "C", false);
$case_trimestre=55.2;
$pdf->SetFont('times','B',10);
$pdf->Cell(35,15,"BRANCHE", 1,0,"C",false);
$pdf->SetFont('times','B',7);
$pdf->Cell($case_trimestre,5,"PREMIER SEMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,5,"DEUXIEME SEMESTRE", 1,0,"C",false);
$pdf->Cell(20,5,"", 1,0,"C",false);
$pdf->Cell(8,5,"", 1,0,"C",true);
$pdf->Cell(20,5,"", 1,0,"C",false);
$pdf->Ln();

$h=3;
$case=7.9;
$case1=6.5;
$pdf->SetFont('times','B',5);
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
$examen="Examen de repechage";
if (getClasse($classe)=="4") {
  $examen="Examen d'Etat";
}
$pdf->Cell(20,5,utf8_decode($examen), 1,0,"C",false);
$pdf->Ln();
$pdf->SetFont('times','B',5);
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
$pdf->Cell(15,5,"Max", 1,0,"C",false);
$pdf->Ln();
/*********************************
Données *************************/

//193.4 - 48

/* Variables */

$ponderations=0;
/* Variables */

$pdf->SetFont('times','B',7);
/*
$req_domaine=$con->query("SELECT * FROM cours_domaine");
while ($domaine=$req_domaine->fetch_assoc()) {
$id_domaine=$domaine['id'];
if (getSousDomaine($id_domaine, $id_ecole,$cycle, $classe, $option)=="vide") {
  
}else{

$pdf->Cell(165.4,$h,"domaine","L", 0,"C", false);
$pdf->Ln();

}

$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");

 while ($sousdomaine=$req_sousdomaine->fetch_assoc()) {
 $id_sousdomaine=$sousdomaine['id'];  
 
if (getCourSD($id_sousdomaine,$id_ecole,$cycle, $classe, $option)=="vide") {
    
 }else{

$pdf->SetFillColor(204,204,204);

$pdf->Cell(165.4,$h,"sousdomaine",1, 0,"C", true);
$pdf->SetFillColor(0,0,0);
//$pdf->Cell(28,$h,utf8_decode("Noir"),1, 0,"C", true);
$pdf->Ln();
$pdf->SetFillColor(204,204,204);
}*/

/*
Variables 
*/
$soustotal=0;

/*
Variables 
*/

$req_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option' ORDER BY points DESC");
  while ($cours=$req_cours->fetch_assoc()) {


$id_cours=$cours['id'];
$ponderation=getPonderation($id_cours);
$ponderations=$ponderations+$ponderation;



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode(substr($cours['lib'], 0,26)), 1,0,"L",false);
$pdf->Cell($case,$h,$ponderation,1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'deuxieme'), 1,0,"C", false);



$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false); 

$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre'), 1,0,"C", false);
// semestre 2


$pdf->Cell($case,$h,$ponderation,1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'deuxieme'), 1,0,"C", false);



$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false); 


$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre'), 1,0,"C", false);

// Total general
$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(10,$h,$ponderation*8, 1,0,"C", false);
$pdf->Cell(10,$h,$finaly, 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();

 }/* Boucle cours */



$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,"Maxima généraux", 1,0,"L",false);
$pdf->Cell($case,$h,$ponderations,1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'premier_semestre','premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'premier_semestre','deuxieme'), 1,0,"C", false);



$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'premier_semestre','examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 

$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'premier_semestre'), 1,0,"C", false);
// semestre 2


$pdf->Cell($case,$h,$ponderations,1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_semestre','premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_semestre','deuxieme'), 1,0,"C", false);



$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false);
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_semestre','examen'), 1,0,"C", false);
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 


$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre'), 1,0,"C", false);

// Total general
$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_semestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(10,$h,$ponderations*8, 1,0,"C", false);
$pdf->Cell(10,$h,$finaly, 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();




$pdf->SetFillColor(0,0,0);

/*
// Maxima généraux

$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", false); 
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false); 



$pdf->Cell($case,$h,"", 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", false); 
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false); 



$pdf->Cell($case,$h,"", 1,0,"C", false);
// Total general

$pdf->Cell(10,$h,"", 1,0,"C", false);
$pdf->Cell(10,$h,"", 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();
$pdf->SetFillColor(0,0,0);

$pdf->Cell(35,$h,utf8_decode("Totaux"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,"", 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,"", 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,"", 1,0,"C", false);
// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,"", 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();

*/

$pdf->Cell(35,$h,utf8_decode("POURCENTAGE"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_semestre','premiere'),$ponderations), 1,0,"C", false);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_semestre','deuxieme'),$ponderations), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_semestre','examen'),$ponderations*2), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'premier_semestre'), $ponderations*4), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_semestre','premiere'),$ponderations), 1,0,"C", false);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_semestre','deuxieme'),$ponderations), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_semestre','examen'),$ponderations*2), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre'), $ponderations*4), 1,0,"C", false);

// Total general
$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_semestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,getPourcentage($finaly, $ponderations*8), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("PLACE/NBR ELEVE"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'deuxieme'), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_semestre', 'all'), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'premiere'), 1,0,"C", false);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'deuxieme'), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'all'), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_semestre', 'semestre'), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();




$pdf->Cell(35,$h,utf8_decode("APPLICATION"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("CONDUITE"), 1,0,"L",false);
$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,"",1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,"", 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,"", 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,"", 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();


$pdf->Cell(35,$h,utf8_decode("SIGNATURE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode(""),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode(" "),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();
/*********************************
Données *************************/
/*  Pied de page */

if (getClasse($classe)=="4") {
$pdf->Ln();
$pdf->SetFont('arial','B',5);


$pdf->Cell(20, 5, "RESULTAT FINAL",1,0,"L", false);
$pdf->Cell(15, 5, "POINTS OBT.",1,0,"C", false);
$pdf->Cell(10, 5, "MAX",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "MOYENNE ECOLE",1,0,"L", false);
$pdf->Cell(15, 5, getPtsEpreuve($eleve, 'moyenne'),1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "EXETAT",1,0,"L", false);
$pdf->Cell(15, 5, getPtsEpreuve($eleve, 'examen'),1,0,"C", false);
$pdf->Cell(10, 5, "50",1,0,"C", false);
$pdf->Ln();
$pdf->Cell(20, 5, "TOTAL",1,0,"L", false);
$pdf->Cell(15, 5, (int)getPtsEpreuve($eleve, 'examen')+(int)getPtsEpreuve($eleve, 'moyenne'),1,0,"C", false);
$pdf->Cell(10, 5, "100",1,0,"C", false);
}


$pdf->SetFont('times','',5);
$pdf->MultiCell(0,5," ",0, "C", false);
$pdf->Cell(80,5,utf8_decode("- L'élève passe dans la classe supérieur(1) "), 0,0,"L", false); 
$pdf->Cell(100,5,utf8_decode(" Fait à ........................Le......../......./..........."), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("- L'élève double la classe(1) "), 0,0,"L", false);
$pdf->SetFont('times','B',9);
$pdf->Cell(100,5,utf8_decode(" LE CHEF D'ETABLISSEMENT"), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("SCEAU DE L'ECOLE"), 0,0,"R", false);
$pdf->Cell(100,2,utf8_decode("NOM & SIGNATURE"), 0,0,"R", false);
$pdf->Cell(80,5,utf8_decode("  "), 0,0,"L", false);
$pdf->Ln();
$pdf->SetFont('times','B',6);
$pdf->Cell(80,5,utf8_decode("(1) Buffer la mention inutile. "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("NOTE IMPORTANTE: le bulletin est sans valeur s'il est raturé ou surchargé "), 0,0,"L", false);


}








/* PRIMAIRE */

if ($cycle=="MATERNELLE") {
/* Dimensions */
$case=7.5;
$case1=6.5;
$case_trimestre=45.2;
/* Dimensions */ 
  $pdf->SetFont('times','B',7);
/* Bannière */
$pdf->MultiCell(0,2,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,1,"",0, "C", false);
$pdf->SetFont('times','B',10);
$pdf->Cell(35,12,"BRANCHE", 1,0,"C",false);
$pdf->SetFont('times','B',7);
$pdf->Cell($case_trimestre,4,"PREMIER TRIMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,4,"DEUXIEME TRIMESTRE", 1,0,"C",false);
$pdf->Cell($case_trimestre,4,"TROISIEME TRIMESTRE", 1,0,"C",false);
$pdf->Cell(20.5,4,"TOTAL", 1,0,"C",false);
$pdf->Ln();
$case=7.5;
$case1=6.5;
$pdf->SetFont('times','B',7);
$pdf->Cell(35,15,"", 0,0,"C",false);
$pdf->Cell($case1,8,utf8_decode("Max"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("2e p"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case1,8,utf8_decode(" P obt"), 1,0,"C", false);

$pdf->Cell($case,8,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("4e p"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false);


$pdf->Cell($case,8,utf8_decode("5e P"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("6e p"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Ex"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode("Trim "), 1,0,"C", false); 
$pdf->Cell($case,8,utf8_decode(" P obt"), 1,0,"C", false);

$pdf->Cell(13.5,8,utf8_decode("MAX "), 1,0,"C", false); 
$pdf->Cell(7,8,utf8_decode("P obt"), 1,0,"C", false);
$pdf->Ln();
/* Bannière */
$case=7.5;
$case1=6.5;
$h=3;


$pdf->SetFillColor(204,204,204);
$pdf->SetFont('times','B',7);

/* Variables */

$ponderations=0;
/* Variables */



$req_domaine=$con->query("SELECT * FROM cours_groupe");
while ($domaine=$req_domaine->fetch_assoc()) {
$id_domaine=$domaine['id'];
if (getSousDomaine($id_domaine, $id_ecole,$cycle, $classe, $option)=="vide") {
  
}else{
$pdf->MultiCell(0,4,utf8_decode($domaine['lib']),0, "C", false);
$pdf->MultiCell(0,1,"","T", "C", false);
}

$req_sousdomaine=$con->query("SELECT * FROM cours_activite WHERE groupe='$id_domaine'");

 while ($sousdomaine=$req_sousdomaine->fetch_assoc()) {
 $id_sousdomaine=$sousdomaine['id'];  
 
if (getCourSD($id_sousdomaine,$id_ecole,$cycle, $classe, $option)=="vide") {
    //$pdf->MultiCell(191,3,utf8_decode($sousdomaine['lib']),0, "L", true);
 }else{

  $pdf->MultiCell(191,3,utf8_decode($sousdomaine['lib']),0, "L", true);
}

/*
Variables 
*/
$soustotal=0;

/*
Variables 
*/

$req_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option' AND sousdomaine='$id_sousdomaine' OR  ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option' AND domaine='$id_domaine' AND sousdomaine='Aucun'");
  while ($cours=$req_cours->fetch_assoc()) {










    /* Cours */
$pdf->Cell(35,$h,utf8_decode(substr($cours['lib'], 0,26)), 1,0,"L",false);
/* Ponderations...*/
$id_cours=$cours['id'];
$ponderation=getPonderation($id_cours);

$ponderations=$ponderations+$ponderation;
$soustotal=$soustotal+$ponderation;
$pdf->Cell($case1,$h,$ponderation, 1,0,"C", false); 

$pdf->Cell($case1,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderation*2, 1,0,"C", false); 

$pdf->Cell($case1,$h,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderation*4, 1,0,"C", false);

$pdf->Cell($case1,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);

$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false);

$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*2, 1,0,"C", false);
 
$pdf->Cell($case,$h,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderation*4, 1,0,"C", false);
 
$pdf->Cell($case,$h,getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre'), 1,0,"C", false);

$pdf->Cell(13.5,$h,$ponderation*12, 1,0,"C", false);
$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(7,$h,$finaly, 1,0,"C", false);
$pdf->Ln();
/* Cours */
   


  }/* Boucle cours */

if (getCourSD($id_sousdomaine,$id_ecole,$cycle, $classe, $option)!="vide") {
    

$pdf->Cell(35,$h,"SOUS-TOTAL", 1,0,"L",false);
$pdf->Cell($case1,$h,$soustotal, 1,0,"C", false);

$pdf->Cell($case1,$h,getSousTotal($eleve, $id_ecole, 'premier_trimestre', 'premiere',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case1,$h,getSousTotal($eleve, $id_ecole, 'premier_trimestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case1,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case1,$h,getSousTotal($eleve, $id_ecole, 'premier_trimestre', 'examen',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case1,$h,$soustotal*4, 1,0,"C", false);
$pdf->Cell($case1,$h,getStTrimestre($eleve, $id_ecole, 'premier_trimestre',$id_sousdomaine), 1,0,"C", false);

$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_trimestre', 'premiere',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_trimestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'deuxieme_trimestre', 'examen',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*4, 1,0,"C", false);
$pdf->Cell($case,$h,getStTrimestre($eleve, $id_ecole, 'deuxieme_trimestre',$id_sousdomaine), 1,0,"C", false);

$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'troisieme_trimestre', 'premiere',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'troisieme_trimestre', 'deuxieme',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*2, 1,0,"C", false);
$pdf->Cell($case,$h,getSousTotal($eleve, $id_ecole, 'troisieme_trimestre', 'examen',$id_sousdomaine), 1,0,"C", false); 
$pdf->Cell($case,$h,$soustotal*4, 1,0,"C", false);
$pdf->Cell($case,$h,getStTrimestre($eleve, $id_ecole, 'troisieme_trimestre',$id_sousdomaine), 1,0,"C", false);

$pdf->Cell(13.5,$h,$soustotal*12, 1,0,"C", false);
 $finaly=(int)getStTrimestre($eleve, $id_ecole, 'premier_trimestre',$id_sousdomaine)+(int)getStTrimestre($eleve, $id_ecole, 'deuxieme_trimestre',$id_sousdomaine)+(int)getStTrimestre($eleve, $id_ecole, 'troisieme_trimestre',$id_sousdomaine);
 if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(7,$h,$finaly, 1,0,"C", false);
$pdf->Ln();
 }

}/* Boucle sous-domaine */




}/* Boucle domaine */










$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case1,$h,$ponderations, 1,0,"C", false); 
$pdf->Cell($case1,$h,getMaxima($eleve, $id_ecole,  'premier_trimestre','premiere'), 1,0,"C", false); 
$pdf->Cell($case1,$h,getMaxima($eleve, $id_ecole,  'premier_trimestre','deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderations*2, 1,0,"C", false); 
$pdf->Cell($case1,$h,getMaxima($eleve, $id_ecole,  'premier_trimestre','examen'), 1,0,"C", false); 
$pdf->Cell($case1,$h,$ponderations*4, 1,0,"C", false); 
$pdf->Cell($case1,$h,getTrimMaxima($eleve, $id_ecole, 'premier_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 
$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre'), 1,0,"C", false);

$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'troisieme_trimestre','premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'troisieme_trimestre','deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*2, 1,0,"C", false); 
$pdf->Cell($case,$h,getMaxima($eleve, $id_ecole,  'troisieme_trimestre','examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,$ponderations*4, 1,0,"C", false); 
$pdf->Cell($case,$h,getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre'), 1,0,"C", false);
$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(13.5,$h,$ponderations*12, 1,0,"C", false); 
$pdf->Cell(7,$h,$finaly, 1,0,"C", false);
$pdf->Ln();



$pdf->SetFillColor(0,0,0);
$pdf->Cell(35,$h,"POURCENTAGE", 1,0,"L",false);
$pdf->Cell($case1,$h,"", 1,0,"C", true); 
$pdf->Cell($case1,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_trimestre','premiere'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case1,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_trimestre','deuxieme'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'premier_trimestre','examen'), $ponderations*2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'premier_trimestre'), $ponderations*4), 1,0,"C", false);

$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','premiere'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','deuxieme'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'deuxieme_trimestre','examen'), $ponderations*2), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre'), $ponderations*4), 1,0,"C", false);

$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'troisieme_trimestre','premiere'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'troisieme_trimestre','deuxieme'), $ponderations), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getMaxima($eleve, $id_ecole,  'troisieme_trimestre','examen'), $ponderations*2), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getPourcentage(getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre'), $ponderations*4), 1,0,"C", false);

$finaly=(int)getTrimMaxima($eleve, $id_ecole, 'premier_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'deuxieme_trimestre')+(int)getTrimMaxima($eleve, $id_ecole, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,getPourcentage($finaly, $ponderations*12), 1,0,"C", false);
$pdf->Ln();


$pdf->Cell(35,$h,"PLACE", 1,0,"L",false);

$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'premiere'), 1,0,"C", false);

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'deuxieme'), 1,0,"C", false); 

$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true);

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'examen'), 1,0,"C", false);

$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true);

$pdf->Cell($case1,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'premier_trimestre', 'all'), 1,0,"C", false);


$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'deuxieme'), 1,0,"C", false); 


$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 

$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'examen'), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 

$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'all'), 1,0,"C", false);

$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'all'), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'troisieme_trimestre', 'trimestre'), 1,0,"C", false);
$pdf->Ln();


$pdf->Cell(35,$h,"NBR ELEVE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(nbrEleve($classe, $cycle, $section, $option, $id_ecole)), 1,0,"C", false);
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




/*  Pied de page */
$pdf->SetFont('times','',5);
$pdf->MultiCell(0,5," ",0, "C", false);
$pdf->Cell(80,5,utf8_decode("- L'élève passe dans la classe supérieur(1) "), 0,0,"L", false); 
$pdf->Cell(100,5,utf8_decode(" Fait à ........................Le......../......./..........."), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("- L'élève double la classe(1) "), 0,0,"L", false);
$pdf->SetFont('times','B',9);
$pdf->Cell(100,5,utf8_decode(" LE CHEF D'ETABLISSEMENT"), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("SCEAU DE L'ECOLE"), 0,0,"R", false);
$pdf->Cell(100,2,utf8_decode("NOM & SIGNATURE"), 0,0,"R", false);
$pdf->Cell(80,5,utf8_decode("  "), 0,0,"L", false);
$pdf->Ln();
$pdf->SetFont('times','B',6);
$pdf->Cell(80,5,utf8_decode("(1) Buffer la mention inutile. "), 0,0,"L", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("NOTE IMPORTANTE: le bulletin est sans valeur s'il est raturé ou surchargé "), 0,0,"L", false);
/* Pied de page */


}








 

$pdf->Output();
ob_end_flush();
?>


