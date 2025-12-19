<?php
require 'base.php';
require 'fonction.php';
$ecole=$_GET['ecole'];
$cycle=$_GET['cycle'];
$classe=$_GET['classe'];
$options=$_GET['options'];
$section=$_GET['section'];
$req=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND cycle='$cycle' AND classe='$classe' AND options='$options' AND section='$section'");
$table='<br> <table class="table table-head-bg-primary mt-4 mb-5">
										<thead>
											<tr>
											<th scope="col">#</th>
												<th scope="col">ID</th>
												<th scope="col">Nom</th>
												<th scope="col"> </th>
											</tr>
										</thead>
										<tbody>';
										$nbr=1;
while ($data=$req->fetch_assoc()) {
	
$table.='<tr>
			<td>'.$nbr.' </td>
			<td>'.$data["id"].' </td>
			<td>'.$data["nom"].'  '.$data["post"].' '.$data["prenom"].'</td>
			<td><a class="btn btn-success" href="admin_carte_generation_xyz.php?ecole='.$data["id"].'">Générer <i class="fas fa-check fs-1 text-sucess"></i></a></td>
			</tr>';
$nbr++;
}

$table.='</tbody></table>';

echo $table;
 ?>