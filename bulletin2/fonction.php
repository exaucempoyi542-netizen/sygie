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
 ?>