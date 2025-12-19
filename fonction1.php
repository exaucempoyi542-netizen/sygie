<?php

function getLib($id,$table)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM $table WHERE id='$id'");
	$data=$req->fetch_assoc();
	return $data['lib']??$id;
}
function getAffectation($source, $promotion, $ecole)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM programme_cours WHERE source='$source' AND promotion='$promotion' AND ecole='$ecole'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		// code...
		return "Déjà affecté";
	}else{
return "Non affecté";

	}
}
function getCours($source)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM cours WHERE id='$source'");
	$data=$req->fetch_assoc();
	return $data["lib"]??"";
}

function getPoints($source)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM cours WHERE id='$source'");
	$data=$req->fetch_assoc();
	return $data["points"]??"";
}
 ?>