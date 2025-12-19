<?php 
$identifiant=addslashes($_SESSION["username"]);

// Province 
$req_coord_nat=$con->query("SELECT * FROM coord_nat WHERE id='$identifiant'");
$data_coord_nat=$req_coord_nat->fetch_assoc();
$libelle_coord_nat=$data_coord_nat['lib']??"";
$id_coor_nat=$data_coord_nat['id']??"";
// Province ...


$req_coord_prov=$con->query("SELECT * FROM coord_prov WHERE id='$identifiant'");
$data_coord_prov=$req_coord_prov->fetch_assoc();
$libelle_coord_prov=$data_coord_prov['lib']??"";

$req_coord_sprov=$con->query("SELECT * FROM coord_sprov WHERE id='$identifiant'");
$data_coord_sprov=$req_coord_sprov->fetch_assoc();
$libelle_coord_sprov=$data_coord_sprov['lib']??"";
$libelle_coord_natt=$data_coord_sprov['nationale']??"";
$libelle_coord_provaff=$data_coord_sprov['prov']??"";

$req_coord_nataff=$con->query("SELECT * FROM coord_nat WHERE id='$libelle_coord_natt'");
$data_coord_nataaf=$req_coord_nataff->fetch_assoc();
$libelle_coord_nataff=$data_coord_nataaf['lib']??"";

$req_coord_provaff=$con->query("SELECT * FROM coord_prov WHERE id='$libelle_coord_provaff'");
$data_coord_provaf=$req_coord_provaff->fetch_assoc();
$libelle_coord_provaff=$data_coord_provaf['lib']??"";


$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$identifiant' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");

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
$data_photo_coord=$req_photo_coord->fetch_assoc();
$coord_logo=addslashes($data_photo_coord['logo']??"sygie.jpg");
// Province ...
// division 

$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$identifiant' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");


// Sous Proved 

$req_coord_allsprov=$con->query("SELECT * FROM coord_sprov WHERE nationale='$id_coor_nat'");
$data_sprovall=$req_coord_allsprov->fetch_assoc();
$libelle_scoord=$data_sprovall['lib']??"";
$id_scoord=$data_sprovall['id']??"";

$req_ecole=$con->query("SELECT * FROM ecole WHERE coor_sprov='$libelle_scoord'");
$data_ecole=$req_ecole->fetch_assoc();
$libelle_ecole=$data_ecole['lib']??"";
$lib_coor=$data_ecole['coord_prov']??"";
// Sous Proved ...


$req_coord_pr=$con->query("SELECT * FROM coord_prov WHERE coord_nat='$id_coor_nat'");
$data_coord_pr=$req_coord_pr->fetch_assoc();
$libelle_coord_pr=$data_coord_pr['lib']??"";
$id_coord_pr=$data_coord_pr['id']??"";



?>