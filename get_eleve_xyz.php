<?php
require 'base.php';
require 'fonction.php';
$ecole=$_GET['ecole'];
$annee=$_GET['annee'];
$nom=addslashes($_GET['nom']);
$req=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND   annee='$annee' AND nom LIKE '%$nom%'");
$table='<br> <table class="table table-head-bg-primary mt-4 mb-5">
										<thead>
											<tr>
											<th scope="col">#</th>
												<th scope="col">ID</th>
												<th scope="col">Noms</th>
												<th scope="col">Classe</th>
												<th scope="col">Catégorie élève</th>
												<th scope="col">Situation frais</th>
												<th scope="col">Action</th>
											</tr>
										</thead>
										<tbody>';
										$nbr=1;
while ($data=$req->fetch_assoc()) {
$categorie=addslashes($data['categorie']);
$cycle=$data['cycle'];
$section=$data['section'];
$classe=$data['classe'];
$options=$data['options'];
if ($options=="Aucune") {
$options="";	

}
$table.='<tr>
			<td>'.$nbr.' </td>
			<td>'.$data["id"].'</td>
			<td>'.$data["nom"].'  '.$data["post"].' '.$data["prenom"].'</td>
			
			<td>'.$data["classe"].'  '.$data["cycle"].' '.utf8_decode($options).'</td>
			<td>'.$data["categorie"].'</td>
			<td> '._frais($categorie, $annee, $classe, $section, $cycle,$ecole, "premiere").' / '._frais($categorie, $annee, $classe, $section, $cycle,$ecole, "deuxieme").' / '._frais($categorie, $annee, $classe, $section, $cycle,$ecole, "troisieme").'</td>
			<td >
				<form method="POST" enctype="multipart/form-data" action="administr_add_frais.php">
				<input type="hidden" name="id" value="'.$data["id"].'">
				<input type="hidden" name="categorie" value="'.addslashes($data['categorie']).'">
				<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Tranche</label>
				<div class="col-sm-12 col-md-10">
				<select name="tranche" class="form-control">
				<option value="premiere">Première</option>
				<option value="deuxieme">Deuxième</option>
				<option value="troisieme">Troisième</option>
				</select>
				</div>
				</div>
				<div class="form-group row">
				<div class="col-sm-12">
				<div class="input-group mb-0">
				<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_categorie" value="Suivant">
				</div>
				</div>
				</div>
				</form>
				</td>
				</tr>';
$nbr++;
}

$table.='</tbody></table>';

echo $table;
 ?>