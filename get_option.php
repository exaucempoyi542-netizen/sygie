<?php
require 'base.php';
require 'fonction.php';
$section=$_GET['section'];
$lib=getLib($section,"new_section");
echo '<option value="Aucune">Aucune</option>';
$req=$con->query("SELECT * FROM new_option WHERE section='$lib'");
while ($data=$req->fetch_assoc()) {
	// code...

	echo '<option value="'.$data['id'].'">'.$data['lib'].'</option>';
}

 ?>