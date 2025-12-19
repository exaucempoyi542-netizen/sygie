<?php 
// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	} 
require 'base.php';
require 'fonction.php';
$cycle=$_POST['cycle'];
$classe=$_POST['classe'];
if ($cycle=="MATERNELLE" || $cycle=="PRIMAIRE" || $cycle=="EDUCATION DE BASE") {
	// code...
}else{



	$option=$_POST['option'];
	$section=$_POST['section'];

	/*
	$url="bulletin/humanite.php";
	$data = array('classe' => $classe,
	'option' => $option,
	'section' => $section, );
	$ch=curl_init($url);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
	$reponse=curl_exec($ch);
	curl_close($ch);

	*/

}
?>