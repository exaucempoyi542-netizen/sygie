<?php 
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
require("base.php");
//require("variable_ecole.php");
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$statut=!empty($_GET['statut']) ? trim($_GET['statut']) : '';
$req_add_statut=$con->query("UPDATE annee_admin SET  statut='$statut' WHERE id='$id'");
header("location: admin_conf_annee.php");
?>