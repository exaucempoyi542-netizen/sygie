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
$table=!empty($_GET['table']) ? trim($_GET['table']) : '';
$req_delete_rec=$con->query("DELETE FROM $table WHERE id='$id'");
// alert("supprimé");
?>