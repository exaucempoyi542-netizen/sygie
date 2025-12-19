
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

//require 'fonction.php';
require '../fonction.php';
$cours=!empty($_GET['cours']) ? trim($_GET['cours']) : '';
$classe=!empty($_GET['classe']) ? trim($_GET['classe']) : '';
$cycle=!empty($_GET['cycle']) ? trim($_GET['cycle']) : '';
$section=!empty($_GET['section']) ? trim($_GET['section']) : '';
$req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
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
$pdf->Cell(0, 5, utf8_decode("Titulaire de la : ".$classe." ".$cycle),0,0,"R", false);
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

$total=0;
$req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
$data_cours=$req_cours->fetch_assoc();
$trimestre="";
$req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
$data_cycle=$req_cycle->fetch_assoc();
$trimestre=$data_cycle['trimestre'];

if ($trimestre=="trimestre") {

	$pdf->SetFont('arial','B',10);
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
	 $ponderation=$data_cours['points'];
     $periode=$data_cours['points']*6;
     $examen=$ponderation*2*3;
$pdf->Cell(50,6," ", 0,0,"C",false);
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']*2), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode(" "), 1,0,"C", false);  
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']*2), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']*2), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($examen+$periode), 1,0,"C", false);
$pdf->Ln();

$pdf->SetFont('arial','',10);
$req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND section='$section' AND classe='$classe' AND statut='on' ORDER BY nom ASC");
$nbr=1;
while ($data_eleve=$req_eleve->fetch_assoc()) {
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
                            // code...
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
                          $total=$premiere+$deuxieme+$troisieme;
$pdf->Cell(10,6,number_format($nbr), 1,0,"C", false);
$pdf->Cell(40,6,utf8_decode($data_eleve['nom']??""." ".$data_eleve['post']??""), 1,0,"L",false);
$pdf->Cell($case1,6,utf8_decode($data_cote1['premiere']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote1['deuxieme']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote1['examen']??""), 1,0,"C", false); 
$pobt1=0;
try {
$p1=$data_cote1['premiere']??0;
$p2=$data_cote1['deuxieme']??0;
$p3=$data_cote1['examen']??0;
$pobt1=$p1+$p2+$p3;	
} catch (Exception $e) {
	
}
$pdf->Cell($case1,6,utf8_decode($pobt1), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote2['premiere']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote2['deuxieme']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote2['examen']??""), 1,0,"C", false);

$pobt2=0;
try {
$p1=$data_cote2['premiere']??0;
$p2=$data_cote2['deuxieme']??0;
$p3=$data_cote2['examen']??0;
$pobt2=$p1+$p2+$p3;	
} catch (Exception $e) {
	
}
$pdf->Cell($case1,6,utf8_decode($pobt2), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote3['premiere']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote3['deuxieme']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote3['examen']??""), 1,0,"C", false);


$pobt3=0;
try {
$p1=$data_cote3['premiere']??0;
$p2=$data_cote3['deuxieme']??0;
$p3=$data_cote3['examen']??0;
$pobt3=$p1+$p2+$p3;	
} catch (Exception $e) {
	
}
$pdf->Cell($case1,6,utf8_decode($pobt3), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($total), 1,0,"C", false);
$pdf->Ln();
$nbr++;
}


}else{

	$pdf->SetFont('arial','',10);
$pdf->Cell(50,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("1er P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("2e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell(12,6,utf8_decode(" "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("3e P"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("4e P "), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Exam."), 1,0,"C", false);
$pdf->Cell(12,6,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case1+12,6,utf8_decode("Total"), 1,0,"C", false);
$pdf->Ln();
	 $ponderation=$data_cours['points'];
     $periode=$data_cours['points']*4;
     $examen=$ponderation*2*2;
$pdf->Cell(50,6," ", 0,0,"C",false);
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']*2), 1,0,"C", false); 
$pdf->Cell(12,6,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cours['points']*2), 1,0,"C", false);
$pdf->Cell(12,6,utf8_decode(" "), 1,0,"C", false);
$pdf->Cell($case1+12,6,utf8_decode($examen+$periode), 1,0,"C", false);
$pdf->Ln();



$req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND section='$section' AND classe='$classe' AND statut='on' ORDER BY nom ASC");
$nbr=1;
while ($data_eleve=$req_eleve->fetch_assoc()) {

$p1=0; $p2=0;$p3=0;$p4=0;$p5=0;$p6=0;$p7=0;
                          $ex1=0;$ex2=0;$ex3=0;
                          $id_eleve=addslashes($data_eleve['id']??"");
                          $req_cote1=$con->query("SELECT * FROM semestre_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote1=$req_cote1->fetch_assoc();
                          if (isset($data_cote1['premiere'])) {
                            // code...
                          $p1=(int)$data_cote1['premiere']??0;
                          $p2=(int)$data_cote1['deuxieme']??0;
                          $ex1=(int)$data_cote1['examen']??0;
                          }
                         
                          $premiere=$p1+$p2+$ex1;

                           $req_cote2=$con->query("SELECT * FROM semestre_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote2=$req_cote2->fetch_assoc();
                          if (isset($data_cote2['premiere'])) {
                            // code...
                          $p3=(int)$data_cote2['premiere']??0;
                          $p4=(int)$data_cote2['deuxieme']??0;
                          $ex2=(int)$data_cote2['examen']??0;
                          }

                          
                          $deuxieme=$p3+$p4+$ex2;

$total=$premiere+$deuxieme;
$pdf->Cell(10,6,number_format($nbr), 1,0,"C", false);
$pdf->Cell(40,6,utf8_decode($data_eleve['nom']??""." ".$data_eleve['post']??""), 1,0,"L",false);
$pdf->Cell($case1,6,utf8_decode($data_cote1['premiere']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote1['deuxieme']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote1['examen']??""), 1,0,"C", false);
$pobt1=0;
try {
$p1=$data_cote1['premiere']??0;
$p2=$data_cote1['deuxieme']??0;
$p3=$data_cote1['examen']??0;
$pobt1=$p1+$p2+$p3;	
} catch (Exception $e) {
	
}
$pdf->Cell(12,6,utf8_decode($pobt1), 1,0,"C", false);
$pdf->Cell($case1,6,utf8_decode($data_cote2['premiere']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote2['deuxieme']??""), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode($data_cote2['examen']??""), 1,0,"C", false);
$pobt2=0;
try {
$p1=$data_cote2['premiere']??0;
$p2=$data_cote2['deuxieme']??0;
$p3=$data_cote2['examen']??0;
$pobt2=$p1+$p2+$p3;	
} catch (Exception $e) {
	
}
$pdf->Cell(12,6,utf8_decode($pobt2), 1,0,"C", false);
$pdf->Cell($case1+12,6,utf8_decode($total), 1,0,"C", false); 

$pdf->Ln();

$nbr++;
}




}




$pdf->Output();
ob_end_flush();
?>
