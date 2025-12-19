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
$mois=$_POST['mois'];
$annee=$_POST['annee'];
$mois_converti="";
							if($mois=="05"){
								$mois_converti="MAI";
							}else if($mois=="01"){
									$mois_converti="JANVIER";
							}else if(	$mois=="02"){
									$mois_converti="FEVRIER";
								}else if($mois=="O3"){
										$mois_converti="MARS";
								}else if($mois=="04"){
										$mois_converti="AVRIL";
								}else if($mois=="06"){
									$mois_converti="JUIN";
								}else if($mois=="07"){
									$mois_converti="JUILLET";
								}else if($mois=="08"){
									$mois_converti="AOUT";
								}else if($mois=="09"){
									$mois_converti="SEPTEMBRE";
								}else if($mois=="10"){
									$mois_converti="OCTOBRE";
								}else if($mois=="11"){
									$mois_converti="NOVEMBRE";
								}else if($mois=="12"){
									$mois_converti="DECEMBRE";
								}
//$gestion=addslashes($_POST['gestion']);
$datdeb=$annee."-".$mois."-01";
$datfin=$annee."-".$mois."-31";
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

// Chargement des données
$pdf->SetFont('Arial','B',14);
$pdf->AddPage();
//$pdf->Image('../../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'png');
$pdf->MultiCell(0,7,utf8_decode($nom_ecole), 0,"C", false);
$pdf->SetFont('arial','I',12);
$pdf->MultiCell(0,7,utf8_decode($ecole_adresse), 0,"C", false);
$pdf->MultiCell(0,4,utf8_decode("Arrete Ministeriel: ".$ecole_artmin),0,"C", false);
$pdf->MultiCell(0,7,utf8_decode($ecole_tel), 0,"C", false);
$pdf->SetFont('arial','B',12);
$pdf->MultiCell(0,7,utf8_decode("Etat financier pour l'exercice du mois de ".$mois_converti." ".$annee), 0,"C", false);
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,7,utf8_decode("==========================================================================="), 0,"C", false);



//if ($gestion!="all") {
  







$total_entre_sans_repport=0;
$total_entre_avec_repport=0;
$total_sortie_sans_repport=0;
$total_sortie_avec_repport=0;


//$devise_vente=getDeviseVente($entreprise_users);
$conv=0;
$repport=0;

$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE ecole='$id_ecole' AND operation='Entree'");
while ($data=$req->fetch_assoc()) {
  // code...
  $motif=$data['motif'];
  $cdf_se=0;
  $usd_se=0;
  
  $req_caisse=$con->query("SELECT * FROM caisse WHERE ecole='$id_ecole'   AND dat<'$datdeb' AND operation='Entree'");
  while ($data_caisse=$req_caisse->fetch_assoc()) {
    // code...
    if ($data_caisse['devise']=="CDF") {
      // code...
      $cdf_se=$cdf_se+$data_caisse['montant'];
    }
    if ($data_caisse['devise']=="USD") {
      // code...
      $usd_se=$usd_se+$data_caisse['montant'];
    }
  }

  if ($devise=="CDF") {
    // code...
    $conv_se=$usd_se*$tx+$cdf_se;
  }
   if ($devise=="USD") {
    // code...
    $conv_se=$cdf_se/$tx+$usd_se;
  }
  }


  $req=$con->query("SELECT DISTINCT motif FROM caisse WHERE ecole='$id_ecole' AND operation='Sortie'");
while ($data=$req->fetch_assoc()) {
  $motif=$data['motif'];
  $cdf_s=0;
  $usd_s=0;
  
  $req_caisse=$con->query("SELECT * FROM caisse WHERE ecole='$id_ecole'  AND dat<'$datdeb' AND operation='Sortie'");
  while ($data_caisse=$req_caisse->fetch_assoc()) {
    
    if ($data_caisse['devise']=="CDF") {
     
      $cdf_s=$cdf_s+$data_caisse['montant'];
    }
    if ($data_caisse['devise']=="USD") {
       $usd_s=$usd_s+$data_caisse['montant'];
    }
  }

  if ($devise=="CDF") {
    // code...
    $conv_s=$usd_s*$tx+$cdf_s;
  }
   if ($devise=="USD") {
    // code...
    $conv_s=$cdf_s/$tx+$usd_s;
  }
  }
  $solde_cdf=$cdf_se-$cdf_s;
  $solde_usd=$usd_se-$usd_s;
 $solde_total=$conv_se-$conv_s;

$pdf->MultiCell(0,17,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','',12);

$pdf->MultiCell(0,7,'REPORT (A)      : '.utf8_decode(round($solde_cdf,2)."CDF / ".round($solde_usd,2)."USD"), 0,"R", false);
$pdf->MultiCell(0,7,"Report en ".$devise.": ".round($solde_total,2), 0,"R", false);

$pdf->SetFont('Arial','',12);
$repport=$conv;
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);

