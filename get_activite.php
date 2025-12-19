<?php
require 'base.php';
$domaine=$_GET['groupe'];
$req=$con->query("SELECT * FROM cours_activite WHERE groupe='$domaine'");
echo '<option value="Aucun">Aucun</option>';
while ($data=$req->fetch_assoc()) {
	// code...

	echo '<option value="'.$data['id'].'">'.$data['lib'].'</option>';
}

 ?>