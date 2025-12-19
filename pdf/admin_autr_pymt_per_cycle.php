<script type="text/javascript">

history.pushState({page: 2}, "caisse", "../administr_menu_rapport_paiement.php");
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
require '../variable_administratif.php';
require('fpdf_a4_portrait.php');
require 'fonction.php';

$id_aff=addslashes($_SESSION['username']);
$datdeb=addslashes($_POST['datdeb']);
$datfin=addslashes($_POST['datfin']);
$caisse=addslashes($_POST['caisse']);



if ($caisse=="tous") {
  $admin="Tout le monde";
}elseif($caisse==$id_ecole){
  $admin="Administrateur";
  
}else{

    $req_admin=$con->query("SELECT * FROM administratif WHERE id='$caisse'");
		$data_admin=$req_admin->fetch_assoc();
		$nom=addslashes($data_admin['nom'])??"Admin";
		$post=addslashes($data_admin['post'])??"";
		$prenom=addslashes($data_admin['prenom'])??"";
    $admin=$nom." ".$post." ".$prenom;


	}


//$req_opt=$con->query("SELECT * FROM eleve WHERE   cycle='$cycle' AND classe='$classe' AND section='$section' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");

//$dataopt=$req_opt->fetch_assoc();
// code...
//$option=addslashes($dataopt['options']);

  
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
$w = array(10, 52, 47,30,55);
// Titres des colonnes

$header = array('#', 'ELEVE', 'CLASSE', 'MONTANT', 'LIBELLE');
// Chargement des données
$pdf->SetFont('Arial','B',11);
$pdf->AddPage();

   $pdf->Image('drapeaurdc.jpg', 10, 5, 25, 20,'jpg');
  // $pdf->Image('../logo_ecole/'.$ecole_logo, 175, 5, 25, 20,"png");
//$pdf->Image($qr, 150, 10, 20, 20,'png');
//$pdf->Image('armoirie.png', 150, 10, -300);
 $pdf->Image("armoirie.png", 175,5,30,20,"png");
                $pdf->Text(65,10,'REPUBLIQUE DEMOCRATIQUE DU CONGO'); 
                $pdf->Text(38,15,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
    $pdf->Text(60,20,'Sous Province Educationnelle de '.$id_sous_prov_ecole);   
    $pdf->Text(65,25,$nom_ecole);
    $pdf->Text(10,26,'_________________________________________________________________________________________');
    //$pdf->Text(65,30, );
    $pdf->Text(30,34,' RAPPORT DE  PAIEMENT FRAIS SCOLAIRE PAR CYCLE DU '.$datdeb.' AU '.$datfin);

   

      $pdf->Text(10,40,'CAISSE:  '.$admin); 
 
   
    $pdf->Text(110,40,'Annee scolaire:  '.$annee_encours);
    $date=date("d-m-Y");
    $heur=date("H:i:s");
    $pdf->Text(165,40,$date.'  '.$heur);


  // $pdf->Text(80,30,' LISTE DES PRODUITS');
 
  $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,13,'  ',0,1);
    $pdf->SetDrawColor(43,187,240);

    $pdf->SetTextColor(255);
    $pdf->SetDrawColor(18,18,18);
    $pdf->SetLineWidth(.3);
    $pdf->SetFont('','B');

           		

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
//$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
//$pdf->Cell($w[6],7,$header[6],1,0,'C',true);

$pdf->Ln();

