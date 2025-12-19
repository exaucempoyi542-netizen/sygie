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
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);
$tranche=addslashes($_POST['tranche']);
$options=addslashes($_POST['option']);
$id_aff=addslashes($_SESSION['username']);

$req_opt=$con->query("SELECT * FROM eleve WHERE   cycle='$cycle' AND classe='$classe' AND section='$section' AND annee='$annee_encours' AND options='$options' AND ecole='$id_ecole' ORDER BY nom ASC");

$dataopt=$req_opt->fetch_assoc();
// code...
$option=addslashes($dataopt['options']??"");

  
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
$w = array(10, 20, 70, 25,27,27,15);
// Titres des colonnes
$header = array('#', 'MATRICULE', 'NOMS', 'FRAIS', 'PAYE', 'RESTE', '%');
// Chargement des données
$pdf->SetFont('Arial','B',11);
$pdf->AddPage();

   $pdf->Image('drapeaurdc.jpg', 10, 5, 25, 20,'jpg');
   $pdf->Image('../logo_ecole/'.$ecole_logo, 175, 5, 25, 20,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                $pdf->Text(65,10,'REPUBLIQUE DEMOCRATIQUE DU CONGO'); 
                $pdf->Text(38,15,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
     $pdf->Text(60,20,'Sous Province Educationnelle de '.$id_sous_prov_ecole);   
    $pdf->Text(65,25,$nom_ecole);
    $pdf->Text(10,26,'_________________________________________________________________________________________');
    //$pdf->Text(65,30, );
    $pdf->Text(10,31,' RAPPORT DE  PAIEMENT FRAIS SCOLAIRE '.$classe.' '.$cycle);
    $pdf->Text(160,31,'TRANCHE : ' .$tranche);
    $pdf->Text(10,36,'Section:  '.$section);
    $pdf->Text(60,36,'Option:  '.$options);
    $pdf->Text(110,36,'Annee scolaire:  '.$annee_encours);
    $date=date("d-m-Y");
    $heur=date("H:i:s");
    $pdf->Text(165,36,$date.'  '.$heur);


  // $pdf->Text(80,30,' LISTE DES PRODUITS');
 
  $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0,16,'  ',0,1);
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

$pdf->Ln();

$reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' ORDER BY lib DESC");
$nbr=1;
while ($cat=$reqcat->fetch_assoc()) {
  // code...
  $libcat=addslashes($cat['lib']);
  $cat=$libcat;
  

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;



   
    //$pdf->Text(35,36,' CATEGORIE '.$cat);
    $pdf->Cell(0,0,'',0,1);
    $pdf->Cell(194,7,$nbr.'.'.' '.' Catégorie '.$libcat,1,0,'C',true);
    
    $pdf->Ln();
    

$cat="";
$all_ttm=0;
$all_ttp=0;
$devise="";

 

        $req=$con->query("SELECT * FROM eleve WHERE categorie='$libcat' AND  cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$options' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");
        $ord=1;
    while ($dataeleve=$req->fetch_assoc()) {
        // code...
        $matricule=addslashes($dataeleve['id']);
        $cateleve=addslashes($dataeleve['categorie']);
        $nom=addslashes($dataeleve['nom']);
        $post=addslashes($dataeleve['post']);
        $prenom=addslashes($dataeleve['prenom']);
       
    
        $pdf->Cell($w[0],6,$ord,'LR',0,'C',$fill);
        $pdf->Cell($w[1],6,htmlspecialchars_decode(retirerAccents2($matricule)),'LR',0,'L',$fill);
        $pdf->Cell($w[2],6,htmlspecialchars_decode(retirerAccents2($nom.' '.$post.' '.$prenom)),'LR',0,'L',$fill);
        
					ini_set('display_errors', '0');
          $reqfrais=$con->query("SELECT * FROM frais WHERE categorie='$cateleve'  AND cycle='$cycle'  AND classe='$classe' AND section='$section' AND options='$options' AND annee='$annee_encours' AND options='$option'  AND ecole='$id_ecole'");
					// load data frais
					$datafrais=$reqfrais->fetch_assoc();
          if ($tranche=="premiere") {
            $frais=$datafrais['premiere'];
            $t_frais=$t_frais+$frais;
          $devise=$datafrais['devise'];
         
          }elseif ($tranche=="deuxieme") {

           $frais=$datafrais['deuxieme'];
           $t_frais=$t_frais+$frais;
          $devise=$datafrais['devise'];
         
          }elseif ($tranche=="troisieme") {

           $frais=$datafrais['troisieme'];
           $t_frais=$t_frais+$frais;
          $devise=$datafrais['devise'];
         
          }
          
/*
          }elseif($tranche=="deuxieme") {
           $reqfrais=$con->query("SELECT * FROM frais WHERE categorie='$cateleve' AND  deuxieme='deuxieme' AND cycle='$cycle'  AND classe='$classe' AND section='$section' AND annee='$annee_encours'  AND ecole='$id_ecole'");
					// load data frais
					$datafrais=$reqfrais->fetch_assoc();
          $frais=$datafrais['deuxieme'];
          $devise=$datafrais['devise'];

          }elseif($tranche=="troisieme") {

          $reqfrais=$con->query("SELECT * FROM frais WHERE categorie='$cateleve' AND  troisieme='troisieme' AND cycle='$cycle'  AND classe='$classe' AND section='$section' AND annee='$annee_encours'  AND ecole='$id_ecole'");
					// load data frais
					$datafrais=$reqfrais->fetch_assoc();
          $frais=$datafrais['troisieme'];
          $devise=$datafrais['devise'];
        
          }
					*/
					
					// tranches 
					$reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='$tranche' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}

          $reqpremiere=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND tranche='$tranche' AND matricule='$matricule' AND ecole='$id_ecole'");
					$total_premiere=0;
					while ($paypremiere=$reqpremiere->fetch_assoc()) {
						// code...
						$total_premiere=$total_premiere+$paypremiere['montantpercu'];
					}

                    $pdf->Cell($w[3],6,htmlspecialchars_decode($frais.' '.$devise),'LR',0,'C',$fill);
                    $pdf->Cell($w[4],6,htmlspecialchars_decode($total_premiere.' '.$devise),'LR',0,'C',$fill);
         
          $pdf->Cell($w[5],6,htmlspecialchars_decode($frais-$total_premiere.' '.$devise),'LR',0,'C',$fill);
             $p=$total_premiere*100/$frais;
          $pourc=round($total_premiere*100/$frais, 2);
       
           $pdf->Cell($w[6],6,round($pourc,2).' '.' %','LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();

        

/*
        $tt_premi=$tt_premiere+$premiere;
$t_premiere=$t_premiere+$total_premiere;
$tt_deuxieme=$tt_deuxieme+$deuxieme;
$t_deuxieme=$t_deuxieme+$total_deuxieme;
$tt_troisieme=$tt_troisieme+$troisieme;
$t_troisieme=$t_troisieme+$total_troisieme;
*/
	$tt_ttfrais=$tt_ttfrais+$frais;
$t_ttpay=$t_ttpay+$total_premiere;
$pp=$pp+$p;
		
$ord++; 
   


}

$nbr++;

}


   
   $pdf->Cell(0,5,'  ',0,1);
   $pdf->Cell(25,7,'TOTAL ELEVE',1,0,'C',true);
   $pdf->Cell(50,7,'TOT. FRAIS SCOLAIRE',1,0,'C',true);
   $pdf->Cell(45,7,'TOTAL PAYE',1,0,'C',true);
   $pdf->Cell(40,7,'RESTE A PAYE',1,0,'C',true);
   $pdf->Cell(30,7,'EN %',1,0,'C',true);
   $pdf->Ln();

   $req=$con->query("SELECT * FROM eleve WHERE  cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$option' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");
        $nb=0;
    while ($dataeleve=$req->fetch_assoc()) {

        $nb++;

        
        }

   $pdf->Cell(25,7,$nb,1,0,'C',true);
   $pdf->Cell(50,7,round($tt_ttfrais,2),1,0,'C',true);
   $pdf->Cell(45,7,round($t_ttpay.' '.$devise,2),1,0,'C',true);
   $pdf->Cell(40,7,round($tt_ttfrais-$t_ttpay.' '.$devise,2),1,0,'C',true);
   $pdf->Cell(30,7,round($t_ttpay*100/$tt_ttfrais, 1),1,0,'C',true);
   
   $pdf->Ln();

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
  

   

   $pdf->SetFont('Arial','I',12);
   $pdf->Cell(200,2,'Fait à '.$ecole_province.', '.'le'.' '.$jr.'/'.$mois.'/'.$an,0,1,'C');
   $pdf->Cell(195,15,$user.' '.$post.' '.$prenom,0,1,'C');
   $pdf->Cell(205,10,$librole,0,1,'C');
  
   
   
     // $pdf->Image('../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg','png');
   //$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                 

$pdf->Output();



ob_end_flush();
?>