$sous_total=0;
  $conv=0;
  $pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->MultiCell(0,7,utf8_decode("RECETTES"), 0,"L", false);
$pdf->SetFont('Arial','',12);
$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE ecole='$id_ecole' AND operation='Entree' AND dat BETWEEN '$datdeb' AND '$datfin'");
while ($data=$req->fetch_assoc()) {
  // code...
  $motif=$data['motif'];
  $cdf=0;
  $usd=0;

  $req_caisse=$con->query("SELECT * FROM caisse WHERE  operation='Entree' AND motif='$motif' AND ecole='$id_ecole' AND dat BETWEEN '$datdeb' AND '$datfin'");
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

//$pdf->Cell(0,6,utf8_decode(round($conv,2)." ".$devise),0,0,'R', false);
$pdf->Ln();
$sous_total=$sous_total+$conv;
}

$cdf_st=0;
  $usd_st=0;
 $req_caisse=$con->query("SELECT * FROM caisse WHERE ecole='$id_ecole' AND dat BETWEEN '$datdeb' AND '$datfin' AND operation='Entree'");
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
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,6,utf8_decode(""),0,0,'L', false);

$pdf->Cell(10,6,utf8_decode("Sous-total Recettes (B)"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(round($cdf_st,2)." CDF /".round($usd_st,2)." USD"),0,0,'R', false);
$pdf->Ln();
$pdf->Cell(0,6,"S-Total en ".$devise." : ".utf8_decode(round($sous_total,2)),0,0,'R', false);
$pdf->Ln();

/*
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,6,utf8_decode("Total:"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($sous_total+$repport)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();*/
$total_entre_avec_repport=$sous_total+$repport;
$total_entre_sans_repport=$sous_total;



//$devise_vente=getDeviseVente($entreprise_users);
$conv=0;
$repport=0;

$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE ecole='$id_ecole' AND operation='Sortie'");
while ($data=$req->fetch_assoc()) {
  $motif=$data['motif'];
  $cdf=0;
  $usd=0;
  
  $req_caisse=$con->query("SELECT * FROM caisse WHERE ecole='$id_ecole'  AND dat<'$datdeb' AND operation='Sortie'");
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
  }

$pdf->MultiCell(0,17,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','',12);

//$pdf->MultiCell(0,7,utf8_decode(round($conv,2)." ".$devise), 0,"R", false);
$pdf->SetFont('Arial','',12);
$repport=$conv;
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);

$sous_total_so=0;
  $conv=0;
  $pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->MultiCell(0,7,utf8_decode("DEPENSES"), 0,"L", false);
$pdf->SetFont('Arial','',12);
$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE ecole='$id_ecole' AND operation='Sortie' AND dat BETWEEN '$datdeb' AND '$datfin'");
while ($data=$req->fetch_assoc()) {
  // code...
  $motif=$data['motif'];
  $cdf_so=0;
  $usd_so=0;

  $req_caisse=$con->query("SELECT * FROM caisse WHERE  operation='Sortie' AND motif='$motif' AND ecole='$id_ecole' AND dat BETWEEN '$datdeb' AND '$datfin'");
  while ($data_caisse=$req_caisse->fetch_assoc()) {
    // code...
    if ($data_caisse['devise']=="CDF") {
     
      $cdf_so=$cdf_so+$data_caisse['montant'];
    }
    if ($data_caisse['devise']=="USD") {
      // code...
      $usd_so=$usd_so+$data_caisse['montant'];
    }
  }

  if ($devise=="CDF") {
    // code...
    $conv_so=$usd_so*$tx+$cdf_so;
  }
   if ($devise=="USD") {
    // code...
    $conv_so=$cdf_so/$tx+$usd_so;
  }


$pdf->Cell(10,6,utf8_decode($motif),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(round($cdf_so,2)." CDF /".round($usd_so,2)." USD"),0,0,'R', false);

//$pdf->Cell(0,6,utf8_decode(round($conv,2)." ".$devise),0,0,'R', false);
$pdf->Ln();
$sous_total_so=$sous_total_so+$conv_so;
}

$cdf_sort=0;
  $usd_sort=0;
 $req_caisse=$con->query("SELECT * FROM caisse WHERE ecole='$id_ecole' AND dat BETWEEN '$datdeb' AND '$datfin' AND operation='Sortie'");
  while ($data_caisse=$req_caisse->fetch_assoc()) {
    
    $devise_vente=$data_caisse['devise'];
    if (str_replace(" ", "", $data_caisse['devise'])=="CDF") {
      
      $cdf_sort=$cdf_sort+$data_caisse['montant'];
    }
    if (str_replace(" ", "", $data_caisse['devise'])=="USD") {
      // code...
      $usd_sort=$usd_sort+$data_caisse['montant'];
    }
  }


$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,6,utf8_decode("S-Total dépenses (C)"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(round($cdf_sort,2)." CDF /".round($usd_sort,2)." USD"),0,0,'R', false);
$pdf->Ln();
$pdf->Cell(0,6,"S-Total en ".$devise." : ".utf8_decode(round($sous_total_so,2)),0,0,'R', false);

$pdf->Ln();

$total_sortie_avec_repport=$sous_total_so+$repport;
$total_sortie_sans_repport=$sous_total_so;
$pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','B',12);
$solde_sans_report_cdf=$cdf_st-$cdf_so;
$solde_sans_report_usd=$usd_st-$usd_so;
$solde_sans_report=$sous_total-$sous_total_so;
$pdf->Cell(10,6,utf8_decode("Solde sans report (D)= (B-C)"),0,0,'L', false);
$pdf->Cell(0,6,round($solde_sans_report_cdf,2)."CDF / ".round($solde_sans_report_usd,2)."USD",0,0,'R', false);
$pdf->Ln();
$pdf->Cell(0,6,"Solde en ".$devise.": ".utf8_decode(round($solde_sans_report,2)),0,0,'R', false);

$pdf->Ln();
$pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','B',12);


$total_avc_report_cdf=$solde_sans_report_cdf+$solde_cdf;
$total_avc_report_usd=$solde_sans_report_usd+$solde_usd;
$total_report=$solde_total+$solde_sans_report;

$pdf->Cell(10,6,utf8_decode("Solde avec repport (A+B-C):"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(round($total_avc_report_cdf,2)."CDF /  ".round($total_avc_report_usd,2)."USD"),0,0,'R', false);
$pdf->Ln();
$pdf->Cell(0,6,utf8_decode(round($total_report,2)." ".$devise),0,0,'R', false);
$pdf->Ln();
























/*
}else{

$total_entre_sans_repport=0;
$total_entre_avec_repport=0;
$total_sortie_sans_repport=0;
$total_sortie_avec_repport=0;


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
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,7,utf8_decode(number_format($conv)." ".$devise_vente), 0,"R", false);
$pdf->SetFont('Arial','',12);
$repport=$conv;
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);

$sous_total=0;
  $conv=0;
  $pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->MultiCell(0,7,utf8_decode("RECETTES"), 0,"L", false);
$pdf->SetFont('Arial','',12);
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
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,6,utf8_decode(""),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($sous_total)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();

$total_entre_avec_repport=$sous_total+$repport;
$total_entre_sans_repport=$sous_total;



$devise_vente=getDeviseVente($entreprise_users);
$conv=0;
$repport=0;

$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE entreprise='$entreprise_users' AND type='sortie'");
while ($data=$req->fetchArray()) {
  // code...
  $motif=$data[0];
  $cdf=0;
  $usd=0;
  
  $req_caisse=$con->query("SELECT * FROM caisse WHERE entreprise='$entreprise_users' AND dat<'$datdeb' AND type='sortie'");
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
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,7,utf8_decode(number_format($conv)." ".$devise_vente), 0,"R", false);
$pdf->SetFont('Arial','',12);
$repport=$conv;
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);

$sous_total=0;
  $conv=0;
  $pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->MultiCell(0,7,utf8_decode("DEPENSES"), 0,"L", false);
$pdf->SetFont('Arial','',12);
$req=$con->query("SELECT DISTINCT motif FROM caisse WHERE entreprise='$entreprise_users'  AND type='sortie' AND dat BETWEEN '$datdeb' AND '$datfin'");
while ($data=$req->fetchArray()) {
  // code...
  $motif=$data[0];
  $cdf=0;
  $usd=0;

  $req_caisse=$con->query("SELECT * FROM caisse WHERE  type='sortie' AND motif='$motif' AND entreprise='$entreprise_users' AND dat BETWEEN '$datdeb' AND '$datfin'");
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
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,6,utf8_decode(""),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($sous_total)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();
$total_sortie_avec_repport=$sous_total+$repport;
$total_sortie_sans_repport=$sous_total;
$pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,6,utf8_decode("Total sans repport:"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($total_entre_sans_repport-$total_sortie_sans_repport)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();
$pdf->SetFont('Arial','B',12);
$pdf->MultiCell(0,1,utf8_decode("_______________________________________________________________________________"), 0,"L", false);
$pdf->MultiCell(0,5,utf8_decode(""), 0,"C", false);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,6,utf8_decode("Total avec repport:"),0,0,'L', false);
$pdf->Cell(0,6,utf8_decode(number_format($total_entre_avec_repport-$total_sortie_avec_repport)." ".$devise_vente),0,0,'R', false);
$pdf->Ln();








}*/



$pdf->Output();
ob_end_flush();
?>