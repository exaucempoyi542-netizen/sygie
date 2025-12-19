 <?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
ob_start();
require '../../base.php';
require '../../variable_administratif.php';
require('mxa4c.php');

require 'fonction.php';

$datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
//$gestion=addslashes($_POST['gestion']);

class PDF extends FPDF
{
function Footer()
    {
        // Positionnement à 1,5 cm du bas
        $this->SetY(-15);
        // Police Arial italique 8
        $this->SetFont('arial', 'I', 8);

        // Numéro de page centré
        $this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
    }

}
$pdf = new PDF();

// Chargement des données
$pdf->SetFont('arial','B',14);
$pdf->AddPage();
//$pdf->Image('../../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'png');
$pdf->MultiCell(0,7,utf8_decode($nom_ecole), 0,"C", false);
$pdf->SetFont('arial','I',12);
$pdf->MultiCell(0,7,utf8_decode($ecole_adresse), 0,"C", false);
$pdf->MultiCell(0,4,utf8_decode("Arrete Ministeriel: ".$ecole_artmin),0,"C", false);
$pdf->MultiCell(0,7,utf8_decode($ecole_tel), 0,"C", false);
$pdf->SetFont('arial','B',12);
$pdf->MultiCell(0,7,utf8_decode("Etat des recettes pour l'exercice du ".$datdeb." au ".$datfin), 0,"C", false);
$pdf->SetFont('arial','',12);
$pdf->MultiCell(0,7,utf8_decode("==========================================================================="), 0,"C", false);



//if ($gestion!="all") {
  // code...


//$devise_vente=getDeviseVente($entreprise_users);
$conv=0;
$repport=0;

$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE ecole='$id_ecole'  AND operation='Sortie'");
while ($data=$req->fetch_assoc()) {
  // code...
  $motif=$data['motif'];
  $cdf=0;
  $usd=0;
  
  $req_caisse=$con->query("SELECT * FROM caisse WHERE ecole='$id_ecole' AND dat<'$datdeb' AND operation='Sortie'");
  while ($data_caisse=$req_caisse->fetch_assoc()) {
    
    $devise_vente=$data_caisse['devise'];
    if (str_replace(" ", "", $data_caisse['devise'])=="CDF") {
      
      $cdf=$cdf+$data_caisse['montant'];
    }
    if (str_replace(" ", "", $data_caisse['devise'])=="USD") {
      // code...
      $usd=$usd+$data_caisse['montant'];
    }
  }

  if ($devise=="CDF") {
    // code...
    $conv=$usd*$tx+$cdf;
  }
   if ($devise=="USD") {
    // code...
    $conv=$cdf/$tx+$usd;
  }
  }

$pdf->MultiCell(0,17,utf8_decode(""), 0,"C", false);
$pdf->SetFont('arial','B',12);
$pdf->MultiCell(0,7,'Report anterieur      : '.utf8_decode(round($cdf,2)."CDF / ".round($usd,2)."USD"), 0,"R", false);
$pdf->MultiCell(0,7,"Total report en ".$devise.": ".round($conv,2), 0,"R", false);

$pdf->SetFont('arial','',12);
$repport=$conv;
$report_cdf=$cdf;
$report_usd=$usd;

$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$sous_total=0;
  $conv=0;
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE ecole='$id_ecole'  AND operation='Sortie' AND dat BETWEEN '$datdeb' AND '$datfin'");
while ($data=$req->fetch_assoc()) {
  // code...
  $motif=$data['motif'];
  $cdf=0;
  $usd=0;

  $req_caisse=$con->query("SELECT * FROM caisse WHERE  operation='Sortie' AND motif='$motif' AND ecole='$id_ecole' AND dat BETWEEN '$datdeb' AND '$datfin'");
  while ($data_caisse=$req_caisse->fetch_assoc()) {
    // code...
    if ($data_caisse['devise']=="CDF") {
      // code...
      $cdf=$cdf+$data_caisse['montant'];
    }
    if ($data_caisse['devise']=="USD") {
      // code...
      $usd=$usd+$data_caisse['montant'];
    }
  }

  if ($devise=="CDF") {
    // code...
    $conv=$usd*$tx+$cdf;
  }
   if ($devise=="USD") {
    // code...
    $conv=$cdf/$tx+$usd;
  }


$pdf->Cell(10,6,utf8_decode($motif),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(round($cdf,2)." CDF /".round($usd,2)." USD"),0,0,'R', false);
$pdf->Ln();
$sous_total=$sous_total+$conv;
}

