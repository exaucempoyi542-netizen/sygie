
<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: ../index.php");
    exit(); 
  }
$users=$_SESSION["username"];
$dat=date("Y-m-d");
$mois=date("m");
$heure=date("h:i:s");


try {
  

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

     require("../variable_eleve.php");
      $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
      $taux=$reqt->fetch_assoc();
      $tx=$taux['montant']??'0';


      $id=!empty($_GET['id']) ? trim($_GET['id']) : '';
    $reqrec=$con->query("SELECT * FROM recu WHERE ref='$id'");
    $datarec=$reqrec->fetch_assoc();

    $refrec=$datarec['ref'];
$matricule=$datarec['matricule'];
$annee=$datarec['annee'];
$dat=$datarec['dat'];
$users=$datarec['users'];
$motif=$datarec['lib'];
$noms=$datarec['nom'];
$classe=$datarec['classe'];
$heure=$datarec['heure']??"";
$montant=$datarec['montantpercu'];
$devise_total=$datarec['devise'];
$difference=$datarec['rest'];


      


                $reqeleve=$con->query("SELECT * FROM eleve WHERE id='$matricule' AND annee='$annee'");
                $info_eleve=$reqeleve->fetch_assoc();
                $noms=$info_eleve['nom']." ".$info_eleve['post']??"";
                $auto="FS".date("shi");
                $cycle=$info_eleve['cycle']??"";
                $classe=$info_eleve['classe']??"";
                $options=$info_eleve['options']??"";
                 $categorie=$info_eleve['categorie']??"";
                 $section=$info_eleve['section']??"";


$pdf = new PDF();
$pdf->SetFont('Arial','B',9);
$pdf->AddPage();
//$pdf->Image('../logo_ecole/'.$ecole_logo, 10, 10, 35, 25,'jpg');
//$pdf->Image('../logo_ecole/'.$ecole_logo,10,20,30);
  $pdf->Cell(0,7,substr(fctRetirerAccents($nom_ecole), 0,60),0,1,'C');
  $pdf->SetFont('Arial','B',8);
 $pdf->Cell(0,4,retirerAccents($ecole_adresse, 0,35),0,1,'C');
 $pdf->SetFont('Arial','B',8);
  // $pdf->Cell(0,2,substr('Adresse'.$ecole_adresse, 0,12),0,1,'C');
  $pdf->Cell(0,4,retirerAccents($ecole_artmin, 0,30),0,1,'C');
  //  $pdf->Cell(0,3,' Regime: '.substr($regime, 0,30),0,1,'C');

  $pdf->Cell(0,4,' Tel: '.substr($ecole_tel, 0,20),0,1,'C');

  $pdf->SetFont('Arial','B',9);
  $pdf->Cell(0,5,'----------------------------',0,1,'C');

  $pdf->SetFont('Arial','B',9);
$pdf->Cell(10,2,'',0,2,'L');
  $pdf->Cell(0,0,'RECU: '.substr($refrec, 0,10),10,1,'L');
    $pdf->Cell(60,0,substr(retirerAccents($dat.' '.$heure), 0,30) ,0,1,'R');

    $pdf->Cell(10,2,'',0,2,'L');
   $pdf->Ln();
    $pdf->Cell(0,0,'Annee Scolaire ',10,1,'L');
    $pdf->Cell(60,0,substr($annee, 0,13),0,1,'R');
 $pdf->Ln();
 $pdf->SetFont('Arial','',9);
 $pdf->Cell(0,5,'----------------------------------------------------------',0,1,'C');
    
$pdf->SetFont('Arial','B',9);


$pdf->Cell(1,0,retirerAccents($info_eleve['nom']??"").' '.retirerAccents($info_eleve['post']),0,2,'L');
    $pdf->Cell(60,0,retirerAccents($info_eleve['id']??""),0,0,'R');
 $pdf->Ln();
 $pdf->Cell(10,7,'',0,2,'L');
    $pdf->Cell(0,0,retirerAccents($classe),0,2,'L');
    $pdf->Cell(60,0,retirerAccents($cycle),0,0,'R');
     $pdf->Ln();
     if ($options=="Aucune") {
      
     }else {
      $pdf->Cell(0,7,'Opt :'.retirerAccents($options),0,1);
     }
    
     $pdf->SetFont('Arial','B',10);
     $pdf->Cell(0,7,'----------------------------------------------------------',0,1,'C');
    $pdf->SetFont('Arial','B',10);
$pdf->Cell(0,0,'Frais scolaire',0,1,'L');
    $pdf->Cell(60,0,'Montant',0,0,'R');
 $pdf->Ln();

 $pdf->SetFont('Arial','B',10);
     $pdf->Cell(0,4,'----------------------------------------------------------',0,1,'C');
    
 $pdf->SetFont('Arial','B',10);
   // $pdf->Cell(5,2,'',0,2,'L');

    //$pdf->Cell(0,5, $motif,0,2,'R');
     $pdf->Cell(0,4,'Motif de paiement :',0,1);
 $pdf->Cell(0,7,$motif,0,1);
      $pdf->Cell(0,5,'Montant  :'.round($montant, 2).' '.$devise_total,0,1);
   // $pdf->Cell(60,0,round($montant, 2).' '.$devise_total,0,1,'C');
 $pdf->Ln();
 /*
     
$reqglob=$con->query("SELECT * FROM recu WHERE annee='$annee' AND matricule='$matricule' AND ecole='$id_ecole'");
$total_py_glob=0;
while ($payglob=$reqglob->fetch_assoc()) {
  
  $total_py_glob=round($total_py_glob+$payglob['montantpercu']??0,2);

}

                $reqfrglob=$con->query("SELECT * FROM frais WHERE categorie='$categorie' AND cycle='$cycle' AND section='$section' AND options='$options' AND classe='$classe' AND ecole='$id_ecole'");
                $datafraisglob=$reqfrglob->fetch_assoc();
                //$motif=$datafrais['lib']." ".$tranche." tranche";
                $montant_glob=$datafraisglob['premiere']??0+$datafraisglob['deuxieme']??0+$datafraisglob['troisieme']??0;
                $rest_glob=round($montant_glob-$total_py_glob,2);



      // $pdf->Cell(0,10,'=================',10,1); 
# code...
/*
 $pdf->Cell(0,7,'Total '.$tranche.'   '.$total_py_tranch.' '.$devise_total,0,1);
 $pdf->Cell(0,4,'Reste '.$tranche.'   '.$rest.' '.$devise_total,0,1);
 */
 $pdf->Cell(0,1,'-----------------------------------------------------',0,1,'C');

 //$pdf->Cell(2,5,'Total frais Global   '.$total_py_glob.' '.$devise_total,5,1);
 //$pdf->Cell(2,5,'Reste a paye Global   '.$rest_glob.' '.$devise_total,5,1);
   //$pdf->Cell(0,5,'Reste : '.round($difference,2).' '.$devise_total,5,1);

      $pdf->SetFont('Arial','I',9);

    /*  $reqpremiere=$con->query("SELECT * FROM administratif WHERE id='$users'");
        $data_users=$reqpremiere->fetch_assoc();
            $nom=addslashes($data_users['nom']??"Admin.");
            $post=addslashes($data_users['post']??"");
            $prenom=addslashes($data_users['prenom']??"");*/
 $pdf->Cell(60,8,'  RECU reimprimer '.date("d-m-Y h:i:s"),0,1,'C');
      $pdf->Cell(65,8,'  Par ',0,1,'C');

      $pdf->Cell(65,9,$nom_eleve.' '.$postnom_eleve.' '.$prenom_eleve,0,1,'C');
     //$pdf->Image('../logo_ecole/'.$ecole_logo, 10, 15, 45, 25,'jpg');
/*
      require '../phpqrcode.php';
	$qrfs=$auto.'.png';
	$eleve="Paiement Frais scolaire  RECU N° : ".$auto."\n"."-------------------------"."\n"."Frais : ".$tranche." tranche"." \n"." Montant payé : ".$montant_converti."".$devise_total."\n"."Total payé  : ".$tranche." tranche :".$total_py_tranch."".$devise_total."\n"."Reste à payé ".$tranche." tranche : ".$rest."".$devise_total."\n"."Total payé global: ".$total_py_glob."".$devise_total."\n"."Reste à payé global: ".$rest_glob."".$devise_total."\n"."-------------------------"."\n"."ELEVE: ".$info_eleve['nom']." ".$info_eleve['post']." ".$info_eleve['prenom']."\n".$data_classe['classe']." ".$data_classe['cycle']." Section : ".$data_classe['section']." Option: ".$data_classe['options']."\n"."Frais payé en date du : ".$dat."/".$heure." Auprès de : ".$nom." ".$post." ".$prenom."\n";
	QRcode::png($eleve,$qrfs );
 $pdf->Image($qrfs, 10, 150, 45, 25,'png');
*/
   
       //$reqins=$con->query("INSERT INTO caisse VALUES ('$auto','paiement_frais', 'entré', '$mt', '$devise_total', '$dat','$heure','$noms', '$users','$annee_encours', '$mois','$id_ecole')");
  


$pdf->Output();
ob_end_flush();

} catch (Exception $e) {
  echo $e;
}
?>
