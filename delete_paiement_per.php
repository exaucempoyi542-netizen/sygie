<?php 
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
require("base.php");
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$req_delete_rec=$con->query("DELETE FROM recu WHERE ref='$id'");
$req_delete=$con->query("DELETE FROM releve WHERE ref='$id'");
header("location: ecole_menu_rapport_paiement.php");
?>
