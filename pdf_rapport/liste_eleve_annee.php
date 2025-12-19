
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

$annee=!empty($_GET['annee']) ? trim($_GET['annee']) : '';

class PDF extends FPDF
{
function Footer()
    {
        // Positionnement à 1,5 cm du bas
        $this->SetY(-15);
        // Police Arial italique 8
        $this->SetFont('Arial', 'I', 8);
        // Numéro de page centré
        $this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
    }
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
$pdf->Cell(0, 5, "Le ".date("d / m / Y"),0,0,"R", false);
$pdf->Ln();
$pdf->Cell(60, 5, utf8_decode($ecole_adresse),0,0,"L", false);
//$pdf->Cell(0, 5, utf8_decode($data_titulaire_classe['post']??""),0,0,"R", false);
$pdf->Ln();

$pdf->Cell(60, 5, utf8_decode($ecole_tel),0,0,"L", false);
//$pdf->Cell(0, 5, utf8_decode("Titulaire de la : ".getClasse($classe)." ".$cycle),0,0,"R", false);
$pdf->Ln();

$pdf->Cell(60, 5, utf8_decode($ecole_artmin),0,0,"L", false);
$pdf->Cell(0, 5, utf8_decode(" "),0,0,"R", false);
$pdf->Ln();
$pdf->SetFont('arial','B',12);
$pdf->MultiCell(0,5,utf8_decode("LISTE DES ELEVES DE L'ANNEE SCOLAIRE ".$annee),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);

$case1=30;



require 'fonction.php';








$cycle="MATERNELLE";




if ($cycle=="MATERNELLE") {
  // code...
$total_fille=0;
$total_garcon=0;
$pdf->SetFont('arial','B',9);
$req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle'");
while ($data=$req->fetch_assoc()) {
  // code...
  $classe=$data['lib'];
$pdf->MultiCell(0,5,utf8_decode($classe." ".$cycle),0, "C", false);

$pdf->SetFont('arial','B',9);
$pdf->Cell(70,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("SEXE"), 1,0,"C", false); 
$pdf->Cell($case1*2,6,utf8_decode("LIEU ET DATE DE NAISSANCE"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("ID"), 1,0,"C", false); 
$pdf->Ln();




$pdf->SetFont('arial','B',9);

$num=1;
$fille=0;
$garcon=0;
$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee' AND classe='$classe' AND cycle='$cycle' ORDER BY nom ASC");
while ($eleve=$req_eleve->fetch_assoc()) {


$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($eleve['nom']." ".$eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,utf8_decode($eleve['sexe']), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode($eleve['lienais']), 1,0,"C", false);

$pdf->Cell($case1,6,utf8_decode(formatDate($eleve['datnais'])), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($eleve['id']), 1,0,"C", false); 

$pdf->Ln();
if ($eleve['sexe']=='M') {
  $garcon++;
}
if ($eleve['sexe']=='F') {
  $fille++;
}
$num++;
}
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($garcon), 1,0,"C", false); 
$pdf->Ln();
$total_fille=$total_fille+$fille;
$total_garcon=$total_garcon+$garcon;
}


$pdf->Ln();
$pdf->Cell(70,6,utf8_decode("TOTAL ".$cycle), 1,0,"L", false);
$pdf->Ln();
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_garcon), 1,0,"C", false); 
$pdf->Ln();
$pdf->Cell(70,6,number_format($total_fille+$total_garcon), 1,0,"C", false);
$pdf->Ln();

}



$cycle="PRIMAIRE";




