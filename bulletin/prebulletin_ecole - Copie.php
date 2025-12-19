
<?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  require("../base.php");
require("../variable_ecole.php");
ob_start();

require('fpdf.php');
require '../fonction.php';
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
/*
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
*/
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
$pdf->MultiCell(0,1,"REPUBLIQUE DEMOCRATIQUE DU CONGO",0, "C", false);
$pdf->MultiCell(0,6,utf8_decode("MINISTERE DE L'EDUCATION NATIONALE"),0, "C", false);
$pdf->MultiCell(0,1," ET NOUVELLE CITOYENNETE",0, "C", false); 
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


                          















if ($cycle=="PRIMAIRE") {
	// Bulletin primaire

$pdf->SetFont('times','B',7);
/* Bannière */
$pdf->MultiCell(0,2,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,1,"",0, "C", false);
//$pdf->MultiCell(0,3,"","T", "C", false);
$case_trimestre=45.2;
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
$un_max=0;
$deux_max=0;
$trois_max=0;
$quatre_max=0;
$cinq_max=0;
$six_max=0;
$sept_max=0;
$huit_max=0;

$max_p1=0;
                           $max_p2=0;
                            $max_t1_ex=0;
                            $max_p3=0;
                             $max_p4=0;
                             $max_t2_ex=0;
                              $max_p5=0;
                               $max_p6=0;
                               $max_t3_ex=0;
                                $max_tt=0;
                                $max_trim1=0;
                                $max_trim2=0;
                                $max_trim3=0;

                                 $trim1=0;
                                $trim2=0;
                                $trim3=0;

/* Données */
$req_cours=$con->query("SELECT DISTINCT domaine FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle'");
while ($data_cours=$req_cours->fetch_assoc()) {
	// code...
$id_domaine=$data_cours['domaine'];


$pdf->SetFillColor(204,204,204);
$pdf->SetFont('times','B',7);
$pdf->MultiCell(0,4,utf8_decode(getLib($id_domaine, 'cours_domaine')),0, "C", false);
$pdf->MultiCell(0,1,"","T", "C", false);

 

                
                					

                $total=0;
      

                 $trimestre="";
$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");
while ($data_sousdoamine=$req_sousdomaine->fetch_assoc()) {
	// code...
$id_sousdomaine=$data_sousdoamine['id'];
$sd=getLib($id_sousdomaine,'cours_sousdomaine');
if ($sd=="Aucun") {
	$sd="";
}

$vers=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

$dv=$vers->fetch_assoc();
if (isset($dv['id'])) {
	$pdf->MultiCell(191,3,utf8_decode($sd),0, "L", true);
}


$t_p1=0;
                           $t_p2=0;
                            $t_t1_ex=0;
                            $t_p3=0;
                             $t_p4=0;
                             $t_t2_ex=0;
                              $t_p5=0;
                               $t_p6=0;
                               $t_t3_ex=0;
                                $t_tt=0;

                                $un=0;
$deux=0;
$trois=0;
$quatre=0;
$cinq=0;
$six=0;
$sept=0;
$huit=0;
	$premiere=0;
   $deuxieme=0;
   $troisieme=0; 

$req_all_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

while ($all_cours=$req_all_cours->fetch_assoc()) {
	// code...
      					
													


																
                          $cours=$all_cours['id'];
                          $p1=0; $p2=0;$p3=0;$p4=0;$p5=0;$p6=0;$p7=0;
                          $ex1=0;$ex2=0;$ex3=0;
                          $id_eleve=addslashes($data_eleve['id']??"");


$req_cote1=$con->query("SELECT * FROM premier_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote1=$req_cote1->fetch_assoc();
                          if (isset($data_cote1['premiere'])) {
                            // code...
                          $p1=(int)$data_cote1['premiere']??0;
                          $p2=(int)$data_cote1['deuxieme']??0;
                          $ex1=(int)$data_cote1['examen']??0;
                          }
                         
                          $premiere=$p1+$p2+$ex1;

$req_cote2=$con->query("SELECT * FROM deuxieme_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote2=$req_cote2->fetch_assoc();
                          if (isset($data_cote2['premiere'])) {
                          $p3=(int)$data_cote2['premiere']??0;
                          $p4=(int)$data_cote2['deuxieme']??0;
                          $ex2=(int)$data_cote2['examen']??0;
                          }

                          
                          $deuxieme=$p3+$p4+$ex2;

$req_cote3=$con->query("SELECT * FROM troisieme_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote3=$req_cote3->fetch_assoc();
                          if (isset($data_cote3['premiere'])) {
                            // code...
                            $p5=(int)$data_cote3['premiere']??0;
                          $p6=(int)$data_cote3['deuxieme']??0;
                          $ex3=(int)$data_cote3['examen']??0;
                          }
                          
                          $troisieme=$p5+$p5+$ex3;
                          $t_p1=$t_p1+$p1;
                           $t_p2=$t_p2+$p2;
                            $t_t1_ex=$t_t1_ex+$ex1;
                            $tt1=$t_p1+$t_p2+$t_t1_ex;
                            $t_p3=$t_p3+$p3;
                             $t_p4=$t_p4+$p4;
                             $t_t2_ex=$t_t2_ex+$ex2;
                             $tt2=$t_p3+$t_p4+$t_t2_ex;
                              $t_p5=$t_p5+$p5;
                               $t_p6=$t_p6+$p6;
                               $t_t3_ex=$t_t3_ex+$ex3;
                               $tt3=$t_p5+$t_p6+$t_t3_ex;
                                $t_tt=$t_tt+$premiere+$deuxieme+$troisieme;


               





$un=$un+$all_cours['points'];
$deux=$deux+$all_cours['points']*2;
$trois=$trois+$all_cours['points']*2*2;
$quatre=$quatre+$all_cours['points']*2;
$cinq=$cinq+$all_cours['points']*2*2;
$six=$six+$all_cours['points']*2;
$sept=$sept+$all_cours['points']*2*2;
$huit=$huit+$all_cours['points']*12; 



$pdf->Cell(35,$h,utf8_decode(substr($all_cours['lib'], 0,18)), 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']), 1,0,"C", false); 

$pdf->Cell($case1,$h,utf8_decode($p1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($p2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false); 

$pdf->Cell($case1,$h,utf8_decode($ex1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);

$pdf->Cell($case1,$h,utf8_decode($premiere), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($p3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($p4), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($ex2), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($deuxieme), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($p5), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($p6), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
 
$pdf->Cell($case,$h,utf8_decode($ex3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);
 
$pdf->Cell($case,$h,utf8_decode($troisieme), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($all_cours['points']*12), 1,0,"C", false);

$pdf->Cell(7,$h,utf8_decode($premiere+$deuxieme+$troisieme), 1,0,"C", false);
$pdf->Ln();
}// Cours
$un_max=$un_max+$un; 
$deux_max=$deux_max+$deux;
$trois_max=$trois_max+$trois;
$quatre_max=$quatre_max+$quatre;
$cinq_max=$cinq_max+$cinq;
$six_max=$six_max+$six;
$sept_max=$sept_max+$sept;
$huit_max=$huit_max+$huit;


$trim1=$trim1+$t_p1+$t_p2+$t_t1_ex;
$trim2=$trim2+$t_p3+$t_p4+$t_t2_ex;
$trim3=$trim3+$t_p5+$t_p6+$t_t3_ex;

$verif=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");
$data_verif=$verif->fetch_assoc();

if (isset($data_verif['id'])) {
	// code...

$pdf->Cell(35,$h,"Sous-total", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($un), 1,0,"C", false);

$pdf->Cell($case1,$h,utf8_decode($t_p1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($t_p2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($deux), 1,0,"C", false);
$pdf->Cell($case1,$h,utf8_decode($t_t1_ex), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trois), 1,0,"C", false);
$pdf->Cell($case1,$h,utf8_decode($t_p1+$t_p2+$t_t1_ex), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($t_p3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($t_p4), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($quatre), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_t2_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($cinq), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_p3+$t_p4+$t_t2_ex), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($t_p5), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($t_p6), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($six), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_t3_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($sept), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_p5+$t_p6+$t_t3_ex), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($huit), 1,0,"C", false);
 
$pdf->Cell(7,$h,utf8_decode($t_tt), 1,0,"C", false);
$pdf->Ln();
}

$max_p1=$max_p1+$t_p1;
$max_p2=$max_p2+$t_p2;
$max_t1_ex=$max_t1_ex+$t_t1_ex;
$max_trim1=$max_trim1+$max_p1+$max_p2+$max_t1_ex;

$max_p3=$max_p3+$t_p3;
$max_p4=$max_p4+$t_p4;
$max_t2_ex=$max_t2_ex+$t_t2_ex;


$max_p5=$max_p5+$t_p5;
$max_p6=$max_p6+$t_p6;
$max_t3_ex=$max_t3_ex+$t_t3_ex;

}// Sous domaine



}

$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($un_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($max_p1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($max_p2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($deux_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($max_t1_ex), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trois_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trim1), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($max_p3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p4), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($quatre_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_t2_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($cinq_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($trim2), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($max_p5), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p6), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($six_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_t3_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($sept_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($trim3), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($huit_max), 1,0,"C", false); 
$pdf->Cell(7,$h,utf8_decode($trim1+$trim2+$trim3), 1,0,"C", false);
$pdf->Ln();

$final=$trim1+$trim2+$trim3;

$pdf->SetFillColor(0,0,0);
$pdf->Cell(35,$h,"POURCENTAGE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(round($max_p1*100/$un_max, 1)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(round($max_p2*100/$un_max, 1)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(round($max_t1_ex*100/$deux_max, 1)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case1,$h,utf8_decode(round($trim1*100/$trois_max, 1)), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(round($max_p3*100/$quatre_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(round($max_p4*100/$quatre_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($max_t2_ex*100/$cinq_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($trim2*100/$six_max, 1)), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode(round($max_p5*100/$sept_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(round($max_p6*100/$sept_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($max_t3_ex*100/$huit_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($trim3*100/$huit_max, 1)), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true); 
$pdf->Cell(7,$h,utf8_decode(round($final*100/$huit_max, 1)), 1,0,"C", false);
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

/* Données */


/*

Résultat 6em

*/

if ($cycle=="PRIMAIRE" && getClasse($classe)=="6") {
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
$max_max1=0;
$max_p1=0;
$max_p2=0;
$max_e1=0;
$sem1=0;
$max_p3=0;
$max_p4=0;
$max_e2=0;
$sem2=0;

$max_ex1=0;
$max_sem1=0;
$max_max2=0;
$max_ex2=0;
$max_sem2=0;
$pdf->SetFont('times','B',7);

$req_cours=$con->query("SELECT DISTINCT domaine FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle'");
while ($data_cours=$req_cours->fetch_assoc()) {
  // code...
$id_domaine=$data_cours['domaine'];
$pdf->Cell(165.4,$h,utf8_decode(getLib($id_domaine, 'cours_domaine')),"L", 0,"C", false);
$pdf->Cell(28,$h,utf8_decode("Domaine"),1, 0,"C", true);
$pdf->Ln();

$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");
while ($data_sousdoamine=$req_sousdomaine->fetch_assoc()) {
  // code...
$id_sousdomaine=$data_sousdoamine['id'];
$sd=getLib($id_sousdomaine,'cours_sousdomaine');
if ($sd=="Aucun") {
  $sd="";
}

$vers=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

$dv=$vers->fetch_assoc();


$pdf->SetFillColor(204,204,204);
if (isset($dv['id'])) {
$pdf->Cell(165.4,$h,utf8_decode($sd),1, 0,"C", true);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(28,$h,utf8_decode("Noir"),1, 0,"C", true);
$pdf->Ln();
$pdf->SetFillColor(204,204,204);
}


$req_all_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");





$st_max1=0;
$st_max2=0;
$st_ex1=0;
$st_sem1=0;
$st_max3=0;
$st_max4=0;
$st_ex2=0;
$st_sem2=0;


$st_p1=0;
$st_p2=0;
$st_e1=0;
$st_1=0;
$st_p3=0;
$st_p4=0;
$st_e2=0;
$st_2=0;

$tt_premiere=0;
$tt_deuxieme=0;
while ($all_cours=$req_all_cours->fetch_assoc()) {

$id_cours=$all_cours['id'];
  $req_point=$con->query("SELECT * FROM premier_semestre WHERE eleve='$eleve' AND cours='$id_cours'");

$premiere=$req_point->fetch_assoc();

$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode(substr($all_cours['lib'], 0,18)), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($all_cours['points']),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($premiere['premiere']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($premiere['deuxieme']??0), 1,0,"C", false);
$st_max1=$st_max1+$all_cours['points'];
$st_max2=$st_max2+$all_cours['points'];
$st_p1=$st_p1+$premiere['premiere'];
$st_p2=$st_p2+$premiere['deuxieme'];


$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($premiere['examen']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false); 
$st_ex1=$st_ex1+$all_cours['points']*2;
$st_sem1=$st_sem1+$all_cours['points']*2*2;
$st_e1=$st_e1+$premiere['examen'];
$tt_premiere=$premiere['premiere']+$premiere['deuxieme']+$premiere['examen'];

$pdf->Cell($case,$h,utf8_decode($tt_premiere), 1,0,"C", false);
$st_1=$st_1+$tt_premiere;
// semestre 2
$req_points=$con->query("SELECT * FROM deuxieme_semestre WHERE eleve='$eleve' AND cours='$id_cours'");

$deuxieme=$req_points->fetch_assoc();

$pdf->Cell($case,$h,utf8_decode($all_cours['points']),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($deuxieme['premiere']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($deuxieme['deuxieme']??0), 1,0,"C", false);
$st_max3=$st_max3+$all_cours['points'];
$st_max4=$st_max4+$all_cours['points'];
$st_p3=$st_p3+$deuxieme['premiere'];
$st_p4=$st_p4+$deuxieme['deuxieme'];


$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($deuxieme['examen']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false); 
$st_ex2=$st_ex2+$all_cours['points']*2;
$st_sem2=$st_sem2+$all_cours['points']*2*2;
$st_e2=$st_e2+$deuxieme['examen'];
$tt_deuxieme=$deuxieme['premiere']+$deuxieme['deuxieme']+$deuxieme['examen'];

$pdf->Cell($case,$h,utf8_decode($tt_deuxieme), 1,0,"C", false);
$st_2=$st_2+$tt_deuxieme;
// Total general

$pdf->Cell(10,$h,utf8_decode($all_cours['points']*2*2*2), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode($tt_premiere+$tt_deuxieme), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();


}// Fin cours





if (isset($dv['id'])) {
$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,"Sous-total", 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($st_max1),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($st_p1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_p2), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($st_ex1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_e1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_sem1), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($st_1), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($st_max2),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($st_p3), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_p4), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($st_ex2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_e2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_sem2), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($st_2), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($st_sem1+$st_sem2), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode($st_1+$st_2), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();
$max_max1=$max_max1+$st_max1;
$max_ex1=$max_ex1+$st_ex1;
$max_sem1=$max_sem1+$st_sem1;

$max_max2=$max_max2+$st_max2;
$max_ex2=$max_ex2+$st_ex2;
$max_sem2=$max_sem2+$st_sem2;

$max_p1=$max_p1+$st_p1;
$max_p2=$max_p2+$st_p2;
$max_e1=$max_e1+$st_e1;
$sem1=$sem1+$st_1;

$max_p3=$max_p3+$st_p3;
$max_p4=$max_p4+$st_p4;
$max_e2=$max_e2+$st_e2;
$sem2=$sem2+$st_2;
}

}//Fin sous domaine

$pdf->SetFillColor(0,0,0);


} // Fin domaine








// Maxima généraux

$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p2), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_e1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($sem1), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p3), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p4), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_e2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($sem2), 1,0,"C", false);
$final=$sem1+$sem2;
// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode($final), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();
$pdf->SetFillColor(0,0,0);

$pdf->Cell(35,$h,utf8_decode("Totaux"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode($max_p1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p2), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode($max_e1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode($sem1), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode($max_p3), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p4), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode($max_e2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode($sem2), 1,0,"C", false);
$final=$sem1+$sem2;
// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode($final), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("POURCENTAGE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($max_p1*100/$max_max1, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(round($max_p2*100/$max_max1, 1)), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(round($max_e1*100/$max_ex1, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(round($sem1*100/$max_sem1, 1)), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($max_p3*100/$max_max2, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(round($max_p4*100/$max_max2, 1)), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(round($max_e2*100/$max_ex2, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(round($sem2*100/$max_sem2, 1)), 1,0,"C", false);

// Total general
$f=$max_sem1+$max_sem2;
$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(round($final*100/$f, 1)), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("PLACE/NBR ELEVE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();




$pdf->Cell(35,$h,utf8_decode("APPLICATION"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("CONDUITE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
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
$pdf->Cell(20,5,utf8_decode("Examen d'Etat"), 1,0,"C",false);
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
$max_max1=0;
$max_p1=0;
$max_p2=0;
$max_e1=0;
$sem1=0;
$max_p3=0;
$max_p4=0;
$max_e2=0;
$sem2=0;

$max_ex1=0;
$max_sem1=0;
$max_max2=0;
$max_ex2=0;
$max_sem2=0;
$pdf->SetFont('times','B',7);

$req_cours=$con->query("SELECT DISTINCT domaine FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle'");
while ($data_cours=$req_cours->fetch_assoc()) {
  // code...
$id_domaine=$data_cours['domaine'];
$pdf->Cell(165.4,$h,utf8_decode(getLib($id_domaine, 'cours_domaine')),"L", 0,"C", false);
//$pdf->Cell(28,$h,utf8_decode("Domaine"),1, 0,"C", true);
$pdf->Ln();

$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");
while ($data_sousdoamine=$req_sousdomaine->fetch_assoc()) {
  // code...
$id_sousdomaine=$data_sousdoamine['id'];
$sd=getLib($id_sousdomaine,'cours_sousdomaine');
if ($sd=="Aucun") {
  $sd="";
}

$vers=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

$dv=$vers->fetch_assoc();


$pdf->SetFillColor(204,204,204);
if (isset($dv['id'])) {
$pdf->Cell(165.4,$h,utf8_decode($sd),1, 0,"C", true);
$pdf->SetFillColor(0,0,0);
//$pdf->Cell(28,$h,utf8_decode("Noir"),1, 0,"C", true);
$pdf->Ln();
$pdf->SetFillColor(204,204,204);
}


$req_all_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");





$st_max1=0;
$st_max2=0;
$st_ex1=0;
$st_sem1=0;
$st_max3=0;
$st_max4=0;
$st_ex2=0;
$st_sem2=0;


$st_p1=0;
$st_p2=0;
$st_e1=0;
$st_1=0;
$st_p3=0;
$st_p4=0;
$st_e2=0;
$st_2=0;

$tt_premiere=0;
$tt_deuxieme=0;
while ($all_cours=$req_all_cours->fetch_assoc()) {

$id_cours=$all_cours['id'];
  $req_point=$con->query("SELECT * FROM premier_semestre WHERE eleve='$eleve' AND cours='$id_cours'");

$premiere=$req_point->fetch_assoc();

$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode(substr($all_cours['lib'], 0,18)), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($all_cours['points']),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($premiere['premiere']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($premiere['deuxieme']??0), 1,0,"C", false);
$st_max1=$st_max1+$all_cours['points'];
$st_max2=$st_max2+$all_cours['points'];
$st_p1=$st_p1+$premiere['premiere'];
$st_p2=$st_p2+$premiere['deuxieme'];


$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($premiere['examen']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false); 
$st_ex1=$st_ex1+$all_cours['points']*2;
$st_sem1=$st_sem1+$all_cours['points']*2*2;
$st_e1=$st_e1+$premiere['examen'];
$tt_premiere=$premiere['premiere']+$premiere['deuxieme']+$premiere['examen'];

$pdf->Cell($case,$h,utf8_decode($tt_premiere), 1,0,"C", false);
$st_1=$st_1+$tt_premiere;
// semestre 2
$req_points=$con->query("SELECT * FROM deuxieme_semestre WHERE eleve='$eleve' AND cours='$id_cours'");

$deuxieme=$req_points->fetch_assoc();

$pdf->Cell($case,$h,utf8_decode($all_cours['points']),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($deuxieme['premiere']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($deuxieme['deuxieme']??0), 1,0,"C", false);
$st_max3=$st_max3+$all_cours['points'];
$st_max4=$st_max4+$all_cours['points'];
$st_p3=$st_p3+$deuxieme['premiere'];
$st_p4=$st_p4+$deuxieme['deuxieme'];


$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($deuxieme['examen']??0), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false); 
$st_ex2=$st_ex2+$all_cours['points']*2;
$st_sem2=$st_sem2+$all_cours['points']*2*2;
$st_e2=$st_e2+$deuxieme['examen'];
$tt_deuxieme=$deuxieme['premiere']+$deuxieme['deuxieme']+$deuxieme['examen'];

$pdf->Cell($case,$h,utf8_decode($tt_deuxieme), 1,0,"C", false);
$st_2=$st_2+$tt_deuxieme;
// Total general

$pdf->Cell(10,$h,utf8_decode($all_cours['points']*2*2*2), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode($tt_premiere+$tt_deuxieme), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();


}// Fin cours





if (isset($dv['id'])) {
$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,"Maxima", 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($st_max1),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($st_p1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_p2), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($st_ex1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_e1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_sem1), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($st_1), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($st_max2),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($st_p3), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_p4), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($st_ex2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_e2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($st_sem2), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($st_2), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($st_sem1+$st_sem2), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode($st_1+$st_2), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(204,204,204);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",false);
$pdf->Cell(15,$h,"  ", 1,0,"C",false);
$pdf->Ln();
$max_max1=$max_max1+$st_max1;
$max_ex1=$max_ex1+$st_ex1;
$max_sem1=$max_sem1+$st_sem1;

$max_max2=$max_max2+$st_max2;
$max_ex2=$max_ex2+$st_ex2;
$max_sem2=$max_sem2+$st_sem2;

$max_p1=$max_p1+$st_p1;
$max_p2=$max_p2+$st_p2;
$max_e1=$max_e1+$st_e1;
$sem1=$sem1+$st_1;

$max_p3=$max_p3+$st_p3;
$max_p4=$max_p4+$st_p4;
$max_e2=$max_e2+$st_e2;
$sem2=$sem2+$st_2;
}

}//Fin sous domaine

$pdf->SetFillColor(0,0,0);


} // Fin domaine








// Maxima généraux

$pdf->SetFillColor(204,204,204);



$pdf->SetFont('times','B',7);
$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p2), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_e1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($sem1), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p3), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p4), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_e2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", false); 



$pdf->Cell($case,$h,utf8_decode($sem2), 1,0,"C", false);
$final=$sem1+$sem2;
// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", false);
$pdf->Cell(10,$h,utf8_decode($final), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();
$pdf->SetFillColor(0,0,0);

$pdf->Cell(35,$h,utf8_decode("Totaux"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode($max_p1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p2), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode($max_e1), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode($sem1), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode($max_p3), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_p4), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode($max_e2), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode($sem2), 1,0,"C", false);
$final=$sem1+$sem2;
// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode($final), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 1,0,"C",true);
$pdf->Cell(15,$h,"  ", 1,0,"C",true);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("POURCENTAGE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($max_p1*100/$max_max1, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(round($max_p2*100/$max_max1, 1)), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(round($max_e1*100/$max_ex1, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(round($sem1*100/$max_sem1, 1)), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(round($max_p3*100/$max_max2, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(round($max_p4*100/$max_max2, 1)), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(round($max_e2*100/$max_ex2, 1)), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(round($sem2*100/$max_sem2, 1)), 1,0,"C", false);

// Total general
$f=$max_sem1+$max_sem2;
$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(round($final*100/$f, 1)), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("PLACE/NBR ELEVE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();




$pdf->Cell(35,$h,utf8_decode("APPLICATION"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
$pdf->Cell(10,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->SetFillColor(0,0,0);
$pdf->Cell(8,$h,"Noir", 1,0,"C",true);
$pdf->SetFillColor(0,0,0);
// % et sign
$pdf->Cell(5,$h,utf8_decode(" "), 0,0,"C",false);
$pdf->Cell(15,$h,"  ", "R",0,"C",false);
$pdf->Ln();



$pdf->Cell(35,$h,utf8_decode("CONDUITE"), 1,0,"L",false);
$pdf->Cell($case,$h,utf8_decode($max_max1),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex1), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem1), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// semestre 2

$pdf->Cell($case,$h,utf8_decode($max_max2),1,0,"C", true); 
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode(""), 1,0,"C", false);




$pdf->Cell($case,$h,utf8_decode($max_ex2), 1,0,"C", true);
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($max_sem2), 1,0,"C", true); 



$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", false);

// Total general

$pdf->Cell(10,$h,utf8_decode($max_sem1+$max_sem2), 1,0,"C", true);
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




























if ($cycle=="MATERNELLE") {
  // Bulletin primaire

$pdf->SetFont('times','B',7);
/* Bannière */
$pdf->MultiCell(0,2,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,1,"",0, "C", false);
//$pdf->MultiCell(0,3,"","T", "C", false);
$case_trimestre=45.2;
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
$un_max=0;
$deux_max=0;
$trois_max=0;
$quatre_max=0;
$cinq_max=0;
$six_max=0;
$sept_max=0;
$huit_max=0;

$max_p1=0;
                           $max_p2=0;
                            $max_t1_ex=0;
                            $max_p3=0;
                             $max_p4=0;
                             $max_t2_ex=0;
                              $max_p5=0;
                               $max_p6=0;
                               $max_t3_ex=0;
                                $max_tt=0;
                                $max_trim1=0;
                                $max_trim2=0;
                                $max_trim3=0;

                                 $trim1=0;
                                $trim2=0;
                                $trim3=0;

/* Données */
$req_cours=$con->query("SELECT DISTINCT domaine FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle'");
while ($data_cours=$req_cours->fetch_assoc()) {
  // code...
$id_domaine=$data_cours['domaine'];


$pdf->SetFillColor(204,204,204);
$pdf->SetFont('times','B',7);
$pdf->MultiCell(0,4,utf8_decode(getLib($id_domaine, 'cours_groupe')),0, "C", false);
$pdf->MultiCell(0,1,"","T", "C", false);

 

                
                          

                $total=0;
      

                 $trimestre="";
$req_sousdomaine=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id_domaine'");
while ($data_sousdoamine=$req_sousdomaine->fetch_assoc()) {
  // code...
$id_sousdomaine=$data_sousdoamine['id'];
$sd=getLib($id_sousdomaine,'cours_activite');
if ($sd=="Aucun") {
  $sd="";
}

$vers=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

$dv=$vers->fetch_assoc();
if (isset($dv['id'])) {
  $pdf->MultiCell(191,3,utf8_decode($sd),0, "L", true);
}


$t_p1=0;
                           $t_p2=0;
                            $t_t1_ex=0;
                            $t_p3=0;
                             $t_p4=0;
                             $t_t2_ex=0;
                              $t_p5=0;
                               $t_p6=0;
                               $t_t3_ex=0;
                                $t_tt=0;

                                $un=0;
$deux=0;
$trois=0;
$quatre=0;
$cinq=0;
$six=0;
$sept=0;
$huit=0;
  $premiere=0;
   $deuxieme=0;
   $troisieme=0; 

$req_all_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

while ($all_cours=$req_all_cours->fetch_assoc()) {
  // code...
                
                          


                                
                          $cours=$all_cours['id'];
                          $p1=0; $p2=0;$p3=0;$p4=0;$p5=0;$p6=0;$p7=0;
                          $ex1=0;$ex2=0;$ex3=0;
                          $id_eleve=addslashes($data_eleve['id']??"");


$req_cote1=$con->query("SELECT * FROM premier_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote1=$req_cote1->fetch_assoc();
                          if (isset($data_cote1['premiere'])) {
                            // code...
                          $p1=(int)$data_cote1['premiere']??0;
                          $p2=(int)$data_cote1['deuxieme']??0;
                          $ex1=(int)$data_cote1['examen']??0;
                          }
                         
                          $premiere=$p1+$p2+$ex1;

$req_cote2=$con->query("SELECT * FROM deuxieme_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote2=$req_cote2->fetch_assoc();
                          if (isset($data_cote2['premiere'])) {
                          $p3=(int)$data_cote2['premiere']??0;
                          $p4=(int)$data_cote2['deuxieme']??0;
                          $ex2=(int)$data_cote2['examen']??0;
                          }

                          
                          $deuxieme=$p3+$p4+$ex2;

$req_cote3=$con->query("SELECT * FROM troisieme_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote3=$req_cote3->fetch_assoc();
                          if (isset($data_cote3['premiere'])) {
                            // code...
                            $p5=(int)$data_cote3['premiere']??0;
                          $p6=(int)$data_cote3['deuxieme']??0;
                          $ex3=(int)$data_cote3['examen']??0;
                          }
                          
                          $troisieme=$p5+$p5+$ex3;
                          $t_p1=$t_p1+$p1;
                           $t_p2=$t_p2+$p2;
                            $t_t1_ex=$t_t1_ex+$ex1;
                            $tt1=$t_p1+$t_p2+$t_t1_ex;
                            $t_p3=$t_p3+$p3;
                             $t_p4=$t_p4+$p4;
                             $t_t2_ex=$t_t2_ex+$ex2;
                             $tt2=$t_p3+$t_p4+$t_t2_ex;
                              $t_p5=$t_p5+$p5;
                               $t_p6=$t_p6+$p6;
                               $t_t3_ex=$t_t3_ex+$ex3;
                               $tt3=$t_p5+$t_p6+$t_t3_ex;
                                $t_tt=$t_tt+$premiere+$deuxieme+$troisieme;


               





$un=$un+$all_cours['points'];
$deux=$deux+$all_cours['points']*2;
$trois=$trois+$all_cours['points']*2*2;
$quatre=$quatre+$all_cours['points']*2;
$cinq=$cinq+$all_cours['points']*2*2;
$six=$six+$all_cours['points']*2;
$sept=$sept+$all_cours['points']*2*2;
$huit=$huit+$all_cours['points']*12; 



$pdf->Cell(35,$h,utf8_decode(substr($all_cours['lib'], 0,18)), 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']), 1,0,"C", false); 

$pdf->Cell($case1,$h,utf8_decode($p1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($p2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false); 

$pdf->Cell($case1,$h,utf8_decode($ex1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);

$pdf->Cell($case1,$h,utf8_decode($premiere), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($p3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($p4), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($ex2), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($deuxieme), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($p5), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($p6), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2), 1,0,"C", false);
 
$pdf->Cell($case,$h,utf8_decode($ex3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($all_cours['points']*2*2), 1,0,"C", false);
 
$pdf->Cell($case,$h,utf8_decode($troisieme), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($all_cours['points']*12), 1,0,"C", false);

$pdf->Cell(7,$h,utf8_decode($premiere+$deuxieme+$troisieme), 1,0,"C", false);
$pdf->Ln();
}// Cours
$un_max=$un_max+$un; 
$deux_max=$deux_max+$deux;
$trois_max=$trois_max+$trois;
$quatre_max=$quatre_max+$quatre;
$cinq_max=$cinq_max+$cinq;
$six_max=$six_max+$six;
$sept_max=$sept_max+$sept;
$huit_max=$huit_max+$huit;


$trim1=$trim1+$t_p1+$t_p2+$t_t1_ex;
$trim2=$trim2+$t_p3+$t_p4+$t_t2_ex;
$trim3=$trim3+$t_p5+$t_p6+$t_t3_ex;

$verif=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");
$data_verif=$verif->fetch_assoc();

if (isset($data_verif['id'])) {
  // code...

$pdf->Cell(35,$h,"Sous-total", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($un), 1,0,"C", false);

$pdf->Cell($case1,$h,utf8_decode($t_p1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($t_p2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($deux), 1,0,"C", false);
$pdf->Cell($case1,$h,utf8_decode($t_t1_ex), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trois), 1,0,"C", false);
$pdf->Cell($case1,$h,utf8_decode($t_p1+$t_p2+$t_t1_ex), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($t_p3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($t_p4), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($quatre), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_t2_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($cinq), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_p3+$t_p4+$t_t2_ex), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($t_p5), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($t_p6), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($six), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_t3_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($sept), 1,0,"C", false);
$pdf->Cell($case,$h,utf8_decode($t_p5+$t_p6+$t_t3_ex), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($huit), 1,0,"C", false);
 
$pdf->Cell(7,$h,utf8_decode($t_tt), 1,0,"C", false);
$pdf->Ln();
}

$max_p1=$max_p1+$t_p1;
$max_p2=$max_p2+$t_p2;
$max_t1_ex=$max_t1_ex+$t_t1_ex;
$max_trim1=$max_trim1+$max_p1+$max_p2+$max_t1_ex;

$max_p3=$max_p3+$t_p3;
$max_p4=$max_p4+$t_p4;
$max_t2_ex=$max_t2_ex+$t_t2_ex;


$max_p5=$max_p5+$t_p5;
$max_p6=$max_p6+$t_p6;
$max_t3_ex=$max_t3_ex+$t_t3_ex;

}// Sous domaine



}

$pdf->Cell(35,$h,utf8_decode("Maxima généraux"), 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode($un_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($max_p1), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($max_p2), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($deux_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($max_t1_ex), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trois_max), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode($trim1), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($max_p3), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p4), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($quatre_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_t2_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($cinq_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($trim2), 1,0,"C", false);

$pdf->Cell($case,$h,utf8_decode($max_p5), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_p6), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($six_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($max_t3_ex), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($sept_max), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode($trim3), 1,0,"C", false);

$pdf->Cell(13.5,$h,utf8_decode($huit_max), 1,0,"C", false); 
$pdf->Cell(7,$h,utf8_decode($trim1+$trim2+$trim3), 1,0,"C", false);
$pdf->Ln();

$final=$trim1+$trim2+$trim3;

$pdf->SetFillColor(0,0,0);
$pdf->Cell(35,$h,"POURCENTAGE", 1,0,"L",false);
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true); 







/*
*/
if ($un_max!=0) {
$pdf->Cell($case1,$h,utf8_decode(round($max_p1*100/$un_max, 1)), 1,0,"C", false); 
$pdf->Cell($case1,$h,utf8_decode(round($max_p2*100/$un_max, 1)), 1,0,"C", false); 
}
else{
$pdf->Cell($case1,$h,utf8_decode(round($max_p1*100/1, 1)), 1,0,"C", false);
$pdf->Cell($case1,$h,utf8_decode(round($max_p2*100/1, 1)), 1,0,"C", false); 
}
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true);
 if ($un_max!=0) {
$pdf->Cell($case1,$h,utf8_decode(round($max_t1_ex*100/$deux_max, 1)), 1,0,"C", false);
}else{
$pdf->Cell($case1,$h,utf8_decode(round($max_t1_ex*100/1, 1)), 1,0,"C", false);

} 
$pdf->Cell($case1,$h,utf8_decode(" "), 1,0,"C", true);
  if ($trois_max!=0) {
$pdf->Cell($case1,$h,utf8_decode(round($trim1*100/$trois_max, 1)), 1,0,"C", false);
}else{
 $pdf->Cell($case1,$h,utf8_decode(round($trim1*100/1, 1)), 1,0,"C", false); 
}
if ($quatre_max!=0) {
$pdf->Cell($case,$h,utf8_decode(round($max_p3*100/$quatre_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(round($max_p4*100/$quatre_max, 1)), 1,0,"C", false); 
}else{
$pdf->Cell($case,$h,utf8_decode(round($max_p3*100/1, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(round($max_p4*100/1, 1)), 1,0,"C", false);

}
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true);
if ($cinq_max!=0) {
   // code...
 
$pdf->Cell($case,$h,utf8_decode(round($max_t2_ex*100/$cinq_max, 1)), 1,0,"C", false); 
 }else{
  $pdf->Cell($case,$h,utf8_decode(round($max_t2_ex*100/1, 1)), 1,0,"C", false); 

 }
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true);
if ($six_max!=0) {
   // code...
  
$pdf->Cell($case,$h,utf8_decode(round($trim2*100/$six_max, 1)), 1,0,"C", false);
}else{
$pdf->Cell($case,$h,utf8_decode(round($trim2*100/1, 1)), 1,0,"C", false);

}
if ($sept_max!=0) {
  // code...

$pdf->Cell($case,$h,utf8_decode(round($max_p5*100/$sept_max, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(round($max_p6*100/$sept_max, 1)), 1,0,"C", false);
}else{
 $pdf->Cell($case,$h,utf8_decode(round($max_p5*100/1, 1)), 1,0,"C", false); 
$pdf->Cell($case,$h,utf8_decode(round($max_p6*100/1, 1)), 1,0,"C", false); 
}

$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true); 

if ($huit_max!=0) {
  // code...

$pdf->Cell($case,$h,utf8_decode(round($max_t3_ex*100/$huit_max, 1)), 1,0,"C", false);
}else{
  $pdf->Cell($case,$h,utf8_decode(round($max_t3_ex*100/1, 1)), 1,0,"C", false);

} 
$pdf->Cell($case,$h,utf8_decode(" "), 1,0,"C", true);
if ($huit_max!=0) {
   // code...

$pdf->Cell($case,$h,utf8_decode(round($trim3*100/$huit_max, 1)), 1,0,"C", false);
 }else{
 $pdf->Cell($case,$h,utf8_decode(round($trim3*100/1, 1)), 1,0,"C", false);
 
 }
$pdf->Cell(13.5,$h,utf8_decode(" "), 1,0,"C", true);
if ($huit_max!=0) {
   // code...
 
$pdf->Cell(7,$h,utf8_decode(round($final*100/$huit_max, 1)), 1,0,"C", false);
 }
 else{
  $pdf->Cell(7,$h,utf8_decode(round($final*100/1, 1)), 1,0,"C", false);

 }
$pdf->Ln();

/*
*/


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

/* Données */


/*

Résultat 6em

*/

if ($cycle=="PRIMAIRE" && getClasse($classe)=="6") {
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























































































if ($cycle=="MATERNELLE") {
	// Bulletin primaire

$pdf->SetFont('times','B',7);
/* Bannière */
$pdf->MultiCell(0,2,utf8_decode($titre),0, "C", false);
$pdf->MultiCell(0,1,"",0, "C", false);
//$pdf->MultiCell(0,3,"","T", "C", false);
$case_trimestre=45.2;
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
$pdf->SetFont('times','',7);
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
$un_max=0;
$deux_max=0;
$trois_max=0;
$quatre_max=0;
$cinq_max=0;
$six_max=0;
$sept_max=0;
$huit_max=0;

/* Données */
$req_cours=$con->query("SELECT DISTINCT domaine FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle'");
while ($data_cours=$req_cours->fetch_assoc()) {
	// code...
$id_domaine=$data_cours['domaine'];


$pdf->SetFillColor(204,204,204);
$pdf->SetFont('times','B',7);
$pdf->MultiCell(0,4,utf8_decode(getLib($id_domaine, 'cours_domaine')),0, "C", false);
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
$pdf->MultiCell(191,3,utf8_decode($sd),0, "L", true);

$req_all_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND sousdomaine='$id_sousdomaine' ORDER BY lib ASC");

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
$pdf->SetFont('times','',5);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->Cell(80,10,utf8_decode("- L'élève passe dans la classe supérieur(1) "), 0,0,"L", false); 
$pdf->Cell(100,10,utf8_decode(" Fait à ........................Le......../......./..........."), 0,0,"R", false);
$pdf->Ln();
$pdf->Cell(80,2,utf8_decode("- L'élève double la classe(1) "), 0,0,"L", false);
$pdf->SetFont('times','B',9);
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


$pdf->Output();
ob_end_flush();
?>


