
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
      $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
      $taux=$reqt->fetch_assoc();
      $tx=$taux['montant']??'0';

      $idfrais=addslashes($_POST['frais']);
      $matricule=addslashes($_POST['matricule']);
      $tranche=addslashes($_POST['tranche']);
      $montant=$_POST['montant'];
      $devise=$_POST['devise'];
      

                $reqfac=$con->query("SELECT * FROM frais WHERE id='$idfrais'");
                $datafrais=$reqfac->fetch_assoc();
                $motif=$datafrais['lib']." ".$tranche." tranche";
                $montant_total=$datafrais[$tranche];
                $devise_total=$datafrais['devise'];
                $dat=date("Y-m-d");

                $reqeleve=$con->query("SELECT * FROM eleve WHERE id='$matricule' AND annee='$annee_encours'");
                $info_eleve=$reqeleve->fetch_assoc();
                $noms=$info_eleve['nom']." ".$info_eleve['post'];
                $auto="FRAIS".date("dimhis");
                $cycle=$info_eleve['cycle'];
                $classe=$info_eleve['classe'];

                // Conversion en devise du frais
                $montant_converti=0;
                if ($devise_total==$devise) {
                  // code...
                    $reqins=$con->query("INSERT INTO releve (frais, tranche,eleve, montant, devise, dat, users, annee, ref,ecole) VALUES ('$idfrais', '$tranche','$matricule', '$montant', '$devise', '$dat', '$users', '$annee_encours', '$auto','$id_ecole') ");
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



// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->SetFont('times','B',17);
$pdf->AddPage();

  $pdf->Cell(0,7,substr(fctRetirerAccents($nom_ecole), 0,15),0,1,'C');
  $pdf->SetFont('times','',12);
  $pdf->Cell(0,7,substr($regime, 0,30),0,1,'C');
  $pdf->SetFont('times','B',7);
  $pdf->Cell(0,2,substr($ecole_adresse, 0,12),0,1,'C');
  $pdf->SetFont('times','',12);
  $pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');


  $pdf->Cell(0,0,strtoupper(substr($users, 0,3)).'/'.substr($auto, 0,10),10,1,'L');
    $pdf->Cell(60,0,substr(retirerAccents(date("d / m / Y h:i:s")), 0,15) ,0,1,'R');

    $pdf->Cell(10,3,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0,'Guichet: '.strtoupper(substr($users, 0,3)),10,1,'L');
    $pdf->Cell(60,0,substr($annee_encours, 0,13),0,1,'R');
 $pdf->Ln();
$pdf->Cell(0,7,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');




$pdf->Cell(0,0,'Frais scolaire',0,2,'L');
    $pdf->Cell(60,0,'Montant',0,0,'R');
 $pdf->Ln();


     $pdf->Cell(0,5,'- - - - - - - - - - - - - - - - - - - - - - - -',0,1,'C');



               $pdf->Cell(10,5,'',0,2,'L');

$pdf->Cell(0,0, $tranche.' tranche',0,2,'L');
    $pdf->Cell(60,0,round($montant_converti, 2).' '.$devise_total,0,0,'R');
 $pdf->Ln();

     

      // $pdf->Cell(0,10,'=================',10,1); 
$pdf->Cell(0,10,'- - - - - - - - - - - - - - - - - - - - - - - -',10,1);
         # code...
 $pdf->Cell(0,10,'Reste: '.round($difference,2).' '.$devise_total,0,1);
  


    

   $pdf->SetFont('times','I',12);
      $pdf->Cell(0,3,'# Merci de nous choisir #',0,1,'C');

$pdf->Output();
ob_end_flush();
?>


