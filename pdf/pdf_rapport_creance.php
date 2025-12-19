 <?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
ob_start();
require 'database.php';
require('fpdf_a4_paysage.php');
require 'fonction.php';
$datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
//ENTREPRISE
  $user=$_SESSION['username'];
  $f=$con->query("SELECT * FROM users WHERE nom='$user'");
  $d=$f->fetch_assoc();
  $ent=$d['entreprise'];
  $req_user=$con->query("SELECT * FROM entreprise WHERE contact='$ent'");
  $session=$req_user->fetch_assoc(); 
  $entreprise=addslashes($session['contact']);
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
$w = array(15, 30, 90, 30, 30, 30, 30,30);
// Titres des colonnes
$header = array('#', 'DATE', 'IDENTITE ', 'MONTANT FACTURE', 'MONTANT PAYE', 'RESTE A PAYER', 'REMBOURSEMENT', 'PERSONNE DE SUIVI');
// Chargement des données
$pdf->SetFont('times','B',14);
$pdf->AddPage();

//$pdf->Image('profil/'.$logo_entreprise, 10, 10, 35, 25,'png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);

    $pdf->Text(65,30,'JOURNAL DES CREANCES');
    $pdf->Text(55,40,' PERIODE ALLANT DU '.$datdeb.' AU '.$datfin);

    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,15,'  ',0,1);

    $pdf->SetDrawColor(43,187,240);
    $pdf->SetTextColor(255);
    $pdf->SetDrawColor(43,187,240);
    $pdf->SetLineWidth(.3);
    $pdf->SetFont('','B');
$pdf->SetFont('times','B',7);
$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
$pdf->Cell($w[6],7,$header[6],1,0,'C',true);
$pdf->Cell($w[7],7,$header[7],1,0,'C',true);
$pdf->Ln();

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;

$pdf->SetFont('times','B',14);
    # code...

 
    $req=$con->query("SELECT * FROM creance WHERE entreprise='$entreprise' AND dat BETWEEN '$datdeb' AND '$datfin'    ORDER BY dat ASC");
    $num=1;
    $cdf_fac=0;
    $usd_fac=0;
    $cdf_pay=0;
    $usd_pay=0;
    while ($data=$req->fetch_assoc()) {
        # code...
       
    
        $pdf->Cell($w[0],6,$num,'LR',0,'C',$fill);
        $pdf->Cell($w[1],6,substr(retirerAccents2(htmlspecialchars_decode($data['dat'])), 0, 40),'LR',0,'C',$fill);
        $pdf->Cell($w[2],6,substr(htmlspecialchars_decode(retirerAccents($data['nom'].'   '.$data['contact'])), 0,15) ,'LR',0,'L',$fill);
        $pdf->Cell($w[3],6,round($data['montant_fac'],2).' '.$data['devise'],'LR',0,'L',$fill);
        $pdf->Cell($w[4],6,round($data['montant_pay'],2).' '.$data['devise'] ,'LR',0,'C',$fill);
        $pdf->Cell($w[5],6,round($data['reste'],2).' '.$data['devise'],'LR',0,'C',$fill);
        $pdf->Cell($w[6],6,substr(retirerAccents2(htmlspecialchars_decode($data['datremb'])), 0, 40),'LR',0,'C',$fill);
        $pdf->Cell($w[7],6,substr(retirerAccents2(htmlspecialchars_decode($data['personne'])), 0, 40),'LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();
        $num++;
        if ($data['devise']=='usd') {
            # code...
            $usd_fac=$usd_fac+$data['montant_fac'];
            $usd_pay=$usd_pay+$data['montant_pay'];
        }
       

        if ($data['devise']=='fc') {
            # code...
            $cdf_fac=$cdf_fac+$data['montant_fac'];
            $cdf_pay=$cdf_pay+$data['montant_pay'];
        }
        

        }

$solde_cdf=$cdf_fac-$cdf_pay;
$solde_usd=$usd_fac-$usd_pay;
$pdf->Cell(0,15,'  ',0,1);
$pdf->Cell(30,7,'DEVISE',1,0,'C',true);
$pdf->Cell(50,7,'MONTANT FACTURE',1,0,'C',true);
$pdf->Cell(50,7,'MONTANT PAYE',1,0,'C',true);
$pdf->Cell(50,7,'RESTE',1,0,'C',true);
$pdf->Ln();

$pdf->Cell(30,7,'CDF',1,0,'C',true);
$pdf->Cell(50,7,number_format($cdf_fac),1,0,'C',true);
$pdf->Cell(50,7,number_format($cdf_pay),1,0,'C',true);
$pdf->Cell(50,7,number_format($solde_cdf),1,0,'C',true);
$pdf->Ln();

$pdf->Cell(30,7,'USD',1,0,'C',true);
$pdf->Cell(50,7,number_format($usd_fac),1,0,'C',true);
$pdf->Cell(50,7,number_format($usd_pay),1,0,'C',true);
$pdf->Cell(50,7,number_format($solde_usd),1,0,'C',true);
$pdf->Ln();


   




$pdf->Output();



ob_end_flush();
?>
