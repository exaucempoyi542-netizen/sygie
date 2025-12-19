<?php
// Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  } 
	require 'base.php';

$periode=$_POST['periode'];
$valeur=$_POST['valeur'];
$table=$_POST['table'];
$eleve=$_POST['eleve'];
$cours=$_POST['cours'];
$update=$con->query("UPDATE $table SET $periode='$valeur' WHERE eleve='$eleve' AND cours='$cours'");

	?>