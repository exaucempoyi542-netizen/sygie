<?php 

require("base.php");
$user=!empty($_GET['user']) ? trim($_GET['user']) : '';
$session=!empty($_GET['session']) ? trim($_GET['session']) : '';
// Initialiser la session
  session_start();
  
  // Détruire la session.
  if(session_destroy())
  {
    session_start();
    // Redirection vers la nouvelle session 
    $_SESSION["username"]=$user;

    header("location: $session.php");
  }
?>