<script type="text/javascript">

history.pushState({page: 2}, "caisse", "../caisse_salaire.php");
</script>


<?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../caisse_salaire.php");
    exit(); 
  }
ob_start();
require '../../base.php';
require '../../variable_administratif.php';
require('fpdf_a4_paysage.php');
require 'fonction.php';

 $annee=addslashes($_GET['annee']);
					
					
					$mois=$_GET['mois'];
                    $statut=$_GET['statut'];

$id_aff=addslashes($_SESSION['username']);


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
        
        
    }

}

$pdf = new PDF();

$w = array(10,37,25, 20,20, 20,20,20,20,20,24,24,24);

$header = array('N.', 'ENSEIGNANT','SALAIRE ACT.','TRANSPORT', 'ALLOC.FAM.', 'PRIME', 'AVANCE','RET.ABS','RFSEE','AUTRES','TOTAL SAL.','TOTAL RET.','NET A PAYER');

$pdf->SetFont('Arial','B',14);
$pdf->AddPage();

   $pdf->Image('drapeaurdc.jpg', 10, 5, 25, 20,'jpg');
   $pdf->Image('../../logo_ecole/'.$ecole_logo, 250, 5, 25, 20,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                $pdf->Text(80,10,'REPUBLIQUE DEMOCRATIQUE DU CONGO'); 
                $pdf->Text(60,15,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
     $pdf->Text(88,20,'Sous Province Educationnelle de '.$id_sous_prov_ecole);   
    $pdf->Text(95,25,$nom_ecole);
    $pdf->Text(10,26,'_____________________________________________________________________________________________________________________________');
    //$pdf->Text(65,30, );
    $pdf->SetFont('Arial','B',14);
    $pdf->Text(35,35,utf8_decode('RAPPORT DE PAIE '.$mois.'/'.$anne_paie));
     $pdf->Text(200,35,'Annee scolaire:  '.$annee);
      
     $pdf->SetFont('Arial','B',11);
   
    $req_titulaire=$con->query("SELECT * FROM administratif WHERE id='$id_aff'");
   $data_titulaire=$req_titulaire->fetch_assoc();

    $user=$data_titulaire['nom']??"Administrateur école";
    $post=$data_titulaire['post']??"";
    $prenom=$data_titulaire['prenom']??"";

    $pdf->Text(200,40,utf8_decode('PERIODE DE PAIE:  '.$mois_converti.' '.$anne_paie));
       $pdf->Text(160,55,utf8_decode('GENERER  A :  '.$ecole_province));
    $pdf->Text(165,60,utf8_decode(' PAR '.$user.' '.$post.' '.$prenom));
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
     $pdf->SetFont('arial','B',8);
    //$pdf->MultiCell(50,7,utf8_decode($data_reservation['adresse_organisateur']),1,0,'C',true);
    $pdf->Ln();

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
$pdf->Cell($w[6],7,$header[6],1,0,'C',true);
$pdf->Cell($w[7],7,$header[7],1,0,'C',true);
$pdf->Cell($w[8],7,$header[8],1,0,'C',true);
$pdf->Cell($w[9],7,$header[9],1,0,'C',true);
$pdf->Cell($w[10],7,$header[10],1,0,'C',true);
$pdf->Cell($w[11],7,$header[11],1,0,'C',true);
$pdf->Cell($w[12],7,$header[12],1,0,'C',true);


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
$pdf->SetFont('Arial','B',12);
 
       $pdf->Text(110,70,'RAPPORT PAIE PERSONNEL');
       if ($statut=="tous") {
       $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Enseignant' AND ecole='$id_ecole'");

       }else {
        $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Enseignant' AND etat='$statut' AND ecole='$id_ecole'");

       }
                $n_paie=1;
            while ($data_fiche=$req_fiche->fetch_assoc()) {
                
           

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
                                $noms=utf8_decode($noms." ".$post);
                                $fonction_paie="Enseignant";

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
                                $noms=utf8_decode($noms." ".$post);
                                $fonct_admin=$data_agent['fonction']??"";
                                $fonction_paie=$fonct_admin;


                                 $req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
		
}
$pdf->SetFont('arial','B',8);

        $pdf->Cell($w[0],6,round($n_paie,2),'LR',0,'J',$fill);
        $pdf->Cell($w[1],6,$noms,'LR',0,'J',$fill);
          $pdf->Cell($w[2],6,round($brut,2),'LR',0,'J',$fill);
        $pdf->Cell($w[3],6,htmlspecialchars_decode(round($trans,2)),'LR',0,'J',$fill);
        $pdf->Cell($w[4],6,htmlspecialchars_decode(round($famille,2)),'LR',0,'J',$fill);
        
					
                    $pdf->Cell($w[5],6,round($prime,2),'LR',0,'J',$fill);
                    $pdf->Cell($w[6],6,round($avs,2),'LR',0,'J',$fill);
                    $pdf->Cell($w[7],6,round($ret_abs,2),'LR',0,'J',$fill);
         $pdf->Cell($w[8],6,round($ret_scol,2),'LR',0,'J',$fill);
         $pdf->Cell($w[9],6,round($autr_ret,2),'LR',0,'J',$fill);
         $pdf->Cell($w[10],6,round($total,2),'LR',0,'J',$fill);
         $pdf->Cell($w[11],6,round($total_ret,2),'LR',0,'J',$fill);
         
         $pdf->Cell($w[12],6,round($rest,2),'LR',0,'J',$fill);
         
         
         
   
        $fill = !$fill;

        
   
 $pdf->Ln();
        

        $pdf->Cell(array_sum($w),0,'','T');
 $pdf->Ln();

  $n_paie++;
    }

    if ($statut=="tous") {
       $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Enseignant' AND ecole='$id_ecole'");

       }else {
        $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Enseignant' AND etat='$statut' AND ecole='$id_ecole'");

       }
                $n_paie=1;
                $brut_t=0;
                $prime_t=0;
                $trans_t=0;
                $famille_t=0;
                $avs_t=0;
                $ret_abs_t=0;
                $ret_scol_t=0;
                $autr_ret_t=0;
                $cnss_t=0;
                $total_t=0;
                $total_ret_t=0;
                $net_t=0;
                $mont_pay_t=0;
                $rest_t=0;

            while ($data_fiche=$req_fiche->fetch_assoc()) {
                
           

$brut_t=$data_fiche['brut']+$brut_t;
$prime_t=$data_fiche['prime']+$prime_t;
$trans_t=$data_fiche['trans']+$trans_t;
$famille_t=$data_fiche['famille']+$famille_t;
$avs_t=$data_fiche['avs']+$avs_t;
$ret_abs_t=$data_fiche['ret_abs']+$ret_abs_t;
$ret_scol_t=$data_fiche['ret_scol']+$ret_scol_t;
$cnss_t=$data_fiche['cnss']+$cnss_t;
$autr_ret_t=$data_fiche['autr_ret']+$autr_ret_t;
$mois=$data_fiche['mois'];
$total_t=$data_fiche['total']+$total_t;
$total_ret_t=$data_fiche['total_ret']+$total_ret_t;
$net_t=$data_fiche['net']+$net_t;
$mont_pay_t=$data_fiche['mont_pay']+$mont_pay_t;
$rest_t=$data_fiche['rest']+$rest_t;
$annee=$data_fiche['annee'];
$devise_paie=$data_fiche['devise'];
$id_agent=$data_fiche['agent'];
$fonction=$data_fiche['fonction'];
   }
    $pdf->SetFont('Arial','B',10);
$pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(47,7,'TOTAL ENSEIGNANT '.$devise_paie,1,0,'J',true);
   $pdf->Cell(25,7,round($brut_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($trans_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($famille_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($prime_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($avs_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($ret_abs_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($ret_scol_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($autr_ret_t,2),1,0,'J',true);
   $pdf->Cell(24,7,round($total_t,2),1,0,'J',true);
   $pdf->Cell(24,7,round($total_ret_t,2),1,0,'J',true);
   $pdf->Cell(24,7,round($net_t,2),1,0,'J',true);
   
   $pdf->Ln();
   
   $pdf->SetFont('Arial','B',12);

$pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(60,7,'SITUATION PAIEMENT ',1,0,'J',true);
   $pdf->Cell(60,7,'MONT DEJA PAYER',1,0,'J',true);
   $pdf->Cell(50,7,round($mont_pay_t,2).' '.$devise_paie,1,0,'J',true);
   $pdf->Cell(60,7,'RESTE A PAYER',1,0,'J',true);
   $pdf->Cell(54,7,round($rest_t,2).' '.$devise_paie,1,0,'J',true);
  
   
   $pdf->Ln();
      
   

        
        


       $w = array(10,37,25, 20,20, 20,20,20,20,20,24,24,24);

$header = array('N.', 'ADMINISTRATIF','SALAIRE ACT.','TRANSPORT', 'ALLOC.FAM.', 'PRIME', 'AVANCE','RET.ABS','RFSEE','AUTRES','TOTAL SAL.','TOTAL RET.','NET A PAYER');

  $pdf->SetFont('Arial','B',10);
     $pdf->Cell(0,5,'  ',0,1);
    $pdf->Cell(0,7,'  ',0,1);


    $pdf->SetTextColor(0);
    $pdf->SetDrawColor(0);
    $pdf->SetFillColor(204,204,204);
    $pdf->SetLineWidth(.3);

   

  
   

 $pdf->SetFont('arial','B',8);
    //$pdf->MultiCell(50,7,utf8_decode($data_reservation['adresse_organisateur']),1,0,'C',true);
    $pdf->Ln();

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
$pdf->Cell($w[5],7,$header[5],1,0,'C',true);
$pdf->Cell($w[6],7,$header[6],1,0,'C',true);
$pdf->Cell($w[7],7,$header[7],1,0,'C',true);
$pdf->Cell($w[8],7,$header[8],1,0,'C',true);
$pdf->Cell($w[9],7,$header[9],1,0,'C',true);
$pdf->Cell($w[10],7,$header[10],1,0,'C',true);
$pdf->Cell($w[11],7,$header[11],1,0,'C',true);
$pdf->Cell($w[12],7,$header[12],1,0,'C',true);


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

if ($statut=="tous") {
       $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Administratif' AND ecole='$id_ecole'");

       }else {
        $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Administratif' AND etat='$statut' AND ecole='$id_ecole'");

       }
                $n_paie=1;
            while ($data_fiche=$req_fiche->fetch_assoc()) {
                
           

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
                                $noms=utf8_decode($noms." ".$post);
                                $fonction_paie="Enseignant";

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
                                $noms=utf8_decode($noms." ".$post);
                                $fonct_admin=$data_agent['fonction']??"";
                                $fonction_paie=$fonct_admin;


                                 $req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
		
}
$pdf->SetFont('arial','B',8);

        $pdf->Cell($w[0],6,round($n_paie,2),'LR',0,'J',$fill);
        $pdf->Cell($w[1],6,$noms,'LR',0,'J',$fill);
          $pdf->Cell($w[2],6,round($brut,2),'LR',0,'J',$fill);
        $pdf->Cell($w[3],6,htmlspecialchars_decode(round($trans,2)),'LR',0,'J',$fill);
        $pdf->Cell($w[4],6,htmlspecialchars_decode(round($famille,2)),'LR',0,'J',$fill);
        
					
                    $pdf->Cell($w[5],6,round($prime,2),'LR',0,'J',$fill);
                    $pdf->Cell($w[6],6,round($avs,2),'LR',0,'J',$fill);
                    $pdf->Cell($w[7],6,round($ret_abs,2),'LR',0,'J',$fill);
         $pdf->Cell($w[8],6,round($ret_scol,2),'LR',0,'J',$fill);
         $pdf->Cell($w[9],6,round($autr_ret,2),'LR',0,'J',$fill);
         $pdf->Cell($w[10],6,round($total,2),'LR',0,'J',$fill);
         $pdf->Cell($w[11],6,round($total_ret,2),'LR',0,'J',$fill);
         
         $pdf->Cell($w[12],6,round($rest,2),'LR',0,'J',$fill);
         
         
          
   
        $fill = !$fill;

        
   
 $pdf->Ln();
       
        $pdf->Cell(array_sum($w),0,'','T');
 $pdf->Ln();
$n_paie++;
    }  
 

    if ($statut=="tous") {
       $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Administratif' AND ecole='$id_ecole'");

       }else {
        $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee' AND fonction='Administratif' AND etat='$statut' AND ecole='$id_ecole'");

       }
                $n_paie=1;
                $brut_t=0;
                $prime_t=0;
                $trans_t=0;
                $famille_t=0;
                $avs_t=0;
                $ret_abs_t=0;
                $ret_scol_t=0;
                $autr_ret_t=0;
                $cnss_t=0;
                $total_t=0;
                $total_ret_t=0;
                $net_t=0;
                $mont_pay_adm=0;
                $rest_adm=0;

            while ($data_fiche=$req_fiche->fetch_assoc()) {
                
           

$brut_t=$data_fiche['brut']+$brut_t;
$prime_t=$data_fiche['prime']+$prime_t;
$trans_t=$data_fiche['trans']+$trans_t;
$famille_t=$data_fiche['famille']+$famille_t;
$avs_t=$data_fiche['avs']+$avs_t;
$ret_abs_t=$data_fiche['ret_abs']+$ret_abs_t;
$ret_scol_t=$data_fiche['ret_scol']+$ret_scol_t;
$cnss_t=$data_fiche['cnss']+$cnss_t;
$autr_ret_t=$data_fiche['autr_ret']+$autr_ret_t;
$mois=$data_fiche['mois'];
$total_t=$data_fiche['total']+$total_t;
$total_ret_t=$data_fiche['total_ret']+$total_ret_t;
$net_t=$data_fiche['net']+$net_t;
$mont_pay_adm=$data_fiche['mont_pay']+$mont_pay_adm;
$rest_adm=$data_fiche['rest']+$rest_adm;
$annee=$data_fiche['annee'];
$devise_paie=$data_fiche['devise'];
$id_agent=$data_fiche['agent'];
$fonction=$data_fiche['fonction'];
   }
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(47,7,'TOTAL ADMIN. '.$devise_paie,1,0,'J',true);
   $pdf->Cell(25,7,round($brut_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($trans_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($famille_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($prime_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($avs_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($ret_abs_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($ret_scol_t,2),1,0,'J',true);
   $pdf->Cell(20,7,round($autr_ret_t,2),1,0,'J',true);
   $pdf->Cell(24,7,round($total_t,2),1,0,'J',true);
   $pdf->Cell(24,7,round($total_ret_t,2),1,0,'J',true);
   $pdf->Cell(24,7,round($net_t,2),1,0,'J',true);
   
   $pdf->Ln();
   


   $pdf->SetFont('Arial','B',12);

  $pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(60,7,'SITUATION PAIEMENT ',1,0,'J',true);
   $pdf->Cell(60,7,'MONT DEJA PAYER',1,0,'J',true);
   $pdf->Cell(50,7,round($mont_pay_adm,2).' '.$devise_paie,1,0,'J',true);
   $pdf->Cell(60,7,'RESTE A PAYER',1,0,'J',true);
   $pdf->Cell(54,7,round($rest_adm,2).' '.$devise_paie,1,0,'J',true);
  
   
   $pdf->Ln();

$pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(285,7,'SITUATION PAIE GLOBAL ',1,0,'C',true);
  
    $pdf->Ln();
    if ($statut=="tous") {
       $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee'  AND ecole='$id_ecole'");

       }else {
        $req_fiche=$con->query("SELECT * FROM fiche_paie WHERE mois='$mois' AND annee='$annee'  AND etat='$statut' AND ecole='$id_ecole'");

       }
                $n_paie=1;
                $brut_g=0;
                $prime_g=0;
                $trans_g=0;
                $famille_g=0;
                $avs_g=0;
                $ret_abs_g=0;
                $ret_scol_g=0;
                $autr_ret_g=0;
                $cnss_g=0;
                $total_g=0;
                $total_ret_g=0;
                $net_g=0;
                $mont_pay_g=0;
                $rest_g=0;

            while ($data_fiche=$req_fiche->fetch_assoc()) {
                
           

$brut_g=$data_fiche['brut']+$brut_g;
$prime_g=$data_fiche['prime']+$prime_g;
$trans_g=$data_fiche['trans']+$trans_g;
$famille_g=$data_fiche['famille']+$famille_g;
$avs_g=$data_fiche['avs']+$avs_g;
$ret_abs_g=$data_fiche['ret_abs']+$ret_abs_g;
$ret_scol_g=$data_fiche['ret_scol']+$ret_scol_g;
$cnss_g=$data_fiche['cnss']+$cnss_g;
$autr_ret_g=$data_fiche['autr_ret']+$autr_ret_g;
$mois=$data_fiche['mois'];
$total_g=$data_fiche['total']+$total_g;
$total_ret_g=$data_fiche['total_ret']+$total_ret_g;
$net_g=$data_fiche['net']+$net_g;
$mont_pay_g=$data_fiche['mont_pay']+$mont_pay_g;
$rest_g=$data_fiche['rest']+$rest_g;
$annee=$data_fiche['annee'];
$devise_paie=$data_fiche['devise'];
$id_agent=$data_fiche['agent'];
$fonction=$data_fiche['fonction'];
   }
$pdf->SetFont('Arial','B',8);

   $pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(47,7,'RUBRIQUES ',1,0,'J',true);
   $pdf->Cell(25,7,'TOT.SAL',1,0,'J',true);
   $pdf->Cell(20,7,'TOT.TRANS',1,0,'J',true);
   $pdf->Cell(20,7,'TOT.FAM.',1,0,'J',true);
   $pdf->Cell(20,7,'TOT.PRIME',1,0,'J',true);
   $pdf->Cell(20,7,'TOT.PRET',1,0,'J',true);
   $pdf->Cell(20,7,'TOT. ABS',1,0,'J',true);
   $pdf->Cell(20,7,'RFSEE',1,0,'J',true);
   $pdf->Cell(20,7,'TOT.AUTR',1,0,'J',true);
   $pdf->Cell(24,7,'TOT.PAIE',1,0,'J',true);
   $pdf->Cell(24,7,'TOT.RETENU',1,0,'J',true);
   $pdf->Cell(24,7,'TOT.NET',1,0,'J',true);
   
   $pdf->Ln();
   $pdf->SetFont('Arial','B',10);
   $pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(47,7,'TOTAL GENERAL '.' '.$devise_paie,1,0,'J',true);
   $pdf->Cell(25,7,round($brut_g,2),1,0,'J',true);
   $pdf->Cell(20,7,round($trans_g,2),1,0,'J',true);
   $pdf->Cell(20,7,round($famille_g,2),1,0,'J',true);
   $pdf->Cell(20,7,round($prime_g,2),1,0,'J',true);
   $pdf->Cell(20,7,round($avs_g,2),1,0,'J',true);
   $pdf->Cell(20,7,round($ret_abs_g,2),1,0,'J',true);
   $pdf->Cell(20,7,round($ret_scol_g,2),1,0,'J',true);
   $pdf->Cell(20,7,round($autr_ret_g,2),1,0,'J',true);
   $pdf->Cell(24,7,round($total_g,2),1,0,'J',true);
   $pdf->Cell(24,7,round($total_ret_g,2),1,0,'J',true);
   $pdf->Cell(24,7,round($net_g,2),1,0,'J',true);
   
   $pdf->Ln();
   $pdf->Cell(0,0,'  ',0,1);
   if ($devise_paie=="USD") {
    $devise_conv="CDF";

    $total_g_conv=$total_g*($tx);
    $total_ret_g_conv=$total_ret_g*($tx);
    $net_g_conv=$net_g*($tx);
   }elseif ($devise_paie=="CDF") {
  $devise_conv="USD";
$total_g_conv=$total_g/($tx);
    $total_ret_g_conv=$total_ret_g/($tx);
    $net_g_conv=$net_g/($tx);

   }
   $pdf->Cell(212,7,'TOTAL GENERAL EQUIVALENT EN '.'              '.$devise_conv,1,0,'J',true);
   
   
   $pdf->Cell(24,7,round($total_g_conv,2),1,0,'J',true);
   $pdf->Cell(24,7,round($total_ret_g_conv,2),1,0,'J',true);
   $pdf->Cell(24,7,round($net_g_conv,2),1,0,'J',true);
   
   $pdf->Ln();

   $pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(70,7,'SITUATION PAIEMENT GLOBAL ',1,0,'J',true);
   $pdf->Cell(40,7,'MONT DEJA PAYER',1,0,'J',true);
   $pdf->Cell(60,7,round($mont_pay_g,2).' '.$devise_paie,1,0,'J',true);
   $pdf->Cell(40,7,'RESTE A PAYER',1,0,'J',true);
   $pdf->Cell(74,7,round($rest_g,2).' '.$devise_paie,1,0,'J',true);
  
   
   $pdf->Ln();
      
  if ($devise_paie=="USD") {
    $devise_conv="CDF";

    $mont_pay_g_conv=$mont_pay_g*($tx);
    $rest_g_conv=$rest_g*($tx);
    
   }elseif ($devise_paie=="CDF") {
    $devise_conv="USD";
    $mont_pay_g_conv=$mont_pay_g/($tx);
    $rest_g_conv=$rest_g/($tx);
       }
   
    $pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(70,7,'EQUIVALENT EN '.' '.$devise_conv,1,0,'J',true);
   $pdf->Cell(40,7,'MONT DEJA PAYER',1,0,'J',true);
   $pdf->Cell(60,7,round($mont_pay_g_conv,2).' '.$devise_conv,1,0,'J',true);
   $pdf->Cell(40,7,'RESTE A PAYER',1,0,'J',true);
   $pdf->Cell(74,7,round($rest_g_conv,2).' '.$devise_conv,1,0,'J',true);
   $pdf->Ln();
     
         
   
       
       

        $fill = !$fill;

        
   

        

        $pdf->Cell(array_sum($w),0,'','T');

  /*$pdf->Cell(0,0,'  ',0,1);
   $pdf->Cell(80,7,'TOTAL RUBRIQUE RETENU SUR SALAIRE',1,0,'C',true);
   $pdf->Cell(75,7,round($total_ret,2),1,0,'C',true);
   
   $pdf->Ln();

   
$pdf->SetFont('Arial','B',14);
       $pdf->Text(105,175,'NET A PAYER : '.$net." ".$devise_paie);*/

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
   // $pdf->Cell(2,20,utf8_decode('Par '.$user.' '.$post.' '.$prenom),0,1,'C');
  // $pdf->Cell(205,21,utf8_decode($librole??'Admin'),0,1,'C');
  
   
   
     // $pdf->Image('../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg','png');
   //$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
   //$pdf->Text(100,205,'SCEAU');
$pdf->SetFont('arial','B',);
    

$pdf->Text(200,180,'__________________________________');
//$pdf->Cell(200,185,utf8_decode('Générer à '.$ecole_province.', '.'le'.' '.$jr.'/'.$mois.'/'.$an.'  par '.$user.' '.$post.' '.$prenom),0,1,'C');
  
$pdf->Text(205,190,utf8_decode("Signature de l"));



    $pdf->Text(10,190,'___________________________________________________________________________________________________________________');
$pdf->SetFont('arial','I',9);
$pdf->Text(10,200,utf8_decode($ecole_province.', '.$ecole_commune.' , '.$ecole_territoire));
$pdf->Text(90,200,$ecole_tel);
$pdf->Text(150,270, utf8_decode('Quartier/ '.$ecole_quartier));

$pdf->Text(50,275,$ecole_adresse);
//$pdf->Text(90,275,$ecole_adresse);
//$pdf->Text(165,275,'contact@csj-pnc.com');             

$pdf->Output();



ob_end_flush();
?>
