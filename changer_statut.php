<?php 
 // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
require("base.php");
require("variable_ecole.php");
      $req_annee=$con->query("SELECT * FROM annee WHERE ecole='$id_ecole' AND statut='on'");
      $datayear=$req_annee->fetch_assoc();
      $annee=$datayear['lib']??'';
$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
$statut=!empty($_GET['statut']) ? trim($_GET['statut']) : '';

$reqc=$con->query("SELECT * FROM eleve WHERE id='$id'");
$data=$reqc->fetch_assoc();
$dat=date("Y-m-d");
$harriv=date("H:i:s");
$jour=date("D");
$mois=date("m");
                $cycle=addslashes($data['cycle']);
                $classe=addslashes($data['classe']);
                $section=addslashes($data['option']);
                $delete=$con->query("DELETE FROM presence WHERE matricule='$id' AND dat='$dat'");

                
$reqin=$con->query("INSERT INTO presence (matricule, dat, statut, cycle, classe, section, heure_arriv, jour, mois, annee, ecole, users) VALUES ('$id', '$dat', '$statut', '$cycle', '$classe', '$section', '$harriv', '$jour', '$mois', '$annee','Admin')");
header("location: ecole_registre_liste.php?cycle=$cycle&section=$section&classe=$classe");

?>