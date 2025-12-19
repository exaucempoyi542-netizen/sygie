<?php 
$identifiant=addslashes($_SESSION["username"]);
$req_inspection_generale=$con->query("SELECT * FROM inspection_generale WHERE username='$identifiant'");
$data_inspection_generale=$req_inspection_generale->fetch_assoc();
$libelle_ig=$data_inspection_generale['lib']??"";

$req_info_coord=$con->query("SELECT * FROM info_ecole WHERE id='$identifiant'");
$data_info_coord=$req_info_coord->fetch_assoc();
$coord_province=addslashes($data_info['province']??"");
$coord_territoire=addslashes($data_info['territoire']??"");
$coord_commune=addslashes($data_info['commune']??"");
$coord_quartier=addslashes($data_info['quartier']??"");
$coord_adresse=addslashes($data_info['adresse']??"");
$coord_tel=addslashes($data_info['tel']??"");
$nom_resp=addslashes($data_info['nom']??"");

$coord_artmin=addslashes($data_info['artmin']??"");
$idsecope=addslashes($data_info['idsecope']??"");

$req_photo_coord=$con->query("SELECT * FROM photo WHERE id='$identifiant'");
$data_photo=$req_photo_coord->fetch_assoc();
$logo_ig=addslashes($data_photo['logo']??"sygie.jpg");
// Province ...
// division 

$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$identifiant' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");





?>