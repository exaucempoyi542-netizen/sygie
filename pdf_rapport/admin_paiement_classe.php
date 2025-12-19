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
$id_aff=addslashes($_SESSION['username']);
//require 'fonction.php';
require '../fonction.php';
$classe=!empty($_GET['classe']) ? trim($_GET['classe']) : '';
$cycle=!empty($_GET['cycle']) ? trim($_GET['cycle']) : '';
$section=!empty($_GET['section']) ? trim($_GET['section']) : '';
$options=!empty($_GET['options']) ? trim($_GET['options']) : '';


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
 //$pdf->Image('../logo_ecole/'.$ecole_logo, 175, 5, 25, 20,'jpg','png');
$pdf->Image("armoirie.png", 175,5,30,30,"png");
$pdf->MultiCell(0,10," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);
$case=7;
$pdf->SetFont('arial','',12);
$pdf->Cell(60, 5, utf8_decode($nom_ecole),0,0,"L", false);
$pdf->Cell(0, 5,'Contact :'.''.utf8_decode($ecole_tel),0,0,"R", false);
$pdf->Ln();
$pdf->Cell(60, 5, utf8_decode($ecole_adresse),0,0,"L", false);
$pdf->Cell(0, 5, 'ANNEE SCOLAIRE '.utf8_decode($annee_encours),0,0,"R", false);
$pdf->Ln();

//$pdf->Cell(60, 5, utf8_decode($ecole_tel),0,0,"L", false);
//$pdf->Cell(0, 5, utf8_decode("Titulaire de la : ".getClasse($classe)." ".$cycle),0,0,"R", false);
//$pdf->Ln();

$pdf->Cell(60, 5, utf8_decode($ecole_artmin),0,0,"L", false);
$pdf->Cell(0, 5, utf8_decode(" "),0,0,"R", false);
$pdf->Ln();
$pdf->SetFont('arial','B',12);
$pdf->MultiCell(0,5,utf8_decode("LISTE DES PAIEMENTS FRAIS SCOLAIRE ".utf8_decode($classe)." ".$cycle),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);

$case1=25;

require 'fonction.php';


$pdf->SetFont('arial','B',9);
$pdf->Cell(15,6,utf8_decode("N°"), 1,0,"C",false);
$pdf->Cell(55,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("Total frais"), 1,0,"C", false); 
$pdf->Cell($case1*2,6,utf8_decode("Montant payé"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Reste"), 1,0,"C", false); 
//$pdf->Cell($case1,6,utf8_decode("%"), 1,0,"C", false); 
$pdf->Ln();

$req_categorie=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
while ($categorie=$req_categorie->fetch_assoc()) {
  // code...
  if (getEleveCategorie(addslashes($categorie['lib']), $cycle, $classe, $id_ecole, $annee_encours,$section, $options)=="oui") {
    // code...
  
  $lib_categorie=addslashes($categorie['lib']);

  $pdf->MultiCell(0,5,"CATEGORIE : ".utf8_decode(strtoupper($categorie['lib'])),0, "R", false);
  $pdf->MultiCell(0,3,"","T", "C", false);
  $total_paye=0;
$total=0;
$devise_total=0;
  $req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options' AND categorie='$lib_categorie' ORDER BY nom ASC");
  $nbr_elev=1;
  while ($eleve=$req_eleve->fetch_assoc()) {

    $req_frais=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND categorie='$lib_categorie'");
    $matricule=$eleve['id'];
    $montant=0;
    $devise="";
    $frais=$req_frais->fetch_assoc();
    if (isset($frais['id'])) {
      $montant=(int)$frais['premiere']+(int)$frais['deuxieme']+(int)$frais['troisieme'];
      $devise=$frais['devise'];
    }
    if ($montant==0) {
    $montant="";
    $devise="";
    }
    $req_recu=$con->query("SELECT * FROM recu WHERE matricule='$matricule' AND annee='$annee_encours'");
    $montant_paye=0;
    while ($recu=$req_recu->fetch_assoc()) {
      $montant_paye=$montant_paye+$recu['montantpercu'];
    }

   //$pourceleve=$montant_paye*100/$montant;

 $pdf->Cell(15,6,utf8_decode($nbr_elev), 1,0,"C",false);  
$pdf->Cell(55,6,utf8_decode(strtoupper($eleve['nom']." ".$eleve['post']." ".$eleve['prenom'])), 1,0,"L",false);
$pdf->Cell($case1,6,$montant." ".$devise, 1,0,"C", false); 
$pdf->Cell($case1*2,6,$montant_paye." ".$devise, 1,0,"C", false); 
$pdf->Cell($case1,6,(int)$montant-(int)$montant_paye." ".$devise, 1,0,"C", false); 
//$pdf->Cell($case1,6,round($pourceleve,2)." %", 1,0,"C", false);
$pdf->Ln();

$total=$total+(int)$montant;
$total_paye=$total_paye+(int)$montant_paye;
$devise_total=$devise;

//$pourtotal=$total_paye*100/$total;
$nbr_elev++;
  }

$pdf->Cell(70,6,utf8_decode("TOTAL CATEGORIE "), 0,0,"L",false);
$pdf->Cell($case1,6,round($total,2)." ".$devise_total, 1,0,"C", false); 
$pdf->Cell($case1*2,6,round($total_paye,2)." ".$devise_total, 1,0,"C", false); 
$pdf->Cell($case1,6,round((int)$total-(int)$total_paye,2)." ".$devise_total, 1,0,"C", false); 
//$pdf->Cell($case1,6,round($pourtotal,2)." %", 1,0,"C", false);
$pdf->Ln();

}

}
/*

$req_frais_global=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section'");
   
    $montant_global=0;
    $devise="";
    $frais_global=$req_frais_global->fetch_assoc();
    if (isset($frais_global['id'])) {
      $montant_global=(int)$frais_global['premiere']+(int)$frais_global['deuxieme']+(int)$frais_global['troisieme'];
      $devise=$frais_global['devise'];
    }
    if ($montant_global==0) {
    $montant_global="";
    $devise="";
    }
    

$req_recu=$con->query("SELECT * FROM recu WHERE classe='$classe' AND cycle='$cycle'  AND annee='$annee_encours'");
    $montant_paye_global=0;
    while ($recu_global=$req_recu->fetch_assoc()) {
      $montant_paye_global=$montant_paye_global+$recu_global['montantpercu'];
    }

//$total_global=$total_global+(int)$montant_global;
//$total_paye_global=$total_paye_global+(int)$montant_paye_global;
$devise_total=$devise;
$pdf->Cell(65,6,utf8_decode("TOTAL GLOBAL"), 0,0,"L",false);
$pdf->Cell($case1,6,round($montant_global,2)." ".$devise_total, 1,0,"C", false); 
$pdf->Cell($case1*2,6,round($montant_paye_global,2)." ".$devise_total, 1,0,"C", false); 
$pdf->Cell($case1,6,round((int)$total-(int)$total_paye,2)." ".$devise_total, 1,0,"C", false); 
$pdf->Cell($case1,6,round($pourtotal,2)." %", 1,0,"C", false);
$pdf->Ln();
*/
$req_titulaire=$con->query("SELECT * FROM administratif WHERE id='$id_aff'");
   $data_titulaire=$req_titulaire->fetch_assoc();

    $user=$data_titulaire['nom']??"Administrateur école";
    $post=$data_titulaire['post']??"";
    $prenom=$data_titulaire['prenom']??"";
     $jr=date("d");
      $mois=date("m");
       $an=date("Y");
   //$pdf->Cell(150,7,'Fait à '.$ecole_province.','.'le'.' '.$jr.'/'.$mois.'/'.$an,1,0,'C',true);
   
   //$pdf->Cell(50,7,round($equil_usd,2),1,0,'C',true);
  

   

   $pdf->SetFont('Arial','I',12);
   $pdf->Cell(250,10,utf8_decode($ecole_province).', '.'le'.' '.$jr.'/'.$mois.'/'.$an,0,1,'C');
   $pdf->Cell(240,12,utf8_decode($user.' '.$post.' '.$prenom),0,1,'C');
   //$pdf->Cell(245,10,utf8_decode($librole),0,1,'C');
  
   
   
 



$pdf->Output();
ob_end_flush();
?>