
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

//require 'fonction.php';
require '../fonction.php';
$periode=!empty($_GET['periode']) ? trim($_GET['periode']) : '';
$classe=!empty($_GET['classe']) ? trim($_GET['classe']) : '';
$cycle=!empty($_GET['cycle']) ? trim($_GET['cycle']) : '';
$section=!empty($_GET['section']) ? trim($_GET['section']) : '';
$options=!empty($_GET['options']) ? trim($_GET['options']) : '';
$req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
$data_titulaire=$req_titulaire->fetch_assoc();
$id_titulaire=$data_titulaire['enseignant']??"";
$req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
$data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
class PDF extends FPDF
{

}
/*
getMyPlace($eleve, $id_ecole, $classe, $cycle, $section, $option,'deuxieme_trimestre', 'premiere')
*/
$titre="";
if ($periode=='p1') {
$titre="PREMIER TRIMESTRE/SEMESTRE [PREMIERE PERIODE]";

}
if ($periode=='p2') {
$titre="PREMIER TRIMESTRE/SEMESTRE [DEUXIEME PERIODE]";
}

if ($periode=='trim1') {
$titre="PREMIER TRIMESTRE/SEMESTRE";

}

if ($periode=='p3') {
$titre="DEUXIEME TRIMESTRE/SEMESTRE [TROISIEME PERIODE]";
}

if ($periode=='p4') {
$titre="DEUXIEME TRIMESTRE/SEMESTRE [QUATRIEME PERIODE]";
}

if ($periode=='trim2') {
$titre="DEUXIEME TRIMESTRE/SEMESTRE";

}

if ($periode=='p5') {
$titre="TROISIEME TRIMESTRE [CINQUIEME PERIODE]";
}

if ($periode=='p6') {
$titre="TROISIEME TRIMESTRE [SIXIEME PERIODE]";
}

if ($periode=='trim3') {
$titre="TROISIEME TRIMESTRE ";
}

$registre=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options' AND annee='$annee_encours'");
$reg=$registre->fetch_assoc();
$first='';
if (isset($reg['id'])) {
$first=$reg['id'];
//$palmares=getMyPlace($first, $id_ecole, $classe, $cycle, $section, $option,$trimestre, $periode);
}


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
$pdf->SetFont('arial','',12);
$pdf->Cell(60, 5, utf8_decode($nom_ecole),0,0,"L", false);
$pdf->Cell(0, 5, utf8_decode($data_titulaire_classe['nom']??""),0,0,"R", false);
$pdf->Ln();
$pdf->Cell(60, 5, utf8_decode($ecole_adresse),0,0,"L", false);
$pdf->Cell(0, 5, utf8_decode($data_titulaire_classe['post']??""),0,0,"R", false);
$pdf->Ln();

$pdf->Cell(60, 5, utf8_decode($ecole_tel),0,0,"L", false);
$pdf->Cell(0, 5, utf8_decode("Titulaire de la : ".getClasse($classe)." ".$cycle),0,0,"R", false);
$pdf->Ln();

$pdf->Cell(60, 5, utf8_decode($ecole_artmin),0,0,"L", false);
$pdf->Cell(0, 5, utf8_decode(" "),0,0,"R", false);
$pdf->Ln();
$pdf->SetFont('arial','B',12);
$pdf->MultiCell(0,5,utf8_decode("PALMARES ".$titre),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);

$case1=30;



require 'fonction.php';

