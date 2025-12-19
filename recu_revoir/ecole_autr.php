
<script type="text/javascript">

history.pushState({page: 2}, " ", "../ecole_autr_rech_nom.php");
</script>

<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../index.php");
    exit(); 
  }
//$users=$_SESSION["username"];

$users=$_SESSION["username"];
$dat=date("Y-m-d");
$mois=date("m");
$heure=date("H:m:s");
ob_start();

require('fpdf_58_all_petit.php');
require("../base.php");

class PDF extends FPDF
{

} 
function fctRetirerAccents($varMaChaine)
    {
      $search  = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'à', 'á', 'â', 'ã', 'ä', 'å', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ð', 'ò', 'ó', 'ô', 'õ', 'ö', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ');
      //Préférez str_replace à strtr car strtr travaille directement sur les octets, ce qui pose problème en UTF-8
      $replace = array('A', 'A', 'A', 'A', 'A', 'A', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 'a', 'a', 'a', 'a', 'a', 'a', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y');

      $varMaChaine = str_replace($search, $replace, $varMaChaine);
      $maj=strtoupper($varMaChaine);
      return $maj; //On retourne le résultat
    }
    function retirerAccents($varMaChaine)
    {
      $search  = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'à', 'á', 'â', 'ã', 'ä', 'å', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ð', 'ò', 'ó', 'ô', 'õ', 'ö', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ');
      //Préférez str_replace à strtr car strtr travaille directement sur les octets, ce qui pose problème en UTF-8
      $replace = array('A', 'A', 'A', 'A', 'A', 'A', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 'a', 'a', 'a', 'a', 'a', 'a', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y');

      $varMaChaine = str_replace($search, $replace, $varMaChaine);
      $maj=strtoupper($varMaChaine);
      return $varMaChaine; //On retourne le résultat
    }

     require("../variable_ecole.php");
      $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
      $taux=$reqt->fetch_assoc();
      $tx=$taux['montant']??'0';

      $idfrais=addslashes($_POST['frais']);
        //$libidfrais=addslashes($_POST['frais']);
      $matricule=addslashes($_POST['matricule']);
      $montant=round($_POST['montant'],2);
      $devise=$_POST['devise'];

      

                $reqfac=$con->query("SELECT * FROM autres_frais WHERE id='$idfrais'");
                $datafrais=$reqfac->fetch_assoc();
                $motif=$datafrais['type_frais'];
                $montant_total=$datafrais['montant'];

                $devise_total=$datafrais['devise'];
                $dat=date("Y-m-d");
                $mois=date("m");

                $reqeleve=$con->query("SELECT * FROM eleve WHERE id='$matricule' AND annee='$annee_encours'");
                $info_eleve=$reqeleve->fetch_assoc();
                $noms=$info_eleve['nom']." ".$info_eleve['post'];
                $auto="AF".date("shi");
                $cycle=$info_eleve['cycle'];
                $classe=$info_eleve['classe'];
                $section=$info_eleve['section'];
                $options=$info_eleve['options'];
                $id_eleve=$info_eleve['id'];

//$reqins=$con->query("INSERT INTO releve (frais, tranche,eleve, montant, devise, dat, users, annee, ref,ecole) VALUES ('$idfrais', '$tranche','$matricule', '$montant', '$devise_total', '$dat', '$users', '$annee', '$auto','$id_ecole') ");
            
                // Conversion en devise
            /*    $montant_converti=0;
                if ($devise_total==$devise) {
                  // code...
                   //$reqins=$con->query("INSERT INTO releve (frais, tranche,eleve, montant, devise, dat, users, annee, ref,ecole) VALUES ('$idfrais', '$tranche','$matricule', '$montant', '$devise', '$dat', '$users', '$annee_encours', '$auto','$id_ecole') ");
                    $montant_converti=$montant;
                }else{
                  if ($devise_total=="USD") {
                    // code...
                     $montant_converti=$montant/$tx;
                  }else{
                     $montant_converti=$montant*$tx;
                  }

                  $fin=round($montant_converti, 2);

                  $reqins=$con->query("INSERT INTO releve (frais, tranche,eleve, montant, devise, dat, users, annee, ref,ecole) VALUES ('$idfrais', '$tranche','$matricule', '$fin', '$devise_total', '$dat', '$users', '$annee', '$auto','$id_ecole') ");
                }



$totalpayfc=0;
$totalpayusd=0;
$reqrel=$con->query("SELECT * FROM releve WHERE tranche='$tranche' AND frais='$idfrais' AND eleve='$matricule' AND annee='$annee_encours' AND ecole='$id_ecole'");
$montant_pay=0;

while ($rel=$reqrel->fetch_assoc()) {

    $montant_pay=$montant_pay+(int)$rel['montant'];
}

$difference=$montant_total-$montant_pay;
$req_classe=$con->query("SELECT * FROM eleve WHERE id='$matricule'");
$data_classe=$req_classe->fetch_assoc();
$classe=$data_classe['classe'];
$option=$data_classe['options'];*/

                         
                     