$cdf_st=0;
  $usd_st=0;
 $req_caisse=$con->query("SELECT * FROM caisse WHERE ecole='$id_ecole' AND dat BETWEEN '$datdeb' AND '$datfin' AND operation='Sortie'");
  while ($data_caisse=$req_caisse->fetch_assoc()) {
    
    $devise_vente=$data_caisse['devise'];
    if (str_replace(" ", "", $data_caisse['devise'])=="CDF") {
      
      $cdf_st=$cdf_st+$data_caisse['montant'];
    }
    if (str_replace(" ", "", $data_caisse['devise'])=="USD") {
      // code...
      $usd_st=$usd_st+$data_caisse['montant'];
    }
  }
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('arial','B',12);
$pdf->Cell(10,6,utf8_decode("Sous-total:"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(round($cdf_st,2)." CDF /".round($usd_st,2)." USD"),0,0,'R', false);
$pdf->Ln();
$pdf->Cell(0,6,"S-Total en ".$devise." : ".utf8_decode(round($sous_total,2)),0,0,'R', false);
$pdf->Ln();
$pdf->SetFont('arial','',12);
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('arial','B',12);
$pdf->Cell(10,6,utf8_decode("Total report :"),0,0,'L', false);
$report_fin_cdf=$report_cdf+$cdf_st;
$report_fin_usd=$report_usd+$usd_st;

$pdf->Cell(0,6,round($report_fin_cdf,2)."CDF / ".round($report_fin_usd,2)." USD",0,0,'R', false);
$pdf->Ln();

$pdf->Cell(0,6,"Total report en ".$devise." : ".utf8_decode(round($sous_total+$repport,2)),0,0,'R', false);
$pdf->Ln();

/*}else{


$devise_vente=getDeviseVente($entreprise_users);
$conv=0;
$repport=0;

$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE entreprise='$entreprise_users' AND type='entre'");
while ($data=$req->fetchArray()) {
  // code...
  $motif=$data[0];
  $cdf=0;
  $usd=0;
  
  $req_caisse=$con->query("SELECT * FROM caisse WHERE entreprise='$entreprise_users' AND dat<'$datdeb' AND type='entre'");
  while ($data_caisse=$req_caisse->fetchArray()) {
    // code...
    if ($data_caisse[3]=="CDF") {
      // code...
      $cdf=$cdf+$data_caisse[2];
    }
    if ($data_caisse[3]=="USD") {
      // code...
      $usd=$usd+$data_caisse[2];
    }
  }

  if ($devise_vente=="CDF") {
    // code...
    $conv=$usd*$taux+$cdf;
  }
   if ($devise_vente=="USD") {
    // code...
    $conv=$cdf/$taux+$usd;
  }
  }

$pdf->MultiCell(0,17,utf8_decode(""), 0,"C", false);
$pdf->SetFont('arial','',12);
$pdf->MultiCell(0,7,utf8_decode(number_format($conv)." ".$devise_vente), 0,"R", false);
$pdf->SetFont('arial','',12);
$repport=$conv;
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$sous_total=0;
  $conv=0;
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE entreprise='$entreprise_users'  AND type='entre' AND dat BETWEEN '$datdeb' AND '$datfin'");
while ($data=$req->fetchArray()) {
  // code...
  $motif=$data[0];
  $cdf=0;
  $usd=0;

  $req_caisse=$con->query("SELECT * FROM caisse WHERE  type='entre' AND motif='$motif' AND entreprise='$entreprise_users' AND dat BETWEEN '$datdeb' AND '$datfin'");
  while ($data_caisse=$req_caisse->fetchArray()) {
    // code...
    if ($data_caisse[3]=="CDF") {
      // code...
      $cdf=$cdf+$data_caisse[2];
    }
    if ($data_caisse[3]=="USD") {
      // code...
      $usd=$usd+$data_caisse[2];
    }
  }

  if ($devise_vente=="CDF") {
    // code...
    $conv=$usd*$taux+$cdf;
  }
   if ($devise_vente=="USD") {
    // code...
    $conv=$cdf/$taux+$usd;
  }


$pdf->Cell(10,6,utf8_decode(getLib($motif,'motif')),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($conv)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();
$sous_total=$sous_total+$conv;
}
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('arial','B',12);
$pdf->Cell(10,6,utf8_decode("Sous-total:"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($sous_total)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();
$pdf->SetFont('arial','',12);
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('arial','B',12);
$pdf->Cell(10,6,utf8_decode("Total:"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($sous_total+$repport)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();

}*/



$pdf->Output();
ob_end_flush();
?>