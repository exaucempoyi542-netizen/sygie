<?php require("administr_head.php");?>

<body>
<?php require("nav_admin.php"); ?>
	<div class="left-side-bar">
	<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			

			<?php require("menu_admin.php");
			    $id=!empty($_GET['id']) ? trim($_GET['id']) : '';



				$req_req=$con->query("SELECT * FROM requisition WHERE id='$id'");

				$data_req=$req_req->fetch_assoc();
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
								<li class="breadcrumb-item"><a href="../administratif.php">Accueil</a></li>
									<li class="breadcrumb-item"><a href="caisse_rapport.php">Rapport caisse</a></li>
									<li class="breadcrumb-item"><a href="admin_caisse_req_list.php">Jounal des réquisitions caisse</a></li>
								
									<li class="breadcrumb-item active" aria-current="page">Sortie caisse</li>
								</ol>
							</nav>
						</div>

						<?php require("caisse_menu.php");?>

					</div>
				</div>


				<div class="pd-20 card-box mb-30">
				<center><div class="pd-20">
						<h4 class="text-blue h4">Sortie Caisse</h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="" role="button" ><!--mettre laliste avec tableau export-->
                                Voir liste
								</a></p>


								    
				
					</div>
				</center>
					
						
			<form method="POST" enctype="multipart/form-data" action="pdf_caisse/pdf_fac_req_admin.php">
						<input type="hidden" name="type" value="Sortie">

						<!--	<label>Motif</label>
					<div class="input-group custom">

						<select name="motif" class="form-control">
				 				<option value="<?php echo $data_req['motif'];?>"> <?php echo $data_req['motif'];?> </option>
						</select>

							<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
							</div>
					</div>-->
					<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Motif :</label>
		<div class="col-sm-12 col-md-10">
			<label ><?php echo $data_req['motif'];?></label>
		
			<input name="motif" value="<?php echo $data_req['motif'];?>" class="form-control" type="hidden"  required>
		</div>
	</div>

					<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Détail motif</label>						
	
							<div class="col-sm-12 col-md-10">
								<input name="descr" class="form-control" value="<?php echo $data_req['det'];?>" type="text"  >
							</div>
					</div>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Montant Requisition à payé : </label>
		<div class="col-sm-12 col-md-10">
			<label ><?php echo $data_req['rest_pay'];?> <?php echo $data_req['devise'];?></label>
		
			<input name="rest_pay" class="form-control" value="<?php echo $data_req['rest_pay'];?>" type="hidden"  required>
			<input name="id_req" class="form-control" value="<?php echo $data_req['id'];?>" type="hidden"  required>
			<input name="devise_req" class="form-control" value="<?php echo $data_req['devise'];?>" type="hidden"  required>
	
		
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Beneficiaire :</label>
		<div class="col-sm-12 col-md-10">
			<label ><?php echo $data_req['benef'];?></label>
		
			<input name="nom" value="<?php echo $data_req['benef'];?>" class="form-control" type="hidden"  required>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Montant à payé</label>
		<div class="col-sm-12 col-md-10">

			<input name="montant" class="form-control" type="text"  required>
		</div>
	</div>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Devise</label>
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
			<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>
	
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Date</label>
		<div class="col-sm-12 col-md-10">
			<?php $date_op=date("Y-m-d");?>
			<input name="dat" value="<?php echo $date_op;?>" class="form-control" type="date"  required>
		</div>
	</div>
			
						<div class="form-group row">
									<div class="col-sm-12">
											<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_caisse" value="Enregistrer">
										
										
									</div>
									
									
								</div>
			</div>
	
</form>					
</div>
				
		
<div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">LISTE DES SORTIES CAISSE</h4>
							
						</div>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
								<th scope="col">N*</th>
								<th scope="col">REF</th>
								<th scope="col">BENEFICIAIRE</th>
								<th scope="col">MOTIF</th>
								<th scope="col">DETAIL</th>
								<th scope="col">MONTANT</th>
								<th scope="col">DATE</th>
								<th scope="col">HEURE</th>
								<!--<th scope="col">Action</th>-->
								
							</tr>
						</thead>
						<tbody>
							<?php  
							$req=$con->query("SELECT * FROM caisse WHERE operation='Sortie' AND ecole='$id_ecole' AND annee='$annee_encours'  ORDER BY dat DESC ");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['id']; ?> </th>
								<th><?php echo $data['nom']; ?> </th>
								<th><?php echo $data['motif']; ?> </th>
								<th><?php echo $data['detail']; ?> </th>
								<th><?php echo $data['montant']; ?> <?php echo $data['devise']; ?> </th>
								<th><?php echo $data['dat']; ?> </th>
								<th><?php echo $data['heure']; ?> </th>
						<!--	<td>
								
							
							
							<a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=caisse_sortie"><i class="dw dw-delete-3"></i></a>
							-->                   
						</tr>
							<?php $n++; } ?>
						</tbody>
					</table>
					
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