
<script type="text/javascript">

history.pushState({page: 2}, "caisse", "caisse.php");
</script>

 <?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
ob_start();
require('fpdf_58_all_petit.php');
require 'database.php';
require 'fonction.php';
//ENTREPRISE
  $user=$_SESSION['username'];
  $f=$con->query("SELECT * FROM users WHERE nom='$user'");
  $d=$f->fetch_assoc();
  $ent=$d['entreprise'];
  $req_user=$con->query("SELECT * FROM entreprise WHERE contact='$ent'");
  $session=$req_user->fetch_assoc(); 
  $entreprise=addslashes($session['contact']);
// ENTREPRISE
class PDF extends FPDF
{

} 



// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->SetFont('times','B',17);
$pdf->AddPage();
//$pdf->Image($qr, 70, 10, 35, 25,'png');
  $req_caisse=$con->query("SELECT * FROM pret WHERE id='$id'");
 $data_caisse=$req_caisse->fetch_assoc();
$agent=$data_caisse['agent'];
$r=$con->query("SELECT * FROM agent WHERE id='$agent'");
$d=$r->fetch_assoc();

  //$pdf->Cell(0,10,'',0,1);
  $pdf->Cell(0,7,substr($session['nom'], 0,15),0,1,'C');
  $pdf->SetFont('times','',12);
  $pdf->Cell(0,7,substr($session['adr'], 0,30),0,1,'C');
  $pdf->SetFont('times','B',7);
  $pdf->Cell(0,2,'RCCM: '.substr($session['rccm']??'??', 0,12).' IDNAT: '.substr($session['idnat']??'??', 0,12).' Tel: '.substr($session['tel']??'??', 0,13),0,1,'C');
  $pdf->SetFont('times','',12);
  $pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');
  
  $pdf->Cell(0,0,'PRET/'.substr($id, 0,10),10,1,'L');
    $pdf->Cell(60,0,substr(retirerAccents(date("d / m / Y h:i:s")), 0,15) ,0,1,'R');

    $pdf->Cell(10,3,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0,'Guichet: '.strtoupper(substr($data_caisse['users'], 0,3)),10,1,'L');
    $pdf->Cell(60,0,substr($d['nom'].' '.$d['post'], 0,17),0,1,'R');
 $pdf->Ln();
$pdf->Cell(0,7,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');

$pdf->Cell(0,10,substr(retirerAccents2(ucfirst(strtolower('pret sur salaire'))), 0,36) ,10,1);
     $pdf->Cell(0,0,substr(retirerAccents2(ucfirst(strtolower('Mois: ['.$data_caisse['mois'].'] Annee: ['.$data_caisse['annee'].']'))), 0,45),0,1);
 $pdf->Cell(0,5,'- - - - - - - - - - - - - - - - - - - - - - - -',5,1,'C');
      // $pdf->Cell(0,10,'=================',10,1);  
//$pdf->Cell(0,10,'=================',10,1);
 $pdf->SetFont('times','B',12);
     $pdf->Cell(0,10,$data_caisse['montant'].' '.strtoupper($data_caisse['devise']) ,10,1,'R');
$pdf->SetFont('times','I',12);
      $pdf->Cell(0,3,'# Merci de nous choisir #',0,1,'C');
     /* $pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',10,1,'C');
      $pdf->Cell(0,0,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');*/
   //$pdf->Image($qr, 2, 0, 30, 30,'png');
$pdf->Output();
ob_end_flush();
//unlink($qr);
?>