$reqrecu=$con->query("INSERT INTO recu_autre VALUES ('$auto', '$matricule', '$noms', '$annee_encours', '$dat','$heure', '$idfrais', '$montant', '$devise_total', '$users', '$cycle', '$classe','$id_ecole','$section','$options')");
 
//Requette frais reste a payé
$reqpremiere=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours' AND lib='$idfrais'  AND matricule='$matricule' AND ecole='$id_ecole'");
$total_py_tranch=0;
while ($paypremiere=$reqpremiere->fetch_assoc()) {
  
  $total_py_tranch=round($total_py_tranch+$paypremiere['montantpercu'],2);

}


$rest=round($montant_total-$total_py_tranch,2);
//equette total frais paye
/*
$reqglob=$con->query("SELECT * FROM recu_autre WHERE annee='$annee_encours' AND matricule='$matricule' AND ecole='$id_ecole'");
$total_py_glob=0;
while ($payglob=$reqglob->fetch_assoc()) {
  
  $total_py_glob=round($total_py_glob+$payglob['montantpercu'],2);

}

                $reqfrglob=$con->query("SELECT * FROM autres_frais WHERE annee='$annee_encours' AND ecole='$id_ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$options' id='$idfrais'");
             $total_usd=0;
              $total_cdf=0;

                while ($datafraisglob=$reqfrglob->fetch_assoc()) {
                # code...
              }
                //$motif=$datafrais['lib']." ".$tranche." tranche";
                $montant_glob=$datafraisglob['premiere']+$datafraisglob['deuxieme']+$datafraisglob['troisieme'];
                $rest_glob=round($montant_glob-$total_py_glob,2);

*/

// Instanciation de la classe
$pdf = new PDF();
$pdf->SetFont('Arial','B',14);
$pdf->AddPage();
$pdf->MultiCell(0, 4, utf8_decode($nom_ecole),0, "C");
    //$pdf->Cell(0,7,substr(utf8_decode($nom_ecole), 0,60),0,1,'C');
  $pdf->SetFont('Arial','B',8);
// $pdf->Cell(0,4,utf8_decode($ecole_adresse),0,1,'C');
 $pdf->MultiCell(0, 4, utf8_decode($ecole_adresse),0, "C");
 $pdf->SetFont('Arial','B',8);
  // $pdf->Cell(0,2,substr('Adresse'.$ecole_adresse, 0,12),0,1,'C');
  //$pdf->Cell(0,4,utf8_decode($ecole_artmin),0,1,'C');

  $pdf->MultiCell(0, 4, utf8_decode($ecole_artmin),0, "C");
  //  $pdf->Cell(0,3,' Regime: '.substr($regime, 0,30),0,1,'C');

  $pdf->Cell(0,4,' Tel: '.substr($ecole_tel, 0,20),0,1,'C');

  $pdf->SetFont('Arial','B',9);
  $pdf->Cell(0,5,'----------------------------',0,1,'C');

  $pdf->SetFont('Arial','B',9);
$pdf->Cell(10,2,'',0,2,'L');
  $pdf->Cell(0,0,'RECU: '.substr($auto, 0,10),10,1,'L');
    $pdf->Cell(60,0,substr(retirerAccents(date("d-m-Y h:i:s")), 0,30) ,0,1,'R');

    $pdf->Cell(10,2,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0,'Annee Scolaire ',10,1,'L');
    $pdf->Cell(60,0,substr($annee_encours, 0,13),0,1,'R');
 $pdf->Ln();
 $pdf->SetFont('Arial','',9);
 $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');
    
