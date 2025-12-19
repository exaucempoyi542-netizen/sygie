 
 <script type="text/javascript">

history.pushState({page: 2}, "Reservation", "../ecole_salaire.php");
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
require '../../base.php';
require '../../variable_ecole.php';
require('fpdf_a4_portrait.php');
//require("session_users.php");
require("fonction.php");
class PDF extends FPDF
{
function Footer()
    {
        // Positionnement à 1,5 cm du bas
        $this->SetY(-15);
        // Police Arial italique 8
        $this->SetFont('times', 'I', 8);

        // Numéro de page centré
        //$this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
    }

}
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$req_fiche=$con->query("SELECT * FROM fiche_paie WHERE id='$id'");
$data_fich=$req_fiche->fetch_assoc();
$id_agent=$data_fich['agent'];






/* $pdf->Image('../../logo_ecole/'.$ecole_logo, 25, 10, 30, 25,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
      $pdf->Text(80,10,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
                      //id_sous_prov_ecole 
                      $pdf->Text(90,15,'SOUS-PROVINCE EDUCATIONNELLE DE '.$id_sous_prov_ecole);
    $pdf->Text(100,20,$nom_ecole);
    // $pdf->Text(150,40,' JOURNAL DE CAISSE');
      $pdf->Text(110,35,' JOURNAL DES RECETTES');
    $pdf->Text(100,40,' PERIODE ALLANT DU  '.$datdeb.'  AU '.$datfin);*/

$pdf = new PDF();
$pdf->SetFont('arial','B',12);
$pdf->AddPage();
 $pdf->Image('drapeaurdc.jpg', 10, 5, 25, 20,'jpg');
   $pdf->Image('../../logo_ecole/'.$ecole_logo, 175, 5, 25, 20,'jpg','png');
//$pdf->Image($qr, 150, 10, 20, 20,'png');//$pdf->Image('armoirie.png', 150, 10, -300);
                $pdf->Text(65,10,'REPUBLIQUE DEMOCRATIQUE DU CONGO'); 
                $pdf->Text(38,15,'MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE'); 
     $pdf->Text(60,20,'Sous Province Educationnelle de '.$id_sous_prov_ecole);   
    $pdf->Text(65,25,$nom_ecole);
    $pdf->Text(10,26,'_________________________________________________________________________________________');
    //$pdf->Text(65,30, );

/*$pdf->Cell(10, 8, utf8_decode("MINISTERE DE L EDUCATION NATIONALE ET NOUVELLE CITOYENNETE"), 0, 2, 'L');
$pdf->SetFont('arial','B',13);
$pdf->Cell(0, 8, utf8_decode('SOUS-PROVINCE EDUCATIONNELLE DE '.$id_sous_prov_ecole), 0, 2, 'L');
$pdf->SetFont('arial','B',14);
$pdf->Cell(0, 8, utf8_decode($nom_ecole), 0, 2, 'L');

$pdf->Image('../../logo_ecole/'.$ecole_logo, 45, 30, 40,40);*/
$pdf->SetFont('arial','B',15);
$pdf->Text(70,35,utf8_decode("BULLETIN DE PAIE N°".$id."/ ".$annee_encours));
$pdf->SetFont('arial','B',14);
//$pdf->Cell(0, 50, utf8_decode("BULLETIN DE PAIE N°".$id), 0, 2, 'R');
$pdf->Cell(0, 10, utf8_decode("Date: ".date("d / m / Y  h:i:s")), 0, 2, 'R');
    
    $pdf->SetTextColor(0);
    $pdf->SetDrawColor(0);
    $pdf->SetFillColor(255,255,255);
    $pdf->SetLineWidth(.3);
    $pdf->SetFont('','B');


    $pdf->Cell(110,7,' ',0,0,'C',false);
    $pdf->Cell(30,7,'MATRICULE',1,0,'L',true);
    $pdf->Cell(50,7,utf8_decode('juu'),1,0,'C',true);
    $pdf->Ln();
    $pdf->Cell(110,7,' ',0,0,'C',false);
    $pdf->Cell(30,7,'Nom',1,0,'L',true);
    $pdf->Cell(50,7,utf8_decode('jun'),1,0,'C',true);
    $pdf->Ln();
    $pdf->Cell(110,7,' ',0,0,'C',false);
    $pdf->Cell(30,7,utf8_decode("Téléphone"),1,0,'L',true);
    $pdf->Cell(50,7,utf8_decode('jujd'),1,0,'C',true);
    $pdf->Ln();
    $pdf->Cell(110,7,' ',0,0,'C',false);
    //$pdf->Cell(30,7,utf8_decode("Adresse"),1,0,'L',true);
     $pdf->SetFont('arial','B',9);
    //$pdf->MultiCell(50,7,utf8_decode($data_reservation['adresse_organisateur']),1,0,'C',true);
    $pdf->Ln();

$w = array(45, 35,35,35,40);
  $pdf->SetFont('Arial','B', 14);
// Titres des colonnes
$header = array('SALAIRE BASE','TRANSPORT','ALL.FAMILLE','PRIME','BRUT');
// Chargement des données
    $pdf->SetTextColor(0);
    $pdf->SetDrawColor(0);
    $pdf->SetFillColor(204,204,204);
    $pdf->SetLineWidth(.3);

