
<script type="text/javascript">

history.pushState({page: 2}, " ", "../ecole_new_paiement.php");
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
$auto=date("shi");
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

     require("../variable_ecole.php");
     $id_dette=!empty($_GET['id_dette']) ? trim($_GET['id_dette']) : '';

      $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
      $taux=$reqt->fetch_assoc();
      $tx=$taux['montant']??'0';
      $req_dette=$con->query("SELECT * FROM dette_frais WHERE id='$id_dette'");
      $data_dette=$req_dette->fetch_assoc();



      $matricule=addslashes($data_dette['id_eleve']);
      
      $montant=$data_dette['dette'];
      $devise=$data_dette['devise'];
      $req_p=$con->query("SELECT * FROM paiement_dette WHERE id_dette='$id_dette'");
      $tp=0;
      while ($data_p=$req_p->fetch_assoc()) {
        // code...
        $tp=$tp+$data_p['montant'];
      }
     
      

$req_classe=$con->query("SELECT * FROM eleve WHERE id='$matricule'");
$data_classe=$req_classe->fetch_assoc();
$classe=$data_classe['classe'];
$tranche=$data_dette['annee'];
$reqins=$con->query("INSERT INTO caisse VALUES ('$auto','$matricule','$montant','$devise','Frais scolaire arriéré','$tranche', 'Entree', '$dat','$heure', '$users','$mois','$annee_encours','$id_ecole')");

// Instanciation de la classe dérivée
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
    $pdf->Cell(60,0,substr(utf8_decode(date("d-m-Y h:i:s")), 0,30) ,0,1,'R');

    $pdf->Cell(10,2,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0,'Annee Scolaire ',10,1,'L');
    $pdf->Cell(60,0,substr($annee_encours, 0,13),0,1,'R');
 $pdf->Ln();
 $pdf->SetFont('Arial','',9);
 $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');
    
$pdf->SetFont('Arial','B',9);


$pdf->Cell(1,0,utf8_decode($data_classe['nom']).' '.utf8_decode($data_classe['post']),0,2,'L');
    $pdf->Cell(60,0,utf8_decode($data_classe['id']),0,0,'R');
 $pdf->Ln();
 $pdf->Cell(10,4,'',0,2,'L');
    $pdf->Cell(0,0,utf8_decode($data_classe['classe']),0,2,'L');
    $pdf->Cell(60,0,utf8_decode($data_classe['cycle']),0,0,'R');
     $pdf->Ln();
   /*  if ($option=="Aucune") {
      
     }else {
      $pdf->Cell(0,7,'Opt :'.utf8_decode($data_classe['options']),0,1);
     }*/
 $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');


  $pdf->Cell(0,0,strtoupper(substr($users, 0,3)).'/'.substr(date("shi"), 0,10),10,1,'L');
    $pdf->Cell(60,0,date("d / m / Y h:i:s"),0,1,'R');

    $pdf->Cell(10,3,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0,'Guichet: '.strtoupper(substr($users, 0,10)),10,1,'L');
    $pdf->Cell(60,0,substr($data_dette['annee'], 0,13),0,1,'R');
 $pdf->Ln();
 $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');




$pdf->Cell(0,0,utf8_decode('Frais scolaire arriéré'),0,2,'L');
    $pdf->Cell(60,0,'Montant',0,0,'R');
 $pdf->Ln();


 $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');



               $pdf->Cell(10,5,'',0,2,'L');

$pdf->Cell(0,0, ' ',0,2,'L');
    $pdf->Cell(60,0,round($tp, 2).' '.$data_dette['devise'],0,0,'R');
 $pdf->Ln();

     

      // $pdf->Cell(0,10,'=================',10,1); 
$pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',10,1);
         # code...
 $pdf->Cell(0,10,'Reste: '.round($data_dette['dette']-$tp,2).' '.$data_dette['devise'],0,1);
  


    

   $pdf->SetFont('times','I',12);
      $pdf->Cell(0,3,'# Merci de nous choisir #',0,1,'C');

$pdf->Output();
ob_end_flush();
?>


