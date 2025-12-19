<?php
require 'base.php';
require 'fonction.php';
$cycle=$_GET['cycle'];
$ecole=$_GET['ecole'];
$req=$con->query("SELECT * FROM classe WHERE ecole='$ecole' AND cycle='$cycle'");
while ($data=$req->fetch_assoc()) {
	// code...

	echo '<option value="'.$data['lib'].'">'.utf8_decode($data['lib']).' / '.utf8_decode($data['cycle']).'</option>';
}

 ?>