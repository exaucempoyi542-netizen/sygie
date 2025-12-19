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
$matricule=addslashes($_POST['matricule']);
$req=$con->query("SELECT * FROM presence  WHERE matricule='$matricule' AND dat='$dat'");
$data=$req->fetch_assoc();

if (isset($data['statut'])) {
  echo $data['statut'];
}
else{
  echo "Erreur";
}
?>