$pdf->Cell($w[0],7,$header[0],1,0,'C',true);
$pdf->Cell($w[1],7,$header[1],1,0,'C',true);
$pdf->Cell($w[2],7,$header[2],1,0,'C',true);
$pdf->Cell($w[3],7,$header[3],1,0,'C',true);
$pdf->Cell($w[4],7,$header[4],1,0,'C',true);
$pdf->Ln();

$colonne=14;

//
/*
$req_date_event=$con->query("SELECT * FROM date_event WHERE evenement='$id'");
$nbr=0;
$salle="";
while($data_de=$req_date_event->fetch_assoc()){
$nbr++;
$salle=$data_de["salle"];
}
$motif=$salle." Date: du ".$data_reservation['datdeb']." Au ".$data_reservation['datfin']." ";
$req_res=$con->query("SELECT * FROM reservation WHERE id='$id'");
$data_res=$req_res->fetch_assoc();
$activite=$data_res['activite'];
$salle=$data_res['objectif'];
$lib_event=$data_res['evenement'];
$motif="Evènement: [".$lib_event."] Activité: [".$activite."]  Lieu: [".$salle."] Période: du [".$data_reservation['datdeb']." au ".$data_reservation['datfin']."] Heure: [".$data_reservation['hd']." - ".$data_reservation['hf']."]";
$req_res_mont=$con->query("SELECT * FROM reservation_montant WHERE reservation='$id'");
$data_res_mont=$req_res_mont->fetch_assoc();
$total=$data_res_mont['montant'];
$devise=$data_res_mont['devise'];*/
//$motif="motif";
//
$pdf->SetFont('arial','B',13);
$pdf->Cell($w[0],$colonne,utf8_decode('junn'),1,0,'C',false);
$pdf->Cell($w[1],$colonne,number_format('0'),1,0,'C',false);
$pdf->Cell($w[2],$colonne,utf8_decode('jut'),1,'J',false);
$pdf->Cell($w[3],$colonne,utf8_decode('0'),1,0,'L',false);
$pdf->Cell($w[4],$colonne,utf8_decode('jurr'),1,'C',false);//POUR faire un saut à la ligne lorsqu'il y a plusieurs lignes

//$pdf->Cell($w[3],$colonne,'',1,0,'C',false);
//$pdf->Cell($w[3],$colonne,$total.' '.$devise,1,0,'C',false);
$pdf->Ln();


    $pdf->SetTextColor(0);
    $pdf->SetDrawColor(0);
    $pdf->SetFillColor(255,255,255);
    $pdf->SetLineWidth(.3);
    $pdf->SetFont('','B');

  
    $pdf->Cell(90,7,' ',0,0,'C',false);
    $pdf->Cell(50,7,utf8_decode("Net à payer"),1,0,'L',true);
    $pdf->Cell(50,7,utf8_decode($dr['montant']??0).' '.$dr['devise']??'',1,0,'C',true);
    $pdf->Ln();
    $pdf->Cell(90,7,' ',0,0,'C',false);
    $pdf->Cell(50,7,utf8_decode("Montant payé"),1,0,'L',true);
    $pdf->Cell(50,7,utf8_decode('0').' '.$paiement['devise']??'',1,0,'C',true);
    $pdf->Ln();*/
/*
    $pdf->Cell(90,7,' ',0,0,'C',false);
    $pdf->Cell(50,7,utf8_decode("Total payé"),1,0,'L',true);
     $pdf->Cell(50,7,utf8_decode($paiement['montant']??0).' '.$paiement['devise']??'',1,0,'C',true);
  
   // $pdf->Cell(50,7,utf8_decode($mont_global).' '.$paiement['devise']??'',1,0,'C',true);
    $pdf->Ln();

    $pdf->Cell(90,7,' ',0,0,'C',false);
    $pdf->Cell(50,7,utf8_decode("Reste à payer"),1,0,'L',true);
     $pdf->Cell(50,7,utf8_decode($paiement['montant']??0).' '.$paiement['devise']??'',1,0,'C',true);
  */
  //  $pdf->Cell(50,7,utf8_decode($reste).' '.$paiement['devise']??0,1,0,'C',true);
    $pdf->Ln();

    $pdf->SetFont('arial','B',14);
 //$pdf->Cell(0,14,'       LA DIRECTION',0,0,'C',true);
 /*
 $pdf->Text(120,200,'LA DIRECTION');
$pdf->Image('sceau.png', 75, 200, 50,40);
$pdf->Text(100,210,$nom_agt.' '.$post.' '.$prenom);
$pdf->Text(115,225,$fonction);
 $pdf->Ln();*/



$pdf->Text(10,265,'==================================================================');
$pdf->SetFont('arial','I',9);
$pdf->Text(10,270,utf8_decode('N°1, Av. du Palais du Peuple'));
$pdf->Text(90,270,'+243 82 46 12 280');
$pdf->Text(150,270,'centresportifdejudo@gmail.com');

$pdf->Text(10,275,'C/Lingwala, Kinshasa, DRC');
$pdf->Text(90,275,'+243 84 101 28 82');
$pdf->Text(165,275,'contact@csj-pnc.com');




$pdf->Output();



ob_end_flush();
?>
