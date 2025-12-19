 


<script type="text/javascript">

history.pushState({page: 2}, "caisse", "../ecole_caisse_req_list.php");
</script>

 <?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../ecole_caisse_req_new.php");
    exit(); 
  }
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
ob_start();
require('fpdf_58_all_petit.php');
require("../../base.php");
require("../../variable_ecole.php");
require 'fonction.php';
//ENTREPRISE
$users=$_SESSION["username"];
  $mois=date("m");
$dat=date("Y-m-d");
$heure=date("H:i:s");
 // $f=$con->query("SELECT * FROM users WHERE id='$users'");

  //$d=$f->fetch_assoc();
 // $user=addslashes($d['nom']);
  
  
// ENTREPRISE
class PDF extends FPDF
{

} 



// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->SetFont('Arial','B',11);
$pdf->AddPage();
//$pdf->Image($qr, 70, 10, 35, 25,'png');
 
 $type=addslashes($_POST['type']);
 $ben=addslashes($_POST['nom']);
 $motif=addslashes($_POST['motif']);
 $descr=addslashes($_POST['descr']);
 $montant=addslashes($_POST['montant']);
 $devise=addslashes($_POST['devise']);
 //$dat=addslashes($_POST['dat']);
 $auto="BC".date("is");
$reflbl="BON  ".($type);

  //$pdf->Cell(0,10,'',0,1);
  $pdf->Cell(0,7,substr($nom_ecole, 0,30),10,1,'C');
  $pdf->SetFont('Arial','',10);
  $pdf->Cell(0,7,substr($ecole_adresse, 0,30),10,1,'C');
  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(0,5,substr($ecole_tel, 0,20),10,1,'C');
  //$pdf->SetFont('times','B',7);
  //$pdf->Cell(0,2,' Tel: ',substr($tel, 0,13),0,1,'C');
  $pdf->SetFont('Arial','',12);
  $pdf->Cell(0,7,'- - - - - - - - - - - - --- - - - - - - - - ---- - -',0,1,'C');
  
  $pdf->Cell(0,0,strtoupper(substr($reflbl, 0,3)).'/'.substr($auto, 0,10),10,1,'L');
    $pdf->Cell(60,0,substr(retirerAccents($users), 0,15) ,0,1,'R');

    $pdf->Cell(10,3,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0, strtoupper(substr($dat, 0,15)),10,1,'L');
    $pdf->Cell(60,0,substr($heure, 0,10),0,1,'R');
 $pdf->Ln();
$pdf->Cell(0,3,'- - - - - - - - - --- - - - - - - - - - - - - - -',0,1,'C');
$pdf->Cell(0,5,'Operation : '.substr(retirerAccents2(ucfirst(strtolower($type))), 0,36) ,10,1);
$pdf->Cell(0,5,'Motif : '.substr(retirerAccents2(ucfirst(strtolower($motif))), 0,36) ,10,1);
     $pdf->Cell(0,5,'Detail :'.substr(retirerAccents2(ucfirst(strtolower($descr))), 0,36),10,1);
     $pdf->Cell(0,5,'Benéficiaire: '.substr(retirerAccents2(ucfirst(strtolower($ben))), 0,36),0,1);

 $pdf->Cell(0,2,'- - - - - - - - - - - - - - - - - - - - - - - -',5,1,'C');
      // $pdf->Cell(0,10,'=================',10,1);  
//$pdf->Cell(0,10,'=================',10,1);
 $pdf->SetFont('Arial','B',12);
     $pdf->Cell(0,10,'Montant:  '.$montant.' '.strtoupper($devise) ,10,1,'R');
$pdf->SetFont('Arial','I',12);
      $pdf->Cell(0,3,'# Merci de nous choisir #',0,1,'C');
     /* $pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',10,1,'C');
      $pdf->Cell(0,0,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');*/
   //$pdf->Image($qr, 2, 0, 30, 30,'png');

   $reqins=$con->query("INSERT INTO requisition VALUES ('$auto','$ben','$motif','$devise', '$descr','$montant','0','$montant', '$dat', '$heure','$id_ecole', '$dat', '$mois','$annee_encours','non payé', '$users')");

$pdf->Output();
ob_end_flush();
//unlink($qr);
?>
