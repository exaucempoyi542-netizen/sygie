<?php
require 'base.php';
$domaine=$_GET['domaine'];
$req=$con->query("SELECT * FROM cours_sousdomaine WHERE domaine='$domaine'");
echo '<option value="Aucun">Aucun</option>';
while ($data=$req->fetch_assoc()) {
	// code...

	echo '<option value="'.$data['id'].'">'.$data['lib'].'</option>';
}

 ?>