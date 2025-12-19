<?php
require 'base.php';
$section=$_GET['section'];
$req=$con->query("SELECT * FROM cours_option WHERE section='$section'");
while ($data=$req->fetch_assoc()) {
	// code...

	echo '<option value="'.$data['id'].'">'.$data['lib'].'</option>';
}

 ?>