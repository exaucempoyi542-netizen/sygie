<?php
require 'base.php';
require 'fonction.php';
$classe=$_GET['classe'];
$cycle=$_GET['cycle'];
$section=$_GET['section'];
$ecole=$_GET['ecole'];
$annee=$_GET['annee'];
//$req=$con->query("SELECT * FROM cours_admin WHERE ecole='all' AND section='$section' AND cycle='$cycle' AND classe='$classe'");
$req=$con->query("SELECT * FROM dette_frais WHERE ecole='$ecole' AND section='$section' AND cycle='$cycle' AND classe='$classe' AND annee='$annee'");
$table='<table class="table table-head-bg-primary mt-4 mb-5">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Elève </th>
												<th scope="col">Montant dette </th>
												<th scope="col">Déjà payé </th>
												<th scope="col">Reste à payer </th>
												<th scope="col">Action </th>
												
											</tr>
										</thead>
										<tbody>';
										$nbr=1;
while ($data=$req->fetch_assoc()) {
$matricule=addslashes($data['id_eleve']);
$id_dette=addslashes($data['id']);
$req_p_dette=$con->query("SELECT * FROM paiement_dette WHERE id_dette='$id_dette'");
$paye=0;
while ($p_dette=$req_p_dette->fetch_assoc()) {
		$paye=$paye+(int)$p_dette['montant'];
	}	
$table.='<tr>
			<td>'.$nbr.'</td>
			<td>'.$data["nom"].' '.$data["post"].' '.$data["prenom"].'</td>
			<td>'.$data["dette"].' '.strtoupper($data["devise"]).'</td>
			<td>'.$paye.' '.strtoupper($data["devise"]).'</td>
			<td>'.$data["dette"]-$paye.' '.strtoupper($data["devise"]).'</td>
			<td>
			<form method="POST" action="">
			<input type="hidden" value="'.$matricule.'" name="eleve">
			<input type="hidden" value="'.$id_dette.'" name="id_dette">
			<div class="form-group">
			<input placeholder="Montant" type="number" class="form-control" name="montant" require>
			<br>
			<select  class="form-control" name="devise">
			<option value="USD">USD</option>
			<option value="CDF">CDF</option>
			</select>
			<br>
			<button name="btn_dette" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
			<i class="fa fa-check"></i>
			</span> Payer </button>
			</div> 
			</form>


			</td>
			</tr>';
$nbr++;
}

$table.='</tbody></table>';

echo $table;
 ?>