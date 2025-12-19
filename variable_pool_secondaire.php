<?php 
$id_pool_primaire=addslashes($_SESSION["username"]);
$req_pool_primaire=$con->query("SELECT * FROM pool_secondaire WHERE username='$id_pool_primaire'");
$data_pool_primaire=$req_pool_primaire->fetch_assoc();
$ipp=$data_pool_primaire['ipp']??"";
$lib_pool=$data_pool_primaire['lib']??"";
$sous_division=$data_pool_primaire['sous_division']??"";


$req_photo_coord=$con->query("SELECT * FROM photo WHERE id='$id_pool_primaire'");
$data_photo_coord=$req_photo_coord->fetch_assoc();
$coord_logo=addslashes($data_photo['logo']??"sygie.jpg");

$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$id_pool_primaire' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");
?>