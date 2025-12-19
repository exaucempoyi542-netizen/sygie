<?php 
$id_enseignant=addslashes($_SESSION['username']);
$req_enseignant=$con->query("SELECT * FROM enseignant WHERE id='$id_enseignant'");
$data_enseignant=$req_enseignant->fetch_assoc();
$nom_enseignant=addslashes($data_enseignant['nom'])??"";
$postnom_enseignant=addslashes($data_enseignant['post'])??"";
$prenom_enseignant=addslashes($data_enseignant['prenom'])??"";
$sexe_enseignant=addslashes($data_enseignant['sexe'])??"";
$lieu_enseignant=addslashes($data_enseignant['lienais'])??"";
$datnais_enseignant=addslashes($data_enseignant['datnais'])??"";
$statut=addslashes($data_enseignant['statut']);
$id_ecole=addslashes($data_enseignant['ecole']);


// INfo enseignant
$req_info=$con->query("SELECT* FROM info_enseignant WHERE id='$id_enseignant'");
$data_info=$req_info->fetch_assoc();
/*$nom_pere=addslashes($data_info['nom_pere'])??"";
$nom_mere=addslashes($data_info['nom_mere'])??"";
$prov_origine=addslashes($data_info['prov_origine'])??"";
$territoire_orgine=addslashes($data_info['territoire_orgine'])??"";
$secteur_orgine=addslashes($data_info['secteur'])??"";

$adresse=addslashes($data_info['adresse'])??"";
$tel=addslashes($data_info['tel'])??"";
$mail=addslashes($data_info['mail'])??"";
$etatcivil=addslashes($data_info['etatcivil'])??"";
$dat=addslashes($data_info['dat'])??"";
$niveau_etude=addslashes($data_info['niveau_etude'])??"";
$filiere=addslashes($data_info['filiere'])??"";
$id_secope=addslashes($data_info['id_secope'])??"";
$situation_paie=addslashes($data_info['situation_paie'])??"";*/

// Données écoles
$req_ecole=$con->query("SELECT * FROM ecole WHERE id='$id_ecole'");
$data_ecole=$req_ecole->fetch_assoc();
$nom_ecole=addslashes($data_ecole['lib']??"");
$regime_ecole=addslashes($data_ecole['regime']??"");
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

$req_all_users=$con->query("SELECT * FROM users WHERE id='$id_enseignant'");
    $data_users=$req_all_users->fetch_assoc();
    $pswrd_enseignant=$data_users['pswrd']??"";

$req_photo=$con->query("SELECT * FROM photo WHERE id='$id_ecole'");
$data_photo=$req_photo->fetch_assoc();
$ecole_logo=addslashes($data_photo['logo']??"sygie.jpg");

$req_photo=$con->query("SELECT * FROM photo WHERE id='$id_enseignant'");
$data_photo=$req_photo->fetch_assoc();
$enseignant_logo=addslashes($data_photo['logo']??"sygie.jpg");

$nombre_cours=0;
$req_cours=$con->query("SELECT * FROM affectation WHERE ecole='$id_ecole' AND enseignant='$id_enseignant'");
while ($data_cours=$req_cours->fetch_assoc()) {
	// code...
	$nombre_cours++;
	$aff_cycle=addslashes($data_cours['cycle']??"");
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



?>