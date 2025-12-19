<?php 
$id_ipp=addslashes($_SESSION["username"]);
$req_ipp=$con->query("SELECT * FROM ipp WHERE username='$id_ipp'");
$data_ipp=$req_ipp->fetch_assoc();
?>