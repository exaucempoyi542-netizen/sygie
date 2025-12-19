<?php 
$identifiant=addslashes($_SESSION["username"]);

$req_nat=$con->query("SELECT * FROM national WHERE id='$identifiant'");
$data_nat=$req_nat->fetch_assoc();
$libelle_nat=$data_nat['lib']??"";

// Province 
$req_province=$con->query("SELECT * FROM provincial WHERE id='$identifiant'");
$data_province=$req_province->fetch_assoc();
$libelle_province=$data_province['lib']??"";
// Province ...


$req_sd=$con->query("SELECT * FROM sous_division WHERE id='$identifiant'");
$data_sd=$req_sd->fetch_assoc();
$libelle_sous_division=$data_sd['lib']??"";
// Province ...
// division 
$req_division=$con->query("SELECT * FROM division WHERE id='$identifiant'");
$data_division=$req_division->fetch_assoc();
$libelle_division=$data_division['lib']??"";
// division ...


// Sous Proved 
$req_sp=$con->query("SELECT * FROM sous_prov WHERE id='$identifiant'");
$data_sp=$req_sp->fetch_assoc();
$libelle_sp=$data_sp['lib']??"";
// Sous Proved ...



// Sous Proved 
$req_ecole=$con->query("SELECT * FROM ecole WHERE id='$identifiant'");
$data_ecole=$req_ecole->fetch_assoc();
$libelle_ecole=$data_ecole['lib']??"";
$sp_ecole=$data_ecole['sous_prov']??"";

// Sous Proved ...
/*$req_ig=$con->query("SELECT * FROM ig WHERE id='$identifiant'");
$data_ig=$req_ig->fetch_assoc();
$libelle_ig=addslashes($data_ig['lib']??"");
$libelle_min=$data_ig['national']??"";

$req_min=$con->query("SELECT *FROM national WHERE id='$libelle_min'");
$data_min=$req_min->fetch_assoc();
$lib_min=addslashes($data_min['lib']);*/
?>
