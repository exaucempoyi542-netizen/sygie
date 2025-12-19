 <?php
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
ob_start();
require 'database.php';
require('fpdf_a4_portrait.php');
require 'fonction.php';
$datdeb=$_POST['datdeb'];
$datfin=$_POST['datfin'];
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
$w = array(15, 35, 45, 45, 40);
// Titres des colonnes
$header = array('#', 'DATE', 'HEURE ARRIVE', 'HEURE DEPART', 'STATUT');
// Chargement des données
$pdf->SetFont('times','B',14);
$pdf->AddPage();

//$pdf->Image('profil/'.$logo_entreprise, 10, 10, 35, 25,'png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
$agent=$_POST['agent'];
$req_agent=$con->query("SELECT * FROM agent WHERE id='$agent'");
$data_agent=$req_agent->fetch_assoc();
    $pdf->Text(65,30,' FICHE DE PRESENCE ['.retirerAccents($data_agent['nom']).' '.retirerAccents($data_agent['post']).']');
    $pdf->Text(55,40,' PERIODE ALLANT DU '.$datdeb.' AU '.$datfin);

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
$pdf->Ln();

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');
$fill = false;


$start_date = date_create($datdeb);
$end_date   = date_create($datfin); 

$interval = DateInterval::createFromDateString('1 day');
$daterange = new DatePeriod($start_date, $interval ,$end_date);
$TRUNCATE=$con->query("TRUNCATE TABLE dat");
$dtf=$con->query("INSERT INTO dat VALUES('$datfin')");
 foreach($daterange as $date1){
   $dt=$date1->format('Y-m-d');
       // echo $date1->format('Y-m-d').'<br>';
   $re=$con->query("INSERT INTO dat VALUES('$dt')");
   
    }

 
    $req=$con->query("SELECT * FROM dat ORDER BY dat ASC");
    $num=1;
    $conge=0;
    $absence=0;
    $presence=0;

    while ($data=$req->fetch_assoc()) {
        # code...
       $dat=$data['dat'];
       $req_presence=$con->query("SELECT * FROM presence WHERE agent='$agent' AND dat='$dat'");
       $data_presence=$req_presence->fetch_assoc();
    $statut="xyz";
        $pdf->Cell($w[0],6,$num,'LR',0,'C',$fill);
        $pdf->Cell($w[1],6,substr(htmlspecialchars_decode(retirerAccents($dat)), 0,15) ,'LR',0,'L',$fill);
        $pdf->Cell($w[2],6,$data_presence['hr']??'','LR',0,'L',$fill);
        $pdf->Cell($w[3],6,$data_presence['hd']??'' ,'LR',0,'C',$fill);
        $pdf->Cell($w[4],6,retirerAccents($data_presence['statut']??''),'LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;
        $pdf->Cell(array_sum($w),0,'','T');
        $pdf->Ln();
        $num++;
        if (isset($data_presence['statut'])) {
            # code...
            $statut=$data_presence['statut'];
        }
        if ($statut=='En congé') {
            # code...
            $conge=$conge+1;
        }

        if ($statut=='Absent(e)') {
            # code...
            $absence=$absence+1;
        }
         if ($statut=='Présent(e)') {
            # code...
            $presence=$presence+1;
        }
      
        }


$pdf->Cell(0,15,'  ',0,1);
$pdf->Cell(30,7,'PRESENCE',1,0,'C',true);
$pdf->Cell(50,7,number_format($presence),1,0,'C',true);

$pdf->Ln();

$pdf->Cell(30,7,'ABSENCE',1,0,'C',true);
$pdf->Cell(50,7,number_format($absence),1,0,'C',true);

$pdf->Ln();

$pdf->Cell(30,7,'CONGE',1,0,'C',true);
$pdf->Cell(50,7,number_format($conge),1,0,'C',true);

$pdf->Ln();


   




$pdf->Output();



ob_end_flush();
?>
