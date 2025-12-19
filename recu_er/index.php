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

$users=$_SESSION["username"];
require('fpdf.php');

  require("../base.php");
class PDF extends FPDF
{
// En-tête
function addSociete( $nom, $adresse )
{
  $x1 = 10;
  $y1 = 8;
  //Positionnement en bas
  $this->SetXY( $x1, $y1 );
  $this->SetFont('Arial','B',14);
  $length = $this->GetStringWidth( $nom );
  $this->Cell( $length, 2, $nom);
  $this->SetXY( $x1, $y1 + 4 );
  $this->SetFont('Arial','B',10);
  $length = $this->GetStringWidth( $adresse );
  //Coordonnées de la société
  $lignes = $this->sizeOfText( $adresse, $length) ;
  $this->MultiCell($length, 4, $adresse);
}
function sizeOfText( $texte, $largeur )
{
  $index    = 0;
  $nb_lines = 0;
  $loop     = TRUE;
  while ( $loop )
  {
    $pos = strpos($texte, "\n");
    if (!$pos)
    {
      $loop  = FALSE;
      $ligne = $texte;
    }
    else
    {
      $ligne  = substr( $texte, $index, $pos);
      $texte = substr( $texte, $pos+1 );
    }
    $length = floor( $this->GetStringWidth( $ligne ) );
    $res = 1 + floor( $length / $largeur) ;
    $nb_lines += $res;
  }
  return $nb_lines;
}

function Header()
{
  require("../base.php");
  require("../variable_ecole.php");
     
    // Logo
    $this->Image('../logo_ecole/'.$ecole_logo,10,20,30);
    // Police Arial gras 15
    $this->SetFont('Arial','B',17);
    // Décalage à droite
    $this->Cell(80);
    // Titre

    // Saut de ligne
   // $this->Ln(20);
} 

// Pied de page
/*function Footer()
{
    // Positionnement à 1,5 cm du bas
    $this->SetY(-15);
    // Police Arial italique 8
    $this->SetFont('Arial','I',8);
    // Numéro de page
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
} */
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
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);
$pdf->addSociete( fctRetirerAccents($nom_ecole),
fctRetirerAccents($regime)."\n".
fctRetirerAccents($ecole_adresse)."\n");
   
    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,10,'RECU ID:  '.$auto,10,1);
    $pdf->Cell(0,10,'AGENT:  '.$users,10,1);
    $pdf->Cell(0,10,'MATRICULE ELEVE:  '.$matricule,10,1);
    $pdf->Cell(0,10,'ELEVE:  '.fctRetirerAccents($noms).' / '.fctRetirerAccents($classe),10,1);
   // $pdf->Cell(0,10,'CLASSE:  '.fctRetirerAccents($classe),10,1);
    $pdf->Cell(0,10,'ANNEE SCOLAIRE:  '.$annee_encours,10,1);
    $pdf->Cell(0,10,'DATE PAIEMENT:  '.$dat.'  '.$heure,10,1);
    $pdf->Cell(0,10,'=====================================',10,1);
     

     $pdf->Cell(0,10,fctRetirerAccents($motif) ,10,1);

       $pdf->Cell(0,10,'=====================================',10,1);  


     $pdf->Cell(0,10,'MONTANT PERCU: '.round($montant_converti, 2).' '.$devise_total ,10,1);

    $pdf->Cell(0,10,'RESTE : '.number_format($difference).' '.$devise_total ,10,1);


      // $pdf->Cell(120,40,$users,0,1,'C');
       $pdf->Cell(120,40,'Signature.',0,1,'C');
$mt=round($montant_converti, 2);
$mois=date("m");

$reqrecu=$con->query("INSERT INTO recu VALUES ('$auto', '$matricule', '$noms', '$annee_encours', '$dat','$heure', '$motif','$tranche', '$mt', '$difference', '$devise_total', '$users', '$cycle', '$classe','$id_ecole')");
$reqins=$con->query("INSERT INTO caisse VALUES ('$auto','paiement_frais', 'entré', '$mt', '$devise_total', '$dat','$heure','$noms', '$users','$annee_encours', '$mois','$id_ecole')");

/*
require("../sender.php");
$req_info=$con->query("SELECT * FROM info_eleve WHERE eleve='$matricule'");
$data_info=$req_info->fetch_assoc();
$email_tutelle=addslashes($data_info['adrmail']);
$objet="CONFIRMATION DE PAIEMENT";
$message=addslashes("Vous venez de payer ".$mt." ".$devise_total." pour la ".$tranche." trance et vous devez ".$difference." ".$devise_total." pour solder la trance");
sender_mail($destinateur, $objet,$message);
*/
$pdf->Output();
ob_end_flush();

?>
</body>
</html>