if ($cycle=="PRIMAIRE") {
  // code...
$total_fille=0;
$total_garcon=0;
$pdf->SetFont('arial','B',9);
$req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle'");
while ($data=$req->fetch_assoc()) {
  // code...
  $classe=$data['lib'];
$pdf->MultiCell(0,5,utf8_decode($classe." ".$cycle),0, "C", false);

$pdf->SetFont('arial','B',9);
$pdf->Cell(70,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("SEXE"), 1,0,"C", false); 
$pdf->Cell($case1*2,6,utf8_decode("LIEU ET DATE DE NAISSANCE"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("ID"), 1,0,"C", false); 
$pdf->Ln();




$pdf->SetFont('arial','B',9);

$num=1;
$fille=0;
$garcon=0;
$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee' AND classe='$classe' AND cycle='$cycle' ORDER BY nom ASC");
while ($eleve=$req_eleve->fetch_assoc()) {


$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($eleve['nom']." ".$eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,utf8_decode($eleve['sexe']), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode($eleve['lienais']), 1,0,"C", false);

$pdf->Cell($case1,6,utf8_decode(formatDate($eleve['datnais'])), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($eleve['id']), 1,0,"C", false); 

$pdf->Ln();
if ($eleve['sexe']=='M') {
  $garcon++;
}
if ($eleve['sexe']=='F') {
  $fille++;
}
$num++;
}
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($garcon), 1,0,"C", false); 
$pdf->Ln();
$total_fille=$total_fille+$fille;
$total_garcon=$total_garcon+$garcon;
}


$pdf->Ln();
$pdf->Cell(70,6,utf8_decode("TOTAL ".$cycle), 1,0,"L", false);
$pdf->Ln();
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_garcon), 1,0,"C", false); 
$pdf->Ln();
$pdf->Cell(70,6,number_format($total_fille+$total_garcon), 1,0,"C", false);
$pdf->Ln();

}




$cycle="EDUCATION DE BASE";




if ($cycle=="EDUCATION DE BASE") {
  // code...
$total_fille=0;
$total_garcon=0;
$pdf->SetFont('arial','B',9);
$req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle'");
while ($data=$req->fetch_assoc()) {
  // code...
  $classe=$data['lib'];
$pdf->MultiCell(0,5,utf8_decode($classe." ".$cycle),0, "C", false);

$pdf->SetFont('arial','B',9);
$pdf->Cell(70,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("SEXE"), 1,0,"C", false); 
$pdf->Cell($case1*2,6,utf8_decode("LIEU ET DATE DE NAISSANCE"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("ID"), 1,0,"C", false); 
$pdf->Ln();




$pdf->SetFont('arial','B',9);

$num=1;
$fille=0;
$garcon=0;
$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee' AND classe='$classe' AND cycle='$cycle' ORDER BY nom ASC");
while ($eleve=$req_eleve->fetch_assoc()) {


$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($eleve['nom']." ".$eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,utf8_decode($eleve['sexe']), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode($eleve['lienais']), 1,0,"C", false);

$pdf->Cell($case1,6,utf8_decode(formatDate($eleve['datnais'])), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($eleve['id']), 1,0,"C", false); 

$pdf->Ln();
if ($eleve['sexe']=='M') {
  $garcon++;
}
if ($eleve['sexe']=='F') {
  $fille++;
}
$num++;
}
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($garcon), 1,0,"C", false); 
$pdf->Ln();
$total_fille=$total_fille+$fille;
$total_garcon=$total_garcon+$garcon;
}


$pdf->Ln();
$pdf->Cell(70,6,utf8_decode("TOTAL ".$cycle), 1,0,"L", false);
$pdf->Ln();
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_garcon), 1,0,"C", false); 
$pdf->Ln();
$pdf->Cell(70,6,number_format($total_fille+$total_garcon), 1,0,"C", false);
$pdf->Ln();

}



$cycle="HUMANITE";




