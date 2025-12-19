<script type="text/javascript">

history.pushState({page: 2}, "caisse", "../ecole_salaire.php");
</script>


<?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../ecole_salaire.php");
    exit(); 
  }
ob_start();
require '../../base.php';
require '../../variable_administratif.php';
require('fpdf_a4_portrait.php');
require 'fonction.php';

$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$id_aff=addslashes($_SESSION['username']);

$req_fiche=$con->query("SELECT * FROM fiche_paie WHERE id='$id' AND ecole='$id_ecole'");

$data_fiche=$req_fiche->fetch_assoc();
$brut=$data_fiche['brut'];
$prime=$data_fiche['prime'];
$trans=$data_fiche['trans'];
$famille=$data_fiche['famille'];
$avs=$data_fiche['avs'];
$ret_abs=$data_fiche['ret_abs'];
$ret_scol=$data_fiche['ret_scol'];
$cnss=$data_fiche['cnss'];
$autr_ret=$data_fiche['autr_ret'];
$mois=$data_fiche['mois'];
$total=$data_fiche['total'];
$total_ret=$data_fiche['total_ret'];
$net=$data_fiche['net'];
$mont_pay=$data_fiche['mont_pay'];
$rest=$data_fiche['rest'];
$annee=$data_fiche['annee'];
$devise_paie=$data_fiche['devise'];
$id_agent=$data_fiche['agent'];
$fonction=$data_fiche['fonction'];

