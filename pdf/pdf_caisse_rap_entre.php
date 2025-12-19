<?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../caisse_rapport.php");
    exit(); 
  }
ob_start();
require '../../base.php';
require '../../variable_administratif.php';
require('fpdf_a4_paysage.php');
require 'fonction.php';
$datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
//ENTREPRISE
 /* $user=$_SESSION['username'];
  $f=$con->query("SELECT * FROM users WHERE id='$user'");
  $d=$f->fetch_assoc();

  $caisse=$d['nom'];*/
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
$w = array(20, 40, 40, 40, 90);
// Titres des colonnes
$header = array('#', 'DEPOSANT', 'MONTANT',  'DATE', 'MOTIF');
// Chargement des données
$pdf->SetFont('Arial','B',14);
$pdf->AddPage();

$pdf->Image('../../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);

    //$pdf->Text(65,30,' JOURNAL DES ENTREES');
    $pdf->Text(80,30,$nom_ecole);
    $pdf->Text(55,40,' JOURNAL DES ENTREES PERIODE ALLANT DU '.$datdeb.' AU '.$datfin);

    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,15,'  ',0,1);

    $pdf->SetDrawColor(43,187,240);
    $pdf->SetTextColor(255);
    $pdf->SetDrawColor(43,187,240);
    $pdf->SetLineWidth(.3);
    $pdf->SetFont('','B');

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
$pdf->Ln();

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;


    # code...

 
    $req=$con->query("SELECT * FROM caisse WHERE  dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole'  AND operation='Entree'  ORDER BY dat DESC");
    $num=1;
    $cdf_entre=0;
    $usd_entre=0;
    $cdf_sortie=0;
    $usd_sortie=0;
    while ($data=$req->fetch_assoc()) {
        # code...
       
    
        $pdf->Cell($w[0],6,$num,'LR',0,'C',$fill);
        $pdf->Cell($w[1],6,substr(htmlspecialchars_decode(retirerAccents($data['nom'])), 0,15) ,'LR',0,'L',$fill);
        $pdf->Cell($w[2],6,number_format($data['montant']).' '.$data['devise'],'LR',0,'L',$fill);
        
        $pdf->Cell($w[3],6,htmlspecialchars_decode($data['dat']),'LR',0,'C',$fill);
        $pdf->Cell($w[4],6,substr(retirerAccents2(htmlspecialchars_decode($data['motif'])), 0, 40),'LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();
        $num++;
        if ($data['devise']=='$' && $data['operation']=='Entree') {
            # code...
            $usd_entre=$usd_entre+$data['montant'];
        }
       if ($data['devise']=='$' && $data['operation']=='Sortie') {
            # code...
            $usd_sortie=$usd_sortie+$data['montant'];
        }

        if ($data['devise']=='fc' && $data['operation']=='Sortie') {
            # code...
            $cdf_sortie=$cdf_sortie+$data['montant'];
        }
        if ($data['devise']=='fc' && $data['operation']=='Entree') {
            # code...
            $cdf_entre=$cdf_entre+$data['montant'];
        }

        }

$solde_cdf=$cdf_entre-$cdf_sortie;
$solde_usd=$usd_entre-$usd_sortie;
$pdf->Cell(0,15,'  ',0,1);
$pdf->Cell(50,7,'DEVISE',1,0,'C',true);
$pdf->Cell(50,7,'TOTAL',1,0,'C',true);
//$pdf->Cell(50,7,'SORTIE',1,0,'C',true);
//$pdf->Cell(50,7,'SOLDE',1,0,'C',true);
$pdf->Ln();

$pdf->Cell(50,7,'CDF',1,0,'C',true);
$pdf->Cell(50,7,round($cdf_entre,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($cdf_sortie),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_cdf),1,0,'C',true);
$pdf->Ln();

$pdf->Cell(50,7,'USD',1,0,'C',true);
$pdf->Cell(50,7,round($usd_entre,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($usd_sortie),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_usd),1,0,'C',true);

$pdf->Ln();
$eq_usd=($cdf_entre/$tx)+$usd_entre;
$pdf->Cell(50,7,'EQUILIBRE EN USD',1,0,'C',true);
$pdf->Cell(50,7,round($eq_usd,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($usd_sortie),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_usd),1,0,'C',true);

$pdf->Ln();

   




$pdf->Output();



ob_end_flush();
?>
