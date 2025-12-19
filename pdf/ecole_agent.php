<script type="text/javascript">

history.pushState({page: 2}, "ecole", "../cdir_ecole_liste.php");
</script>


<?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
ob_start();
require '../base.php';
require '../variable_agent.php';
require('fpdf_a4_portrait.php');
require 'fonction.php';
/*
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
$req_opt=$con->query("SELECT * FROM eleve WHERE   cycle='$cycle' AND classe='$classe' AND section='$section' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");

$dataopt=$req_opt->fetch_assoc();
// code...
$option=addslashes($dataopt['options']);

  */
// ENTREPRISE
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

$pdf = new PDF();
$w = array(10, 50, 70, 50);
// Titres des colonnes
$header = array('#', 'ID ECOLE', 'NOMS ECOLE', 'SOUS-DIVISION');
// Chargement des données
$pdf->SetFont('Arial','B',11);
$pdf->AddPage();

  $pdf->Image('drapeaurdc.jpg', 10, 5, 25, 20,'jpg');
  $pdf->Image('drapeaurdc.jpg', 175, 5, 25, 20,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                $pdf->Text(65,10,'REPUBLIQUE DEMOCRATIQUE DU CONGO'); 
                $pdf->Text(38,15,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
   $pdf->Text(50,20,'LISTE DES ECOLES CREER POUR UTILISATION SYGIE ');   
   					
    $pdf->Text(25,26,'______________________________________________________________________________________');
    //$pdf->Text(65,30, );
     $pdf->Text(45,35,'Crééer Par L Agent '.$nom_agent." ".$post_agent." ".$prenom_agent);
	
    //$pdf->Text(35,31,' RAPPORT  PAIEMENTS FRAIS SCOLAIRE '.$classe.' '.$cycle);
    $date=date("Y-m-d");
    $heur=date("H:i:s");
    $pdf->Text(150,35,$date.' '.$heur);

 $pdf->Cell(0,16,'  ',0,1);
    $pdf->Cell(0,13,'  ',0,1);

  $pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;



$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
//$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
/*$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
$pdf->Cell($w[6],7,$header[6],1,0,'C',true);*/

$pdf->Ln();




   
    //$pdf->Text(35,36,' CATEGORIE '.$cat);
   

 

        $req=$con->query("SELECT * FROM ecole WHERE users='$id_agent'  ORDER BY lib ASC");
        $ord=1;
    while ($dataeleve=$req->fetch_assoc()) {
        // code...
        $matricule=addslashes($dataeleve['id']);
        $regime=addslashes($dataeleve['regime']);
        $nom=addslashes($dataeleve['lib']);
        $sous_prov=addslashes($dataeleve['sous_prov']);
        //$prenom=addslashes($dataeleve['prenom']);
       
    
                     $pdf->Cell($w[0],6,$ord,'LR',0,'C',$fill);
                     $pdf->Cell($w[1],6,htmlspecialchars_decode(retirerAccents2($matricule)),'LR',0,'J',$fill);
                     $pdf->Cell($w[2],6,htmlspecialchars_decode(retirerAccents2($nom)),'LR',0,'J',$fill);
        
					
                    $pdf->Cell($w[3],6,htmlspecialchars_decode($sous_prov),'LR',0,'J',$fill);
                   // $pdf->Cell($w[4],6,htmlspecialchars_decode($ttpay.' '.$devise),'LR',0,'C',$fill);
         
          //$pdf->Cell($w[5],6,htmlspecialchars_decode($ttfrais-$ttpay.' '.$devise),'LR',0,'C',$fill);
          

          // $pdf->Cell($w[6],6,htmlspecialchars_decode($pourc.' '.' %'),'LR',0,'C',$fill);
        $pdf->Ln();

        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();

        



   /*
   $pdf->Cell(0,5,'  ',0,1);
   $pdf->Cell(25,7,'TOTAL ELEVE',1,0,'C',true);
   $pdf->Cell(50,7,'FRAIS SCOLAIRE',1,0,'C',true);
   $pdf->Cell(45,7,'TOTAL PAYER',1,0,'C',true);
   $pdf->Cell(40,7,'RESTE A PAYER',1,0,'C',true);
   $pdf->Cell(30,7,'%',1,0,'C',true);
   $pdf->Ln();

   $req=$con->query("SELECT * FROM eleve WHERE  cycle='$cycle' AND classe='$classe' AND section='$section' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");
        $nb=0;
    while ($dataeleve=$req->fetch_assoc()) {

        $nb++;

        
        }

   $pdf->Cell(25,7,$nb,1,0,'C',true);
   $pdf->Cell(50,7,round($tt_ttfrais,2),1,0,'C',true);
   $pdf->Cell(45,7,round($t_ttpay.' '.$devise,2),1,0,'C',true);
   $pdf->Cell(40,7,round($tt_ttfrais-$t_ttpay.' '.$devise,2),1,0,'C',true);
   $pdf->Cell(30,7,round($t_ttpay*100/$tt_ttfrais, 1),1,0,'C',true);
   */
   $pdf->Ln();
   $ord++; 

}

   //$pdf->Cell(30,7,$devise,1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   $pdf->Ln();
   //$equil_usd=($solde_cdf/$tx)+$solde_usd;
   //$pdf->Cell(130,7,'EQUILIBRE EN USD',1,0,'C',true);
   
   //$pdf->Cell(50,7,round($equil_usd,2),1,0,'C',true);
   $pdf->Ln();





$pdf->Output();



ob_end_flush();
?>
