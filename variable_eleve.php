<?php 
$id_eleve=addslashes($_SESSION['username']);
$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");

$data_eleve=$req_eleve->fetch_assoc();
$nom_eleve=addslashes($data_eleve['nom']);
$postnom_eleve=addslashes($data_eleve['post']);
$prenom_eleve=addslashes($data_eleve['prenom']);
$sexe_eleve=addslashes($data_eleve['sexe']);
$lieu_eleve=addslashes($data_eleve['lienais']);
$datnais_eleve=addslashes($data_eleve['datnais']);
$cycle_eleve=addslashes($data_eleve['cycle']);
$section_eleve=addslashes($data_eleve['section']);
$option_eleve=addslashes($data_eleve['options']);
$classe_eleve=addslashes($data_eleve['classe']);
$statut=addslashes($data_eleve['statut']);
$id_ecole=addslashes($data_eleve['ecole']);
$categorie_eleve=addslashes($data_eleve['categorie']);
// Données écoles
$req_ecole=$con->query("SELECT * FROM ecole WHERE id='$id_ecole'");
$data_ecole=$req_ecole->fetch_assoc();
$nom_ecole=addslashes($data_ecole['lib']??"");
$id_sous_prov_ecole=addslashes($data_ecole['sous_prov']??"");

$req_sous_proved=$con->query("SELECT * FROM sous_division WHERE id='$id_sous_prov_ecole'");
$data_s=$req_sous_proved->fetch_assoc();
$id_proved=addslashes($data_s['province']??"");

$req_prov=$con->query("SELECT * FROM provincial WHERE id='$id_proved'");
$data_prov=$req_prov->fetch_assoc();
$lib_prov=addslashes($data_prov['lib']??"");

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

$req_photo=$con->query("SELECT * FROM photo WHERE id='$id_eleve'");
$data_photo=$req_photo->fetch_assoc();
$eleve_logo=addslashes($data_photo['logo']??"sygie.jpg");

//$nombre_cours=0;
//$req_cours=$con->query("SELECT * FROM affectation WHERE ecole='$id_ecole' AND enseignant='$id_enseignant'");
//while ($data_cours=$req_cours->fetch_assoc()) {
	// code...
	//$nombre_cours++;
//}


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