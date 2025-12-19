
<script type="text/javascript">

history.pushState({page: 2}, " ", "../administr_new_paiement.php");
</script>

<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../index.php");
    exit(); 
  }
$users=$_SESSION["username"];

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

     require("../variable_administratif.php");
      $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
      $taux=$reqt->fetch_assoc();
      $tx=$taux['montant']??'0';

      

$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$reqrec=$con->query("SELECT * FROM recu WHERE ref='$id'");
$datarec=$reqrec->fetch_assoc();
$refrec=$datarec['ref'];
$matricule=$datarec['matricule'];
$annee=$datarec['annee'];
$date=$datarec['dat'];
$users=$datarec['users'];
$motif=$datarec['lib'];
$noms=$datarec['nom'];
$classe=$datarec['classe'];
$heure=$datarec['heure']??"";
$montant_converti=$datarec['montantpercu'];
$devise_total=$datarec['devise'];
$difference=$datarec['rest'];
      

                
$req_classe=$con->query("SELECT * FROM eleve WHERE id='$matricule'");
$data_classe=$req_classe->fetch_assoc();
$noms=$data_classe['nom'].' '.$data_classe['post'].' '.$data_classe['prenom'];
$classe=$data_classe['classe'];



// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->SetFont('Arial','B',9);
$pdf->AddPage();
//$pdf->Image('../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg');
//$pdf->Image('../logo_ecole/'.$ecole_logo,10,20,30);
  $pdf->Cell(0,7,substr(fctRetirerAccents($nom_ecole), 0,60),0,1,'C');
  $pdf->SetFont('Arial','',9);
 $pdf->Cell(0,4,retirerAccents($ecole_adresse, 0,35),0,1,'C');
 $pdf->SetFont('Arial','',9);
  // $pdf->Cell(0,2,substr('Adresse'.$ecole_adresse, 0,12),0,1,'C');
  $pdf->Cell(0,4,'Art.Min: '.retirerAccents($ecole_artmin, 0,30),0,1,'C');
  //  $pdf->Cell(0,3,' Regime: '.substr($regime, 0,30),0,1,'C');

  $pdf->Cell(0,4,' Tel: '.substr($ecole_tel, 0,20),0,1,'C');

  $pdf->SetFont('Arial','',9);
  $pdf->Cell(0,0,'-----------------------------------------------------------',0,1,'C');

$pdf->Cell(10,3,'',0,2,'L');
  $pdf->Cell(0,0,substr($refrec, 0,10),10,1,'L');
    $pdf->Cell(60,0,substr(retirerAccents($date), 0,30) ,0,1,'R');

    $pdf->Cell(10,3,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0,'Caisse: '.strtoupper(substr($users, 0,8)),10,1,'L');
    $pdf->Cell(60,0,substr($annee, 0,13),0,1,'R');
 $pdf->Ln();
$pdf->Cell(0,5,'-----------------------------------------------------------',0,1,'C');




$pdf->Cell(0,0,'Eleve: '.retirerAccents($noms),0,2,'L');
    //$pdf->Cell(60,0,retirerAccents($info_eleve['post']),0,0,'R');
 $pdf->Ln();
 $pdf->Cell(10,5,'',0,2,'L');
$pdf->Cell(0,0,'Classe:'.retirerAccents($classe),0,2,'L');
   // $pdf->Cell(60,0,'Cycle: ' .retirerAccents($data_classe['cycle']),0,0,'R');
 $pdf->Ln();


 $pdf->Cell(0,5,'-----------------------------------------------------------',0,1,'C');

$pdf->Cell(0,0,'Frais scolaire',0,2,'L');
    $pdf->Cell(60,0,'Montant',0,0,'R');
 $pdf->Ln();

 $pdf->Cell(0,5,'-----------------------------------------------------------',0,1,'C');


               $pdf->Cell(10,5,'',0,2,'L');

$pdf->Cell(0,0, $tranche.' tranche',0,2,'L');
    $pdf->Cell(60,0,round($montant_converti, 2).' '.$devise_total,0,0,'R');
 $pdf->Ln();

     

      // $pdf->Cell(0,10,'=================',10,1); 
$pdf->Cell(0,5,'-----------------------------------------------------------',0,1,'C');
# code...
 $pdf->Cell(0,5,'Total paye: '.round($montant_pay,2).' '.$devise_total,0,1);
    $pdf->Cell(0,5,'Reste a payer: '.round($difference,2).' '.$devise_total,5,1);



    

   $pdf->SetFont('Arial','I',10);
      $pdf->Cell(65,10,'  Visa caisse ',0,1,'C');

      //$reqrecu=$con->query("INSERT INTO recu VALUES ('$auto', '$matricule', '$noms', '$annee_encours', '$dat','$heure', '$motif','$tranche', '$montant', '$difference', '$devise_total', '$users', '$cycle', '$classe','$id_ecole')");
      
      //$reqins=$con->query("INSERT INTO caisse VALUES ('$auto','paiement_frais', 'entré', '$mt', '$devise_total', '$dat','$heure','$noms', '$users','$annee_encours', '$mois','$id_ecole')");



$pdf->Output();
ob_end_flush();
?>


