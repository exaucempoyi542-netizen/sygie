 


<script type="text/javascript">

history.pushState({page: 2}, "caisse", "../caisse_entre.php");
</script>

 <?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../caisse_rapport.php");
    exit(); 
  }
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
ob_start();
require('fpdf_58_all_petit.php');
require("../../base.php");
require("../../variable_administratif.php");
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
 $mont_req=addslashes($_POST['rest_pay']);
 //$dat=addslashes($_POST['dat']);
  $auto="BC".date("is");
 $id_req=addslashes($_POST['id_req']);
// $rest_paye=$mont_req-$montant;
  $reflbl="BON  ".($type);


            $req_req=$con->query("SELECT * FROM requisition WHERE id='$id_req'");
            $data_req=$req_req->fetch_assoc();
            $mont_pay=$data_req['mont_pay']+$montant;
           
            $mont_req=$data_req['mont'];
             $rest_paye=$mont_req-$mont_pay;

         /*   if ($rest_paye>$mont_req) {
              
              /*<Elsa-10/08/2024>
              
              </Elsa-10/08/2024>
              Fauria-12/09/2022*/

  //$pdf->Cell(0,10,'',0,1);
//  $pdf->Cell(0,7,substr($nom_ecole, 0,30),10,1,'C');
  $pdf->MultiCell(0, 4, utf8_decode($nom_ecole),0, "C");
  $pdf->SetFont('Arial','',10);
 /* $pdf->Cell(0,7,substr($ecole_adresse, 0,30),10,1,'C');
  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(0,5,substr($ecole_tel, 0,20),10,1,'C');*/
  //$pdf->SetFont('times','B',7);
  //$pdf->Cell(0,2,' Tel: ',substr($tel, 0,13),0,1,'C');
  $pdf->SetFont('Arial','B',8);
// $pdf->Cell(0,4,utf8_decode($ecole_adresse),0,1,'C');
 $pdf->MultiCell(0, 4, utf8_decode($ecole_adresse),0, "C");
 $pdf->SetFont('Arial','B',8);
  // $pdf->Cell(0,2,substr('Adresse'.$ecole_adresse, 0,12),0,1,'C');
  //$pdf->Cell(0,4,utf8_decode($ecole_artmin),0,1,'C');

  $pdf->MultiCell(0, 4, utf8_decode($ecole_artmin),0, "C");
  //  $pdf->Cell(0,3,' Regime: '.substr($regime, 0,30),0,1,'C');

  $pdf->Cell(0,4,' Tel: '.substr($ecole_tel, 0,20),0,1,'C');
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


$pdf->SetFont('Arial','I',12);
      $pdf->Cell(0,3,'# Le reste à payé est superieur au montant ',0,1,'C');
      $pdf->Cell(0,3,' de la réquisition #',0,1,'C');
     /* $pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',10,1,'C');
      $pdf->Cell(0,0,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');*/
   //$pdf->Image($qr, 2, 0, 30, 30,'png');


            }else { 
              
                
          $req_update=$con->query("UPDATE requisition SET mont_pay='$mont_pay', rest_pay='$rest_paye', dat_pay='$dat', statut='payé' WHERE id='$id_req'");
            
    $reflbl="BON  ".($type);

  //$pdf->Cell(0,10,'',0,1);
//  $pdf->Cell(0,7,substr($nom_ecole, 0,30),10,1,'C');
  $pdf->MultiCell(0, 4, utf8_decode($nom_ecole),0, "C");
  $pdf->SetFont('Arial','',10);
 /* $pdf->Cell(0,7,substr($ecole_adresse, 0,30),10,1,'C');
  $pdf->SetFont('Arial','B',12);
  $pdf->Cell(0,5,substr($ecole_tel, 0,20),10,1,'C');*/
  //$pdf->SetFont('times','B',7);
  //$pdf->Cell(0,2,' Tel: ',substr($tel, 0,13),0,1,'C');
  $pdf->SetFont('Arial','B',8);
// $pdf->Cell(0,4,utf8_decode($ecole_adresse),0,1,'C');
 $pdf->MultiCell(0, 4, utf8_decode($ecole_adresse),0, "C");
 $pdf->SetFont('Arial','B',8);
  // $pdf->Cell(0,2,substr('Adresse'.$ecole_adresse, 0,12),0,1,'C');
  //$pdf->Cell(0,4,utf8_decode($ecole_artmin),0,1,'C');

  $pdf->MultiCell(0, 4, utf8_decode($ecole_artmin),0, "C");
  //  $pdf->Cell(0,3,' Regime: '.substr($regime, 0,30),0,1,'C');

  $pdf->Cell(0,4,' Tel: '.substr($ecole_tel, 0,20),0,1,'C');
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
      $pdf->Cell(0,10,'Reste à payé:  '.$rest_paye.' '.strtoupper($devise) ,10,1,'R');
$pdf->SetFont('times','I',12);
      $pdf->Cell(0,3,'# Merci de vérifier dès la reception #',0,1,'C');
     /* $pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',10,1,'C');
      $pdf->Cell(0,0,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');*/
   //$pdf->Image($qr, 2, 0, 30, 30,'png').


   $reqins=$con->query("INSERT INTO caisse VALUES ('$auto','$ben','$montant','$devise','$motif', '$descr','$type', '$dat', '$heure', '$users', '$mois','$annee_encours','$id_ecole')");
  }
$pdf->Output();
ob_end_flush();
//unlink($qr);
?>