if ($cycle=="HUMANITE") {
  // code...
$total_fille=0;
$total_garcon=0;
$pdf->SetFont('arial','B',9);
$req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle'");
while ($data=$req->fetch_assoc()) {
  // code...
  $classe=$data['lib'];
$pdf->MultiCell(0,5,utf8_decode($classe." ".$cycle),0, "C", false);

$pdf->SetFont('arial','B',9);
$pdf->Cell(70,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("SEXE"), 1,0,"C", false); 
$pdf->Cell($case1*2,6,utf8_decode("LIEU ET DATE DE NAISSANCE"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("ID"), 1,0,"C", false); 
$pdf->Ln();




$pdf->SetFont('arial','B',9);

$num=1;
$fille=0;
$garcon=0;
$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee' AND classe='$classe' AND cycle='$cycle' ORDER BY nom ASC");
while ($eleve=$req_eleve->fetch_assoc()) {


$pdf->Cell(15,6,$num, 1,0,"C",false);
$pdf->Cell(55,6,utf8_decode($eleve['nom']." ".$eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,utf8_decode($eleve['sexe']), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode($eleve['lienais']), 1,0,"C", false);

$pdf->Cell($case1,6,utf8_decode(formatDate($eleve['datnais'])), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($eleve['id']), 1,0,"C", false); 

$pdf->Ln();
if ($eleve['sexe']=='M') {
  $garcon++;
}
if ($eleve['sexe']=='F') {
  $fille++;
}
$num++;
}
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($garcon), 1,0,"C", false); 
$pdf->Ln();
$total_fille=$total_fille+$fille;
$total_garcon=$total_garcon+$garcon;
}


$pdf->Ln();
$pdf->Cell(70,6,utf8_decode("TOTAL ".$cycle), 1,0,"L", false);
$pdf->Ln();
$pdf->Cell(35,6,utf8_decode("Fille"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_fille), 1,0,"C", false); 
$pdf->Ln();

$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($total_garcon), 1,0,"C", false); 
$pdf->Ln();
$pdf->Cell(70,6,number_format($total_fille+$total_garcon), 1,0,"C", false);
$pdf->Ln();

}
/*
$pdf->MultiCell(0,8,"",0, "C", false);
$pdf->SetFont('arial','B',12);
$pdf->MultiCell(0,5,utf8_decode("STATISTIQUE DES ELEVES DE L'ANNEE SCOLAIRE ".$annee),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);

$pdf->SetFont('arial','B',9);
$pdf->Cell(80,6,utf8_decode("CLASSE"), 1,0,"L", false); 
$pdf->Cell(35,6,"Fille", 1,0,"C", false); 
$pdf->Cell(35,6,utf8_decode("Garçon"), 1,0,"C", false); 
$pdf->Cell(35,6,"Total", 1,0,"C", false); 
$pdf->Ln();

$total_garcon=0;
$total_fille=0;
$fille=0;
 $garcon=0;
$req_classe=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole'  ORDER BY lib ASC, cycle ASC");
while ($data_classe=$req_classe->fetch_assoc()) {
 $classe=$data_classe['lib'];
 $req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee_encours' AND cycle='$cycle' AND classe='$classe'");
 
 while ($eleve=$req_eleve->fetch_assoc()) {
   if ($eleve['sexe']=='M') {
  $garcon++;
}
if ($eleve['sexe']=='F') {
  $fille++;
}
 }
$pdf->Cell(80,6,utf8_decode($data_classe['lib']." ".$data_classe['cycle']), 1,0,"L", false); 
$pdf->Cell(35,6,number_format($fille), 1,0,"C", false); 
$pdf->Cell(35,6,number_format($garcon), 1,0,"C", false); 
$pdf->Cell(35,6,number_format($fille+$garcon), 1,0,"C", false); 
$pdf->Ln();
$total_garcon=$total_garcon+$garcon;
$total_fille=$total_fille+$fille;
}


$pdf->Cell(80,6,"", 0,0,"L", false); 
$pdf->Cell(35,6,number_format($total_fille), 1,0,"C", false); 
$pdf->Cell(35,6,number_format($total_garcon), 1,0,"C", false); 
$pdf->Cell(35,6,number_format($total_fille+$total_garcon), 1,0,"C", false); 
$pdf->Ln();
*/

$pdf->Output();
ob_end_flush();
?>
