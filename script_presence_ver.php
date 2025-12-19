<?php
// Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  } 
require 'base.php';
$dat=date("Y-m-d");
$id=addslashes($_POST['id']);
$statut=addslashes($_POST['statut']);
$req=$con->query("UPDATE presence SET statut='$statut' WHERE matricule='$id' AND dat='$dat'");

?>