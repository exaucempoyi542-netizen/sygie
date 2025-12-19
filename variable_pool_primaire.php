<?php 
$id_pool_primaire=addslashes($_SESSION["username"]);
$req_pool_primaire=$con->query("SELECT * FROM pool_primaire WHERE username='$id_pool_primaire'");
$data_pool_primaire=$req_pool_primaire->fetch_assoc();
$ipp=$data_pool_primaire['ipp']??"";
$lib_pool=$data_pool_primaire['lib']??"";
$sous_division=$data_pool_primaire['sous_division']??"";

?>