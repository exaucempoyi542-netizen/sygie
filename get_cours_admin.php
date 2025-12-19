<?php
require 'base.php';
require 'fonction.php';
$classe=$_GET['classe'];
$cycle=$_GET['cycle'];
$section=$_GET['section'];
$options=$_GET['options'];
$req=$con->query("SELECT * FROM cours_admin WHERE options='$options' AND ecole='all' AND section='$section' AND cycle='$cycle' AND classe='$classe'");
$table='<table class="table table-head-bg-primary mt-4 mb-5">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Libellé </th>
												<th scope="col">Classe </th>
												<th scope="col">Point </th>
												<th scope="col"> </th>
												<!--<th scope="col"> </th>-->
											</tr>
										</thead>
										<tbody>';
										$nbr=1;
while ($data=$req->fetch_assoc()) {
	
$table.='<tr>
			<td>'.$nbr.'</td>
			<td>'.utf8_decode($data["lib"]).' </td>
			<td>'.$data["classe"].'  '.utf8_decode( strtolower(getLib($data['options'],"new_option"))).'</td>
			<td>'.$data["points"].' </td>
			<td><a onclick=\'effacer("'.$data["id"].'")\'> <i class="fas fa-trash fs-1 text-danger"></i></a></td>

			<!--<td><a onclick=\'editer("'.$data["id"].'")\'> <i class="fas fa-edit fs-1 text-sucess"></i></a></td>-->
			</tr>';
$nbr++;
}

$table.='</tbody></table>';

echo $table;
 ?>