$pdf->SetFont('arial','B',9);
$pdf->Cell(70,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("Moyenne"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Points obtenus"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Pourcentage"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Mention"), 1,0,"C", false); 
$pdf->Ln();


if ($cycle=="PRIMAIRE") {
$max_trim="";
$trimestre="";
$periode_search="";
$frequence="periode";
if ($periode=='p1') {
$trimestre="premier_trimestre";
$periode_search="premiere";

}
if ($periode=='p2') {
$trimestre="premier_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim1') {
$trimestre="premier_trimestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p3') {
$trimestre="deuxieme_trimestre";
$periode_search="premiere";
}

if ($periode=='p4') {
$trimestre="deuxieme_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim2') {
$trimestre="deuxieme_trimestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p5') {
$trimestre="troisieme_trimestre";
$periode_search="premiere";
}

if ($periode=='p6') {
$trimestre="troisieme_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim3') {
$trimestre="troisieme_trimestre";
$periode_search="all";
$frequence="trimestre";
}



$palmares=getMyPlace($first, $id_ecole, $classe, $cycle, $section, $options,$trimestre, $periode_search);

$pdf->SetFont('arial','B',9);

$num=1;
$req_place=$con->query("SELECT * FROM place ORDER BY points DESC");
while ($place=$req_place->fetch_assoc()) {
  // code...
$id_eleve=$place['eleve'];
$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
$data_eleve=$req_eleve->fetch_assoc();
$classe=$data_eleve['classe'];
$cycle=$data_eleve['cycle'];
$options=$data_eleve['options'];
$section=$data_eleve['section'];
$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence), 1,0,"C", false);
$pourcentage=0;
if ($frequence=="periode") {
$pdf->Cell($case1,6,getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}else{
$pdf->Cell($case1,6,getTrimMaxima($id_eleve, $id_ecole, $trimestre), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}

$mention="";
if($pourcentage >=90){
                  $mention= "Doué";
                }elseif($pourcentage>=80){
                  $mention= "Trop excellent";
                }elseif($pourcentage>=70){
                  $mention= "Excellent";

                }elseif($pourcentage>=60){
                  $mention= "Bon";
                }elseif($pourcentage>=50){
                  $mention= "Moyen";
                }elseif($pourcentage>=40){
                  $mention= "Echec";

                }elseif($pourcentage>=30){
                  $mention= "Réfus";



}else{
  $mention= "Réfus";
}



$pdf->Cell($case1,6,utf8_decode($mention), 1,0,"C", false); 
$pdf->Ln();
$num++;
}

}




if ($cycle=="MATERNELLE") {
$max_trim="";
$trimestre="";
$periode_search="";
$frequence="periode";
if ($periode=='p1') {
$trimestre="premier_trimestre";
$periode_search="premiere";

}
if ($periode=='p2') {
$trimestre="premier_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim1') {
$trimestre="premier_trimestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p3') {
$trimestre="deuxieme_trimestre";
$periode_search="premiere";
}

if ($periode=='p4') {
$trimestre="deuxieme_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim2') {
$trimestre="deuxieme_trimestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p5') {
$trimestre="troisieme_trimestre";
$periode_search="premiere";
}

if ($periode=='p6') {
$trimestre="troisieme_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim3') {
$trimestre="troisieme_trimestre";
$periode_search="all";
$frequence="trimestre";
}



$palmares=getMyPlace($first, $id_ecole, $classe, $cycle, $section, $options,$trimestre, $periode_search);

$pdf->SetFont('arial','B',9);

$num=1;
$req_place=$con->query("SELECT * FROM place ORDER BY points DESC");
while ($place=$req_place->fetch_assoc()) {
  // code...
$id_eleve=$place['eleve'];
$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
$data_eleve=$req_eleve->fetch_assoc();
$classe=$data_eleve['classe'];
$cycle=$data_eleve['cycle'];
$options=$data_eleve['options'];
$section=$data_eleve['section'];
$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence), 1,0,"C", false);
$pourcentage=0;
if ($frequence=="periode") {
$pdf->Cell($case1,6,getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}else{
$pdf->Cell($case1,6,getTrimMaxima($id_eleve, $id_ecole, $trimestre), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}

$mention="";
if($pourcentage >=90){
                  $mention= "Doué";
                }elseif($pourcentage>=80){
                  $mention= "Trop excellent";
                }elseif($pourcentage>=70){
                  $mention= "Excellent";

                }elseif($pourcentage>=60){
                  $mention= "Bon";
                }elseif($pourcentage>=50){
                  $mention= "Moyen";
                }elseif($pourcentage>=40){
                  $mention= "Echec";

                }elseif($pourcentage>=30){
                  $mention= "Réfus";



}else{
  $mention= "Réfus";
}



$pdf->Cell($case1,6,utf8_decode($mention), 1,0,"C", false); 
$pdf->Ln();
$num++;
}

}




if ($cycle=="HUMANITE") {
$max_trim="";
$trimestre="";
$periode_search="";
$frequence="periode";
if ($periode=='p1') {
$trimestre="premier_semestre";
$periode_search="premiere";

}
if ($periode=='p2') {
$trimestre="premier_semestre";
$periode_search="deuxieme";
}

if ($periode=='trim1') {
$trimestre="premier_semestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p3') {
$trimestre="deuxieme_semestre";
$periode_search="premiere";
}

if ($periode=='p4') {
$trimestre="deuxieme_semestre";
$periode_search="deuxieme";
}

if ($periode=='trim2') {
$trimestre="deuxieme_semestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p5') {
$trimestre="troisieme_trimestre";
$periode_search="premiere";
}

if ($periode=='p6') {
$trimestre="troisieme_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim3') {
$trimestre="troisieme_trimestre";
$periode_search="all";
$frequence="trimestre";
}



$palmares=getMyPlace($first, $id_ecole, $classe, $cycle, $section, $options,$trimestre, $periode_search);

$pdf->SetFont('arial','B',9);

$num=1;
$req_place=$con->query("SELECT * FROM place ORDER BY points DESC");
while ($place=$req_place->fetch_assoc()) {
  // code...
$id_eleve=$place['eleve'];
$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
$data_eleve=$req_eleve->fetch_assoc();
$classe=$data_eleve['classe'];
$cycle=$data_eleve['cycle'];
$options=$data_eleve['options'];
$section=$data_eleve['section'];
$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence), 1,0,"C", false);
$pourcentage=0;
if ($frequence=="periode") {
$pdf->Cell($case1,6,getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}else{
$pdf->Cell($case1,6,getTrimMaxima($id_eleve, $id_ecole, $trimestre), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}

$mention="";
if($pourcentage >=90){
                  $mention= "Doué";
                }elseif($pourcentage>=80){
                  $mention= "Trop excellent";
                }elseif($pourcentage>=70){
                  $mention= "Excellent";

                }elseif($pourcentage>=60){
                  $mention= "Bon";
                }elseif($pourcentage>=50){
                  $mention= "Moyen";
                }elseif($pourcentage>=40){
                  $mention= "Echec";

                }elseif($pourcentage>=30){
                  $mention= "Réfus";



}else{
  $mention= "Réfus";
}



$pdf->Cell($case1,6,utf8_decode($mention), 1,0,"C", false); 
$pdf->Ln();
$num++;
}

}






if ($cycle=="EDUCATION DE BASE") {
$max_trim="";
$trimestre="";
$periode_search="";
$frequence="periode";
if ($periode=='p1') {
$trimestre="premier_semestre";
$periode_search="premiere";

}
if ($periode=='p2') {
$trimestre="premier_semestre";
$periode_search="deuxieme";
}

if ($periode=='trim1') {
$trimestre="premier_semestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p3') {
$trimestre="deuxieme_semestre";
$periode_search="premiere";
}

if ($periode=='p4') {
$trimestre="deuxieme_semestre";
$periode_search="deuxieme";
}

if ($periode=='trim2') {
$trimestre="deuxieme_semestre";
$periode_search="all";
$frequence="trimestre";

}

if ($periode=='p5') {
$trimestre="troisieme_trimestre";
$periode_search="premiere";
}

if ($periode=='p6') {
$trimestre="troisieme_trimestre";
$periode_search="deuxieme";
}

if ($periode=='trim3') {
$trimestre="troisieme_trimestre";
$periode_search="all";
$frequence="trimestre";
}



$palmares=getMyPlace($first, $id_ecole, $classe, $cycle, $section, $options,$trimestre, $periode_search);

$pdf->SetFont('arial','B',9);

$num=1;
$req_place=$con->query("SELECT * FROM place ORDER BY points DESC");
while ($place=$req_place->fetch_assoc()) {
  // code...
$id_eleve=$place['eleve'];
$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
$data_eleve=$req_eleve->fetch_assoc();
$classe=$data_eleve['classe'];
$cycle=$data_eleve['cycle'];
$options=$data_eleve['options'];
$section=$data_eleve['section'];
$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence), 1,0,"C", false);
$pourcentage=0;
if ($frequence=="periode") {
$pdf->Cell($case1,6,getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getMaxima($id_eleve, $id_ecole,  $trimestre,$periode_search), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}else{
$pdf->Cell($case1,6,getTrimMaxima($id_eleve, $id_ecole, $trimestre), 1,0,"C", false); 
$pdf->Cell($case1,6,getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence))." %", 1,0,"C", false); 

$pourcentage=(int)getPourcentage(getTrimMaxima($id_eleve, $id_ecole, $trimestre), getMoyenne($id_ecole, $classe, $cycle, $options, $section,$frequence));
}

$mention="";
if($pourcentage >=90){
                  $mention= "Doué";
                }elseif($pourcentage>=80){
                  $mention= "Trop excellent";
                }elseif($pourcentage>=70){
                  $mention= "Excellent";

                }elseif($pourcentage>=60){
                  $mention= "Bon";
                }elseif($pourcentage>=50){
                  $mention= "Moyen";
                }elseif($pourcentage>=40){
                  $mention= "Echec";

                }elseif($pourcentage>=30){
                  $mention= "Réfus";



}else{
  $mention= "Réfus";
}



$pdf->Cell($case1,6,utf8_decode($mention), 1,0,"C", false); 
$pdf->Ln();
$num++;
}

}






$pdf->Output();
ob_end_flush();
?>
