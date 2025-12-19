<?php
// Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  } 
	require 'base.php';

$champs=$_POST['champs'];
$donnee=$_POST['donnee'];
$table=$_POST['table'];
 $effacer=$con->query("DELETE FROM $table WHERE $champs='$donnee'");

	?>