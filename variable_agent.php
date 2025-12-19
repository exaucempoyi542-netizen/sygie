<?php 
$id_agent=addslashes($_SESSION["username"]);

$req_all_agent=$con->query("SELECT * FROM agent WHERE id='$id_agent'");
$info_agent=$req_all_agent->fetch_assoc();
$id_agent=$info_agent['id']??"";
$matr_agent=$info_agent['matricule']??"";
$nom_agent=$info_agent['nom']??"";
$post_agent=$info_agent['post_nom']??"";
$prenom_agent=$info_agent['prenom']??"";
$sexe_agent=$info_agent['sexe']??"";
$lieu_agent=$info_agent['lieunaiss']??"";
$datenaiss_agent=$info_agent['datenaiss']??"";
$dateng_agent=$info_agent['dat_eng']??"";
$etatcivil_agent=$info_agent['etatcivil']??"";
$etude_agent=$info_agent['niveau_etude']??"";
$grade_agent=$info_agent['grade']??"";
$fonction_agent=$info_agent['fonction']??"";

$type_ets=$info_agent['type_ets']??"";
$lib_ets=$info_agent['id_ets']??"";

$req_all_users=$con->query("SELECT * FROM users WHERE id='$id_agent'");
    $data_users=$req_all_users->fetch_assoc();
    $pswrd_agent=$data_users['pswrd']??"";

// national_agent
$req_nat_agent=$con->query("SELECT * FROM national WHERE lib='$lib_ets'");
$data_nat_agent=$req_nat_agent->fetch_assoc();
$libelle_national=$data_nat_agent['lib']??"";
// national_agent ...

// provincial_agent


//Sous_division_agent
$req_sd_agent=$con->query("SELECT * FROM sous_division WHERE lib='$lib_ets'");
$data_sd_agent=$req_sd_agent->fetch_assoc();

$libelle_sd=$data_sd_agent['lib']??"";
$id_division=$data_sd_agent['province']??"";



$req_prov_agent=$con->query("SELECT * FROM provincial WHERE id='$id_division'");
$data_prov_agent=$req_prov_agent->fetch_assoc();
$libelle_province=$data_prov_agent['lib']??"";




// provincial_agent ...

$req_photo=$con->query("SELECT * FROM photo_agent WHERE id='$id_agent'");
$info_photo=$req_photo->fetch_assoc();
$pic=$info_photo['fichier']??"No data set";

$req_annee=$con->query("SELECT * FROM annee_agent WHERE statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee=$data_annee['lib']??"";

//affectation agent
$req_aff=$con->query("SELECT * FROM affect_agent WHERE id='$id_agent'");
    $data_affect=$req_aff->fetch_assoc();
    $lib_affect=$data_affect['lib']??"";

    $req_coord_nat=$con->query("SELECT * FROM coord_nat WHERE lib='$lib_ets'");
$data_coord_nat=$req_coord_nat->fetch_assoc();
$libelle_coord_nat=$data_coord_nat['lib']??"";
$id_coor_nat=$data_coord_nat['id']??"";

$req_photo_coord=$con->query("SELECT * FROM photo WHERE id='$id_coor_nat'");
$data_photo_coord=$req_photo_coord->fetch_assoc();
$coord_logo=addslashes($data_photo['logo']??"sygie.jpg");

$req_inspection_generale=$con->query("SELECT * FROM inspection_generale WHERE lib='$lib_ets'");
$data_inspection_generale=$req_inspection_generale->fetch_assoc();
$libelle_ig=$data_inspection_generale['lib']??"";
$id_ig=$data_inspection_generale['username']??"";

$req_photo_ig=$con->query("SELECT * FROM photo WHERE id='$id_ig'");
$data_photo_ig=$req_photo_ig->fetch_assoc();
$logo_ig=addslashes($data_photo_ig['logo']??"sygie.jpg");

$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$id_ig' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");


?>