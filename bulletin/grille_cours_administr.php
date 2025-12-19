
<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  require("../base.php");
require("../variable_administratif.php");
ob_start();

require('fpdf.php');

//require 'fonction.php';
require '../fonction.php';
$cours=!empty($_GET['cours']) ? trim($_GET['cours']) : '';
$classe=!empty($_GET['classe']) ? trim($_GET['classe']) : '';
$cycle=!empty($_GET['cycle']) ? trim($_GET['cycle']) : '';
$section=!empty($_GET['section']) ? trim($_GET['section']) : '';
$options=!empty($_GET['options']) ? trim($_GET['options']) : '';
$req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe' AND ecole='$id_ecole' AND cycle='$cycle' AND options='$options'");
$data_titulaire=$req_titulaire->fetch_assoc();
$id_titulaire=$data_titulaire['enseignant']??"";
$req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
$data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
class PDF extends FPDF
{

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
$pdf->MultiCell(0,5,utf8_decode(strtoupper(getCours($cours))),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);

$case1=11;



require 'fonction.php';
$id_cours=$cours;
if ($cycle=="PRIMAIRE") {
  // code...

$pdf->SetFont('arial','B',9);
$pdf->Cell(50,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("2e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("4e P "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("5e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("6e P "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Total"), 1,0,"C", false);
$pdf->Ln();

$ponderation=getPonderation($id_cours);
$pdf->Cell(50,6," ", 0,0,"C",false);
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false);  
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*12, 1,0,"C", false);
$pdf->Ln();

$req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options' ORDER BY nom ASC");

while ($data_eleve=$req_eleve->fetch_assoc()) {
  // code...
$eleve=$data_eleve['id'];
$pdf->Cell(50,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre'), 1,0,"C", false); 
$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell($case1,6,$finaly, 1,0,"C", false);
$pdf->Ln();
}

}


if ($cycle=="MATERNELLE") {
  // code...

$pdf->SetFont('arial','B',9);
$pdf->Cell(50,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("2e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("4e P "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("5e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("6e P "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Total"), 1,0,"C", false);
$pdf->Ln();

$ponderation=getPonderation($id_cours);
$pdf->Cell(50,6," ", 0,0,"C",false);
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false);  
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*12, 1,0,"C", false);
$pdf->Ln();

$req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options' ORDER BY nom ASC");

while ($data_eleve=$req_eleve->fetch_assoc()) {
  // code...
$eleve=$data_eleve['id'];
$pdf->Cell(50,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_trimestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'troisieme_trimestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre'), 1,0,"C", false); 
$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_trimestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'troisieme_trimestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell($case1,6,$finaly, 1,0,"C", false);
$pdf->Ln();
}

}


if ($cycle=="EDUCATION DE BASE") {
$case1=15.5;
$pdf->SetFont('arial','B',9);
$pdf->Cell(50,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("2e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("4e P "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Total"), 1,0,"C", false);
$pdf->Ln();

$ponderation=getPonderation($id_cours);
$pdf->Cell(50,6," ", 0,0,"C",false);
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false);  
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false);  
$pdf->Cell($case1,6,$ponderation*8, 1,0,"C", false);
$pdf->Ln();
$req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options' ORDER BY nom ASC");

while ($data_eleve=$req_eleve->fetch_assoc()) {
  // code...
$eleve=$data_eleve['id'];
$pdf->Cell(50,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre'), 1,0,"C", false); 

$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell($case1,6,$finaly, 1,0,"C", false);
$pdf->Ln();
}

}



if ($cycle=="HUMANITE") {
$case1=15.5;
$pdf->SetFont('arial','B',9);
$pdf->Cell(50,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("2e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("4e P "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode("Pts O."), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Total"), 1,0,"C", false);
$pdf->Ln();

$ponderation=getPonderation($id_cours);
$pdf->Cell(50,6," ", 0,0,"C",false);
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false);  
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation, 1,0,"C", false); 
$pdf->Cell($case1,6,$ponderation*2, 1,0,"C", false);
$pdf->Cell($case1,6,$ponderation*4, 1,0,"C", false);  
$pdf->Cell($case1,6,$ponderation*8, 1,0,"C", false);
$pdf->Ln();
$req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND ecole='$id_ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options'  ORDER BY nom ASC");

while ($data_eleve=$req_eleve->fetch_assoc()) {
  // code...
$eleve=$data_eleve['id'];
$pdf->Cell(50,6,utf8_decode($data_eleve['nom']." ".$data_eleve['post']), 1,0,"L",false);
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'premier_semestre', 'examen'), 1,0,"C", false); 
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'premiere'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'deuxieme'), 1,0,"C", false); 
$pdf->Cell($case1,6,getCote($eleve, $id_ecole, $id_cours, 'deuxieme_semestre', 'examen'), 1,0,"C", false);
$pdf->Cell($case1,6,getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre'), 1,0,"C", false); 

$finaly=(int)getTrimestre($eleve, $id_ecole, $id_cours, 'premier_semestre')+(int)getTrimestre($eleve, $id_ecole, $id_cours, 'deuxieme_semestre');
if ($finaly=='0') {
  $finaly='';
}
$pdf->Cell($case1,6,$finaly, 1,0,"C", false);
$pdf->Ln();
}

}
































$pdf->Output();
ob_end_flush();
?>
