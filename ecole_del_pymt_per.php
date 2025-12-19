<?php 
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
require("base.php");
//require("variable.php");
//$return=!empty($_GET['return']) ? trim($_GET['return']) : '';
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
//$table=!empty($_GET['table']) ? trim($_GET['table']) : '';
$req_add_statut=$con->query("DELETE FROM recu WHERE ref='$id'");
header("location: ecole_menu_rapport_paiement.php");
?>