if ($fonction=="Enseignant") {
    $req=$con->query("SELECT * FROM enseignant   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
								// code...
								
								//$mtr_ense=$data_agent['id']??"";
								$noms=utf8_decode($data_agent['nom']??"");
								$post=utf8_decode($data_agent['post']??"");
                                $prenom=utf8_decode($data_agent['prenom']??"");
                                $noms=utf8_decode($noms." ".$post." ".$prenom);


                               

          $req_dir=$con->query("SELECT * FROM affect_ecole   WHERE ecole='$id_ecole'  AND id_enseignant='$id_agent' ");
									$data_dirt=$req_dir->fetch_assoc();
                          $cycle_ens=$data_dirt['cycle']??"";

                          if ($cycle_ens=="MATERNELLE") {
                            $fonction_paie="EDUCATRICE";

                          }elseif ($cycle_ens=="PRIMAIRE") {
                            $fonction_paie="GUIDE";
                          }elseif ($cycle_ens=="SECONDAIRE") {
                            $fonction_paie="PROFESSEUR";
                          }else {
                            $fonction_paie="AUCUNE AFFECTATION";
                          }

								
                                 $req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
		
}else {
     $req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
								// code...
								
								//$mtr_ense=$data_agent['id']??"";
								$noms=$data_agent['nom']??"";
								$post=$data_agent['post']??"";
                                $prenom=$data_agent['prenom']??"";
                                $noms=utf8_decode($noms." ".$post." ".$prenom);
                                $fonct_admin=$data_agent['fonction']??"";
                                $fonction_paie=$fonct_admin;
                                $cycle_ens="ADMINISTRATION";

                                 
		
}

// code...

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
$anne_paie=date("Y");
  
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

$w = array(45, 45, 45, 30,25);

$header = array('SALAIRE ACTIVITE', 'FRAIS TRANSPORT', 'ALLOCATION FAMILLE', 'PRIME', 'DEVISE');

$pdf->SetFont('Arial','B',11);
$pdf->AddPage();

   $pdf->Image('drapeaurdc.jpg', 10, 5, 25, 20,'jpg');
   $pdf->Image('../../logo_ecole/'.$ecole_logo, 175, 5, 25, 20,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                $pdf->Text(65,10,'REPUBLIQUE DEMOCRATIQUE DU CONGO'); 
                $pdf->Text(38,15,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
     $pdf->Text(60,20,'Sous Province Educationnelle de '.$id_sous_prov_ecole);   
    $pdf->Text(65,25,$nom_ecole);
    $pdf->Text(10,26,'_________________________________________________________________________________________');
    //$pdf->Text(65,30, );
    $pdf->SetFont('Arial','B',14);
    $pdf->Text(35,35,utf8_decode('BULLETIN DE PAIE N °'.$id.'/'.$mois.'/'.$anne_paie));
     $pdf->Text(125,35,'Annee scolaire:  '.$annee);
     $pdf->SetFont('Arial','B',11);
      $pdf->Text(125,40,utf8_decode('PERIODE DE PAIE:  '.$mois_converti.' '.$anne_paie));

      
     $pdf->SetFont('Arial','B',11);
    $pdf->Text(10,50,'NOM AGENT :  '.$noms);

     $pdf->Text(10,55,'ID AGENT:  '.$id_agent);
   
   $pdf->Text(120,55,utf8_decode('DIRECTION             :  '.$cycle_ens));

   $pdf->Text(120,60,utf8_decode('FONCTION             :  '.$fonction_paie));

   
    $date=date("d-m-Y");
    $heur=date("H:i:s");
    //$pdf->Text(165,36,$date.'  '.$heur);


  // $pdf->Text(80,30,' LISTE DES PRODUITS');
 
  $pdf->SetFont('Arial','B',10);
     $pdf->Cell(0,35,'  ',0,1);
    $pdf->Cell(0,13,'  ',0,1);


    $pdf->SetTextColor(0);
    $pdf->SetDrawColor(0);
    $pdf->SetFillColor(204,204,204);
    $pdf->SetLineWidth(.3);

   

  
    $pdf->Cell(50,7,' ',0,0,'C',false);
   // $pdf->Cell(30,7,utf8_decode("PERIODE DE PAIE"),1,0,'L',true);
   // $pdf->Cell(50,7,utf8_decode($mois_converti.' '.$anne_paie),1,0,'C',true);
    $pdf->Ln();
    $pdf->Cell(0,7,' ',0,0,'C',false);
    //$pdf->Cell(30,7,utf8_decode("Adresse"),1,0,'L',true);
     $pdf->SetFont('arial','B',11);
    //$pdf->MultiCell(50,7,utf8_decode($data_reservation['adresse_organisateur']),1,0,'C',true);
    $pdf->Ln();

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
//$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
//$pdf->Cell($w[6],7,$header[6],1,0,'C',true);

$pdf->Ln();
/*
$reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' ORDER BY lib DESC");
$nbr=1;
while ($cat=$reqcat->fetch_assoc()) {
  // code...
  $libcat=addslashes($cat['lib']);
  $cat=$libcat;
  
*/
$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;



   
    //$pdf->Text(35,36,' CATEGORIE '.$cat);
    $pdf->Cell(0,0,'',0,1);
    //$pdf->Cell(194,7,$nbr.'.'.' '.' Catégorie '.$libcat,1,0,'C',true);
    
    $pdf->Ln();
    

$cat="";
$all_ttm=0;
$all_ttp=0;
//$devise="";

 
       $pdf->Text(60,70,'1. RUBRIQUE PAIE LIBELLE');
    
        $pdf->Cell($w[0],6,round($brut,2),'LR',0,'J',$fill);
        $pdf->Cell($w[1],6,htmlspecialchars_decode(round($trans,2)),'LR',0,'J',$fill);
        $pdf->Cell($w[2],6,htmlspecialchars_decode(round($famille,2)),'LR',0,'J',$fill);
        
					
                    $pdf->Cell($w[3],6,round($prime,2),'LR',0,'J',$fill);
                    $pdf->Cell($w[4],6,htmlspecialchars_decode($devise_paie),'LR',0,'C',$fill);
         
        $pdf->Ln();
        $pdf->Cell($w[0],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[1],6,'','LR',0,'L',$fill);
        $pdf->Cell($w[2],6,'','LR',0,'L',$fill);
        
					
                    $pdf->Cell($w[3],6,'','LR',0,'C',$fill);
                    $pdf->Cell($w[4],6,'','LR',0,'C',$fill);
         
        $pdf->Ln();
        $pdf->Cell($w[0],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[1],6,'','LR',0,'L',$fill);
        $pdf->Cell($w[2],6,'','LR',0,'L',$fill);
        
					
                    $pdf->Cell($w[3],6,'','LR',0,'C',$fill);
                    $pdf->Cell($w[4],6,'','LR',0,'C',$fill);
         
         // $pdf->Cell($w[5],6,htmlspecialchars_decode($),'LR',0,'C',$fill);
          //$p=$ttpay*100/$ttfrais;
         // $pourc=round($ttpay*100/$ttfrais, 2);

          // $pdf->Cell($w[6],6,htmlspecialchars_decode($pourc.' '.' %'),'LR',0,'C',$fill);
        $pdf->Ln();
        $pdf->Cell($w[0],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[1],6,'','LR',0,'L',$fill);
        $pdf->Cell($w[2],6,'','LR',0,'L',$fill);
        
					
        $pdf->Cell($w[3],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[4],6,'','LR',0,'C',$fill);
         
         // $pdf->Cell($w[5],6,htmlspecialchars_decode($),'LR',0,'C',$fill);
          //$p=$ttpay*100/$ttfrais;
         // $pourc=round($ttpay*100/$ttfrais, 2);

          // $pdf->Cell($w[6],6,htmlspecialchars_decode($pourc.' '.' %'),'LR',0,'C',$fill);
        $pdf->Ln();


        $fill = !$fill;

        
   

        

        $pdf->Cell(array_sum($w),0,'','T');

$pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(90,7,'TOTAL RUBRIQUE SALAIRE BRUT',1,0,'C',true);
   $pdf->Cell(75,7,round($total,2),1,0,'C',true);
   $pdf->Cell(25,7,$devise_paie,1,0,'C',true);
   
   $pdf->Ln();

   

   
   

        
         $pdf->Text(60,125,'2. RUBRIQUE RETENU PAIE');


       $w = array(30, 45, 40, 40,35);

$header = array('CNSS', 'AVANCE SAL/PRET', 'RET. ABSENCE. ', 'RFSEE', 'AUTRES RET.');

  $pdf->SetFont('Arial','B',10);
     $pdf->Cell(0,5,'  ',0,1);
    $pdf->Cell(0,13,'  ',0,1);


    $pdf->SetTextColor(0);
    $pdf->SetDrawColor(0);
    $pdf->SetFillColor(204,204,204);
    $pdf->SetLineWidth(.3);

   

  
   

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
//$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
//$pdf->Cell($w[6],7,$header[6],1,0,'C',true);

$pdf->Ln();
/*
$reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' ORDER BY lib DESC");
$nbr=1;
while ($cat=$reqcat->fetch_assoc()) {
  // code...
  $libcat=addslashes($cat['lib']);
  $cat=$libcat;
  
*/
$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;

 $pdf->Cell($w[0],6,round($cnss,2),'LR',0,'J',$fill);
        $pdf->Cell($w[1],6,htmlspecialchars_decode(round($avs,2)),'LR',0,'J',$fill);
        $pdf->Cell($w[2],6,htmlspecialchars_decode(round($ret_abs,2)),'LR',0,'J',$fill);
        
					
                    $pdf->Cell($w[3],6,round($ret_scol,2),'LR',0,'J',$fill);
                    $pdf->Cell($w[4],6,htmlspecialchars_decode($autr_ret),'LR',0,'C',$fill);
         
        $pdf->Ln();
        $pdf->Cell($w[0],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[1],6,'','LR',0,'L',$fill);
        $pdf->Cell($w[2],6,'','LR',0,'L',$fill);
        
					
                    $pdf->Cell($w[3],6,'','LR',0,'C',$fill);
                    $pdf->Cell($w[4],6,'','LR',0,'C',$fill);
         
        $pdf->Ln();
        $pdf->Cell($w[0],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[1],6,'','LR',0,'L',$fill);
        $pdf->Cell($w[2],6,'','LR',0,'L',$fill);
        
					
                    $pdf->Cell($w[3],6,'','LR',0,'C',$fill);
                    $pdf->Cell($w[4],6,'','LR',0,'C',$fill);
         
         // $pdf->Cell($w[5],6,htmlspecialchars_decode($),'LR',0,'C',$fill);
          //$p=$ttpay*100/$ttfrais;
         // $pourc=round($ttpay*100/$ttfrais, 2);

          // $pdf->Cell($w[6],6,htmlspecialchars_decode($pourc.' '.' %'),'LR',0,'C',$fill);
        $pdf->Ln();
        $pdf->Cell($w[0],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[1],6,'','LR',0,'L',$fill);
        $pdf->Cell($w[2],6,'','LR',0,'L',$fill);
        
					
        $pdf->Cell($w[3],6,'','LR',0,'C',$fill);
        $pdf->Cell($w[4],6,'','LR',0,'C',$fill);
         
         // $pdf->Cell($w[5],6,htmlspecialchars_decode($),'LR',0,'C',$fill);
          //$p=$ttpay*100/$ttfrais;
         // $pourc=round($ttpay*100/$ttfrais, 2);

          // $pdf->Cell($w[6],6,htmlspecialchars_decode($pourc.' '.' %'),'LR',0,'C',$fill);
        $pdf->Ln();


        $fill = !$fill;

        
   

        

        $pdf->Cell(array_sum($w),0,'','T');

$pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(80,7,'TOTAL RUBRIQUE RETENU SUR SALAIRE',1,0,'C',true);
   $pdf->Cell(75,7,round($total_ret,2),1,0,'C',true);
   $pdf->Cell(35,7,$devise_paie,1,0,'C',true);
   
   $pdf->Ln();

   
$pdf->SetFont('Arial','B',14);
       $pdf->Text(105,175,'NET A PAYER : '.$net." ".$devise_paie);

   /*
   $pdf->Cell(40,5,'  ',0,1);
   $pdf->Cell(60,7,'CALCUL NET A PAYER',1,0,'J',true);
   
   $pdf->Cell(30,7,'AUTRES',1,0,'J',true);
    $pdf->Cell(30,7,'TOTAL RETENU',1,0,'J',true);
   $pdf->Ln();
*/
   

   
    


   //$pdf->Cell(30,7,$devise,1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   //$pdf->Cell(50,7,round('',2),1,0,'C',true);
   $pdf->Ln();
  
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
  

   

   $pdf->SetFont('Arial','I',10);
   $pdf->Cell(200,20,utf8_decode('Générer à '.$ecole_province.', '.'le'.' '.$jr.'/'.$mois.'/'.$an.'  par '.$user.' '.$post.' '.$prenom),0,1,'C');
  // $pdf->Cell(2,20,utf8_decode('Par '.$user.' '.$post.' '.$prenom),0,1,'C');
  // $pdf->Cell(205,21,utf8_decode($librole??'Admin'),0,1,'C');
  
   
   
     // $pdf->Image('../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg','png');
   //$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
  // $pdf->Text(100,205,'SCEAU');
$pdf->SetFont('arial','B',);
   /* $pdf->Text(10,225,'__________________________________');

$pdf->Text(18,230,utf8_decode("Signature de l"."'"."employé"));*/

$pdf->Text(130,225,'__________________________________');
$pdf->Text(150,230,utf8_decode("Signature"));



    $pdf->Text(10,265,'___________________________________________________________________________________________________');
$pdf->SetFont('arial','I',9);
$pdf->Text(10,270,utf8_decode($ecole_province.', '.$ecole_commune.' , '.$ecole_territoire));
$pdf->Text(90,270,$ecole_tel);
$pdf->Text(150,270, utf8_decode('Quartier/ '.$ecole_quartier));

$pdf->Text(50,275,$ecole_adresse);
//$pdf->Text(90,275,$ecole_adresse);
//$pdf->Text(165,275,'contact@csj-pnc.com');             

$pdf->Output();



ob_end_flush();
?>
