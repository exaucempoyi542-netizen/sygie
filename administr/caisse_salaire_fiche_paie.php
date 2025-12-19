<?php require("administr_head.php");?>
<body>
<?php require("nav_admin.php");?>

    <?php 
	if (isset($_POST['btn_salaire'])) {
	// code...
	
	$id=addslashes($_POST['id']);
	$brut=addslashes($_POST['brut']);
	$trans=addslashes($_POST['trans']);
	$famille=addslashes($_POST['famille']);
	$prime=addslashes($_POST['prime']);
	$avs=addslashes($_POST['avs']);
	$ret_abs=addslashes($_POST['ret_abs']);
	$ret_scol=addslashes($_POST['ret_scol']);
	$autres=addslashes($_POST['autre']);
	$cnss=addslashes($_POST['cnss']);
	$devise=addslashes($_POST['devise']);
	$fonction=addslashes($_POST['fonction']);
    $total=addslashes($_POST['total']);
    $total_ret=addslashes($_POST['total_ret']);
    $net=addslashes($_POST['net']);
    $mois=addslashes($_POST['mois']);
	$dat=date("Y-m-d");
    
	//	$matr=addslashes($_POST['matricule']);
			
	//$dat=date("Y-m-d");
	$req_eleve=$con->query("SELECT * FROM fiche_paie WHERE agent='$id' AND mois='$mois' AND annee='$annee_encours' AND ecole='$id_ecole' ");
	$data_eleve=$req_eleve->fetch_assoc();
	if (isset($data_eleve['mois'])) {
		
		   
echo "<script type='text/javascript'>
		/*swal(' Eleve'.$id.' '.$mois.' '.$annee_encours.' est ', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});*/
alert('".$mois." ".$id."');
</script>";
}else{

    //$reqtr=$con->query("DELETE FROM salaire WHERE id='$id'");
    //$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
    //$req_insert=$con->query("INSERT INTO salaire  VALUES ('$id', '$brut','$trans','$famille','$prime','$avs','$ret_abs','$ret_scol','$cnss','$autres','$dat','$fonction','$annee_encours','$id_ecole','$devise')");
    $req_historique=$con->query("INSERT INTO fiche_paie (agent,brut,trans,famille,prime,avs,ret_abs,ret_scol,cnss,autr_ret,dat,fonction,annee,ecole,devise,mois,total,total_ret,net,etat,mont_pay,rest) VALUES ('$id', '$brut','$trans','$famille','$prime','$avs','$ret_abs','$ret_scol','$cnss','$autres','$dat','$fonction','$annee_encours','$id_ecole','$devise','$mois','$total','$total_ret','$net','Non payé','0','$net')");
 $req_histori=$con->query("UPDATE salaire SET brut='$brut',trans='$trans', famille='$famille', prime='$prime', avs='$avs',ret_abs='$ret_abs', ret_scol='$ret_scol', cnss='$cnss', autr_ret='$autres', dat='$dat',fonction='$fonction',annee='$annee_encours' WHERE id='$id'");

    echo "<script type='text/javascript'>
    swal(' Fiche elaborée !', {
                        icon : 'success',
                        buttons: {        			
                            confirm: {
                                className : 'btn btn-success'
                            }
                        },
                    });

</script>";    
    

       

}  
}
?>	

	<?php require("ecole_nav.php");?>


	<div class="left-side-bar">

		<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			
		

			<?php require("menu_admin.php");
			 ?>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		
		<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Employés salaire</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="../administratif.php">Accueil</a></li>
                                    <li class="breadcrumb-item"><a href="caisse_salaire.php">Gestion salaire </a></li>
									<li class="breadcrumb-item active" aria-current="page">Agent
                                   </li>
								</ol>
							</nav>
						</div>
						
						<div class="col-md-6 col-sm-12 text-right">
							<div class="dropdown">
								<a class="btn btn-primary dropdown-toggle" href="" role="button" >
								
								</a>
								<!--<div class="dropdown-menu dropdown-menu-right">
									<a class="dropdown-item" href="#">Export List</a>
									<a class="dropdown-item" href="#">Policies</a>
									<a class="dropdown-item" href="#">View Assets</a>
								</div>-->
							</div>
						</div>
					</div>
				</div>
   
			
		<!-- Bordered table  start je suis a la maison -->
				<div class="pd-20 card-box mb-30" style=" width: 2000px;">
					<div class="clearfix mb-20">
						<div class="pull-left">

							<h4 class="text-blue h4">Etablir une fiche pour enseignant pour l'année scolaire <?php echo $annee_encours;?></h4>
							


							
						</div>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
							    <th scope="col">N°</th>
								<th >Agent</th>
								<th >Salaire d'activité Brut</th>
								<th >Transport pers</th>
								<th >Alocation Famille</th>
								<th >Prime trav.</th>
								<th >Avance sal.</th>
								<th >Retenu abs</th>
								<th >Retenu scolaire</th>
								<th >Cnss</th>
								<th >Autres retenus</th>
                                <th >Salaire Brut</th>
                                <th >Total retenu</th>
                                <th >Net à payer</th>
								<th >Devise paie</th>
                                <th scope="col">Mois </th>
								<th scope="col">Opération </th>
								
							</tr>
						</thead>
						<tbody>
													
							<?php 
								$reqmtr=$con->query("SELECT * FROM salaire WHERE ecole='$id_ecole' AND fonction='Enseignant'");
								$n=1;
                                while($data=$reqmtr->fetch_assoc()){

                                    $id_enseignant=$data['id'];

                                
 
							$req=$con->query("SELECT * FROM enseignant   WHERE ecole='$id_ecole'  AND id='$id_enseignant' ORDER BY nom ASC");
							
							$data_agent=$req->fetch_assoc();
								// code...
								
								$mtr_ense=$data_agent['id']??"";
								$noms=$data_agent['nom']??"";
								$post=$data_agent['post']??"";
                                $prenom=$data_agent['prenom']??"";
								

							
							?>
							<form method="POST" enctype="multipart/form-data" action="">
						
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
							
								<td><?php echo $noms; ?><br><?php echo $post; ?><br><?php echo $prenom; ?>
							 
							
							</td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
           
			<input name="brut" class="form-control" type="text" value="<?php echo $data['brut']??'0'; ?>"  required>
			<input name="fonction" class="form-control" type="hidden" value="Enseignant"  required>
			<input name="id" class="form-control" type="hidden" value="<?php echo $mtr_ense;?>"  required>
        
		
		</div>
			</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
           
			<input name="trans" class="form-control" type="text" value="<?php echo $data['trans']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
           
			<input name="famille" class="form-control" type="text" value="<?php echo $data['famille']??'0'; ?>"  required>
		</div>
	</div> </td>
			<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="prime" class="form-control" type="text" value="<?php echo $data['prime']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="avs" class="form-control" type="text" value="<?php echo $data['avs']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="ret_abs" class="form-control" type="text" value="<?php echo $data['ret_abs']??'0'; ?>"  >
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="ret_scol" class="form-control" type="text" value="<?php echo $data['ret_scol']??'0'; ?>" >
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="cnss" class="form-control" type="text" value="<?php echo $data['cnss']??'0'; ?>"  required>
		</div>
	</div> </td>
	<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="autre" class="form-control" type="text" value="<?php echo $data['autr_ret']??'0'; ?>"  required>
		</div>
	</div> </td>


    <?php 
    $total_brut=round($data['brut']+$data['trans']+ $data['famille']+$data['prime'],2);
    $total_ret=round($data['avs']+$data['ret_abs']+ $data['ret_scol']+$data['cnss']+ $data['autr_ret'],2);
    $net_payer=round($total_brut-$total_ret,2);
    ?>
    <td><div class="form-group row">
                                    <?php echo $total_brut; ?>
		<div class="col-sm-12 col-md-10">
			<input name="total" class="form-control" type="hidden" value="<?php echo $total_brut??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	<?php echo $total_ret; ?>
		<div class="col-sm-12 col-md-10">
			<input name="total_ret" class="form-control" type="hidden" value="<?php echo $total_ret??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	<?php echo $net_payer; ?>
		<div class="col-sm-12 col-md-10">
			<input name="net" class="form-control" type="hidden" value="<?php echo $net_payer??'0'; ?>"  required>
		</div>
	</div> </td>
		<!--<div class="form-group row">
		
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
				<option value="<?php echo $data['devise']??""; ?>"><?php echo $data['devise']??""; ?></option>
				<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>-->
	<td>
        <div class="form-group row">
        <div class="col-sm-12 col-md-10">
            <?php echo $data['devise']??'0'; ?>
			<input name="devise" class="form-control" type="hidden" value="<?php echo $data['devise']??'0'; ?>"  required>
		</div>
	</div></td>
    <td>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Mois</label>
		<div class="col-sm-12 col-md-10">
			<select name="mois" class="form-control">
				
				<option value="09">Septembre</option>
				<option value="10">Octobre</option>
				<option value="11">Novembre</option>
				<option value="12">Décembre</option>
                <option value="01">Janvier</option>
				<option value="02">Février</option>
				<option value="03">Mars</option>
				<option value="04">Avril</option>
				<option value="05">Mai</option>
				<option value="06">Juin</option>
				<option value="07">Juillet</option>
				<option value="08">Aoùt</option>
			</select>
		</div>
	</div>
                                </td>
    <!--<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="devise" class="form-control" type="text" value="<?php echo $data['devise']??""; ?>"  required>
		</div>
	</div> </td>-->

								<td>


												<div class="form-group row">
								                    <div class="col-sm-12">
									                    <div class="input-group mb-0">
										
											
											                <input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_salaire" value="Enregistrer">
										
										
									                    </div>
									
									
								                    </div>
							                    </div>
										<!--<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<a class="dropdown-item" href="abon_profil.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Profil</a>
												<a class="dropdown-item" href="abon_edit_abon.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Edit</a>
												<a class="dropdown-item" href="reservation_select_espace.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Reservation</a>
												<a class="dropdown-item" href="Client_historique.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Historique</a>
                                                
                                                <a class="dropdown-item" href="ecole_caisse_sortie_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-i tem"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=ecole_caisse_sortie_list"><i class="dw dw-delete-3"></i>Delete</a>
							
                                               
												
                                                
											</div>
										</div>-->
									</td>
							<!--<td><a href="delete_categorie.php?id=<?php echo $data['id']; ?>"><button type="button" class="btn" data-bgcolor="red" data-color="white"><i class="fa fa-trash"></i> Supprimer</button></a></td>
							-->
						</tr>
							</form>
						
							<?php $n++; } ?>
							</tbody>
						</table>
                            

                    <div class="clearfix mb-20">
						<div class="pull-left">

							<h4 class="text-blue h4">Etablir une fiche de paie Administratif </h4>
							


							
						</div>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
							    <th scope="col">N°</th>
								<th >Agent</th>
								<th >Salaire d'activité Brut</th>
								<th >Transport pers</th>
								<th >Alocation Famille</th>
								<th >Prime trav.</th>
								<th >Avance sal.</th>
								<th >Retenu abs</th>
								<th >Retenu scolaire</th>
								<th >Cnss</th>
								<th >Autres retenus</th>
                                <th >Salaire Brut</th>
                                <th >Total retenu</th>
                                <th >Net à payer</th>
								<th >Devise paie</th>
                                <th scope="col">Mois </th>
								<th scope="col">Opération </th>
								
							</tr>
						</thead>
						<tbody>
													
							<?php 
								$reqmtr=$con->query("SELECT * FROM salaire WHERE ecole='$id_ecole' AND fonction='Administratif'");
								$n=1;
                                while($data=$reqmtr->fetch_assoc()){

                                    $id_enseignant=$data['id'];

                                
 
							$req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_enseignant' ORDER BY nom ASC");
							
							$data_admin=$req->fetch_assoc();
								// code...
								
								$mtr_admin=$data_admin['id']??"";
								$noms=$data_admin['nom']??"";
								$post=$data_admin['post']??"";
                                $prenom=$data_admin['prenom']??"";
								

							
							?>
							<form method="POST" enctype="multipart/form-data" action="">
						
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
							
								<td><?php echo $noms; ?><br><?php echo $post; ?><br><?php echo $prenom; ?>
							 
							
							</td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
           
			<input name="brut" class="form-control" type="text" value="<?php echo $data['brut']??'0'; ?>"  required>
			<input name="fonction" class="form-control" type="hidden" value="Administratif"  required>
			<input name="id" class="form-control" type="hidden" value="<?php echo $mtr_admin;?>"  required>
        
		
		</div>
			</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
           
			<input name="trans" class="form-control" type="text" value="<?php echo $data['trans']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
           
			<input name="famille" class="form-control" type="text" value="<?php echo $data['famille']??'0'; ?>"  required>
		</div>
	</div> </td>
			<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="prime" class="form-control" type="text" value="<?php echo $data['prime']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="avs" class="form-control" type="text" value="<?php echo $data['avs']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="ret_abs" class="form-control" type="text" value="<?php echo $data['ret_abs']??'0'; ?>"  >
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="ret_scol" class="form-control" type="text" value="<?php echo $data['ret_scol']??'0'; ?>" >
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="cnss" class="form-control" type="text" value="<?php echo $data['cnss']??'0'; ?>"  required>
		</div>
	</div> </td>
	<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="autre" class="form-control" type="text" value="<?php echo $data['autr_ret']??'0'; ?>"  required>
		</div>
	</div> </td>


    <?php 
    $total_brut=round($data['brut']+$data['trans']+ $data['famille']+$data['prime'],2);
    $total_ret=round($data['avs']+$data['ret_abs']+ $data['ret_scol']+$data['cnss']+ $data['autr_ret'],2);
    $net_payer=round($total_brut-$total_ret,2);
    ?>
    <td><div class="form-group row">
                                    <?php echo $total_brut; ?>
		<div class="col-sm-12 col-md-10">
			<input name="total" class="form-control" type="hidden" value="<?php echo $total_brut??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	<?php echo $total_ret; ?>
		<div class="col-sm-12 col-md-10">
			<input name="total_ret" class="form-control" type="hidden" value="<?php echo $total_ret??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	<?php echo $net_payer; ?>
		<div class="col-sm-12 col-md-10">
			<input name="net" class="form-control" type="hidden" value="<?php echo $net_payer??'0'; ?>"  required>
		</div>
	</div> </td>
		<!--<div class="form-group row">
		
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
				<option value="<?php echo $data['devise']??""; ?>"><?php echo $data['devise']??""; ?></option>
				<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>-->
	<td>
        <div class="form-group row">
        <div class="col-sm-12 col-md-10">
            <?php echo $data['devise']??'0'; ?>
			<input name="devise" class="form-control" type="hidden" value="<?php echo $data['devise']??'0'; ?>"  required>
		</div>
	</div></td>
    <td>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Mois</label>
		<div class="col-sm-12 col-md-10">
			<select name="mois" class="form-control">
				
				<option value="09">Septembre</option>
				<option value="10">Octobre</option>
				<option value="11">Novembre</option>
				<option value="12">Décembre</option>
                <option value="01">Janvier</option>
				<option value="02">Février</option>
				<option value="03">Mars</option>
				<option value="04">Avril</option>
				<option value="05">Mai</option>
				<option value="06">Juin</option>
				<option value="07">Juillet</option>
				<option value="08">Aoùt</option>
			</select>
		</div>
	</div>
                                </td>
    <!--<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="devise" class="form-control" type="text" value="<?php echo $data['devise']??""; ?>"  required>
		</div>
	</div> </td>-->

								<td>


												<div class="form-group row">
								                    <div class="col-sm-12">
									                    <div class="input-group mb-0">
										
											
											                <input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_salaire" value="Enregistrer">
										
										
									                    </div>
									
									
								                    </div>
							                    </div>
										<!--<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<a class="dropdown-item" href="abon_profil.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Profil</a>
												<a class="dropdown-item" href="abon_edit_abon.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Edit</a>
												<a class="dropdown-item" href="reservation_select_espace.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Reservation</a>
												<a class="dropdown-item" href="Client_historique.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Historique</a>
                                                
                                                <a class="dropdown-item" href="ecole_caisse_sortie_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-i tem"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=ecole_caisse_sortie_list"><i class="dw dw-delete-3"></i>Delete</a>
							
                                               
												
                                                
											</div>
										</div>-->
									</td>
							<!--<td><a href="delete_categorie.php?id=<?php echo $data['id']; ?>"><button type="button" class="btn" data-bgcolor="red" data-color="white"><i class="fa fa-trash"></i> Supprimer</button></a></td>
							-->
						</tr>
							</form>
						
							<?php $n++; } ?>
							</tbody>
						</table>
                            

					
				</div>
				
					</div>
					
		</div>
				<!-- Bordered table End -->


			




			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/apexcharts/apexcharts.min.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<script src="vendors/scripts/dashboard.js"></script>
</body>
</html>