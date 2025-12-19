<script type="text/javascript">

history.pushState({page: 2}, "agent", "../coord_nat_effect.php");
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
require '../variable_coordination.php';
require('fpdf_a4_paysage.php');
require 'fonction.php';

$id_aff=addslashes($_SESSION['username']);
//$datdeb=addslashes($_POST['datdeb']);
//$datfin=addslashes($_POST['datfin']);
//$caisse=addslashes($_POST['caisse']);





    $req_admin=$con->query("SELECT * FROM agent WHERE id='$id_aff'");
		$data_admin=$req_admin->fetch_assoc();
		$nom=addslashes($data_admin['nom'])??"Admin";
		$post=addslashes($data_admin['post'])??"";
		$prenom=addslashes($data_admin['prenom'])??"";
    $admin=$nom." ".$post." ".$prenom;


	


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
$w = array(10, 52, 47,35,50,40,35,30,25);
// Titres des colonnes

$header = array('#', 'ID', 'MATRICULE', 'NOMS', 'SEXE','NAISSANCE','ENGAGEMENT','ETAT-CIVIL','FONCTION');
// Chargement des données
$pdf->SetFont('Arial','B',11);
$pdf->AddPage();

  // $pdf->Image('../logo_ecole/'.$ecole_logo, 14, 5, 25, 20,'jpg','png');
  // $pdf->Image('../logo_ecole/'.$ecole_logo, 175, 5, 25, 20,'jpg','png');
  
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);

                $pdf->Text(65,10,'République Democratique du Congo'); 
                $pdf->Text(50,15,'Ministère de l Education  Nationale et Nouvelle Citoyenneté'); 
    $pdf->Text(60,20,'REPRESENTANT LEGALE  '.$libelle_coord_nat);   
    $pdf->Text(65,25,'COORDINATION NATIONALE  '.$libelle_coord_nat);
    $pdf->Text(10,26,'_________________________________________________________________________________________');
    //$pdf->Text(65,30, );
    $pdf->Text(35,34,' LISTE DES AGENTS DE LA COORDINATION  DE '.$libelle_coord_nat);

   
                    $req_all_elev=$con->query("SELECT * FROM agent  WHERE  id_ets='$libelle_coord_nat' AND statut='valide' ");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                         
                                                         
                                                        
 
                                                         }
                                                         echo $nbr_elev;
      $pdf->Text(10,40,'EFFECTIF GLOBAL :  '.$nbr_elev); 
      
      
      $req_all_eleve=$con->query("SELECT * FROM agent  WHERE sexe='M' AND  id_ets='$libelle_coord_nat' AND statut='valide'  ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;
      $pdf->Text(30,40,'TOTAL MASCULIN :  '.$nbr_elev_M); 
      
      $req_all_ens=$con->query("SELECT * FROM agent  WHERE sexe='F' AND  id_ets='$libelle_coord_nat' AND statut='valide'");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;
    $pdf->Text(60,40,'TOTAL FEMININ :  '.$nbr_ens);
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
$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
$pdf->Cell($w[6],7,$header[6],1,0,'C',true);
$pdf->Cell($w[7],7,$header[6],1,0,'C',true);
$pdf->Cell($w[8],7,$header[6],1,0,'C',true);

$pdf->Ln();


$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;
    
                        $req_all_users=$con->query("SELECT * FROM agent  WHERE id_ets='$libelle_coord_nat' AND statut='valide' ORDER BY nom ASC");
											$num=1;
											while ($data_eleve=$req_all_users->fetch_assoc()) {
												// code...
										$nom_eleve=addslashes($data_eleve['nom']);
        $post_eleve=addslashes($data_eleve['post']);
        $prenom_eleve=addslashes($data_eleve['prenom']);
         $matricule=addslashes($data_eleve['matricule']);
        $sexe=addslashes($data_eleve['sexe']);
        $etatcivil=addslashes($data_eleve['etatcivil']);
        $fonction=addslashes($data_eleve['fonction']);
        $grade=addslashes($data_eleve['$grade']);
        $id=addslashes($data_eleve['id']);
        $naiss=addslashes($data_eleve['datenaiss']);  
       $eng=addslashes($data_eleve['dat_eng']); 
       $lieu=addslashes($data_eleve['lieunaiss']);
    
        $pdf->Cell($w[0],6,$num,'LR',0,'L',$fill);

          $pdf->Cell($w[1],6,$id,'LR',0,'L',$fill);
            $pdf->Cell($w[2],6,$matricule,'LR',0,'L',$fill);
        $pdf->Cell($w[3],6,htmlspecialchars_decode(retirerAccents2($nom_eleve.' '.$post_eleve.' '.$prenom_eleve)),'LR',0,'L',$fill);
         $pdf->Cell($w[4],6,$sexe,'LR',0,'L',$fill);
         $pdf->Cell($w[5],6,htmlspecialchars_decode(retirerAccents2($lieu.', '.$naiss)),'LR',0,'L',$fill);
       // $pdf->Cell($w[5],6,htmlspecialchars_decode(round($data['montantpercu']),2).''.$data['devise'],'LR',0,'L',$fill);
        $pdf->Cell($w[6],6,htmlspecialchars_decode($eng),'LR',0,'L',$fill);
        $pdf->Cell($w[7],6,htmlspecialchars_decode($etatcivil),'LR',0,'C',$fill);
        $pdf->Cell($w[8],6,htmlspecialchars_decode($fonction),'LR',0,'C',$fill);
        //$pdf->Cell($w[8],6,htmlspecialchars_decode($data['dat']),'LR',0,'C',$fill);
           //$pdf->Cell($w[6],6,htmlspecialchars_decode($agent),'LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();

$num++;
}



 /*  $pdf->Cell(0,5,'  ',0,1);
   $pdf->Cell(100,7,'TOTAL GLOBAL',1,0,'C',true);
  
   $pdf->Cell(45,7,round($total_usd,2).'USD',1,0,'C',true);
   $pdf->Cell(45,7,round($total_cdf,2).'CDF',1,0,'C',true);
   
   $pdf->Ln();*/

   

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
   $req_titulaire=$con->query("SELECT * FROM agent WHERE id='$id_aff'");
   $data_titulaire=$req_titulaire->fetch_assoc();

    $user=$data_titulaire['nom']??"Coordinateur Nationale";
    $post=$data_titulaire['post']??"";
    $prenom=$data_titulaire['prenom']??"";
     $jr=date("d");
      $mois=date("m");
       $an=date("Y");
   //$pdf->Cell(150,7,'Fait à '.$ecole_province.','.'le'.' '.$jr.'/'.$mois.'/'.$an,1,0,'C',true);
   
   //$pdf->Cell(50,7,round($equil_usd,2),1,0,'C',true);
  

  /* 

   $pdf->SetFont('Arial','I',12);
   $pdf->Cell(250,10,'Fait à '.$ecole_province.', '.'le'.' '.$jr.'/'.$mois.'/'.$an,0,1,'C');
   $pdf->Cell(240,12,$user.' '.$post.' '.$prenom,0,1,'C');
   $pdf->Cell(245,10,$librole,0,1,'C');*/
  
   
   
     // $pdf->Image('../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg','png');
   //$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                 

$pdf->Output();



ob_end_flush();
?>
