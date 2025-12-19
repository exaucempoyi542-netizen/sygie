<?php 
// Données écoles
$req_ecole=$con->query("SELECT * FROM ecole WHERE id='$id_ecole'");
$data_ecole=$req_ecole->fetch_assoc();
$nom_ecole=addslashes($data_ecole['lib']??"");
$id_sous_prov_ecole=addslashes($data_ecole['sous_prov']??"");

$req_sous_proved=$con->query("SELECT * FROM sous_division WHERE id='$id_sous_prov_ecole'");


$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$id_ecole' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");

$req_info=$con->query("SELECT * FROM info_ecole WHERE id='$id_ecole'");
$data_info=$req_info->fetch_assoc();
$ecole_province=addslashes($data_info['province']??"");
$ecole_commune=addslashes($data_info['commune']??"");
$ecole_adresse=addslashes($data_info['adresse']??"");
$ecole_tel=addslashes($data_info['tel']??"");
$ecole_artmin=addslashes($data_info['artmin']??"");


$req_photo=$con->query("SELECT * FROM photo WHERE id='$id_ecole'");
$data_photo=$req_photo->fetch_assoc();
$ecole_logo=addslashes($data_photo['logo']??"sygie.jpg");

$nombre_section=0;
$req_section=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
while ($data_section=$req_section->fetch_assoc()) {
	// code...
	$nombre_section++;
}
$nombre_cycle=0;
$req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
while ($data_cycle=$req_cycle->fetch_assoc()) {
	// code...
	$nombre_cycle++;
}
$nombre_eleve=0;
$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$id_ecole'");
while ($data_eleve=$req_eleve->fetch_assoc()) {
	// code...
	$nombre_eleve++;
}



?>