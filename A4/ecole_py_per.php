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
require('fpdf_a4_portrait.php');
require 'fonction.php';
require '../variable_ecole.php';
$datdeb=addslashes($_POST['datdeb']);
$datfin=addslashes($_POST['datfin']);
$caisse=$_POST['caisse'];
//ENTREPRISE
  $user=$_SESSION['username'];

  $f=$con->query("SELECT * FROM administratif WHERE id='$user'");
  $d=$f->fetch_assoc();

  
  /*$req_user=$con->query("SELECT * FROM entreprise WHERE contact='$ent'");
  $session=$req_user->fetch_assoc(); 
  $entreprise=addslashes($session['contact']);*/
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
 if ($caisse=="tous") {
    $header = array('#', 'Ref', 'Libelle',  'Eleve', 'Montant','Date','Agent');

    
}else{
    $header = array('#', 'Ref', 'Libelle',  'Eleve', 'Montant','Date');

}

//$header = array('#', 'Ref', 'Libelle',  'Eleve', 'Montant','Date','Agent');
// Chargement des données
$pdf->SetFont('Arial','B',14);
$pdf->AddPage();

//$pdf->Image('profil/'.$logo_entreprise, 10, 10, 35, 25,'png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);

    $pdf->Text(65,30,' RAPPORTS DES PAIEMENTS');
    $pdf->Text(55,40,' PERIODE ALLANT DU '.$datdeb.' AU '.$datfin);

    $pdf->Text(55,40,' CAISSE  :' .$caisse);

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
if ($caisse=="tous") {
$pdf->Cell($w[6],7,$header[6],1,0,'C',true);


}
$pdf->Ln();

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;


    # code...

 
                            $total_cdf=0;
							$total_usd=0; 
							if($caisse=="tous"){
								$req=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' ORDER BY ref DESC");
							
							}else{

							
							$req=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND users='$caisse' ORDER BY ref DESC");
						}
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								if ($data['devise']=="USD") {
									// code...
									$total_usd=$total_usd+$data['montantpercu'];
								}else{
									$total_cdf=$total_cdf+$data['montantpercu'];
								}
							
                            
                            $pdf->Cell($w[0],7,$n,'LR',0,'C',$fill);
        $pdf->Cell($w[1],7,substr(htmlspecialchars_decode(retirerAccents($data['ref'])), 0,15) ,'LR',0,'L',$fill);
        $pdf->Cell($w[2],7,substr(htmlspecialchars_decode(retirerAccents($data['lib'])), 0,15) ,'LR',0,'L',$fill);
        $pdf->Cell($w[3],7,substr(htmlspecialchars_decode(retirerAccents($data['nom'])), 0,15) ,'LR',0,'L',$fill);
       
        $pdf->Cell($w[4],7,round($data['montantpercu'],2).' '.$data['devise'],'LR',0,'L',$fill);
        
        $pdf->Cell($w[5],7,htmlspecialchars_decode($data['dat']),'LR',0,'C',$fill);

        if ($caisse=="tous") {

            $id_admin=$data['users']; 
            $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
            $data_admin=$req_admin->fetch_assoc();
            $nom=$data_admin['nom']??"Admin";
            $pdf->Cell($w[6],7,substr(retirerAccents2(htmlspecialchars_decode($nom)), 0, 40),'LR',0,'C',$fill);
       
        }
        $pdf->Ln();

        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();
        $n++;

      /*  
        $num++;
        if ($data['devise']=='usd' && $data['operation']=='Entré') {
            # code...
            $usd_entre=$usd_entre+$data['montant'];
        }
       if ($data['devise']=='usd' && $data['operation']=='Sortie') {
            # code...
            $usd_sortie=$usd_sortie+$data['montant'];
        }

        if ($data['devise']=='fc' && $data['operation']=='Sortie') {
            # code...
            $cdf_sortie=$cdf_sortie+$data['montant'];
        }
        if ($data['devise']=='fc' && $data['operation']=='Entré') {
            # code...
            $cdf_entre=$cdf_entre+$data['montant'];
        }*/

        }

$solde_cdf=$cdf_entre-$cdf_sortie;
$solde_usd=$usd_entre-$usd_sortie;
$pdf->Cell(0,15,'  ',0,1);
$pdf->Cell(30,7,'DEVISE',1,0,'C',true);
//$pdf->Cell(50,7,'TOTAL',1,0,'C',true);
$pdf->Cell(50,7,'TOTAL',1,0,'C',true);
//$pdf->Cell(50,7,'SOLDE',1,0,'C',true);
$pdf->Ln();

$pdf->Cell(30,7,'CDF',1,0,'C',true);
//$pdf->Cell(50,7,number_format($cdf_entre),1,0,'C',true);
$pdf->Cell(50,7,round($total_cdf,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_cdf),1,0,'C',true);
$pdf->Ln();

$pdf->Cell(30,7,'USD',1,0,'C',true);
//$pdf->Cell(50,7,number_format($usd_entre),1,0,'C',true);
$pdf->Cell(50,7,round($total_usd,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_usd),1,0,'C',true);
$pdf->Ln();
$reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
				 $taux=$reqt->fetch_assoc();
				 $tx=$taux['montant']??'0';
		   
				
				$total=$total_usd+$total_cdf/$tx;
$pdf->Cell(30,7,'TOTAL EN USD',1,0,'C',true);
//$pdf->Cell(50,7,number_format($cdf_entre),1,0,'C',true);
$pdf->Cell(50,7,round($total,2),1,0,'C',true);
//$pdf->Cell(50,7,number_format($solde_cdf),1,0,'C',true);
$pdf->Ln();


   




$pdf->Output();



ob_end_flush();
?>