$reqcat=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole' ORDER BY lib DESC");
$nbr=1;
while ($cycle=$reqcat->fetch_assoc()) {
  // code...
  $lib=addslashes($cycle['lib']);
  $cycle=$lib;

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;
    $pdf->Cell(0,0,'',0,1);
    $pdf->Cell(194,7,$nbr.'.'.' '.' CYCLE  '.$cycle,1,0,'C',true);
    
    $pdf->Ln();

              $total_cdf=0;
							$total_usd=0;
              if($caisse=="tous"){
								$req=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours'  AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND cycle='$cycle' ORDER BY ref DESC");
							
							}else{

							
							$req=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours' AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND users='$caisse' AND cycle='$cycle' ORDER BY ref DESC");
						}	$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								if ($data['devise']=="USD") {
									// code...
									$total_usd=$total_usd+$data['montantpercu'];
								}else{
									$total_cdf=$total_cdf+$data['montantpercu'];
								}
							$id_eleve=addslashes($data['matricule']);
              $agent=addslashes($data['users']??"Admin");

					

 

       
       
    
        $pdf->Cell($w[0],6,$n,'LR',0,'C',$fill);

        $req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
        $data_eleve=$req_eleve->fetch_assoc();
        $nom_eleve=addslashes($data_eleve['nom']);
        $post_eleve=addslashes($data_eleve['post']);
        $prenom_eleve=addslashes($data_eleve['prenom']);
        $classe_eleve=addslashes($data_eleve['classe']);
        $cycle_eleve=addslashes($data_eleve['cycle']);

        $pdf->Cell($w[1],6,htmlspecialchars_decode(retirerAccents2($nom_eleve.' '.$post_eleve.' '.$prenom_eleve)),'LR',0,'L',$fill);
        $pdf->Cell($w[2],6,utf8_decode($classe_eleve).' '.substr(retirerAccents($cycle_eleve), 0,10),'LR',0,'C',$fill);
       
        $pdf->Cell($w[3],6,htmlspecialchars_decode(round($data['montantpercu']),2).''.$data['devise'],'LR',0,'L',$fill);
        
         $lib_frais=$data['lib'];
								$req_frais=$con->query("SELECT * FROM autres_frais WHERE id='$lib_frais'");
                                $data_frias=$req_frais->fetch_assoc();
        
        $pdf->Cell($w[4],6,htmlspecialchars_decode($data_frias['type_frais']),'LR',0,'C',$fill);
       // $pdf->Cell($w[5],6,htmlspecialchars_decode($data['dat']),'LR',0,'C',$fill);
       

           //$pdf->Cell($w[6],6,htmlspecialchars_decode($agent),'LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();

        
$n++;
 
}
$nbr++;
 $pdf->Cell(0,0,'',0,1);
    $pdf->Cell(194,7,'Sous-total Cycle : '.$cycle.'        '.round($total_usd,2).'USD         |               '.round($total_cdf,2).'CDF',1,0,'C',true);
    
    $pdf->Ln();

/*$pdf->Cell(0,5,'  ',0,1);
   $pdf->Cell(100,7,'Sous-Total Cycle '.$cycle,1,0,'C',true);
  
   $pdf->Cell(45,7,round($total_usd,2).'USD',1,0,'C',true);
   $pdf->Cell(45,7,round($total_cdf,2).'CDF',1,0,'C',true);
   
   $pdf->Ln();*/
}
              $total_cdf_glo=0;
							$total_usd_glo=0;
							if($caisse=="tous"){
								$reqGLOBAL=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours'  AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' ORDER BY ref DESC");
							
							}else{

							
							$reqGLOBAL=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours'  AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND users='$caisse' ORDER BY ref DESC");
						}
							while ($dataGLOBAL=$reqGLOBAL->fetch_assoc()) {
								// code...
								if ($dataGLOBAL['devise']=="USD") {
									// code...
									$total_usd_glo=$total_usd_glo+$dataGLOBAL['montantpercu'];
								}else{
									$total_cdf_glo=$total_cdf_glo+$dataGLOBAL['montantpercu'];
								}
							}


   $pdf->Cell(0,5,'  ',0,1);
   $pdf->Cell(100,7,'TOTAL GLOBAL',1,0,'C',true);
  
   $pdf->Cell(45,7,round($total_usd_glo,2).'USD',1,0,'C',true);
   $pdf->Cell(50,7,round($total_cdf_glo,2).'CDF',1,0,'C',true);
   
   $pdf->Ln();

   

   //$pdf->Cell(25,7,$nb,1,0,'C',true);
  // $pdf->Cell(50,7,round($tt_ttfrais,2),1,0,'C',true);
  // $pdf->Cell(45,7,round($t_ttpay.' '.$devise,2),1,0,'C',true);
   //$pdf->Cell(40,7,round($tt_ttfrais-$t_ttpay.' '.$devise,2),1,0,'C',true);
   //$pdf->Cell(30,7,round($t_ttpay*100/$tt_ttfrais, 1),1,0,'C',true);
   
  // $pdf->Ln();
    


   //$pdf->Cell(30,7,$devise,1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   //$pdf->Ln();
  
   //$equil_usd=($solde_cdf/$tx)+$solde_usd;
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
   $pdf->Cell(250,10,utf8_decode('Fait à '.$ecole_province).', '.'le'.' '.$jr.'/'.$mois.'/'.$an,0,1,'C');
   $pdf->Cell(240,12,utf8_decode($user.' '.$post.' '.$prenom),0,1,'C');
   $pdf->Cell(245,10,$librole,0,1,'C');
  
   
   
   
     // $pdf->Image('../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg','png');
   //$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                 

$pdf->Output();



ob_end_flush();
?>
