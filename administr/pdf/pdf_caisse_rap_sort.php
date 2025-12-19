 <?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../caisse_report.php");
    exit(); 
  }
ob_start();
require '../../base.php';
require '../../variable_administratif.php';
require('fpdf_a4_paysage.php');
require 'fonction.php';
$datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
$motif_caisse=$_POST['motif'];
//ENTREPRISE
  /* $user=$_SESSION['username'];
  $f=$con->query("SELECT * FROM users WHERE id='$user'");
  $d=$f->fetch_assoc();

  $caisse=$d['nom'];*/
  //$req_user=$con->query("SELECT * FROM entreprise WHERE contact='$ent'");
 // $session=$req_user->fetch_assoc(); 
 // $entreprise=addslashes($session['contact']);
// ENTREPRISE
class PDF extends FPDF
{
function Footer()
    {
        // Positionnement à 1,5 cm du bas
        $this->SetY(-15);
        // Police Arial italique 8
        $this->SetFont('times', 'I', 8);

        // Numéro de page centré
        $this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
    }

}

$pdf = new PDF();
/*$w = array(20, 40, 40, 40, 40, 90);

$header = array('#', 'BEN/DEP', 'MONTANT', 'OPERATION', 'DATE', 'MOTIF');

$pdf->SetFont('times','B',14);*/

$w = array(15, 50, 50,50, 30, 30, 55);
// Titres des colonnes
$header = array('#', 'BENEFICIAIRE', 'MOTIF', 'DETAIL', 'DATE', 'CAISSIER(E)', 'MONTANT');
// Chargement des données
$pdf->SetFont('Arial','B',13);
$pdf->AddPage();
//30, 17, 30, 28      10, 10, 35, 25
        $pdf->Image('../../logo_ecole/'.$ecole_logo, 25, 10, 30, 25,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
      $pdf->Text(80,10,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
                      //id_sous_prov_ecole 
                      $pdf->Text(90,15,'SOUS-PROVINCE EDUCATIONNELLE DE '.$id_sous_prov_ecole);
    $pdf->Text(100,20,$nom_ecole);
    // $pdf->Text(150,40,' JOURNAL DE CAISSE');
      $pdf->Text(110,35,' JOURNAL DES DEPENSES');
    $pdf->Text(100,40,' PERIODE ALLANT DU  '.$datdeb.'  AU '.$datfin);

    //$pdf->Text(65,30, );
   // $pdf->Text(50,40,' SYNTHESE DES RECETTES PERIODE ALLANT DU '.$datdeb.' AU '.$datfin);
/*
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
$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
//$pdf->Cell($w[6],7,$header[6],1,0,'C',true);*/

 $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,17,'  ',0,1);
   
    $pdf->Cell(0,20,'  ',0,1);

   // $pdf->SetDrawColor(43,187,240);
   $pdf->SetTextColor(255);
  // $pdf->SetDrawColor(43,187,240);
   // $pdf->SetLineWidth(.5);
    
//$pdf->SetTextColor(000000);  
$fill = false;

    $pdf->SetFont('','B');

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
$pdf->Cell($w[6],7,$header[6],1,0,'C',true);

$pdf->Ln();

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;


    # code...
 if ($motif_caisse=="Tous") {
   $req=$con->query("SELECT * FROM caisse WHERE dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND operation='Sortie'     ORDER BY dat DESC");
    
 }else {
    $req=$con->query("SELECT * FROM caisse WHERE dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND operation='Sortie' AND motif='$motif_caisse'  ORDER BY dat DESC");
    
 }
 
     $num=1;
    $cdf_entre=0;
    $usd_entre=0;
    $cdf_sortie=0;
    $usd_sortie=0;
    while ($data=$req->fetch_assoc()) {
        # code...
       
    /*
        $pdf->Cell($w[0],7,$num,'LR',0,'C',$fill);
        $pdf->Cell($w[1],7,substr(htmlspecialchars_decode(retirerAccents($data['nom'])), 0,10) ,'LR',0,'L',$fill);
        $pdf->Cell($w[2],7,round($data['montant'],2).' '.$data['devise'],'LR',0,'L',$fill);
        $pdf->Cell($w[3],7,retirerAccents2(strtoupper($data['operation'])) ,'LR',0,'C',$fill);
        $pdf->Cell($w[4],7,htmlspecialchars_decode($data['dat']),'LR',0,'C',$fill);
        $pdf->Cell($w[5],7,substr(retirerAccents2(htmlspecialchars_decode($data['motif'])), 0, 40),'LR',0,'C',$fill);*/
       // $pdf->Cell($w[6],7,substr(retirerAccents2(htmlspecialchars_decode($d['nom'])), 0, 40),'LR',0,'C',$fill);
       
$pdf->Cell($w[0],7,$num,'LR',0,'C',$fill);
        
        $pdf->Cell($w[1],7,substr(htmlspecialchars_decode(retirerAccents($data['nom'])), 0,50) ,'LR',0,'J',$fill);
        $pdf->Cell($w[2],7,retirerAccents2(htmlspecialchars_decode($data['motif'])),'LR',0,'J',$fill);
        $pdf->Cell($w[3],7,retirerAccents2(htmlspecialchars_decode($data['detail'])),'LR',0,'J',$fill);
        $pdf->Cell($w[4],7,htmlspecialchars_decode($data['dat']),'LR',0,'J',$fill);
        $pdf->Cell($w[5],7,retirerAccents2(strtoupper($data['caisse'])) ,'LR',0,'J',$fill);
        $pdf->Cell($w[6],7,round($data['montant'],2).' '.$data['devise'],'LR',0,'J',$fill);
       




        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();
        $num++;

        if ($data['devise']=='USD' && $data['operation']=='Entree') {
            # code...
            $usd_entre=$usd_entre+$data['montant'];
        }
       if ($data['devise']=='USD' && $data['operation']=='Sortie') {
            # code...
            $usd_sortie=$usd_sortie+$data['montant'];
        }

        if ($data['devise']=='CDF' && $data['operation']=='Sortie') {
            # code...
            $cdf_sortie=$cdf_sortie+$data['montant'];
        }
        if ($data['devise']=='CDF' && $data['operation']=='Entree') {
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
$pdf->Cell(50,7,round($cdf_sortie,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($cdf_sortie),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_cdf),1,0,'C',true);
$pdf->Ln();

$pdf->Cell(50,7,'USD',1,0,'C',true);
$pdf->Cell(50,7,round($usd_sortie,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($usd_sortie),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_usd),1,0,'C',true);

$pdf->Ln();
$eq_usd=($cdf_sortie/$tx)+$usd_sortie;
$pdf->Cell(50,7,'EQUILIBRE EN USD',1,0,'C',true);
$pdf->Cell(50,7,round($eq_usd,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($usd_sortie),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_usd),1,0,'C',true);

$pdf->Ln();



   




$pdf->Output();



ob_end_flush();
?>
