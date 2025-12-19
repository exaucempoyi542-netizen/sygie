<?php require("ecole_head.php");?>

<body>
	

<?php require("ecole_nav.php"); ?>
	<div class="left-side-bar">
	<?php require('logo_menu.php');
	
	 
	if (isset($_POST['btn_salaire'])) {
	// code...
	
	$id=addslashes($_POST['id']);
	$brut=addslashes($_POST['brut']);
	$trans=addslashes($_POST['trans']);
	$famille=addslashes($_POST['famille']);
	$prime=addslashes($_POST['prime']);
	$avs=addslashes($_POST['avs']);
	$ret_abs=addslashes($_POST['ret_abs']);
	$autres=addslashes($_POST['autre']);
	$cnss=addslashes($_POST['cnss']);
	$devise=addslashes($_POST['devise']);
	$fonction=addslashes($_POST['fonction']);
	$dat=date("Y-m-d");
									//	$matr=addslashes($_POST['matricule']);
			
	$dat=date("Y-m-d");
	
    $reqtr=$con->query("DELETE FROM salaire WHERE id='$id'");
    //$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
    $req_insert=$con->query("INSERT INTO salaire  VALUES ('$id', '$brut','$trans','$famille','$prime','$avs','$ret_abs','$ret_scol','$cnss','$autres','$dat','$fonction','$annee_encours','$id_ecole','$devise')");
   // $req_historique=$con->query("INSERT INTO salaire (id_agent,dept,serv,dat) VALUES ('$id', '$dept','$serv','$dat')");

    echo "<script type='text/javascript'>
    swal(' Affectation de  ajouté !', {
                        icon : 'success',
                        buttons: {        			
                            confirm: {
                                className : 'btn btn-success'
                            }
                        },
                    });

</script>";    
    

       

  
}

	
	
	
	?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			


			<?php require("menu_ecole.php");
			 ?>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20">
        <div class="min-height-200px">
		<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
                        <div class="title">
								<h4>Caisse & comptabilité</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="../ecole.php">Accueil</a></li>
									<li class="breadcrumb-item"><a href="ecole_accueil.php">Gestion caisse</a></li>
									<li class="breadcrumb-item active" aria-current="page">Journal des dépenses</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_caisse_menu.php");?>

					</div>
				</div>

                <div class="card-box mb-30">
                    
					<center><div class="pd-20">
						<h4 class="text-blue h4">Salaire de base enseigant</h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="ecole_salaire_bulletin.php" role="button" >
                               Etablire un bulletin de paie
								</a></p>
				
					</div></center>
                    
					<div class="pb-20">
						<!--<table class="table hover multiple-select-row data-table-export nowrap">-->
                        <div style="overflow-x:auto;">
                          <table class="data-table table stripe hover nowrap">
                        
							<thead>
								
								<tr>
                                    
									<th class="table-plus datatable-nosort">#</th>
									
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
								<th >Devise</th>
								<th scope="col">Opération </th>
									
									
                                   
								</tr>
							</thead>
							<tbody>
							<?php 
							
 
							$req=$con->query("SELECT * FROM enseignant   WHERE ecole='$id_ecole' ORDER BY nom ASC");
							$n=1;
							while ($data_agent=$req->fetch_assoc()) {
								// code...
								
								$mtr_ense=$data_agent['id']??"";
								$noms=$data_agent['nom']??"";
								$post=$data_agent['post']??"";
                                $prenom=$data_agent['prenom']??"";
								

								$reqmtr=$con->query("SELECT * FROM salaire WHERE id='$mtr_ense' AND ecole='$id_ecole'");
								$data=$reqmtr->fetch_assoc();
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
			<input name="ret_abs" class="form-control" type="text" value="<?php echo $data['ret_abs']??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="ret_scol" class="form-control" type="text" value="<?php echo $data['ret_scol']??'0'; ?>"  required>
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
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="devise" class="form-control" type="text" value="<?php echo $data['devise']??""; ?>"  required>
		</div>
	</div> </td>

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

                    <div class="card-box mb-30">
                    
					<center><div class="pd-20">
						<h4 class="text-blue h4">Salaire de base Administratif</h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="ecole_salaire_bulletin.php" role="button" >
                               Etablire un bulletin de paie
								</a></p>
				
					</div></center>
                    
					<div class="pb-20">
						<!--<table class="table hover multiple-select-row data-table-export nowrap">-->
                        <div style="overflow-x:auto;">
                          <table class="data-table table stripe hover nowrap">
                        
							<thead>
								
								<tr>
                                    
									<th class="table-plus datatable-nosort">#</th>
									
									<th >Agent</th>
								<th >Salaire d'activité Brut</th>
								<th >Alocation Famille</th>
								<th >Prime</th>
								<th >Avance sal.</th>
								<th >Retenu abs</th>
								<th >Retenu scolaire</th>
								<th >Cnss</th>
								<th >Autres retenus</th>
								<th >Devise</th>
								<th scope="col">Opération </th>
									
									
									
                                   
								</tr>
							</thead>
							<tbody>
							<?php 
							
 
							$req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole' ORDER BY nom ASC");
							$n=1;
							while ($data_agent=$req->fetch_assoc()) {
								// code...
								
								$mtr=$data_agent['id']??"";
								$noms=$data_agent['nom']??"";
								$post=$data_agent['post']??"";
                                $prenom=$data_agent['prenom']??"";
								

								$reqmtr=$con->query("SELECT * FROM salaire WHERE id='$mtr' AND ecole='$id_ecole'");
								$data=$reqmtr->fetch_assoc();
							?>
							<form method="POST" enctype="multipart/form-data" action="">
						
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
							
								<td><?php echo $noms; ?><br><?php echo $post; ?><br><?php echo $prenom; ?>
							 
							
							</td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="brut" class="form-control" type="number" value="<?php echo $data['brut']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="trans" class="form-control" type="number" value="<?php echo $data['trans']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="famille" class="form-control" type="number" value="<?php echo $data['famille']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="prime" class="form-control" type="number" value="<?php echo $data['prime']??'0'; ?>"  required>
		</div>
	</div> </th>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="avs" class="form-control" type="number" value="<?php echo $data['avs']??'0'; ?>"  required>
		</div>
	</div> </td>
								<td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="ret_abs" class="form-control" type="number" value="<?php echo $data['ret_abs']??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="ret_scol" class="form-control" type="number" value="<?php echo $data['ret_scol']??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="cnss" class="form-control" type="number" value="<?php echo $data['cnss']??'0'; ?>"  required>
		</div>
	</div> </td>
    <td><div class="form-group row">
	
		<div class="col-sm-12 col-md-10">
			<input name="devise" class="form-control" type="text" value="<?php echo $data['devise']??""; ?>"  required>
		</div>
	</div> </td>

								<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<!--<a class="dropdown-item" href="abon_profil.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Profil</a>
												<a class="dropdown-item" href="abon_edit_abon.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Edit</a>
												<a class="dropdown-item" href="reservation_select_espace.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Reservation</a>
												<a class="dropdown-item" href="Client_historique.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Historique</a>
                                                
                                                <a class="dropdown-item" href="ecole_caisse_sortie_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-i tem"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=ecole_caisse_sortie_list"><i class="dw dw-delete-3"></i>Delete</a>
							
                                                -->
												<div class="form-group row">
								                    <div class="col-sm-12">
									                    <div class="input-group mb-0">
										
											
											                <input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_salaire" value="Enregistrer">
										
										
									                    </div>
									
									
								                    </div>
							                    </div>
                                                
											</div>
										</div>
									</td>
							<!--<td><a href="delete_categorie.php?id=<?php echo $data['id']; ?>"><button type="button" class="btn" data-bgcolor="red" data-color="white"><i class="fa fa-trash"></i> Supprimer</button></a></td>
							--></tr>
							<form method="POST" enctype="multipart/form-data" action="">
						
							<?php $n++; } ?>
							</tbody>
												</table>
                            </div>
					</div>
				
				</div>

			
			</div>




			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>
</body>
</html>