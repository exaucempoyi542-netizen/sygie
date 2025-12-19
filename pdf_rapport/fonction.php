<?php
/*
function getLib($id,$table)
{
	require '../base.php';
	$req=$con->query("SELECT * FROM $table WHERE id='$id'");
	$data=$req->fetch_assoc();
	return $data['lib']??$id;
}
function getAffectation($source, $promotion, $ecole)
{
	require '../base.php';
	$req=$con->query("SELECT * FROM programme_cours WHERE source='$source' AND promotion='$promotion' AND ecole='$ecole'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		// code...
		return "Déjà affecté";
	}else{
return "Non affecté";

	}
}

function getClasse($lib)
{
	
	$first=str_replace(" ", "", $lib);
	$maj=strtoupper($first);
	$lettre=substr($maj, 0,1);
	return $lettre;
}
*/
function getSousDomaine($id, $ecole, $cycle, $classe, $option)
{
	require '../base.php';
	$req=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$id'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {

		$req_cours=$con->query("SELECT * FROM cours WHERE ecole='$ecole' AND domaine='$id' AND cycle='$cycle' AND classe='$classe' AND options='$option'");
		$data_cours=$req_cours->fetch_assoc();
		if (isset($data_cours['id'])) {
				return "valide";
		}else{
			return "vide";
		}
	
	}else{
		return "vide";
	}
}
function getCourSD($id, $ecole, $cycle, $classe, $option)
{
require '../base.php';
$req=$con->query("SELECT * FROM cours WHERE ecole='$ecole' AND classe='$classe' AND cycle='$cycle' AND  options='$option' AND sousdomaine='$id'");
$data=$req->fetch_assoc();
if (isset($data['id'])) {
		return "valide";
	}else{
		return "vide";
	}	

}
function getPonderation($id)
{
	require '../base.php';
	$req=$con->query("SELECT * FROM cours WHERE id='$id'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
    return (int)$data['points'];
	}else{
		return 1;
	}
}

function getCote($eleve, $ecole, $cours, $table, $colonne)
{
	require '../base.php';

	$req=$con->query("SELECT $colonne FROM $table WHERE ecole='$ecole' AND cours='$cours' AND eleve='$eleve'");
	$data=$req->fetch_assoc();
	
	/*if ($data[$colonne]??''=='0') {
		return "";
	}
	else{
		return $data[$colonne]??'';
	}*/

	return $data[$colonne]??'';
}

function getSousTotal($eleve, $ecole, $table, $colonne, $sousdomaine)
{
	require '../base.php';
	$all=0;
	$req=$con->query("SELECT * FROM $table WHERE ecole='$ecole'  AND eleve='$eleve'");
	while ($data=$req->fetch_assoc()) {
	$cours=$data['cours'];
	$req_sd=$con->query("SELECT * FROM cours WHERE id='$cours'");
	$data_cours=$req_sd->fetch_assoc();
	if ($data_cours['sousdomaine']==$sousdomaine) {
		$all=$all+(int)$data[$colonne];
	}else{
		$all='';
	}

	
	}

	if ($all=='0') {
		return "";
	}else{
	return $all;	
	}

	
}

function getTrimestre($eleve, $ecole, $cours, $table)
{
	require '../base.php';
	$trimestre=0;


	$req=$con->query("SELECT * FROM $table WHERE ecole='$ecole' AND cours='$cours' AND eleve='$eleve'");

	
		while ($dt=$req->fetch_assoc()) {
			

			$trimestre=$trimestre+(int)$dt['premiere']+(int)$dt['deuxieme']+(int)$dt['examen'];
		}

if ($trimestre=='0') {
	return "";
}else{
	return $trimestre;
}
		
	

	
}


function getStTrimestre($eleve, $ecole,  $table,$sousdomaine)
{
	require '../base.php';
	$trimestre=0;


	$req=$con->query("SELECT * FROM $table WHERE ecole='$ecole' AND eleve='$eleve'");

	
		while ($dt=$req->fetch_assoc()) {
	$cours=$dt['cours'];
	$req_sd=$con->query("SELECT * FROM cours WHERE id='$cours'");
	$data_cours=$req_sd->fetch_assoc();
	if ($data_cours['sousdomaine']==$sousdomaine) {
		$trimestre=$trimestre+(int)$dt['premiere']+(int)$dt['deuxieme']+(int)$dt['examen'];
	}else{
		//$trimestre=0;
	}

			
		}

if ($trimestre=='0') {
	return "";
}else{
	return $trimestre;
}
		
	

	
}

