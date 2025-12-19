<?php
require 'base.php';
require 'fonction.php';
$lib=$_GET['lib'];

$req=$con->query("SELECT * FROM ecole WHERE lib LIKE '%$lib%'");
$table='<br> <table class="table table-head-bg-primary mt-4 mb-5">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom</th>
												<th scope="col"> </th>
											</tr>
										</thead>
										<tbody>';
										$nbr=1;
while ($data=$req->fetch_assoc()) {
	
$table.='<tr>
			
			<td>'.$data["id"].' </td>
			<td>'.$data["lib"].'</td>
			<td><a href="admin_carte_generation.php?ecole='.$data["id"].'"> <i class="fas fa-check fs-1 text-sucess"></i></a></td>
			</tr>';
$nbr++;
}

$table.='</tbody></table>';

echo $table;
 ?>