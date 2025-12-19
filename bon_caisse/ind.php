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
ob_start();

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
     $req=$con->query("SELECT * FROM ecole");
      $data=$req->fetch_assoc();
      $nom=$data['nom']??"";
      $devise=$data['devise']??"";
      $logo=$data['logo']??"";
      $adresse=$data['adresse']??"";
      $tel=$data['tel']??"";
      $email=$data['email']??"";
      $req_annee=$con->query("SELECT * FROM encours");
      $datayear=$req_annee->fetch_assoc();
      $annee=$datayear['lib']??'';
     
    // Logo
    $this->Image('../logo/'.$logo,10,20,30);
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


      $reqt=$con->query("SELECT * FROM taux");
      $taux=$reqt->fetch_assoc();
      $tx=$taux['montant']??'0';

      $req=$con->query("SELECT * FROM ecole");
      $data=$req->fetch_assoc();
      $nom=$data['nom']??"";
      $devise_ecole=$data['devise']??"";
      $logo=$data['logo']??"";
      $adresse=$data['adresse']??"";
      $tel=$data['tel']??"";
      $email=$data['email']??"";
      $req_annee=$con->query("SELECT * FROM encours");
      $datayear=$req_annee->fetch_assoc();
      $annee=$datayear['lib']??'';
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$reqbon=$con->query("SELECT * FROM caisse WHERE ref='$id'");
$databon=$reqbon->fetch_assoc();
$type=addslashes($databon['type']);
$motif=addslashes($databon['motif']);
$montant=addslashes($databon['montant']);
$devise=addslashes($databon['devise']);
$auto=$id;
$reflbl="BON  ".fctRetirerAccents($type);
// Instanciation de la classe dérivée
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);
$pdf->addSociete( fctRetirerAccents($nom),
fctRetirerAccents($devise_ecole)."\n".
fctRetirerAccents($adresse)."\n");
   
    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,20,'  ',0,1);
    $pdf->Cell(0,10,$reflbl.' ID:  '.$auto,10,1);
    $pdf->Cell(0,10,'AGENT:  '.$users,10,1);
    $pdf->Cell(0,10,'ANNEE SCOLAIRE:  '.$annee,10,1);
    $pdf->Cell(0,10,'DATE:  '.$dat,10,1);
    $pdf->Cell(0,10,'=====================================',10,1);
     

     $pdf->Cell(0,10,fctRetirerAccents($motif) ,10,1);

       $pdf->Cell(0,10,'=====================================',10,1);  


     $pdf->Cell(0,10,'MONTANT: '.number_format($montant).' '.$devise ,10,1);



       $pdf->Cell(120,50,'Signature.',0,1,'C');

//$reqins=$con->query("INSERT INTO caisse VALUES ('$auto','$motif', '$type', '$montant', '$devise', '$dat', '$users', '$annee')");
$pdf->Output();
ob_end_flush();

?>
</body>
</html>