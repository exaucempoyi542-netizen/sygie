<?php
session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
		require("base.php");
require("variable_ecole.php")
/*$lib=addslashes($_POST['lib']);
	$montant=addslashes($_POST['montant']);
	$devise=addslashes($_POST['devise']);
	$periode=addslashes($_POST['periode']);
$dat=date("Y-m-d");
$expire=date('Y-m-d', strtotime("$dat +$periode day"));
$req=$co->query("INSERT INTO paiement_service(ecole, lib, montant, devise, periode, expire, statut, dat) VALUES ('$id_ecole', '$lib', '$montant', '$devise', '$periode', '$expire', 'en attente', '$dat')");*/
header("location: ecole_service.php");
?>