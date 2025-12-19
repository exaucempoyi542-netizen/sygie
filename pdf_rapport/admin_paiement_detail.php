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
$pdf->MultiCell(0,5,utf8_decode("LISTE DES PAIEMENTS DETAIL ".utf8_decode($classe)." ".$cycle),0, "C", false);
$pdf->MultiCell(0,2,"",0, "C", false);
$pdf->MultiCell(0,2," ",0, "C", false);
$pdf->MultiCell(0,3,"","T", "C", false);

$case1=40;

require 'fonction.php';

$h=20;
$pdf->SetFont('arial','B',8);
$pdf->Cell(15,6,utf8_decode("N°"), 1,0,"C",false);
$pdf->Cell(60,6,"ELEVE", 1,0,"C",false);
$pdf->Cell($case1,6,utf8_decode("Première tranche"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Deuxième tranche"), 1,0,"C", false); 
$pdf->Cell($case1,6,utf8_decode("Troisième tranche"), 1,0,"C", false); 
$pdf->Ln();
$pdf->Cell(75,6,"", 0,0,"C",false);
$pdf->Cell($h,6,utf8_decode("Payé"), 1,0,"C", false); 
$pdf->Cell($h,6,utf8_decode("Reste "), 1,0,"C", false);

$pdf->Cell($h,6,utf8_decode("Payé"), 1,0,"C", false); 
$pdf->Cell($h,6,utf8_decode("Reste "), 1,0,"C", false);

 
$pdf->Cell($h,6,utf8_decode("Payé"), 1,0,"C", false); 
$pdf->Cell($h,6,utf8_decode("Reste "), 1,0,"C", false);

$pdf->Ln();
$tota_premiere_paye=0;
$tota_premiere=0;
$tota_deuxieme_paye=0;
$tota_deuxieme=0;
$tota_troisieme_paye=0;
$tota_troisieme=0;
$devise_total="";
$req_categorie=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
while ($categorie=$req_categorie->fetch_assoc()) {
$lib_categorie=addslashes($categorie['lib']);
if (getEleveCategorie(addslashes($categorie['lib']), $cycle, $classe, $id_ecole, $annee_encours,$section, $options)=="oui") {
 


$req_frais=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND categorie='$lib_categorie'");
$data_frais=$req_frais->fetch_assoc();
$devise="";
$premiere=0;
$deuxieme=0;
$troisieme=0;
if (isset($data_frais['id'])) {
  $devise=$data_frais['devise'];
  $devise_total=$devise;
$premiere=$data_frais['premiere'];
$deuxieme=$data_frais['deuxieme'];
$troisieme=$data_frais['troisieme'];
}
$pdf->Cell(15,6,"", 0,0,"C",false);

$pdf->Cell(60,6,"CATEGORIE  :".$lib_categorie, 0,0,"C",false);

$pdf->Cell(40,6,$premiere." ".$devise, 1,0,"C", false); 
$tota_premiere=$tota_premiere+(int)$premiere;

$pdf->Cell(40,6,$deuxieme." ".$devise, 1,0,"C", false); 
$tota_deuxieme=$tota_deuxieme+(int)$deuxieme;


$pdf->Cell(40,6,$troisieme." ".$devise, 1,0,"C", false); 
$tota_troisieme=$tota_troisieme+(int)$troisieme;

$pdf->Ln();

$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options' AND categorie='$lib_categorie' ORDER BY nom ASC");
  while ($eleve=$req_eleve->fetch_assoc()) {
$matricule=$eleve['id'];
 $req_recu=$con->query("SELECT * FROM recu WHERE matricule='$matricule' AND annee='$annee_encours'");
    $premiere_paye=0;
    $deuxieme_paye=0;
    $troisieme_paye=0;
    while ($recu=$req_recu->fetch_assoc()) {
      if ($recu['tranche']=="premiere") {
        $premiere_paye=$premiere_paye+(int)$recu['montantpercu'];
      }
      if ($recu['tranche']=="deuxieme") {
        $deuxieme_paye=$deuxieme_paye+(int)$recu['montantpercu'];
      }
      if ($recu['tranche']=="troisieme") {
        $troisieme_paye=$troisieme_paye+(int)$recu['montantpercu'];
      }
      
    }

    $pdf->Cell(15,6,"", 1,0,"L",false);

$pdf->Cell(60,6,utf8_decode(strtoupper($eleve['nom']." ".$eleve['post']." ".$eleve['prenom'])), 1,0,"L",false);
 
$pdf->Cell($h,6,round($premiere_paye,2)." ".$devise, 1,0,"C", false); 
$pdf->Cell($h,6,round((int)$premiere-(int)$premiere_paye,2)." ".$devise, 1,0,"C", false);
$tota_premiere_paye=$tota_premiere_paye+(int)$premiere_paye;
$pdf->Cell($h,6,round($deuxieme_paye,2)." ".$devise, 1,0,"C", false); 
$pdf->Cell($h,6,round((int)$deuxieme-(int)$deuxieme_paye,2)." ".$devise, 1,0,"C", false); 
$tota_deuxieme_paye=$tota_deuxieme_paye+(int)$deuxieme_paye;


$pdf->Cell($h,6,round($troisieme_paye,2)." ".$devise, 1,0,"C", false); 
$pdf->Cell($h,6,round((int)$troisieme-(int)$troisieme_paye,2)." ".$devise, 1,0,"C", false); 
$tota_troisieme_paye=$tota_troisieme_paye+(int)$troisieme_paye;

$pdf->Ln();
}

}

}


$pdf->Cell(75,6,utf8_decode(""), 0,0,"L",false);

$pdf->Cell($h,6,round($tota_premiere_paye,2)." ".$devise, 1,0,"C", false); 
$pdf->Cell($h,6,round((int)$tota_premiere-(int)$tota_premiere_paye,2)." ".$devise, 1,0,"C", false);

$pdf->Cell($h,6,round($tota_deuxieme_paye,2)." ".$devise, 1,0,"C", false); 
$pdf->Cell($h,6,round((int)$tota_deuxieme-(int)$tota_deuxieme_paye,2)." ".$devise, 1,0,"C", false); 



$pdf->Cell($h,6,round($tota_troisieme_paye,2)." ".$devise, 1,0,"C", false); 
$pdf->Cell($h,6,round((int)$tota_troisieme-(int)$tota_troisieme_paye,2)." ".$devise, 1,0,"C", false); 


$pdf->Ln();
/*
$req_categorie=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole'");
while ($categorie=$req_categorie->fetch_assoc()) {
  // code...
  if (getEleveCategorie(addslashes($categorie['lib']), $cycle, $classe, $id_ecole, $annee_encours,$section, $options)=="oui") {
    // code...
  
  $lib_categorie=addslashes($categorie['lib']);
  $pdf->MultiCell(0,5,utf8_decode(strtoupper($categorie['lib'])),0, "R", false);
  $pdf->MultiCell(0,3,"","T", "C", false);
  $total_paye=0;
$total=0;
$devise_total=0;
  $req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$options' AND categorie='$lib_categorie' ORDER BY nom ASC");
  while ($eleve=$req_eleve->fetch_assoc()) {
    $req_frais=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND annee='$annee_encours' AND classe='$classe' AND cycle='$cycle' AND section='$section'");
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
      $montant_paye=(int)$recu['montantpercu'];
    }
   
   
$pdf->Cell(70,6,utf8_decode(strtoupper($eleve['nom']." ".$eleve['post'])), 1,0,"L",false);
$pdf->Cell($case1,6,$montant." ".$devise, 1,0,"C", false); 
$pdf->Cell($case1*2,6,$montant_paye." ".$devise, 1,0,"C", false); 
$pdf->Cell($case1,6,(int)$montant-(int)$montant_paye." ".$devise, 1,0,"C", false); 
$pdf->Ln();
$total=$total+(int)$montant;
$total_paye=$total_paye+(int)$montant_paye;
$devise_total=$devise;
  }

$pdf->Cell(70,6,utf8_decode(""), 0,0,"L",false);
$pdf->Cell($case1,6,number_format($total)." ".$devise_total, 1,0,"C", false); 
$pdf->Cell($case1*2,6,number_format($total_paye)." ".$devise_total, 1,0,"C", false); 
$pdf->Cell($case1,6,number_format((int)$total-(int)$total_paye)." ".$devise_total, 1,0,"C", false); 
$pdf->Ln();

}

}*/





$pdf->Output();
ob_end_flush();
?>