function getMaxima($eleve, $ecole,  $table,$colonne)
{
	require '../base.php';

	$max=0;
	$req=$con->query("SELECT * FROM $table WHERE ecole='$ecole' AND eleve='$eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data[$colonne];
	}
	if ($max=='0') {
	return "";
}else{
	return $max;
}
}

function getTrimMaxima($eleve, $ecole,  $table)
{
	require '../base.php';

	$max=0;
	$req=$con->query("SELECT * FROM $table WHERE ecole='$ecole' AND eleve='$eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}
	if ($max=='0') {
	return "";
}else{
	return $max;
}
}


function getPourcentage($points, $moyenne)
{
	if ($points=="" || $moyenne=="") {
		return '';
	}else{
		
		$filter_points=round($points,2);
		$filter_moyenne=round($moyenne,2);
		$resultat=$filter_points*100/$filter_moyenne;
		return round($resultat,1);
		
		
		
	}
}

function getMyPlace($eleve, $ecole, $classe, $cycle, $section, $option,$table, $colonne)
{
	require '../base.php';
	$req_table_place=$con->query("CREATE TABLE IF NOT EXISTS place(id int(11) not null auto_increment primary key, eleve VARCHAR(255), points VARCHAR(255))");
	$delete=$con->query("TRUNCATE TABLE place");
	$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option'");
	while ($data_eleve=$req_eleve->fetch_assoc()) {
		$id_eleve=$data_eleve['id'];
		$max=0;

		if ($colonne=='trimestre') {


			$req=$con->query("SELECT * FROM premier_trimestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}

		$req=$con->query("SELECT * FROM deuxieme_trimestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}

		$req=$con->query("SELECT * FROM troisieme_trimestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}


		}
		elseif ($colonne=='semestre') {
			
		$req=$con->query("SELECT * FROM premier_semestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}

		$req=$con->query("SELECT * FROM deuxieme_semestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}


		}
		else{
				$req_cote=$con->query("SELECT * FROM $table WHERE eleve='$id_eleve'");
		while ($data_cote=$req_cote->fetch_assoc()) {

			if ($colonne=='all') {
				$max=$max+(int)$data_cote['premiere']+(int)$data_cote['deuxieme']+(int)$data_cote['examen'];
			}else{
				$max=$max+(int)$data_cote[$colonne];
			}
			
		}
		}
	

		$insert=$con->query("INSERT INTO place (eleve, points) VALUES ('$id_eleve', '$max')");
	}


	$req_get=$con->query("SELECT * FROM place ORDER BY points DESC");
	$nbr=0;
	$place=0;
	while ($data_get=$req_get->fetch_assoc()) {
		$nbr++;
		$crt_eleve=$data_get['eleve'];
		if ($eleve==$crt_eleve) {
			$place=$nbr;
		}



	}

	if ($place=='0') {
		return '';
	}else{
		return $place;
	}
}

function getMoyenne($ecole, $classe, $cycle, $options, $section,$periode)
{
	require '../base.php';

	$moyenne=0;
	$req=$con->query("SELECT * FROM cours WHERE ecole='$ecole' AND classe='$classe' AND cycle='$cycle' AND options='$options' AND section='$section'");
	while ($data=$req->fetch_assoc()) {
		$ponderation=(int)$data['points'];
		if ($periode=='trimestre') {
			
			$moyenne=$moyenne+$ponderation*6;
		}

		if ($periode=='semestre') {
			
			$moyenne=$moyenne+$ponderation*6;
		}

		if ($periode=='periode') {
			
			$moyenne=$moyenne+$ponderation;
		}
	}

	if ($moyenne==0) {
		return "";
	}else{
		return $moyenne;
	}

	
}


function getEleveCategorie($categorie, $cycle, $classe, $ecole, $annee, $section, $options)
{
	require '../base.php';
	$req=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND categorie='$categorie' AND cycle='$cycle' AND annee='$annee' AND section='$section' AND options='$options'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		return "oui";
	}else{
		return "non";
	}
}
 ?>