<?php
require 'base.php';
require 'fonction.php';
$section=$_GET['section'];
$lib=getLib($section,"section");
$ecole=$_GET['ecole'];
echo '<option value="Aucune">Aucune</option>';
$req=$con->query("SELECT * FROM options WHERE section='$section' AND ecole='$ecole'");
while ($data=$req->fetch_assoc()) {
	// code...

	echo '<option value="'.$data['lib'].'">'.utf8_decode($data['lib']).'</option>';
}

 ?>