<?php 
$id_admin=addslashes($_SESSION['username']);
$req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
$data_admin=$req_admin->fetch_assoc();
$nom_enseignant=addslashes($data_admin['nom']);
$postnom_enseignant=addslashes($data_admin['post']);
$prenom_enseignant=addslashes($data_admin['prenom']);
$sexe_enseignant=addslashes($data_admin['sexe']);
$lieu_enseignant=addslashes($data_admin['lienais']);
$datnais_enseignant=addslashes($data_admin['datnais']);
$statut=addslashes($data_admin['statut']);
$id_ecole=addslashes($data_admin['ecole']);
// Données écoles
$req_ecole=$con->query("SELECT * FROM ecole WHERE id='$id_ecole'");
$data_ecole=$req_ecole->fetch_assoc();
$nom_ecole=addslashes($data_ecole['lib']??"");
$regime=addslashes($data_ecole['regime']??"");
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
$ecole_territoire=addslashes($data_info['territoire']??"");
$ecole_adresse=addslashes($data_info['adresse']??"");
$ecole_quartier=addslashes($data_info['quartier']??"");
$ecole_tel=addslashes($data_info['tel']??"");
$nom_resp=addslashes($data_info['nom']??"");
$ecole_artmin=addslashes($data_info['artmin']??"");
$idsecope=addslashes($data_info['idsecope']??"");


$req_photo=$con->query("SELECT * FROM photo WHERE id='$id_ecole'");
$data_photo=$req_photo->fetch_assoc();
$ecole_logo=addslashes($data_photo['logo']??"sygie.jpg");

$req_photo=$con->query("SELECT * FROM photo WHERE id='$id_admin'");
$data_photo=$req_photo->fetch_assoc();
$enseignant_logo=addslashes($data_photo['logo']??"sygie.jpg");

$req_role=$con->query("SELECT * FROM role_agent WHERE id='$id_admin'");
						$data_role=$req_role->fetch_assoc();
						if(isset($data_role['lib'])){

							$librole=addslashes($data_role['lib'])??"";

							}
							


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

$req_tx=$con->query("SELECT * FROM taux  WHERE ecole='$id_ecole'");
$data_tx=$req_tx->fetch_assoc();
$tx=round($data_tx['montant'],2);

$req_devise=$con->query("SELECT * FROM devise  WHERE ecole='$id_ecole'");
$data_devise=$req_devise->fetch_assoc();
$devise=$data_devise['lib'];
?>