$pdf->SetFont('Arial','B',9);


$pdf->Cell(1,0,retirerAccents($info_eleve['nom']).' '.retirerAccents($info_eleve['post']),0,2,'L');
    $pdf->Cell(60,0,retirerAccents($info_eleve['id']),0,0,'R');
 $pdf->Ln();
 $pdf->Cell(10,4,'',0,2,'L');
    $pdf->Cell(0,0,retirerAccents($classe),0,2,'L');
    $pdf->Cell(60,0,retirerAccents($cycle),0,0,'R');
     $pdf->Ln();
     if ($options=="Aucune") {
      
     }else {
      $pdf->Cell(0,7,'Opt :'.retirerAccents($options),0,1);
     }
    
     $pdf->SetFont('Arial','B',9);
     $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');
    $pdf->SetFont('Arial','B',9);
$pdf->Cell(0,0,'Autres Frais',0,1,'L');
    $pdf->Cell(60,0,'Montant',0,0,'R');
 $pdf->Ln();

 $pdf->SetFont('Arial','B',9);
     $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');
    
 $pdf->SetFont('Arial','B',10);
   // $pdf->Cell(5,2,'',0,2,'L');

    $pdf->Cell(0,2, $motif,0,2,'L');
    $pdf->Cell(60,0,round($montant, 2).' '.$devise_total,0,1,'R');

    
 $pdf->Ln();
 
     

      // $pdf->Cell(0,10,'=================',10,1); 
# code...
 $pdf->Cell(0,7,'Total '.$motif.'   '.$total_py_tranch.' '.$devise_total,0,1);
 $pdf->Cell(0,4,'Reste '.$motif.'   '.$rest.' '.$devise_total,0,1);
 $pdf->Cell(0,5,'-----------------------------------------------------',0,1,'C');

 /*$pdf->Cell(2,5,'Total frais Global   '.$total_py_glob.' '.$devise_total,5,1);
 $pdf->Cell(2,5,'Reste a paye Global   '.$rest_glob.' '.$devise_total,5,1);*/
   //$pdf->Cell(0,5,'Reste : '.round($difference,2).' '.$devise_total,5,1);

      $pdf->SetFont('Arial','I',9);

      $reqpremiere=$con->query("SELECT * FROM administratif WHERE id='$users'");
        $data_users=$reqpremiere->fetch_assoc();
            $nom=addslashes($data_users['nom']??"Admin.");
            $post=addslashes($data_users['post']??"");
            $prenom=addslashes($data_users['prenom']??"");

      $pdf->Cell(65,8,'  Caissier(e) ',0,1,'C');

      $pdf->Cell(65,9,$nom.' '.$post.' '.$prenom,0,1,'C');
     //$pdf->Image('../logo_ecole/'.$ecole_logo, 10, 15, 45, 25,'jpg');
/*
      require '../phpqrcode.php';
	$qrfs=$auto.'.png';
	$eleve="Paiement Autres Frais  RECU N° : ".$auto."\n"."-------------------------"."\n"."Frais : ".$motif." \n"." Montant payé : ".$montant."".$devise_total."\n"."Total payé  : ".$motif.":".$total_py_tranch."".$devise_total."\n"."Reste à payé ".$motif.":".$rest."".$devise_total."\n"."-------------------------"."\n"."ELEVE: ".$info_eleve['nom']." ".$info_eleve['post']." ".$info_eleve['prenom']."\n".$classe." ".$cycle." Section : ".$section." Option: ".$options."\n"."Frais payé en date du : ".$dat."/".$heure." Auprès de : ".$nom." ".$post." ".$prenom."\n";
	QRcode::png($eleve,$qrfs );
 $pdf->Image($qrfs, 10, 150, 45, 25,'png');
*/
   
       $reqins=$con->query("INSERT INTO caisse VALUES ('$auto','$id_eleve','$montant','$devise_total','autre_frais','$motif', 'Entree', '$dat','$heure', '$users','$mois','$annee_encours','$id_ecole')");
      //$reqins=$con->query("INSERT INTO caisse VALUES ('$auto','$id_eleve','$montant','$devise_total','autre_frais','$motif', 'entré', '$dat','$heure', '$users','$mois','$annee_encours','$id_ecole')");
  


$pdf->Output();
ob_end_flush();
?>
