 <?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
ob_start();
require('fpdf_a4_portrait.php');
require("database.php");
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
function Footer()
    {
        // Positionnement à 1,5 cm du bas
        $this->SetY(-15);
        // Police Arial italique 8
        $this->SetFont('times', 'I', 8);

        // Numéro de page centré
        $this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
    }

}

$pdf = new PDF();
$w = array(10, 30, 30, 30,30,30,30);
// Titres des colonnes
$header = array('#', 'LIBELLE', 'CATEGORIE', 'UNITE', 'EMPLAC.', 'PRIX A', 'PRIX V');
// Chargement des données
$pdf->SetFont('times','B',10);
$pdf->AddPage();

//$pdf->Image('profil/'.$logo_entreprise, 10, 10, 35, 25,'png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);

    //$pdf->Cell(190,0,$session['nom'],'LR',0,'C',false);

   $pdf->Text(80,30,' LISTE DES PRODUITS');

    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,15,'  ',0,1);
    $pdf->SetDrawColor(43,187,240);
    $pdf->SetTextColor(255);
    $pdf->SetDrawColor(43,187,240);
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

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;
    
    $req_sel=$con->query("SELECT * FROM produit WHERE entreprise='$entreprise'");
$nbr=1;

while ($produit=$req_sel->fetch_assoc()) {
   // code...
   
       
    
        $pdf->Cell($w[0],6,$nbr,'LR',0,'C',$fill);
        $pdf->Cell($w[1],6,htmlspecialchars_decode(retirerAccents2($produit['lib'])),'LR',0,'L',$fill);
        $pdf->Cell($w[2],6,htmlspecialchars_decode(retirerAccents2($produit['categorie'])),'LR',0,'L',$fill);
        $pdf->Cell($w[3],6,htmlspecialchars_decode(retirerAccents2($produit['unite'])),'LR',0,'C',$fill);
         $pdf->Cell($w[4],6,htmlspecialchars_decode(retirerAccents2($produit['emp'])),'LR',0,'C',$fill);
          $pdf->Cell($w[5],6,htmlspecialchars_decode($produit['prixachat'].' '.$produit['devise']),'LR',0,'C',$fill);
           $pdf->Cell($w[6],6,htmlspecialchars_decode($produit['prixu'].' '.$produit['devise']),'LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();
        $nbr++;

        }






$pdf->Output();



ob_end_flush();
?>
