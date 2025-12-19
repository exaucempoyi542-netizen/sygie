<?php
require 'base.php';
require 'fonction.php';
$classe=$_GET['classe'];
$ecole=$_GET['ecole'];
$cycle=$_GET['cycle'];
$section=$_GET['section'];
$option=$_GET['option'];
$req=$con->query("SELECT * FROM cours WHERE classe='$classe' AND ecole='$ecole' AND section='$section' AND options='$option' AND cycle='$cycle'");
$table='<br> <table class="table table-head-bg-primary mt-4 mb-5">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Cours</th>
												<th scope="col">Point</th>
												<th scope="col"> </th>
												<th scope="col"> </th>
											</tr>
										</thead>
										<tbody>';
										$nbr=1;
while ($data=$req->fetch_assoc()) {
	
$table.='<tr>
			<td>'.$nbr.'</td>
			<td>'.$data["lib"].' </td>
			<td>'.$data["points"].'</td>
			<td><a onclick=\'effacer("'.$data["id"].'")\'> <i class="fas fa-trash fs-1 text-danger"></i></a></td>

			<td><a onclick=\'editer("'.$data["id"].'")\'> <i class="fas fa-edit fs-1 text-sucess"></i></a></td>
			</tr>';
$nbr++;
}

$table.='</tbody></table>';

echo $table;
 ?>