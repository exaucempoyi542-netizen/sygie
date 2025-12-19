<?php 
$identifiant=addslashes($_SESSION["username"]);

$req_all=$con->query("SELECT * FROM agent WHERE id='$identifiant'");
$info_user=$req_all->fetch_assoc();
$req_pic=$con->query("SELECT * FROM photo WHERE matricule='$cle'");
$info_pic=$req_pic->fetch_assoc();
$pic=$info_pic['logo']??"No data set";
$matricule=$info_user['id']??"No data set";
$requser=$con->query("SELECT * FROM connexion WHERE username='$cle'");
$connexion=$requser->fetch_assoc();
$session=$connexion['type'];





// Sous Proved 
$req_ecole=$con->query("SELECT * FROM ecole WHERE id='$identifiant'");
$data_ecole=$req_ecole->fetch_assoc();
$libelle_ecole=$data_ecole['lib']??"";
$sp_ecole=$data_ecole['sous_prov']??"";
// Sous Proved ...
?>